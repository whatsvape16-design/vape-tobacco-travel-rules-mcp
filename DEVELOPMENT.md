# Developer guide

For hosted access follow [INSTALL.md](INSTALL.md). This repository contains the MCP integration and submission handlers. The full REST service, data pipeline and WordPress review UI run separately.

## Local read-only sandbox

Use PHP 8.1+ with mbstring, curl and a POSIX shell. Run from the repository root. The following commands download public JSON snapshots into ignored paths. Use a clean checkout to avoid replacing local edits.

```sh
set -eu
for name in catalog rules openapi; do
  curl -fsS "https://2mlvape.com/travel-api/$name.json" -o "travel-api/$name.json"
  php -r 'json_decode(file_get_contents($argv[1]),true,128,JSON_THROW_ON_ERROR);' "travel-api/$name.json"
done
php -S 127.0.0.1:8080 -t travel-api
```

In a second terminal run the following read-only smoke test. Expect a JSON-RPC result with five tools.

```sh
curl -fsS http://127.0.0.1:8080/mcp/ \
  -H 'Content-Type: application/json' \
  -H 'Accept: application/json, text/event-stream' \
  --data '{"jsonrpc":"2.0","id":1,"method":"tools/list","params":{}}'
```

The local server binds to loopback. Stop it with Ctrl+C. Leave the queue unconfigured for read-only work. Result URLs and the connection page still point to hosted services. Do not use a live correction form for testing.

## Layout and deployment

- `travel-api/mcp/index.php` handles JSON-RPC and the origin allowlist. `tools.php` defines input schemas and dispatch. `hosts.php` filters candidate primary sources. Review host additions by jurisdiction and issuing authority.
- `travel-api/v1/corrections/` shares validation, duplicate detection and SQLite storage across REST and MCP. Only MCP has the preview flag. A valid REST POST writes immediately.
- The optional queue requires PDO SQLite, a private writable directory named `travel-reviews-private` two levels above the absolute travel-api directory and a file named `salt` containing a unique random secret. For `/srv/example/public/travel-api` the private directory is `/srv/example/travel-reviews-private`. Keep it outside every web root, accessible only to the service account. For a fresh isolated deployment create the directory with mode 0700 and a 32-byte random salt with mode 0600. Never overwrite an existing salt. The handler initializes tables on first write. Arrange private review access separately.
- `travel-api/connect/` contains the hosted setup page. To rebuild the download, run `zip -X travel-api/connect/travel-rules-clients-v1.1.0.zip clients/*` from a clean checkout. The page also references the external REST catalog, correction form and discovery documents. `discovery.txt` is a snippet for llms.txt.
- For an independent host, review hardcoded origins, API URLs, installer URLs, encoded editor links, tests and discovery text. Serve PHP over HTTPS with directory indexes enabled for index.php and listing disabled. Deny access to private files and disable response caching for MCP requests. Use a supported patched PHP release. The built-in development server is for local use only.

## Integration tests

These tests contact **production**. They check snapshot-specific results and can fail after legitimate data updates. Check the current evidence before changing expected values. The protocol suite includes an intentionally malformed correction request. The SDK uses preview only. Never send valid test submissions to production.

```sh
python3 tests/protocol.py
npm install --no-save --package-lock=false --ignore-scripts @modelcontextprotocol/sdk@1.32.3 zod
node tests/sdk.mjs
```

Use Python 3 with curl and Node.js 22+ with npm. The protocol suite covers discovery, tool listing, calls, header validation, origin rejection, notifications, invalid arguments and ping. The SDK checks tool responses and agreement between text JSON and structured results. A PHP syntax check is available with `find travel-api -name '*.php' -exec php -l {} \;`.

## Release checks

Run both suites, inspect staged paths and exclude data, secrets and runtime files. Compare the published archive against the client files and publish its SHA-256. For v1.0.0, Codex was tested with tool discovery and a live call, Claude Code with a connection check, and macOS launchers with isolated registration. Windows, Claude web/Desktop and editor installations were not tested end to end.

## Compliance checks in 1.1.0

Run `python3 scripts/render_notices.py` after editing TERMS.md or PRIVACY.md. Publish the two generated directories alongside connect/ and correct/. Keep v1/corrections/safety.php with the inbox. It is required for both previews and submissions. Run `python3 tests/compliance.py` against production or set MCP_TEST_URL to a local endpoint. The test never confirms a proposal. The source list filters links, not legal validity. Review every new domain and proposal manually. Pattern checks reduce accidental exposure but cannot identify all personal information or determine user intent.
