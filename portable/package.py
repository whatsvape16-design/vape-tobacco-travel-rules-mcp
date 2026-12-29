"""Build the portable ZIP and a separate OpenAI upload with required auth metadata."""
import json
from pathlib import Path
from zipfile import ZipFile, ZIP_DEFLATED

base = Path(__file__).resolve().parent
mcp = json.loads((base / 'mcp.json').read_text())
for target in ('portable', 'openai'):
    if target == 'openai':
        mcp['mcpServers']['travel-rules']['extensions'] = {'com.openai': {'auth': {'type': 'none'}}}
    with ZipFile(f'vape-travel-rules-{target}.zip', 'w', ZIP_DEFLATED) as archive:
        archive.write(base / 'plugin.json', 'plugin.json')
        archive.writestr('mcp.json', json.dumps(mcp, indent=2) + '\n')
        archive.write(base.parent / 'LICENSE', 'LICENSE')
