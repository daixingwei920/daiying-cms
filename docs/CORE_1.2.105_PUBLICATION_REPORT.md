# Core 1.2.105 formal publication

Published on 2026-12-02 America/New_York (2026-12-03 04:25 UTC). [GitHub Release](https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.105) and the official stable channel both serve Core 1.2.105. Immutable tag `v1.2.105` resolves to `a228c76c7c05b8b6143f4eb3c727e1c960ed4a4f`.

The release fixes native plugin homepage lease synchronization on disable, enable, code uninstall and permanent purge. Administrator homepage selection remains authoritative. There is no new migration or public API. The supported minimums remain Core 1.2.80 and PHP 8.3.

## Gate and artifacts

- The first full-matrix attempt stopped at governed knowledge source drift. PR #119 pinned the 61 facts to the reviewed 1.2.105 source while preserving published 1.2.104 evidence. The failed run remains separate from the successful rerun.
- The exact merged-main preflight/build and full supported matrix passed: 264 steps, no failures or skips. The authorized update server signed the full Core-owned snapshot; signed parity passed 647 checks across 429 update files.
- PHP 8.3 and 8.5 native signed 1.2.104 to 1.2.105 upgrade, rollback and retry passed 71 checks each. Signed update HTTP passed 32 each, fresh-install HTTP 9 each, signed bundled Commerce 12 each, selected single-task dispatch 8 each, crawler continuation 4 each, and the homepage/plugin lifecycle regressions against installed signed Core passed on both versions.
- Installer `daiying-cms-1.2.105-stable.zip`: SHA-256 `49d7ae28ebade323f7e90b2115474f67bb61ce01cbf3bc0cf82f4401dbfda761`.
- Core update `daiying-cms-core-update-1.2.105.zip`: SHA-256 `48b3ed5fbfe3bcc09b4838dccfe902dd4b6475599e4a9af6a55cd3bd55a6d17f`.
- Seven GitHub Release attachments were downloaded again and matched the signed stage byte for byte. The official API offered 1.2.105 to a 1.2.104 client; its public update ZIP matched the signed SHA-256 and independently passed catalog Ed25519 and native package signature verification. A 1.2.105 client received `update_available=false`. GitHub latest resolved to `v1.2.105`.

## Distribution protection and scope

- Before publication, a consistent distribution SQLite backup was saved at `/root/daiying-publication105-20261202-962f9593b0ea/backup/distribution.sqlite`, SHA-256 `42104a2dab0108d6ae280fc85d771cac757ac2f825c55ec289de077a93dc5fb3`. The actual live 1.2.104 update artifact was also backed up there with its original SHA-256 `908ffc2c81e4886bf51da2eae68a72063aec7e51168b3db2256df5f6ae5f608c`.
- The publication protection check preserved all existing license/code/activation rows, 334 pre-existing release rows, unrelated products, and commercial fields across 54 products. Distribution code/configuration were unchanged. The prior signed artifacts and tags were not replaced.
- The signing private key remained on the authorized update server. No production CMS website was upgraded; no Slingshot cms.24 or other independent plugin was published. Production site upgrade and plugin market acceptance require separate authorization and verification.
