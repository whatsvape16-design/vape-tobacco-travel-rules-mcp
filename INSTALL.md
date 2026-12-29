# Install Travel Rules MCP · 安装指南

[English overview](README.md) · [中文说明](README.zh-CN.md) · [Online setup / 在线接入](https://2mlvape.com/travel-api/connect/?lang=zh) · [Releases / 版本下载](https://github.com/whatsvape16-design/vape-tobacco-travel-rules-mcp/releases)

<a id="marketplace"></a>
## GitHub plugin marketplace · GitHub 插件市场

Choose the plugin **or** direct MCP registration below. After adding the GitHub source, search for `vape-travel-rules` in the `2mlvape` marketplace. These commands require Git and a CLI with plugin support. They do not require inclusion in the vendors' default directories.

插件与下方直接注册 MCP 二选一。安装 Git 和支持插件的 CLI 后，按客户端执行对应命令。第一步添加独立市场，第二步安装插件。也可以在添加市场后搜索插件名，确认来源为 2mlvape。重新开启会话后按第 2 节验证。

**Codex**

```sh
codex plugin marketplace add https://github.com/whatsvape16-design/vape-tobacco-travel-rules-mcp.git && codex plugin add vape-travel-rules@2mlvape
```

**Claude Code**

```sh
claude plugin marketplace add https://github.com/whatsvape16-design/vape-tobacco-travel-rules-mcp.git && claude plugin install vape-travel-rules@2mlvape
```

If already registered, skip the first command. To uninstall the plugin use `codex plugin remove vape-travel-rules@2mlvape` or `claude plugin uninstall vape-travel-rules@2mlvape`. 已添加市场时只执行安装命令。插件卸载使用本段命令，后文的 MCP 移除命令仅适用于直接注册。

## 1. Choose a client · 选择客户端

Use an MCP client with remote Streamable HTTP support and HTTPS access. No API key, Git clone, PHP or local server is required. Choose one registration method per client. Review trust prompts and keep confirmation enabled for corrections.

请先安装对应客户端。每个客户端只选一种配置方式。保留末尾斜杠，选择无需登录，纠错工具保留人工确认。已有同名配置时先核对地址，并备份配置文件。

| Setting / 设置 | Value / 值 |
|---|---|
| Name / 名称 | `travel-rules` |
| URL / 地址 | `https://2mlvape.com/travel-api/mcp/` |
| Transport / 传输 | Streamable HTTP |
| Authentication / 验证 | None / 无需登录 |

### macOS and Windows · 安装包

Download [travel-rules-clients.zip](https://github.com/whatsvape16-design/vape-tobacco-travel-rules-mcp/releases/latest/download/travel-rules-clients.zip) and [SHA256SUMS](https://github.com/whatsvape16-design/vape-tobacco-travel-rules-mcp/releases/latest/download/SHA256SUMS) into the same folder. Compare hashes before extracting. Inspect the launcher and run only the file matching your installed CLI. If blocked by your OS, use the commands below.

先下载压缩包和校验文件，在下载目录核对 SHA-256，再解压。进入 clients 文件夹，检查脚本后双击对应文件。脚本调用已有 CLI 添加用户级服务，检测到同名配置会跳过。脚本未签名，系统拦截时请使用下方终端命令。

| Client | macOS | Windows |
|---|---|---|
| Codex | `Install-Codex.command` | `Install-Codex.cmd` |
| Claude Code | `Install-Claude-Code.command` | `Install-Claude-Code.cmd` |

macOS / Linux

```sh
shasum -a 256 -c SHA256SUMS
```

Windows PowerShell

```powershell
Get-FileHash .\travel-rules-clients.zip -Algorithm SHA256
Get-Content .\SHA256SUMS
```

### Codex

Run in a terminal with the [Codex CLI](https://developers.openai.com/codex/mcp/) installed. 在终端注册并查看配置。

```sh
codex mcp add travel-rules --url https://2mlvape.com/travel-api/mcp/
codex mcp get travel-rules
```

Manual alternative / 手动配置可将 [TOML](clients/codex-config.toml) 合并至 `~/.codex/config.toml` 或受信项目的 `.codex/config.toml`。Merge the template into the user or trusted project file, preserving existing sections.

### Claude Code

Use the [Claude Code CLI](https://code.claude.com/docs/en/mcp). 以下命令对当前用户的项目生效。

```sh
claude mcp add --transport http --scope user travel-rules https://2mlvape.com/travel-api/mcp/
claude mcp list
```

Project alternative / 项目级配置可将 [JSON](clients/claude-code.mcp.json) 的 `mcpServers.travel-rules` 项合并至项目根目录 `.mcp.json`。Approve the project server when prompted. Use `/mcp` in Claude Code to inspect the connection.

### Claude web / Desktop · 网页和桌面版

Open [Settings → Connectors](https://claude.ai/settings/connectors), add a custom connector, enter the name and URL above, choose no sign-in if prompted and enable it for the conversation. Availability depends on account and workspace permissions. [Official guide](https://support.claude.com/en/articles/11175166-getting-started-with-custom-connectors-using-remote-mcp)

在设置的连接器中添加自定义连接器，填写上表名称和地址，按提示启用。工作区可能需要管理员开启。请勿把远程 HTTP 配置填进旧版本地 stdio 配置文件。

### Cursor / VS Code

Use the matching button on the [connection page](https://2mlvape.com/travel-api/connect/) and review the URL before confirming. For manual setup merge only the indicated entry into the project file. Keep other servers intact.

点击接入页对应安装按钮，确认域名后允许客户端打开。手动安装时将对应条目合并到项目文件，保留其他服务。

| Client | Project file / 项目文件 | Template / 模板 | Reference |
|---|---|---|---|
| Cursor | `.cursor/mcp.json` | [mcpServers](clients/cursor.mcp.json) | [Cursor docs](https://cursor.com/docs/context/mcp) |
| VS Code | `.vscode/mcp.json` | [servers](clients/vscode.mcp.json) | [VS Code docs](https://code.visualstudio.com/docs/copilot/customization/mcp-servers) |

## 2. Verify · 验证

Start a new session, check for the [five tools](README.md#tool-reference) and try this read-only request. Registration alone does not test a tool call.

新建会话，查看五个工具并进行一次只读调用。以下请求应返回来源列表或明确说明缺少证据。在线自测只能检查服务端，客户端需单独验证。

> Call get_official_sources with country XKX, product nrt and action personal_import. Show the public URLs and locators. Do not submit a correction.

> 请调用 get_official_sources，查询 XKX 的 nrt 个人入境规定，返回原文链接和定位信息，不要提交纠错。

## 3. Troubleshooting · 排错

| Symptom | Action / 处理方法 |
|---|---|
| Command not found | Install the matching CLI and reopen the terminal. 安装对应 CLI 并重新打开终端。 |
| GET 405 | Expected in a browser. Use the [online test](https://2mlvape.com/travel-api/connect/) or MCP POST. 浏览器直接打开地址会收到 405。 |
| 403 / connection failure | Check client origin policy, proxy and HTTPS reachability. 核对来源限制、代理及网络，勿关闭 TLS 验证。 |
| No tools | Check URL, trailing slash, duplicate entries, permissions and session restart. 核对地址、末尾斜杠、同名配置和权限后重启会话。 |
| Unknown / empty sources | Check the [catalog](https://2mlvape.com/travel-api/catalog.json) and action. 缺少证据不能推断允许。 |
| Correction 409 / 422 / 429 | Duplicate / invalid input / rate limit. 已收件请勿重投，检查字段或稍后再试。 |

## 4. Update or remove · 更新或卸载

Hosted changes require no local server update. To change an existing endpoint, remove the registration you created and register again. For manual setup remove only the travel-rules entry. In Claude web or Desktop disconnect it in Connectors.

托管服务更新无需重装。以下命令只适用于上面对应的 CLI 安装，按需选择一条。手动配置只删除对应条目，网页和桌面连接器在设置中断开。完成后重新开启会话。

```sh
codex mcp remove travel-rules
claude mcp remove --scope user travel-rules
```
