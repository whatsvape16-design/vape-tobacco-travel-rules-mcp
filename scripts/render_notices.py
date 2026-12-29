"""Generate standalone bilingual pages from the two plain-text Markdown notices."""
from html import escape
from pathlib import Path

root = Path(__file__).resolve().parents[1]
for slug in ('privacy', 'terms'):
    blocks = (root / (slug.upper() + '.md')).read_text().strip().split('\n\n')
    title = escape(blocks.pop(0).removeprefix('# '))
    out = [f'''<!doctype html><html lang="en"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="referrer" content="no-referrer"><title>{title}</title>
<style>
body{{margin:0;background:#f4f7f5;color:#152f2e;font:17px/1.65 system-ui,sans-serif}}
main{{max-width:760px;margin:auto;padding:36px 22px}}nav{{display:flex;gap:16px;flex-wrap:wrap}}
a{{color:#075e50}}h1,h2{{line-height:1.25}}h1{{font-size:clamp(28px,5vw,42px);margin-top:48px}}
h2{{margin-top:36px;border-top:1px solid #c9dbd5;padding-top:24px;font-size:22px}}
p[lang]{{color:#385a54}}footer{{margin:40px 0}}
</style></head><body><main>
<nav><a href="../connect/">2MLVAPE MCP</a><a href="../terms/">Terms · 条款</a>
<a href="../privacy/">Privacy · 隐私</a><a href="../correct/">Corrections · 纠错</a></nav>
<h1>{title}</h1>''']
    for block in blocks:
        tag = 'h2' if block.startswith('## ') else 'p'
        lang = ' lang="zh-CN"' if ord(block[0]) > 127 else ''
        out.append(f'<{tag}{lang}>{escape(block.removeprefix("## "))}</{tag}>')
    out.append('<footer><a href="https://github.com/whatsvape16-design/vape-tobacco-travel-rules-mcp/issues" rel="noreferrer">Technical support · 技术支持</a></footer></main></body></html>')
    folder = root / 'travel-api' / slug
    folder.mkdir(exist_ok=True)
    (folder / 'index.html').write_text('\n'.join(out)+'\n')
