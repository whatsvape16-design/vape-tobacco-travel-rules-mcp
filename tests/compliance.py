"""Read-only MCP policy regression tests. Never submit a correction."""
import os, json, subprocess
url = os.getenv('MCP_TEST_URL', 'https://2mlvape.com/travel-api/mcp/')


def request(method, params):
    payload = dict(jsonrpc='2.0', id=1, method=method, params=params)
    raw = subprocess.check_output(['curl','-fsS','--retry','2','--retry-all-errors','--max-time','18','-H',
        'Content-Type: application/json','-H','Accept: application/json, text/event-stream',
        '--data-binary','@-',url],input=json.dumps(payload).encode())
    return json.loads(raw)['result']


def call(name, args, rejected=False):
    assert 'confirm_submit' not in args
    result = request('tools/call',dict(name=name,arguments=args))
    obj = result['structuredContent']
    assert obj == json.loads(result['content'][0]['text'])
    assert result['isError'] == rejected, obj
    for page in ['terms','privacy']:
        assert obj[page+'_url'] == 'https://2mlvape.com/travel-api/'+page+'/'
    print('PASS', name, args.get('action','route'), 'blocked' if rejected else 'accepted')
    return obj


tools = {t['name']: t for t in request('tools/list',{})['tools']}
assert len(tools)==5
comparison = tools['compare_countries']['inputSchema']['properties']['action']['enum']
pair = dict(countries=['FRA','BGR'], product='pouches')
for act in ['sale','distance_sale','advertising']:
    assert act not in comparison
    call('compare_countries',dict(pair,action=act),True)
assert list(call('compare_countries',dict(pair,action='personal_import'))['summary'])==pair['countries']
route = dict(origin='CHN',transit=[dict(country='IRL',mode='airside')],destination='FRA',product='pouches')
for extra in [dict(optimize=True),dict(transport='land'),dict(transit=[dict(country='IRL', mode='airside',avoid=True)])]:
    call('check_travel_route',{**route,**extra},True)
screen = call('check_travel_route',route)
assert screen['clearance']=='unconfirmed' and screen['screening_only']
assert screen['prohibition_alerts'] and screen['stages'][0]['coverage']=='unsupported'
assert 'unresolved' in screen['stages'][1]
for stage in screen['stages']:
    for check in stage['checks']:
        assert check['status'] in ('prohibited','unknown','verify_conditions')
        for evidence in check['evidence']:
            assert set(evidence) <= {'id','urls','source_role','independent_sources_verified','jurisdiction'}
query = dict(country='XKX',product='nrt',action='personal_import')
call('get_travel_rules',dict(query,retailer='example'),True)
source = call('get_official_sources',query)['sources'][0]['url']
proposal = dict(query,source_url=source,suggestion='Review the public law and the stated exceptions.')
for extra in [dict(suggestion='Send me details at test@example.invalid'),dict(suggestion='Buy now for a discount'),dict(source_url=source+'&token=example'),dict(source_url='https://example.invalid/shop')]:
    response = call('suggest_correction',{**proposal,**extra},True)
    assert 'proposal' not in response
assert call('suggest_correction',proposal)['submitted'] is False
