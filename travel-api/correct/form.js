'use strict';
const $=id=>document.getElementById(id), params=new URLSearchParams(location.search);
let zh=params.get('lang')==='zh'||(!params.has('lang')&&navigator.language.startsWith('zh')),cat,seq=0,rows=[],busy=false;
const labels={title:['Suggest a correction','提交法规纠错'],intro:['Report a change or fill a gap. Include an official law or customs page so an editor can verify it.','发现法规更新或缺漏？请附政府法规或海关网页，供编辑核实。'],lcountry:['Destination','目的地'],lproduct:['Product','产品类别'],laction:['Action','适用行为'],lid:['Finding ID','规则编号'],lnote:['Proposed correction · 10–1800 characters','具体修改建议 · 10–1800 字符'],lurl:['Official source URL · HTTPS','官方原文链接 · HTTPS'],lloc:['Article or page (optional)','条款或页码（选填）'],ldate:['Effective date (optional)','生效日期（选填）'],privacy:['Use the source field for a public government link. No ads or embedded URLs. Do not include names, travel plans, medical details or private URLs. Editors review submissions privately. A temporary network identifier limits spam. No rule changes automatically.','请将政府公开链接填在来源栏，勿在正文插入链接或推广信息。请勿填写姓名、个人行程、病历或私密链接。内容仅供编辑审核，系统使用临时网络标识限制垃圾提交，不会自动更改规则。'],send:['Submit for review','提交审核'],record:['View current rule and sources ↗','查看现有记录及引用 ↗'],thanks:['Suggestion received','已收到建议'],pending:['Keep your receipt. This submission is pending review and has not changed the public rules.','请保存回执号。建议正在等待审核，公开规则尚未变更。'],another:['Suggest another correction','继续提交其他建议']};
const products=['E-cigarettes and liquid','Cigarettes','Chewing and nasal tobacco','Heated tobacco','Snus','Tobacco-free nicotine pouches','Nicotine replacement medicines'];
const actions={sale:'销售',personal_import:'旅客携入',possession:'持有',personal_use:'个人使用',public_use:'公共使用',carry_on:'手提行李',checked_baggage:'托运行李',in_flight_use:'机上使用',in_flight_charge:'机上充电',penalty:'处罚',distance_sale:'远程交易',advertising:'广告',review:'待核资料',classification:'分类'};
function options(id,list,v){const el=$(id);el.replaceChildren(...list.map(([key,t])=>new Option(t,key)));if(list.some(([k])=>k===v))el.value=v;}
function lang(){
 document.documentElement.lang=zh?'zh-CN':'en';$('lang').textContent=zh?'English':'中文';
 for(const [id,t] of Object.entries(labels))$(id).textContent=t[+zh];
 $('note').placeholder=zh?'说明当前内容、建议修正及适用条件。':'Describe the current claim, change and applicable conditions.';
 if(!cat)return;
 const v=k=>$(k).value||params.get(k),selected=$('finding').value||params.get('finding_id');
 options('country',[['',zh?'选择目的地':'Select destination'],...Object.entries(cat.countries).map(([k,c])=>[k,(zh?c.zh:c.name)+' · '+k])],v('country'));
 options('product',[['',zh?'选择产品':'Select product'],...Object.entries(cat.products).map(([k,t],i)=>[k,zh?t:products[i]])],v('product'));
 options('action',Object.entries(actions).map(([k,t])=>[k,zh?t:k.replaceAll('_',' ')]),v('action')||'personal_import');
 update(selected);
}
function preview(){
 const f=rows.find(f=>f.id===$('finding').value);
 $('current').textContent=f?f.statement_zh:(zh?'补充未覆盖的规则。请写明适用范围。':'Add a missing rule. Specify the conditions and route.');
}
async function update(selected){
 const id=++seq;
 $('send').disabled=true;$('error').textContent='';$('record').hidden=true;$('current').textContent='';rows=[];options('finding',[],null);
 if(!$('country').value||!$('product').value)return;
 const q=new URLSearchParams({country:$('country').value,product:$('product').value,action:$('action').value});
 const url='../v1/rules/?'+q;
 try{
  let res=await fetch(url),j=await res.json();if(id!==seq)return;
  rows=j.items[0].findings;
  options('finding',[...rows.map(f=>[f.id,f.id]),['',zh?'补充新规则':'New finding']],selected);
  $('record').href=url;$('record').hidden=false;preview();$('send').disabled=busy;
 }catch{if(id===seq)$('error').textContent=zh?'无法载入规则，请重试。':'Unable to load rule. Please retry.'}
}
$('lang').onclick=()=>{zh=!zh;lang()};
for(const k of ['country','product','action'])$(k).onchange=()=>update(null);
$('finding').onchange=preview;
$('form').onsubmit=async ev=>{
 ev.preventDefault();if(busy||$('send').disabled)return;busy=true;$('send').disabled=true;$('error').textContent='';
 try{
 const res=await fetch('../v1/corrections/',{method:'POST',body:new URLSearchParams(new FormData($('form')))}),j=await res.json();
 if(res.status!==202||!j.receipt)throw Error(j.error||'Submission failed');
 $('receipt').textContent=j.receipt;$('form').hidden=true;$('done').hidden=false;$('done').focus();
 }catch(e){$('error').textContent=e.message;busy=false;$('send').disabled=false;}
};
lang();fetch('../v1/catalog/').then(r=>r.json()).then(c=>{cat=c;lang()}).catch(()=>{$('error').textContent='Failed to load catalog. 请刷新页面重试。'});
