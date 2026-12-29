<?php
declare(strict_types=1);
if(!defined('TML_MCP')){http_response_code(404);exit;}

function definitions(array $cat):array {
    $cc=['type'=>'string','enum'=>array_keys($cat['countries']),'description'=>'Three-letter country code. Kosovo is XKX.'];
    $leg=['type'=>'string','pattern'=>'^[A-Z]{3}$','description'=>'Three-letter country code. Uncovered countries are reported explicitly.'];
    $prod=['type'=>'string','enum'=>array_keys($cat['products']),'description'=>'htp is heated tobacco. snus contains tobacco. pouches are tobacco-free. nrt means medicinal nicotine.'];
    $act=['type'=>'string','enum'=>array_merge($cat['actions'],['classification','review'])];
    $compare=['type'=>'string','enum'=>array_values(array_intersect($cat['actions'],[
        'personal_import','possession','personal_use','public_use','carry_on','checked_baggage',
        'in_flight_use','in_flight_charge','penalty'
    ]))];
    $one=['country'=>$cc,'product'=>$prod,'action'=>$act];
    $stop=['type'=>'object','properties'=>['country'=>$leg,'mode'=>['type'=>'string','enum'=>['airside','enter_country','unknown']]],'required'=>['country','mode'],'additionalProperties'=>false];
    $forms=readData('openapi')['paths']['/v1/corrections/']['post']['requestBody']['content']['application/json']['schema']['properties'];
    $forms['confirm_submit']=['type'=>'boolean','default'=>false,'description'=>'Keep false for a preview. True writes to a private review queue. Requires explicit user approval of the exact suggestion and URL.'];
    $tools=[];
    $add=function($name,$title,$desc,$props,$req,$read=true)use(&$tools){
        $tools[$name]=['name'=>$name,'title'=>$title,'description'=>$desc,
          'inputSchema'=>['type'=>'object','properties'=>$props,'required'=>$req,'additionalProperties'=>false],
          'annotations'=>['title'=>$title,'readOnlyHint'=>$read,'destructiveHint'=>false,'idempotentHint'=>$read,'openWorldHint'=>!$read]];
    };
    $add('get_travel_rules','Travel rules','Look up a destination and product. Specify action for a scoped answer. Omit it for all findings. Translate statement_zh with all exceptions. Sales records describe restrictions only. Never infer entry rights or suggest retailers.',$one,['country','product']);
    $add('compare_countries','Compare destinations','Compare travel restrictions in input order for 2 to 6 covered destinations. No sales comparisons or rankings. Preserve exceptions, unknowns and direct citations.',
         ['countries'=>['type'=>'array','items'=>$cc,'minItems'=>2,'maxItems'=>6,'uniqueItems'=>true],'product'=>$prod,'action'=>$compare],['countries','product','action']);
    $add('check_travel_route','Route checks','Flag risks for the supplied itinerary only. Never plan, optimize or recommend routes. Airside transit is unresolved. Missing coverage, export rules, airline and route-specific limits require independent checks.',
         ['origin'=>$leg,'transit'=>['type'=>'array','items'=>$stop,'maxItems'=>4],'destination'=>$leg,'product'=>$prod,'transport'=>['type'=>'string','enum'=>['air','land','sea','mixed','unknown']]],['origin','destination','product']);
    $add('get_official_sources','Original sources','Find primary-source candidates for a product and jurisdiction. Optional action or finding_id. Filters out unclassified hosts. A government domain alone does not prove currency or applicability.',
         $one+['finding_id'=>['type'=>'string','maxLength'=>85]],['country','product']);
    $add('suggest_correction','Propose a correction','Preview by default. Include only public facts, no personal data. Submit only after approval. Requires HTTPS on a listed authority host. For a new authority use the correction form. A receipt never changes the published law.',
         $forms,['country','product','action','suggestion','source_url'],false);
    return $tools;
}

function validateArgs(array $a,array $schema):void {
    if(array_diff($schema['required'],array_keys($a)))throw new InvalidArgumentException('Missing: '.implode(', ',array_diff($schema['required'],array_keys($a))));
    foreach($a as $k=>$v){
        $s=$schema['properties'][$k]??null;
        if(!$s)throw new InvalidArgumentException('Unexpected field. Use only declared parameters.');
        validateValue($v,$s,$k);
    }
}
function validateValue(mixed $v,array $s,string $k):void {
    $valid=match($s['type']){
        'string'=>is_string($v)&&mb_strlen(trim($v))>=($s['minLength']??1)&&mb_strlen($v)<=($s['maxLength']??100)&&(!isset($s['enum'])||in_array($v,$s['enum'],true)),
        'array'=>is_array($v)&&count($v)>=($s['minItems']??0)&&count($v)<=$s['maxItems'],
        'object'=>is_object($v),
        'boolean'=>is_bool($v),
        default=>false
    };
    if(!$valid)throw new InvalidArgumentException("Invalid $k. See tool schema.");
    if(is_array($v)){
        foreach($v as $entry)validateValue($entry,$s['items'],$k);
        if(($s['uniqueItems']??false)&&count(array_unique($v))!==count($v))throw new InvalidArgumentException('Use distinct destinations.');
    }
    if(is_object($v))validateArgs((array)$v,$s);
    if(isset($s['pattern'])&&!preg_match('~'.$s['pattern'].'~D',$v))throw new InvalidArgumentException("Invalid format for $k.");
    if(($s['format']??'')==='date'&&(!preg_match('/^\d{4}-\d{2}-\d{2}$/D',$v)||!checkdate((int)substr($v,5,2),(int)substr($v,8,2),(int)substr($v,0,4))))throw new InvalidArgumentException('Expected valid YYYY-MM-DD.');
}
function correctionUrl(string $c,string $prod,string $act,?string $fid=null):string{
    return API.'correct/?'.http_build_query(['country'=>$c,'product'=>$prod,'action'=>$act,'finding_id'=>$fid]);
}
function lookup(array $row,?string $act=null):array {
    $c=$row['country'];$p=$row['product'];
    $r=array_intersect_key($row,array_flip(['id','country','country_name','product','level','research_date']));
    $r['api_url']=API.'v1/rules/?'.http_build_query(['country'=>$c,'product'=>$p,'action'=>$act]);
    $r['correction_url']=correctionUrl($c,$p,$act??'personal_import');
    $facts=[];
    foreach($row['findings'] as $f){
        if($act!==null&&$act!==$f['action'])continue;
        $sources=$f['sources'];
        $f['sources']=array_values(array_filter($sources,'authoritySource'));
        $f['excluded_source_count']=count($sources)-count($f['sources']);
        if(!$f['sources'])$f['source_warning']='No listed authority link. Independently verify this finding.';
        $f['correction_url']=correctionUrl($c,$p,$f['action'],$f['id']);
        $facts[]=$f;
    }
    if($act!==null){
        $r['action']=$act;
        $r['status']=count($facts)===1?$facts[0]['status']:'unknown';
        if(!$facts)$r['reason']='No finding for this action. This is not permission.';
    }else $r['unconfirmed_actions']=$row['unconfirmed_actions'];
    $r['findings']=$facts;
    return $r;
}
function authoritySource(array $source):bool {
    $url=$source['url']??'';
    return parse_url($url,PHP_URL_SCHEME)==='https'
        && isset(SOURCE_HOSTS[strtolower(parse_url($url,PHP_URL_HOST)??'')]);
}
function originals(array $row,array $a):array {
    $out=[];$excluded=0;$matched=false;
    foreach($row['findings'] as $f){
        if(isset($a['action'])&&$a['action']!==$f['action'])continue;
        if(isset($a['finding_id'])&&$a['finding_id']!==$f['id'])continue;
        $matched=true;
        foreach($f['sources'] as $s){
            if(!authoritySource($s)){$excluded++;continue;}
            $out[]=['finding_id'=>$f['id'],'action'=>$f['action'],'role'=>$f['source_role'],'independent_sources_verified'=>$f['independent_sources_verified']??false]+$s;
        }
    }
    if(!$matched&&isset($a['finding_id']))throw new InvalidArgumentException('Finding ID does not match the country, product or action.');
    return ['id'=>$row['id'],'sources'=>$out,'count'=>count($out),'excluded_count'=>$excluded,
        'basis'=>'Selected authority hosts in the API snapshot. Check issuer, effective date and article. No live fetch. Context-only links cannot establish a rule.',
        'api_url'=>lookup($row,$a['action']??null)['api_url']];
}
function route(array $data,array $a):array {
    $stops=[[$a['origin'],'departure']];
    foreach($a['transit']??[] as $stop){
        if($stop->mode==='airside'&&in_array($a['transport']??'unknown',['land','sea'],true))throw new InvalidArgumentException('Airside transit requires an air segment.');
        $stops[]=[$stop->country,$stop->mode];
    }
    $stops[]=[$a['destination'],'arrival'];
    $results=[];$alerts=[];
    foreach($stops as [$cc,$mode]){
        $row=$data[$cc.'.'.$a['product']]??null;
        $entry=in_array($mode,['enter_country','arrival'],true);
        $stage=['country'=>$cc,'stage'=>$mode,'coverage'=>$row?'in_catalog':'unsupported','checks'=>[]];
        if(!$entry)$stage['unresolved']=$mode==='departure'?'Export conditions are not in this dataset.':'Airside or unspecified transit is not covered. Confirm airport procedures and whether baggage collection requires entry.';
        if(!$row)$stage['unresolved']='Country not covered. Verify locally.';
        $actions=$entry?['personal_import','possession']:['possession'];
        if($row)foreach($actions as $act){
            $r=lookup($row,$act);
            // Never reduce an itinerary to permission, quantities or a recommended alternative.
            $statuses=array_column($r['findings'],'status');
            $risk=in_array('prohibited',$statuses,true)?'prohibited':
                (!$statuses || in_array('unknown',$statuses,true)?'unknown':'verify_conditions');
            $check=['action'=>$act,'status'=>$risk,'correction_url'=>$r['correction_url'],'evidence'=>[]];
            foreach($r['findings'] as $f){
                $check['evidence'][]=array_intersect_key($f,array_flip(['id','source_role','independent_sources_verified','jurisdiction']))+['urls'=>array_column($f['sources'],'url')];
            }
            $stage['checks'][]=$check;
            if($risk==='prohibited')$alerts[]=['country'=>$cc,'stage'=>$mode,'action'=>$act,'warning'=>'Prohibition in the snapshot. Verify scope, dates and exceptions.'];
        }
        $results[]=$stage;
    }
    return ['product'=>$a['product'],'transport'=>$a['transport']??'unknown','stages'=>$results,'prohibition_alerts'=>$alerts,'clearance'=>'unconfirmed','screening_only'=>true,'limitations'=>'Supplied itinerary only. No route recommendations or clearance. Review the cited provisions and exceptions with customs. Verify entry zone, age, quantities, transport mode, export, transit and carrier policy separately. Import records may address duty only.'];
}
function runTool(string $name,array $args,array $cat):never {
    $header=['snapshot'=>$cat['snapshot'],'api_version'=>$cat['schema_version'],'policy'=>CAUTION];
    $data=array_column(readData('rules')['items'],null,'id');
    if($name==='check_travel_route')toolResult($header+route($data,$args));
    if($name==='compare_countries'){
        $rows=[];$summary=[];
        foreach($args['countries'] as $cc){
            $r=lookup($data[$cc.'.'.$args['product']],$args['action']);
            $summary[$cc]=$r['status'];$rows[]=$r;
        }
        toolResult($header+['product'=>$args['product'],'action'=>$args['action'],'summary'=>$summary,'items'=>$rows]);
    }
    $row=$data[$args['country'].'.'.$args['product']]??null;
    if(!$row)throw new InvalidArgumentException('No matching record.');
    if($name==='get_travel_rules')toolResult($header+lookup($row,$args['action']??null));
    if($name==='get_official_sources'){
        toolResult($header+originals($row,$args));
    }
    $submit=$args['confirm_submit']??false;
    unset($args['confirm_submit']);
    $r=lookup($row,$args['action']);
    if(isset($args['finding_id'])&&!in_array($args['finding_id'],array_column($r['findings'],'id'),true))throw new InvalidArgumentException('Incorrect finding_id for the selected action.');
    $url=$args['source_url'];
    $host=parse_url($url,PHP_URL_HOST);
    require_once ROOT.'/v1/corrections/safety.php';
    if($issue=travel_content_error($args['suggestion'],$args['locator']??'',$url))throw new InvalidArgumentException($issue);
    if(!isset(SOURCE_HOSTS[strtolower($host)]))throw new InvalidArgumentException('Unlisted authority. Use the private correction form for new public sources: '.API.'correct/');
    $form=correctionUrl($args['country'],$args['product'],$args['action'],$args['finding_id']??null);
    if(!$submit)toolResult(['status'=>'preview','submitted'=>false,'published'=>false,'form_url'=>$form,'proposal'=>$args,'next'=>'Review the source and proposed text. Only send confirm_submit=true with explicit approval.']);
    define('TML_INBOX',true);
    require ROOT.'/v1/corrections/inbox.php';
    [$status,$response]=travel_review($args);
    toolResult($response+['submitted'=>$status===202,'published'=>false,'review_http_status'=>$status,'form_url'=>$form],$status!==202);
}
