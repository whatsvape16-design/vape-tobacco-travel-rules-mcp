import {Client} from '@modelcontextprotocol/sdk/client/index.js'
import {StreamableHTTPClientTransport} from '@modelcontextprotocol/sdk/client/streamableHttp.js'
import assert from 'node:assert/strict'
const url=new URL('https://2mlvape.com/travel-api/mcp/')
const client=new Client({name:'travel-rules-integration',version:'1.0.0'})
const transport=new StreamableHTTPClientTransport(url)
await client.connect(transport)
try{
 const names=(await client.listTools()).tools.map(x=>x.name);console.log(client.getServerVersion(),names);assert.equal(names.length,5)
 const single={country:'XKX',product:'nrt',action:'personal_import'}
 const cases=[
 ['get_travel_rules',single,d=>d.status==='conditional'&&d.findings[0].sources[0].locator.includes('17')],
 ['compare_countries',{countries:['FRA','BGR'],product:'pouches',action:'personal_import'},d=>d.summary.FRA==='prohibited'&&d.items.length===2],
 ['check_travel_route',{origin:'CHN',transit:[{country:'IRL',mode:'airside'},{country:'FRA',mode:'enter_country'}],destination:'BGR',product:'pouches',transport:'air'},d=>d.stages[1].checks.length===1&&d.prohibition_alerts.length>=1&&d.clearance==='unconfirmed'],
 ['get_official_sources',single,d=>d.sources.some(x=>x.host==='gzk.rks-gov.net'&&x.url.startsWith('https://'))],
 ['suggest_correction',{...single,finding_id:'XKX.nrt.2',suggestion:'Check Article 12(9) and the applicable documents.',source_url:'https://gzk.rks-gov.net/ActDetail.aspx?ActID=106036'},d=>d.status==='preview'&&d.submitted===false],
 ['get_travel_rules',{country:'BGR',product:'pouches',action:'personal_import'},d=>d.status==='unknown'&&d.findings.length===0],
 ['get_travel_rules',{country:'BGR',product:'pouches',action:'sale'},d=>d.findings[0].sale_prohibited_above_mg_per_unit===20],
 ['get_official_sources',{country:'IRL',product:'htp',action:'personal_import'},d=>d.count===0]
 ]
 for(const [name,args,check] of cases){
  const x=await client.callTool({name,arguments:args})
  assert(!x.isError,JSON.stringify(x.structuredContent));assert(check(x.structuredContent),name)
  assert.deepEqual(JSON.parse(x.content[0].text),x.structuredContent);console.log('PASS',name,args.action||'route')
 }
}finally{await client.close()}
