# Travel Rules MCP · Privacy notice / 隐私说明

2MLVAPE · 2026-12-29 · Service version 1.1.0

## Queries / 查询

The 2MLVAPE server receives your tool arguments, protocol metadata and connection information such as IP address. Send only destination codes, product categories, actions and any relevant transit modes. The four research tools read a snapshot without creating inbox records or keeping a personal query history in the application. The research log in the public API documents editorial source research. This service requires no account and the standalone pages include no advertising pixels or analytics scripts.

2MLVAPE 服务器会接收工具参数、协议元数据及 IP 地址等连接信息。仅需提供目的地代码、产品类型、行为及必要的中转方式。四个查询工具读取快照，不写入纠错队列，应用不建立个人查询历史。公开 API 的研究日志记录编辑查证来源的过程。独立页面无需登录，不嵌入广告像素或分析脚本。

## Editorial review / 人工审核

An MCP preview sends your proposal to the server for validation and returns it without creating a review entry. Confirmed MCP submissions, submitted web forms and valid REST submissions store the proposal, public URL, country, product, action, optional locator, effective date and finding reference, snapshot, timestamps, receipt, duplicate fingerprint and review status in a private queue. Editors use these records to verify sources. Verified public facts may later appear in the dataset. Review entries have no automatic expiry.

MCP 预览会把建议发送给服务器校验并返回，不创建审核记录。经确认的 MCP 投稿、已提交的表单及有效 REST 投稿会在私有队列保存建议、公开网址、国家、产品、行为、可选条文位置、生效日期及编号、快照、时间、回执、去重指纹与审核状态。编辑据此核查，已确认的公开事实可能纳入数据集。审核记录目前不会自动到期。

## Protection and limits / 保护与限制

The inbox uses a keyed IP-derived identifier for rate limiting. Entries older than one hour are cleared on a subsequent committed submission. The inbox does not store a raw IP in review records. Hosting providers, AI clients and linked sites may handle logs independently. We do not sell plugin data, share it for advertising or use plugin data or user content to train AI models. Never send names, identification, booking numbers, medical details, credentials or private links. Automated filters cannot detect every sensitive value.

系统使用基于 IP 和密钥生成的标识限流，超过一小时的标识会在后续提交事务成功写入时清理。审核记录不保存原始 IP。主机服务、AI 客户端和外部网站可能独立处理日志。我们不出售插件数据，不将其分享用于广告，也不使用插件数据或用户内容训练 AI 模型。请勿发送姓名、证件、订单、病历、凭据或私密链接。自动过滤无法识别所有敏感信息。

## Requests / 联系方式

For access, correction or deletion requests use the private form on the 2MLVAPE contact page at 2mlvape.com/our-contacts/ and mention Travel Rules MCP. Supply only the minimum details needed to locate a submission, such as its receipt. Never publish a receipt or personal details in a GitHub issue.

如需查询、更正或请求删除投稿，请使用 2mlvape.com/our-contacts/ 的私下联系表单并注明 Travel Rules MCP。仅提供回执等定位投稿所需的最少资料。请勿在 GitHub 公开问题中发布回执或个人信息。
