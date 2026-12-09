# Core 1.2.107 release record

Core 1.2.107 was published to GitHub and the official stable update channel on December 8, 2026 (America/New_York). The immutable tag `v1.2.107` points to `7face455b3dd5604849e3bda46438f73cfffc9f6` (PR #122). The complete signed update preserves the Core 1.2.80 and PHP 8.3 compatibility floors. No migration or public API was added.

| Gate | Result |
| --- | --- |
| Supported offline regression (PHP 8.3/8.5, SQLite and isolated MySQL) | 266 steps passed |
| Exact-main preflight and signed package parity | Passed, 647 parity checks |
| Signed native upgrade, automatic rollback and retry | 71 checks each on PHP 8.3 and 8.5 |
| Signed update HTTP and fresh-install HTTP | 32 and 9 checks respectively on each runtime |
| Distribution backup and protected metadata, GitHub asset readback and public stable verification | Passed |

Installer SHA-256 `b3a98803255a257c72a0c74afa53b419c96fb7e24fcc8b28d13170365c2a2c42`. Update SHA-256 `51c57b086f677230d81065bc95974afc1abdeb3e7bcf21fd11e6a516db3095ef`.

On the novel site, a fresh consistent SQLite backup and checked file archive preceded the native update from 1.2.106. Core reports 1.2.107 and healthy after the switch. Novel plugin 1.0.6 remained enabled, with the original configuration and worker files. The existing chapter 305 returned HTTP 200, its signed book-specific lookup matched the existing content hash and its only publication receipt. No chapter was submitted from this release operation.

The scheduler logs show two natural wake-ups for each worker after deployment. The publish task executed twice, and the writing task executed once with the other wake-up finding no due work. There were zero worker failures or missing handlers, and chapter 305 retained its single receipt. Chapter 306 remained with its writing window.

[GitHub release](https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.107)
