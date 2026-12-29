const el=id=>document.getElementById(id);
let zh=(new URLSearchParams(location.search).get('lang')||navigator.language).startsWith('zh');
function render(){
  document.documentElement.lang=zh?'zh-CN':'en';
  el('language').textContent=zh?'English':'中文';
  for(const e of document.querySelectorAll('[data-zh]')){
    e.dataset.en??=e.textContent;
    e.textContent=zh?e.dataset.zh:e.dataset.en;
  }
}
render();
el('language').onclick=()=>{zh=!zh;render()};
for(const b of document.querySelectorAll('[data-copy]'))b.onclick=async()=>{
 const src=el(b.dataset.copy);
 try{await navigator.clipboard.writeText(src.textContent);b.textContent=zh?'已复制':'Copied';setTimeout(render,1600)}
 catch{const r=document.createRange();r.selectNodeContents(src);const s=window.getSelection();s.removeAllRanges();s.addRange(r);b.textContent=zh?'请手动复制':'Copy selected text'}
};
el('test').onclick=async()=>{
 const out=el('result');el('test').disabled=true;out.textContent=zh?'正在查询…':'Checking…';
 try{
 const res=await fetch('../mcp/',{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json, text/event-stream','MCP-Protocol-Version':'2026-07-28','Mcp-Method':'tools/call','Mcp-Name':'get_travel_rules'},
 body:JSON.stringify({jsonrpc:'2.0',id:1,method:'tools/call',params:{name:'get_travel_rules',arguments:{country:'XKX',product:'nrt',action:'personal_import'},_meta:{'io.modelcontextprotocol/protocolVersion':'2026-07-28','io.modelcontextprotocol/clientCapabilities':{}}}})});
 const data=(await res.json()).result.structuredContent;
 const fact=data.findings[0];
 out.textContent=(zh?'已连接 · 科索沃戒烟药品随行 · ':'Connected · Kosovo medicinal nicotine · ')+data.status+' · '+data.snapshot+' ';
 if(zh)out.append(fact.statement_zh+' ');
 for(const s of fact.sources){if(!s.url.startsWith('https://'))continue;const a=document.createElement('a');a.textContent=s.host;a.href=s.url;a.target='_blank';a.rel='noopener noreferrer';out.append(a)}
 }catch{out.textContent=zh?'查询失败，请稍后重试。':'Lookup unavailable. Try again later.'}
 finally{el('test').disabled=false}
};
