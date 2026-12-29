"""Non-writing tests against the live MCP endpoint. Uses only Python and curl."""
import json,subprocess,concurrent.futures
url='https://2mlvape.com/travel-api/'
v='2026-07-28'
def post(body,headers=(),path='mcp/'):
 cmd=['curl','-sS','--max-time','28','-w','\n%{http_code}','-H','Accept: application/json, text/event-stream','-H','Content-Type: application/json']
 for h in headers:cmd+=['-H',h]
 r=subprocess.check_output(cmd+['--data-binary','@-',url+path],input=json.dumps(body).encode()).decode()
 text,code=r.rsplit('\n',1)
 return int(code),json.loads(text) if text else None
def rpc(m,params=None):
 return dict(jsonrpc='2.0',id=7,method=m,params=params or {})
def modern(m,p=None):
 a=rpc(m,p);a['params']['_meta']={'io.modelcontextprotocol/protocolVersion':v,'io.modelcontextprotocol/clientCapabilities':{}}
 return a,['MCP-Protocol-Version: '+v,'Mcp-Method: '+m]+(['Mcp-Name: '+p['name']] if m=='tools/call' else [])
def run(i):
 method='tools/call';args=dict(name='get_travel_rules',arguments=dict(country='IRL',product='htp',action='sale'))
 tests=[(*modern('server/discover'),200,lambda r:v in r['result']['supportedVersions']),
 (*modern('tools/list'),200,lambda r:len(r['result']['tools'])==5),
 (*modern(method,args),200,lambda r:r['result']['structuredContent']['status']=='prohibited'),
 (modern(method,args)[0],['MCP-Protocol-Version: '+v,'Mcp-Method: tools/call','Mcp-Name: invalid'],400,lambda r:r['error']['code']==-32020),
 (rpc('tools/list'),['Origin: https://untrusted.invalid'],403,lambda r:True),
 (rpc(method,dict(name='get_travel_rules',arguments=dict(country='ZZZ',product='htp'))),[],200,lambda r:r['result']['isError']),
 (dict(jsonrpc='2.0',method='notifications/initialized'),[],202,lambda r:r is None),
 (rpc('ping'),[],200,lambda r:r['result']=={}),
 (rpc(method,dict(name='suggest_correction',arguments=dict(country='IRL',product='htp',action='sale',suggestion='invalid test case',source_url='invalid',confirm_submit=True))),[],200,lambda r:r['result']['isError'])]
 body,headers,status,ok=tests[i]
 c,r=post(body,headers)
 assert c==status and ok(r),(i,c,str(r)[:120])
 print('PASS',i,body['method'],c)
if __name__=='__main__':
 with concurrent.futures.ThreadPoolExecutor(4) as pool:list(pool.map(run,range(9)))
