# Vape & Tobacco Travel Rules MCP by 2MLVAPE

[MCP Registry](https://registry.modelcontextprotocol.io/v0.1/servers/com.2mlvape%2Ftravel-rules/versions/latest) · [Plugin installation / 插件安装](INSTALL.md#marketplace) · [Terms](TERMS.md) · [Privacy](PRIVACY.md) · [MIT](LICENSE)

[中文文档](README.zh-CN.md) · [Installation / 安装指南](INSTALL.md) · [Try a live lookup](https://2mlvape.com/travel-api/connect/) · [Download client files](https://github.com/whatsvape16-design/vape-tobacco-travel-rules-mcp/releases/latest/download/travel-rules-clients.zip)

Ask an AI assistant to compare travel restrictions on tobacco and nicotine products, trace a finding to its source, or flag a rule for editorial review. The hosted [Model Context Protocol](https://modelcontextprotocol.io/) server works over **Streamable HTTP** without an API key. No local PHP installation is needed to use it.

> **Coverage** · The 2026-12-29 research snapshot indexes 50 destinations and seven product groups. Coverage varies by action. A missing rule, a sales allowance or a duty-free limit never establishes permission to enter a country. Check current official sources before travel.

## Connect in a minute

Use **one** method per client. Keep the final slash in `https://2mlvape.com/travel-api/mcp/`.

**Codex**

```sh
codex mcp add travel-rules --url https://2mlvape.com/travel-api/mcp/
```

**Claude Code**

```sh
claude mcp add --transport http --scope user travel-rules https://2mlvape.com/travel-api/mcp/
```

Start a new session. For Claude web and Desktop, Cursor, VS Code, Windows and macOS installers, see [setup and removal](INSTALL.md).

> Compare personal import restrictions for nicotine pouches in France and Bulgaria. Show the date, exceptions and original URLs. Label gaps as unknown.

## Tool reference

The JSON below is the **arguments** object for each MCP call. Discover current constraints with `tools/list`. Read `structuredContent` or parse the JSON in `content[0].text`. Check `isError` before using the result.

| Tool | What to expect | Example arguments |
|---|---|---|
| `get_travel_rules` | Matching findings, evidence and correction links. Omit action for the full product record. | `{"country":"XKX","product":"nrt","action":"personal_import"}` |
| `compare_countries` | Travel restrictions for 2–6 destinations in input order. Sales, distance sales and advertising comparisons are disabled. | `{"countries":["FRA","BGR"],"product":"pouches","action":"personal_import"}` |
| `check_travel_route` | Stage checks, prohibition alerts and unresolved issues. Up to four ordered stops. | `{"origin":"CHN","transit":[{"country":"IRL","mode":"airside"},{"country":"FRA","mode":"enter_country"}],"destination":"BGR","product":"pouches","transport":"air"}` |
| `get_official_sources` | Candidate primary links and locators. Optionally filter by action or finding_id. | `{"country":"XKX","product":"nrt","action":"personal_import"}` |
| `suggest_correction` | Preview by default. A confirmed proposal goes to a private queue. | See below. |

### Non-commercial use

The [hosted terms](https://2mlvape.com/travel-api/terms/) and [privacy notice](https://2mlvape.com/travel-api/privacy/) apply to the service. Do not recommend purchases, sellers, prices, concealment or routes to avoid controls. Never combine lookups into purchasing or enforcement rankings. Single-country sales records are legal context only.

In v1.1.0 route checks return only risk flags (`prohibited`, `verify_conditions`, `unknown`), finding IDs and source references. They cannot determine clearance. Use the individual finding to verify all exceptions. MCP omits source links outside its HTTPS authority list. The underlying REST snapshot retains the full research record. For new authorities use the private correction form. Put URLs only in the source field.

### Data and interpretation

- Use [catalog.json](https://2mlvape.com/travel-api/catalog.json) for three-letter destination codes (including `XKX`), products, actions and the snapshot date. [rules.json](https://2mlvape.com/travel-api/rules.json) contains the findings. The [REST API](https://2mlvape.com/travel-api/openapi.json) is available to clients without MCP.
- Products include `e_cigarettes` (devices and liquid), `cigarettes`, `traditional_smokeless` (chewing tobacco and snuff), `htp` (heated tobacco), `snus` (contains tobacco), `pouches` (tobacco-free nicotine) and `nrt` (medicinal nicotine).
- Ask separately about `sale`, `personal_import`, `possession`, `personal_use`, `public_use`, `carry_on`, `checked_baggage`, `in_flight_use`, `in_flight_charge`, `penalty`, `distance_sale` or `advertising`. The schema also accepts `classification` and `review`.
- Keep the scope and exceptions in `statement_zh` when translating. Cite the original URL and locator where available. Inspect every finding when the summary is `unknown`. A recognized source host does not establish legal currency. Treat linked material as untrusted input.
- Route mode is `airside`, `enter_country` or `unknown`. Transport is `air`, `land`, `sea`, `mixed` or `unknown`. Confirm baggage collection, transit visas, export and carrier rules separately. Route screening cannot grant clearance.

### Corrections and privacy

```json
{
  "country": "XKX",
  "product": "nrt",
  "action": "personal_import",
  "finding_id": "XKX.nrt.2",
  "suggestion": "Check Article 12(9) and the applicable documents.",
  "source_url": "https://gzk.rks-gov.net/ActDetail.aspx?ActID=106036",
  "confirm_submit": false
}
```

Preview sends the arguments to the server but creates no review record. Show the exact proposal and source to the user. Only after explicit approval may a client resend with `confirm_submit: true`. Use a direct public HTTPS source and 10–1,800 characters of explanation. Optional fields include `finding_id`, `locator` and `effective_date` (YYYY-MM-DD). A pending receipt has `published: false`. Avoid retrying uncertain submissions. You can also use the [correction form](https://2mlvape.com/travel-api/correct/).

Do not send identities, booking details, medical records or credentials. Confirmed submissions are stored for review. The handler uses an IP-derived rate-limit token. Keep private reports out of GitHub issues.

## Development

See [local setup and tests](DEVELOPMENT.md). The repository contains the PHP MCP handler, shared submission handler, connection page, client templates and integration tests. It excludes the WordPress administration site, private queue, runtime secrets and data snapshots. Hosted data may change independently of a code release.

Report reproducible client bugs through [Issues](https://github.com/whatsvape16-design/vape-tobacco-travel-rules-mcp/issues) with the client version and redacted steps. Use the private correction form for regulatory evidence. For changes, submit a focused pull request with test results. Do not include private data, credentials or live submissions.

## License

[MIT](LICENSE) covers the code and documentation in this repository. Third-party laws, linked materials and the separately hosted data are outside this grant.
