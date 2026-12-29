# 电子烟与烟草旅行法规 MCP · 2MLVAPE

[MCP Registry](https://registry.modelcontextprotocol.io/v0.1/servers/com.2mlvape%2Ftravel-rules/versions/latest) · [Plugin installation / 插件安装](INSTALL.md#marketplace) · [服务条款](TERMS.md) · [隐私说明](PRIVACY.md) · [MIT](LICENSE)

[English](README.md) · [安装、验证与卸载](INSTALL.md) · [在线自测](https://2mlvape.com/travel-api/connect/?lang=zh) · [客户端安装包](https://github.com/whatsvape16-design/vape-tobacco-travel-rules-mcp/releases/latest/download/travel-rules-clients.zip)

通过 Codex、Claude 等 AI 工具查询烟草及尼古丁产品旅行规定，比较多个目的地，核对法规原文，并向编辑提交纠错建议。托管服务使用 Streamable HTTP，无需 API Key，也无需在本机部署服务器。

## 快速开始

在支持远程 MCP 的客户端中添加 `https://2mlvape.com/travel-api/mcp/`，保留末尾斜杠，选择无需登录。命令行用户选择对应客户端执行一条命令。

**Codex**

```sh
codex mcp add travel-rules --url https://2mlvape.com/travel-api/mcp/
```

**Claude Code**

```sh
claude mcp add --transport http --scope user travel-rules https://2mlvape.com/travel-api/mcp/
```

新建会话后试着提问：

> 比较法国和保加利亚对个人携带无烟草尼古丁袋入境的限制。按国家、行为分列结果，保留例外、核查日期、官方原文链接和条款位置。没有直接证据时标注未知。

## 使用范围

[在线条款](https://2mlvape.com/travel-api/terms/)和[隐私说明](https://2mlvape.com/travel-api/privacy/)适用于托管服务。仅供非商业合规研究。不得推荐卖家、报价、购买渠道或逃避检查的路线，也不得拼接多次查询生成购买或通关排名。

从 1.1.0 起，跨国比较仅支持旅行限制，单国仍可查阅销售法规。路线仅返回风险、证据编号及来源，不再显示额度和条文正文。需另核对原文与例外。MCP 引用仅展示候选主管机关名单中的 HTTPS 链接，REST 保留完整研究记录。新增机关域名请使用网页纠错表单。

## 五个工具

| 工具 | 参数和用途 |
|---|---|
| `get_travel_rules` | 传入国家和产品。可用 action 限定行为，省略时查看整条产品记录。 |
| `compare_countries` | 同一产品和行为比较 2–6 个不同目的地，保留各地的证据及例外。 |
| `check_travel_route` | 指定出发地、目的地和产品，可按顺序添加最多 4 个中转地。区分空侧中转、入境中转和未知。 |
| `get_official_sources` | 返回候选官方原文及定位信息，可按行为或 finding_id 筛选。 |
| `suggest_correction` | 默认预览。用户批准具体内容及来源后才能提交人工审核。 |

[查看五个工具的 JSON 请求示例](README.md#tool-reference) · [REST 接口定义](https://2mlvape.com/travel-api/openapi.json) · [完整数据](https://2mlvape.com/travel-api/rules.json)

### 数据范围与引用

2026-12-29 研究快照收录 50 个目的地、7 类产品。使用[实时目录](https://2mlvape.com/travel-api/catalog.json)核对当前快照日期、三字母地区代码、产品和行为。各项证据完整度不同。

| 产品代码 | 类型 |
|---|---|
| `e_cigarettes` | 电子烟及烟液 |
| `cigarettes` | 卷烟 |
| `traditional_smokeless` | 嚼烟与鼻烟 |
| `htp` | 加热烟 |
| `snus` | 含烟草的口含烟 |
| `pouches` | 无烟草尼古丁袋 |
| `nrt` | 戒烟替代药物 |

查询时区分个人入境 `personal_import`、销售 `sale`、持有 `possession` 等行为。先检查 `isError`，再读取 `structuredContent` 中的结果。引用时保留 `statement_zh` 的适用条件、原文链接、条款和日期。未知、无来源或多条结论并存时逐条核查。销售规定、免税额度或年龄门槛都不能单独证明可入境。

路线结果仅供初筛。须另核对出境、转机提取行李、承运人及最新海关要求。官方域名本身无法证明条文仍有效。数据随网站维护独立更新，服务不提供法律意见或通关保证。

### 纠错与隐私

使用[纠错表单](https://2mlvape.com/travel-api/correct/)或调用 `suggest_correction`。提供国家、产品、行为、10–1800 字建议和公开 HTTPS 原文链接。可附条目编号、条文位置及生效日期。预览也会向服务端发送参数，请勿填写个人身份、行程单、病历或凭据。

请先向用户展示原文链接和完整建议，获得明确批准后再传 `confirm_submit=true`。待审回执不会修改已发布法规。提交超时后避免重复发送。系统使用基于 IP 生成的标识限流。技术问题可在 GitHub Issues 提交脱敏复现步骤。法规纠错请走私有审核渠道。

[开发、部署及测试说明](DEVELOPMENT.md)提供源码目录、运行依赖和非写入测试方法。仓库不含网站后台、私有审核数据、密钥或法规快照。

## 许可证

本仓库代码及文档按 [MIT](LICENSE) 授权。第三方法规、外部链接内容及站点单独提供的数据不在此授权范围内。
