# 2MLVAPE Travel Rules MCP

The public URL is https://2mlvape.com/travel-api/mcp/ . Use Streamable HTTP with the trailing slash and no sign-in. Set up one option per client. The online guide is https://2mlvape.com/travel-api/connect/ .

## Codex and Claude Code

With the corresponding CLI installed, double-click Install-Codex.command or Install-Claude-Code.command on macOS, or run the matching .cmd on Windows. The installers register a user-level server with the official CLI. They skip an existing registration named travel-rules. If your device blocks downloaded launchers, review the files and use the corresponding command in a terminal.

```sh
codex mcp add travel-rules --url https://2mlvape.com/travel-api/mcp/
claude mcp add --transport http --scope user travel-rules https://2mlvape.com/travel-api/mcp/
```

Start a new session and check the tool list. Use codex mcp list or claude mcp list to inspect registration. To remove the registration created by the installer use codex mcp remove travel-rules or claude mcp remove --scope user travel-rules.

For project configuration, merge the matching file into .codex/config.toml, .mcp.json (Claude Code), .cursor/mcp.json or .vscode/mcp.json. Preserve other settings. Avoid duplicate registrations. Review client trust prompts.

## Claude web / Desktop

Open Connectors, Add custom connector, paste the URL above and select No sign-in. Workspace policies may require an administrator. Do not put HTTP settings into the legacy desktop stdio config.

## Use and privacy

Non-commercial research only. No procurement or evasion. [Terms](https://2mlvape.com/travel-api/terms/) · [Privacy](https://2mlvape.com/travel-api/privacy/)

Try asking for evidence on Kosovo medicinal nicotine at entry or compare possession restrictions in France and Bulgaria. Verify official URLs and specific exceptions. No travel clearance is issued. The service receives tool arguments. Send only country and product codes and public facts, no personal data. The correction tool returns a preview unless confirm_submit is true. Send only after the user approves the exact correction. Suggestions go to a private editorial queue. Do not retry an ambiguous submission.
