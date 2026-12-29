<?php
declare(strict_types=1);
if (!defined('TML_INBOX')) {http_response_code(404); exit;}
final class TravelReceipt extends RuntimeException {
    public function __construct(public int $http, public array $payload) {parent::__construct('submission result');}
}
function travel_receipt(int $http,array $payload):never {throw new TravelReceipt($http,$payload);}
function travel_invalid(string $detail):never {travel_receipt(422,['error'=>$detail]);}
function travel_review(mixed $body):array {
    try {travel_insert($body);} catch(TravelReceipt $e) {return [$e->http,$e->payload];}
}
function travel_insert(mixed $body):void {
    if(!is_array($body)||array_diff(array_keys($body),['country','product','action','finding_id','suggestion','source_url','locator','effective_date','website']))travel_invalid('Use only fields in the correction schema.');
    foreach($body as $k=>$v){
     if(!is_string($v)||!preg_match('//u',$v)||preg_match('/[\x00-\x08\x0b-\x1f\x7f]/',str_replace("\r","",$v)))travel_invalid('Invalid text field.');
     $body[$k]=trim(str_replace("\r",'',$v));
    }
    if(!empty($body['website']))travel_invalid('Unexpected entry.');
    $root=dirname(__DIR__,2);
    $cat=json_decode(file_get_contents($root.'/catalog.json'),true,64,JSON_THROW_ON_ERROR);
    $c=strtoupper($body['country']??'');$p=$body['product']??'';$a=$body['action']??'';$fid=$body['finding_id']??'';
    if(!isset($cat['countries'][$c],$cat['products'][$p])||!in_array($a,array_merge($cat['actions'],['classification','review']),true))travel_invalid('Choose a valid destination, product and action.');
    $note=$body['suggestion']??'';$url=$body['source_url']??'';$loc=$body['locator']??'';$day=$body['effective_date']??'';
    if(mb_strlen($note)<10||mb_strlen($note)>1800||mb_strlen($loc)>180)travel_invalid('Use 10–1800 characters for the proposal and up to 180 for the source locator.');
    if($day!==''&&(!preg_match('/^\d{4}-\d{2}-\d{2}$/D',$day)||!checkdate((int)substr($day,5,2),(int)substr($day,8,2),(int)substr($day,0,4))))travel_invalid('Invalid effective date.');
    $host=parse_url($url,PHP_URL_HOST);
    if(strlen($url)>2048||!filter_var($url,FILTER_VALIDATE_URL)||parse_url($url,PHP_URL_SCHEME)!=='https'||!$host||!str_contains($host,'.')||parse_url($url,PHP_URL_USER)!==null||filter_var($host,FILTER_VALIDATE_IP)||parse_url($url,PHP_URL_PORT)!==null)travel_invalid('Provide a direct public HTTPS source URL without credentials.');
    if($fid!==''){
     $ok=false;
     foreach(json_decode(file_get_contents($root.'/rules.json'),true,128,JSON_THROW_ON_ERROR)['items'] as $row){
      if($row['country']===$c && $row['product']===$p)foreach($row['findings'] as $f)if($f['id']===$fid&&$f['action']===$a)$ok=true;
     }
     if(!$ok)travel_invalid('Finding ID must match the selected destination, product and action.');
    }
    umask(0077);
    $folder=dirname($root,2).'/travel-reviews-private';
    if(!is_dir($folder)||!is_file($folder.'/salt'))throw new RuntimeException();
    $db=new PDO('sqlite:'.$folder.'/inbox.sqlite',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    $db->exec('PRAGMA busy_timeout=3000');
    $db->exec('CREATE TABLE IF NOT EXISTS reviews(id TEXT PRIMARY KEY, created INTEGER, country TEXT, product TEXT, action TEXT, finding TEXT, suggestion TEXT, url TEXT, locator TEXT, effective TEXT, snapshot TEXT, fingerprint TEXT UNIQUE, state TEXT DEFAULT "pending", updated INTEGER)');
    $db->exec('CREATE TABLE IF NOT EXISTS limits(token TEXT, stamp INTEGER)');
    $db->exec('BEGIN IMMEDIATE');
    $time=time();
    $db->exec('DELETE FROM limits WHERE stamp < '.($time-3600));
    $key=hash_hmac('sha256',$_SERVER['REMOTE_ADDR']??'unknown',file_get_contents($folder.'/salt'));
    $rate=$db->prepare('SELECT count(*),coalesce(sum(token=?),0) FROM limits');
    $rate->execute([$key]);[$all,$mine]=$rate->fetch(PDO::FETCH_NUM);$rate->closeCursor();
    if($mine>=12||$all>=240||$db->query('SELECT count(*) FROM reviews')->fetchColumn()>=20000){
     $db->exec('ROLLBACK');travel_receipt(429,['error'=>'Submission limit reached. Try later.']);
    }
    $db->prepare('INSERT INTO limits VALUES (?,?)')->execute([$key,$time]);
    $id='TR-'.strtoupper(bin2hex(random_bytes(8)));
    $hash=hash('sha256',json_encode([$c,$p,$a,$fid,$note,$url,$loc,$day]));
    $insert=$db->prepare('INSERT OR IGNORE INTO reviews(id,created,country,product,action,finding,suggestion,url,locator,effective,snapshot,fingerprint) VALUES(?,?,?,?,?,?,?,?,?,?,?,?)');
    $insert->execute([$id,$time,$c,$p,$a,$fid,$note,$url,$loc,$day,$cat['snapshot'],$hash]);
    $new=$insert->rowCount()===1;
    $db->exec('COMMIT');
    if(!$new)travel_receipt(409,['error'=>'This exact suggestion has already been received.']);
    travel_receipt(202,['receipt'=>$id,'status'=>'pending','published'=>false]);
}
