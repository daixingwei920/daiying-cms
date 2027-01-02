# Core 1.2.110 正式发布（2027-01-01 美东）
Core 正式签名、GitHub release 与官方 Stable 已核验。PR #129 合并 `6893be07b7f2e7bbb0f37880e1f7b7e66994ed17`，与完整门禁候选 `8b260e6db3c4cc6d3aaf7403b749d2aced35181f` 文件树完全一致。完整隔离矩阵270/270、6,188项显式检查；独立正式清洁合并主线 preflight/build；正式签名及648项签名一致性；PHP8.3/8.5 原生签名升级、失败回退/重试各71项；HTTP更新各32项，HTTP首装各9项。公开GitHub七文件下载逐个SHA通过，官方Stable匿名下载、现有公开信任公钥、最低支持源1.2.80、上一源1.2.109、当前无更新均核验。
官方分发备份与正常隔离演练通过。第一份快照后 review_submissions 由其他工作发生变化，原发布尝试尚未启动，未写入，重新取得当前一致的备份后仅执行一次正常目录发布，保留全部原记录、产品、授权、审核及资源。未改变任何站点配置或升级生产站。小说插件1.0.16仍需自己的正式签名及原生验收后，方与 Core 1.2.110 配套升级小说站；旧 Core 插件兼容模式不是本次内存永久修复；本地峰值8 MiB非生产测量。
- GitHub：https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.110
- installer SHA256 388832b113c80bb45e64179a92253ff79fbc823b1c0136c3ce2b7a0b02d32357
- update SHA256 c3c19420cc8de0c872cea14cae2721a7d526e44931a4be6957a9d6ec480de280
- matrix SHA256 99dec39c8f16e66edde49cc814c59a63b22aba5c5ff478c1fbc02fd8d5fbca11
- native receipt SHA256 9eb4a6ed57c49d73a031274b5f3fe5c12a84e7f50bde2214f821077808d58460
