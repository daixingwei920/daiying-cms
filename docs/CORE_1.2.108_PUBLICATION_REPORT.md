# Core 1.2.108 正式发布记录

2026-12-09（纽约时间）。GitHub Release 和官方 Stable 更新渠道已发布 v1.2.108，冻结提交 a785313cf25e1ee2a2a4362fa59d7949d9a501c5。本版修复 MariaDB 空库安装时的历史 SEO 索引，保留原迁移文件、URL 完整值与查询语义。

- PHP 8.3/8.5 完整支持矩阵 266 步通过。精确合并主线的预检、构建、官方服务器签名和 647 项签名一致性检查通过。
- 签名原生升级、回滚和重试分别通过 PHP 8.3 的 71 项与 PHP 8.5 的 71 项。签名升级 HTTP 各通过 32 / 32 项，签名空库 HTTP 安装各通过 9 / 9 项。
- 同一正式签名包实测 MariaDB 11.4.14 全新空库 57 项迁移完成，重跑新增 0 项。专项迁移检查 11 项通过。原库小说插件从 1.0.6 升级后，8 进程并发与重试只留下 1 条发布回执，游客回读与审定稿一致。
- 正式分发前在独立副本演练发布并核查一致性备份及既有数据保护。GitHub 七个构件公开下载后逐项校验。官方 Stable 更新包已用公开接口重新下载并独立验签。Core 最低可升级版本为 1.2.80，PHP 最低为 8.3。
- 未升级生产站。未新增虚拟机或独立发布小说插件。

完整安装包 SHA-256 为 066f12561aedc6642a73406c7e2601d5d68612c909c6b25cb8e0240613f15b42。升级包 SHA-256 为 f34cd1c0d6fbaa2c769aeba46a1fc740c1d04f254b93ce901760362158bbe0d0。

[GitHub 正式发布](https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.108) · [官方 Stable 渠道](https://updates.daiyingcms.com/api/v1/products/daiying.cms/latest?channel=stable&current_version=1.2.107&php_version=8.5.0)
