# Changelog

## 1.2.111 (release candidate)

- Native PHP multipart POST requests retain parsed form fields and upload files without reading the already-owned raw input stream. Exact raw JSON, XML, form and other non-multipart bodies retain their existing contract. No schema, authentication, CSRF, market review, or upload-size policy changes. Large developer submissions require separately configured bounded ingress transport; this source change alone does not alter production PHP limits.

## 1.2.110 (release candidate)

- Add plugin-scoped latest snapshot lookup and bounded keyset paging of current snapshots. Keep full append-only history and the existing `all()` interface unchanged. No migration or authorization change.

## 1.2.109 (release candidate)

- Align market ordinary package upload and expanded-size limits to 500,000,000 bytes. Stream package download, verification and extraction while preserving existing authorization, digest and path checks. Extend ordinary review submission timeout and reject oversized uploads before sending.
- Add version-bound independent market resource attachments with signed descriptors, explicit buyer authorization, private streamed downloads and exact size/hash verification. Existing packages without attachments remain compatible. Do not install resource attachments as executable plugin or theme packages.
- Production market service prerequisites and normal release gates remain separate. Large executable source remains subject to independent review and bounded processing.

## 1.2.108 (release candidate)

- Allow fresh MariaDB installations to complete the frozen SEO lookup migration with a non-unique URL prefix index. Preserve full URL matching, compatible existing indexes, historical migration files, and public APIs.

## 1.2.107 (release candidate)

- Skip unchanged scheduled task registrations and healthy plugin diagnostic writes. Defer transient SQLite contention during plugin startup without increasing failure counts. Preserve existing task schedules, schema and public APIs.

## 1.2.106 (release candidate)

- Use distinct PDO bindings for the scheduler's due-time and lease-expiry comparisons. MySQL native prepares can dispatch due tasks again. Both checks use the same UTC timestamp. There is no schema or scheduler API change.

## 1.2.105 (release preparation)

- Restore the previous homepage immediately when a plugin is disabled or uninstalled through the native installer. Resume its leased homepage on re-enable only when an administrator has not selected another source; remove the lease on code uninstall or permanent purge. No new migration or public API. Production website upgrades and the independent Slingshot plugin release remain separate.

## 1.2.104

- Add a scoped scheduler entry point for one registered task, allowing separate workers to dispatch publication and writing independently. Reuse existing due-time and lease checks, and preserve the default scheduler and database schema.

## 1.2.103

- Allow the scheduler runner to opt selected tasks into UTC interval boundaries so minute cron does not miss a task when the previous run finishes a few seconds late. The default cadence stays completion-based.
- Recheck whether a task is due when acquiring its lease so a stale scan cannot dispatch a completed task again. No database migration is required.

## 1.2.102 (release preparation)

- Restore the bundled Commerce helpers required by the bundled restaurant: pending-only completion-claim updates (including native MySQL idempotent retries) and payment evidence from Core's trusted ledger. This repairs the existing new-install bundle mismatch without changing plugin schemas, independently publishing the market plugin or updating installed plugins through the Core update ZIP.
- Add truthful crawler source evidence from official IP ranges or forward-confirmed reverse DNS. Use a bounded CLI queue/cache without request-time external lookups; preserve historical/mixed counts, ignore visitor forwarding headers, and disclose unsupported/unavailable sources. Owner authorizes joint publication with the sidebar repair only after complete testing and formal release gates.
- Remove the absolute sidebar-bottom decorative light strip that crosses menu labels while the navigation scrolls. Preserve the selected-link blue chamfered frame and accepted typography; advance the shared asset cache token.
- Retain the reviewed market installer rollback maintenance already merged on main; preserve the frozen1.2.101 signed preparation. No new migration, capability or public API change; Core1.2.80/PHP8.3 minimums remain.
- Official publication requires exact-source signing/Gate and native signed installation/upgrade/rollback acceptance. This release does not upgrade production websites or publish independent plugins.

## 1.2.101 (release preparation)

- Keep the previous extension files until the market source record and success log commit together. If either database write fails, restore the previous files and plugin registration and discard the attempted source record.
- Preserve the existing package verification, public APIs, schema and Core 1.2.80/PHP 8.3 minimums.

## 1.2.100 (release preparation)

- Add `run-scheduled-tasks` to dispatch existing registered Core and plugin tasks from minute cron. Boot enabled plugin handlers and retain the existing scheduler's due-task and owner checks.
- Hold a site-level nonblocking process lock for the entire CLI run so a slow AI operator cycle cannot overlap the next invocation. Document running cron as the site's OS user, one runner per site.
- No migration or public API change. Preserve published 1.2.99 artifacts and the Core 1.2.80/PHP 8.3 floors; production website upgrades remain separate.

## 1.2.99 (isolated release preparation)

- Require plugin AI tool definitions to name their registering plugin as owner, and reject another owner's attempt to replace an existing tool ID. This is a generic provenance guard for the existing AI tool API; it adds no migration or new capability.
- Let a plugin with `ai.tool` send a source-stamped AI operator wake signal through `PluginContext::signalAiOperator()`. This allows one event listener to cover all participating plugins without unrestricted event dispatch.
- Preserve the published 1.2.98 tag and the Core 1.2.80/PHP 8.3 floors. Publication, signing and production upgrades remain separate gates.

## 1.2.98 (release preparation)

- Apply the reviewed blue-white command-bridge admin layout across Core panels, with compact32px headings,14px body,15px navigation and16px content titles. Static shared CSS and existing paginated data preserve bounded loading/runtime cost; no framework, font download or animation loop.
- Add experimental PluginContext::registerSitemap() using existing seo.extend and owned public GET XML routes. Healthy enabled plugin maps appear in the Core sitemap index and robots; Core-only output, private-path guards, noindex and subdirectory URLs remain protected. Core does not fetch child maps.
- Preserve Core1.2.80/PHP8.3 minimums and all published migrations. Joint publication requires exact-source Gate, official server signing and signed native acceptance; website upgrades and independent plugins remain separate.

## 1.2.97 (release preparation)

- Fix automatic card-delivery payment binding with MySQL native prepared statements by using a distinct placeholder in the retry guard. Preserve the empty-binding/same-payment condition and prevent a different payment from overwriting the order.
- No schema migration or API change. Preserve Core 1.2.80 and PHP 8.3 minimums. This Core release enables the Web Clip 1.1.0 MySQL card-delivery dependency; plugin publication remains a separate package release.
- Formal publication requires the exact-source Release Gate, official server-side signing, signed-package upgrade/rollback acceptance and distribution backup. Website upgrades remain separate.

## 1.2.96 (release preparation)

- Apply the approved blue/white admin palette with static chamfered framing, clear navigation and bounded tables. Keep authenticated styling separate from login/front pages; no new framework, external fonts or continuous animation.
- Add current-page content filters and on-demand details: dock beside the list on wide screens and use an accessible modal on narrow screens. Preserve native pagination, editing, preview, delete POST/CSRF/confirmation and capabilities.
- Preserve public APIs, all published migrations and the Core1.2.80/PHP8.3 floors. Official release publication is authorized; production website upgrades remain separate.

## 1.2.95 (release preparation)

- Add a direct, CSRF-protected update execution form after successful verification, with the prepared path carried forward and manual `UPDATE CORE` confirmation retained.
- Preserve the prepared package path when returning from verification, including verification or execution errors. Execution still revalidates package trust, integrity, compatibility and recovery requirements.
- Cover the complete native HTTP check/download/verify/return/reverify/execute chain, tampering after verification, confirmation/CSRF rejection and retained data. No migration or production-site upgrade is included; Core1.2.80/PHP8.3 floors remain.

## 1.2.94 (release preparation)

- Compact seven administration pages: group payment filters/provider fields, display ad cards and related panels in columns, and expand long SEO evidence, mapping URLs and restore commands on demand. Keep wide records within their own scroll regions and retain entered values across collapse/resizing.
- Preserve original fields, save routes, CSRF/confirmation, data, public APIs, signed-update integrity and all published migrations. Minimum upgrade source remains Core1.2.80; minimum PHP8.3.
- Owner authorizes exact-source server Release Gate, signing and publication. Production website upgrades and real payment/external synchronization are outside this release task.

## 1.2.93 (release preparation)

- Skip Google search metrics sync before constructing a request when the integration is disconnected or unconfigured. Enable its scheduled task only after configuration and credentials are complete; preserve real authorization failures and safe retries.
- Disable a plugin's owned scheduled tasks when its lifecycle leaves Enabled, preserving payload, failure evidence and run history. Keep other task owners, normal registration, authorization and integrity checks unchanged.
- No new migration or payment/AI dispatch. Owner authorizes PR84 merge, exact-source server Release Gate, formal publication and native updates of the official, film and novel sites, with backups and retained settings/data.

## 1.2.92 (unpublished maintenance candidate)

- Fix SQLite payment-provider save transaction ownership on PHP8.3 using the existing PaymentTransaction contract; preserve atomic encrypted settings/default/audit writes and fail closed on lock conflicts.
- Add a Core-owned plugin-data scope/order index migration. Adopt an existing matching index without rebuilding it; reject conflicting definitions without dropping data or indexes. Preserve all published migrations, payment configurations and plugin query semantics.
- Merge and isolated exact-source Release Gate preparation only; no production upgrade or publication.

## 1.2.91 (release preparation)

- Add REST content-type/resource discovery, protected multipart media uploads, safe metadata PATCH, single Active-media reads and real media pagination with accurate lookahead. Reuse native authorization, CSRF, MIME/extension/size/quota protections and audit.
- Include PR75 native manifest scanner correction, PR76 historical optimizer retirement with data retention, and PR77 grouped review/update UI plus strict candidate knowledge provenance. Ordinary editing, AI writing and other SEO stay supported.
- Preserve public contracts, frozen migrations, signing/integrity protections and the 1.2.80/PHP8.3 floors. The paid Epay0.1.0 plugin is published independently after Core1.2.91; no production website upgrade is implied.

## 1.2.90 (published 2026-10-26)

- Publish the frozen PR70 candidate449f92a unchanged; the original c09b5ea1.2.90 signed candidate remains a separate private archive. See docs/CORE_1.2.90_PUBLICATION_REPORT.md.
- Extend finite domestic crawler UA aliases and filtered collected-sample statistics, UTC trends, rankings and pagination. Add bounded nonblocking write/lock/capacity/error observations; numbers are sample lower bounds, not complete traffic, drop rates or indexing evidence.
- Preserve published migrations, public APIs, privacy and the1.2.80 upgrade/PHP8.3 floors. Customer-service retrieval repair is a separate unpublished plugin, outside Core packages.
- Official GitHub/update-service anonymous download and signature checks passed. Website code/config was not deployed by Codex; Owner separately confirms manually upgrading production to1.2.90. Physical-device acceptance remains deferred.

## 1.2.89 (published 2026-10-24)

- Add optional SEO/GEO settings: safe TDK templates, actual public Schema/plugin metadata output, bounded public llms.txt, separate AI search/training robots policies and privacy-limited crawler aggregates. Existing settings and theme/plugin/REST signatures remain. No sitemap fix or database migration.
- Retire member collaboration routes, runtime services and dedicated capabilities; preserve normal membership, administrator/AI services, frozen migrations and historical data.
- Deliver crawler retention cleanup through the existing update-safe `php cli.php seo:crawlers:prune` entry point. Preserve the 1.2.80 upgrade floor and all signed-update integrity checks.
- Owner authorized PR #65 merge and formal server-side signing/Release Gate preparation on 2026-10-24. No tag, formal publication, official catalog change, production deployment or payment/refund action is authorized.

## 1.2.88 (published 2026-10-20)

- Publication is recorded in docs/CORE_1.2.88_PUBLICATION_REPORT.md. Preparation notes below are historical; published artifacts remain frozen.

- Prepare the tested member editorial access and request-driven AI contracts for the 1.2.88 Stable artifact. Preserve shared membership, own-draft/SEO restrictions, provider Timeout and uncertain-result non-replay.
- Formal signing and Release Gate preparation are authorized; main merge requires Owner confirmation. No publication, production deployment, payment-setting changes or refunds.

## 1.2.88-dev.2 (unpublished integration candidate)

- Integrate Owner-managed limited editorial roles with shared Core membership: own draft editing and read-only SEO. Preserve existing administrator and AI service boundaries.
- Include request-driven AI execution from dev.1. No publication, production changes, payment setting changes or refunds.

## 1.2.88-dev.1 (unpublished)

- Add authenticated, member-scoped direct image execution and exact queued-task execution. Preserve asynchronous/CLI contracts, configured Timeout, quotas, media and usage audit; never replay uncertain dispatches. No production, payment or refund changes.

## 1.2.87

- Add configurable navigation grouping, parent selection and ordering to the shared CMS navigation manager. Preserve legacy flat menu links and theme APIs while exposing an additive tree interface.
- Fix duplicate named SQL parameters when linking webhook receipts on native MySQL PDO prepares. Preserve webhook replay and accounting idempotency; no gateway refund is initiated.
- Unpublished repair: preserve UTF-8 when splitting editor list, table and gallery-caption lines and repository string lists; retain invalid-encoding rejection and existing Canonical validation.
- Release the additive shared image AI, private media, quota/audit, atomic plugin documents, scoped workers and public site branding contracts on the 1.2.x stable line. Preserve existing text AI and configured Timeout.
- Include the tested payment callback idempotency repair; recover pending checkout links securely across sessions and accept server-resolved product/return metadata.
- Retain 1.2.86 compatibility, security and integrity protections; never initiate refunds automatically.

## 1.3.0-alpha.5 (payment callback repair, unpublished)

- Acknowledge duplicate notifications for the same remote refund only when payment, amount and currency match the existing ledger record.
- Accept pending refund callbacks and settle the same record atomically; retain captured-amount checks, access revocation and transaction ownership. Reject contradictory terminal states for manual reconciliation.
- No new migration, refund initiation, payment gateway or production change. Stripe Checkout mapping is delivered separately in the payment-provider plugin.

## 1.3.0-alpha.4 (integration candidate, unpublished)

- Integrate the generic image AI, atomic plugin document, metered text and site branding contracts onto published Core 1.2.86, retaining its Passkey reauthentication and migration-free API market enablement fixes.
- Add the two development migrations for image jobs/usage and plugin documents; preserve all published migration files. No Stable release, production upgrade or payment changes are authorized by this merge.

## 1.3.0-alpha.3 (development, unpublished)

- Add read-only PluginBrandingService::current(), returning only the current site name, URL, Logo and Favicon for reusable plugin storefronts. No credentials or full configuration are exposed; branding writes retain existing admin/CSRF checks.

## 1.3.0-alpha.2 (development, unpublished)

- 增加原子插件文档与指定类型扩展Worker。
- 增加私有旧图导入和显式计量文字调用，保留现有AI契约及Timeout。
- 增加受管理员权限、POST/CSRF、备份和幂等保护的站点品牌应用公共接口。


## 1.3.0-alpha.1 — 开发分支，未发布

- 新增实验性 text.generate / image.generate / image.edit 能力与独立图像适配器契约，文字 API 保持兼容。
- 图像复用站点凭据与原有 Timeout，新增独立图像模型、用户限额、持久任务和成本审计；未知结果不自动重发。
- 新增通用私有媒体存储，阻断公开媒体入口访问；修复 PNG 等格式重编码丢失 alpha。
- 队列增加原子领取与类型过滤。Logo 插件独立交付，不并入 Core 发行包。
- 仅官方 OpenAI / gpt-image-1.5 图像组合已在指定账号隔离实跑；其他模型未声明支持。1.2.85 签名包保持冻结。


## 1.2.86 - 2026-10-18

- Fix enablement of published, migration-free ordinary API market plugins. Preserve official trust-grant checks for trusted PHP, reserved official identities and migrations.
- Allow registered Passkeys for short-lived sensitive administrator reauthentication; bind challenges to the administrator and purpose, require user verification, and preserve password authentication.
- Explain that disabled plugins must be enabled before payment permission authorization; reauthentication does not repair plugin enablement errors.
- Regenerate the four changed Core integrity hashes. Keep the minimum upgrade source at 1.2.80, PHP 8.3+, and existing database migrations unchanged.
- Exclude experimental image AI and Logo plugin work. Publishing this release does not upgrade production sites.

## 1.2.85 - 2026-10-18

- Add a global ICP registration number to Site Settings. Existing full-page themes display a centered registration link without overwriting theme files; the number persists across theme switches and can be cleared.
- Expose additive `site_icp_number`, `TemplateContext::siteIcpNumber()` and `siteIcpFooter()` theme interfaces. Themes may place the footer themselves; empty settings leave existing output unchanged.
- Fix GPT-5-family Chat Completions token budgets in the shared OpenAI-compatible adapter; omit sampling temperature for reasoning compatibility and use a 2048-token connection-test budget. Preserve existing Meta Muse, Groq, DeepSeek and local-provider behavior.
- Reverify the book-title slug compatibility already shipped in 1.2.83. Preserve existing URLs and redirects; no database migration or automatic content rewrite.
- Keep the minimum upgrade source at 1.2.80. Official publication is recorded in docs/CORE_1.2.85_PUBLICATION_REPORT.md; production-site upgrades are separate.

## 1.2.84 - 2026-10-13 (Release Candidate)

- Isolated unified candidate: preserves GC 01/02 and adds the approved homepage provider, trusted payment dispute, payment compatibility, and bounded plugin advertising/payment facades; unsigned and not published.

- Protect locked paid content at the public theme ViewModel boundary, including list/search/category/tag responses and adjacent article excerpts.
- Remove editor JSON and preview credentials from public theme data; generate public excerpts only from explicit public SEO descriptions or allowed preview blocks.
- Preserve authorized body rendering through existing payment verification and return private, no-store responses for payment and editorial previews.
- Preserve registered custom block ownership through draft creation, updates and direct publication; reject forged owners and unknown executable types.
- Keep unavailable custom block data in stable, nonexecuting placeholders and restore it on save when its verified registration returns.
- Preserve stored content and existing public renderer signatures. No database migrations or new advertising/payment plugin APIs.

## 1.2.83 - 2026-10-12

- Share SQLite immediate transaction state by PDO connection across payment services and repositories on PHP 8.3.
- Preserve transaction ownership, atomic webhook/refund processing, and immediate writer locking.
- Add payment transaction regression coverage.
- Preserve explicitly chosen Chinese book-title marks in content and taxonomy slugs; automatically generated slugs remain concise.
- Align public lookup, official content import, URL mappings, canonical URLs and sitemaps while rejecting unsafe path characters.
- Preserve existing customer slugs and redirects; no automatic content rewrites or database migrations.

## 1.2.82 - 2026-10-10

- Fix media root resolution for independent Releases while preserving instance isolation.
- Preserve omitted taxonomies and non-target meta in partial content updates; preserve omitted PUT meta and explicit replacement semantics.
- Retain optional revision preconditions and publication audit/event tracking.
- Fix SQLite immediate transaction handling and MySQL revision pruning.
- Support MySQL fresh installation through four checksum-bound historical dialect adapters, without modifying frozen migrations.
- Block unsafe partial reinstalls and record completion only after configuration and installation locks succeed.
- Retire novel/video products from new installer requirements while preserving customer history.
- Direct upgrade validation covers 1.2.81 to 1.2.82. Other source versions are not verified for this release.
- Existing Commerce installations require a separate plugin update for its MySQL parameter fix; Core updates do not replace installed plugins.

## 1.2.81 - 2026-10-06

- Fixed Google Search Console manual sync so the save form and sync form are independent, with visible rows/inserted/updated/skipped feedback after sync.
- Added safe Google OAuth and Search Analytics HTTP status observability to sync results without exposing credentials.
- Added Historical Article SEO Backfill and Historical Content Optimization workflows for auditing legacy articles, generating protected SEO proposals, and producing AI draft optimizations for administrator review.
- Preserved existing manual SEO fields and live article bodies by default; AI content optimization creates pending-review drafts and does not publish automatically.
- Kept historical optimization on the existing AI Provider stack so the configured provider/model remains replaceable and no single model is hard-coded.
- Preserved the 1.2.72 upgrade floor for this patch release.

This changelog summarizes public GitHub release information. Detailed engineering reports may exist in historical root-level `DAIYING_*.md` files.

## 1.2.80 - 2026-10-05

- Added SEO P4.2 Search Metrics provider foundations with Google Search Console OAuth 2.0, Search Analytics sync, and daily Scheduler registration.
- Kept observed search data in the existing `cms_seo_keyword_metrics` table so Keyword Center `With Observed Data` changes only when real metrics are synced or imported.
- Added Google Search Console connection controls to the existing Search Engine UI, including the production OAuth Redirect URI display and Chinese administrator-facing copy.
- Preserved Baidu URL submission ownership in `official.seo.baidu-submit`; Core still does not store a Baidu token, POST directly to Baidu, or treat submitted URLs as indexed.
- Preserved the existing P3 migration tail and the 1.2.72 upgrade floor for this patch release.

## 1.2.79 - 2026-10-04

- Added SEO P4.1 read-only lifecycle and opportunity views to the existing Keyword Center, including page readiness, sitemap membership, evidence-based index status, observed metric trends, and explainable deterministic opportunity scores.
- Added Baidu/Google/Bing metric trend separation using the existing `cms_seo_keyword_metrics` table without adding new P4 migrations.
- Fixed Search Engine UI state handling for `official.seo.baidu-submit` so plugin-not-installed, disabled, route-error, not-configured, and connected states are shown accurately.
- Prevented dead `/admin/seo/baidu-submit` management links unless the Baidu submit plugin is installed, enabled, and route-available.
- Preserved Baidu single ownership: Token, actual POST, dedupe, queue/retry, and submission logs remain owned by `official.seo.baidu-submit`.
- Preserved the 1.2.72 upgrade floor for this patch release.

## 1.2.78 - 2026-10-03

- Added SEO Structural P0 fixes for canonical, sitemap category/tag inclusion, and homepage H1 handling without changing the established sitemap policy.
- Added SEO Keyword System P1 fields for content, categories, and tags, including target keywords as internal SEO planning data.
- Added SEO Keyword Center P2 for target keyword bindings, primary landing pages, status/source tracking, conflict detection, and observed metrics display.
- Added SEO Search Engine P3 foundations with CSV observed-metric import and a generic search-engine UI.
- Kept Baidu URL submission owned by `official.seo.baidu-submit`; Core reads plugin status/logs through `OfficialBaiduSubmitBridge` and does not store a second token or POST directly to Baidu.
- Preserved the 1.2.72 upgrade floor for this patch release.

## 1.2.77 - 2026-10-02

- Fixed Core sitemap URL normalization so absolute URLs are not double-prefixed with the site domain.
- Rebuilt `/sitemap.xml` with structured XML generation, sitemap namespace, escaped `<loc>` values, and normalized Atom `<lastmod>` values.
- Normalized robots.txt Sitemap URLs and canonical fallback URLs through the same Core URL helper.
- Added Core sitemap regression coverage for multiple site URLs, absolute/relative paths, XML parsing, Content-Type, escaping, and cross-domain isolation.
- Preserved the 1.2.72 upgrade floor for this patch release.

## 1.2.76 - 2026-10-01

- Fixed OpenAI-compatible Meta Muse requests so `muse-spark-1.3` uses `max_completion_tokens`, requests `reasoning_effort=minimal`, and does not send unsupported `include_reasoning`.
- Raised Meta Muse test-connection output budget to 2048 tokens so reasoning tokens do not exhaust the response before final content.
- Added safe empty-response diagnostics that include `finish_reason` and usage token counts without exposing secrets.
- Removed the unusable bundled `daiying_novel` and `daiying-video` themes from the official CMS installer package so new installs stay aligned with supported themes.
- Preserved the 1.2.72 upgrade floor for this patch release.

## 1.2.75 - 2026-09-30

- Republishes the Notification Producer V1 patch as a full Core snapshot update package.
- Supersedes the revoked 1.2.73 artifact and the withdrawn 1.2.74 delta artifact.
- Preserves the frozen checksum for `2026_09_09_000002_core_notifications` and keeps recipient-scope changes in `2026_09_29_000001_notification_recipients`.
- Preserved the 1.2.72 upgrade floor for this patch release.

## 1.2.74 - 2026-09-30

- Restored the frozen checksum for the already-published `2026_09_09_000002_core_notifications` migration.
- Kept Notification Producer V1 recipient-scope schema changes in the new `2026_09_29_000001_notification_recipients` migration.
- Supersedes the revoked 1.2.73 stable update artifact; sites should update from 1.2.72 to 1.2.74.
- Preserved the 1.2.72 upgrade floor for this patch release.

## 1.2.73 - 2026-09-30

- Added Notification Producer V1 Core foundations so system update checks, preparation, verification, execution, and failures produce administrator-visible notifications.
- Added public and administrator-private notification recipient scopes, with the admin notification center and unread badge showing public notifications plus the current administrator's private notifications.
- Added dedupe for repeated update-check notifications to avoid notification flooding.
- Preserved the 1.2.72 upgrade floor for this patch release.

## 1.2.72 - 2026-09-29

- Fixed plugin enablement and lifecycle Core-version checks so they use the active runtime release version before falling back to `config/app.php`.
- Prevented official/market plugin enablement from failing after active-release updates when a site-local config version lags behind the running Core.
- Preserved the 1.2.71 upgrade floor for this hotfix update.

## 1.2.71 - 2026-09-27

- Fixed Core updater post-switch cleanup semantics so a successful pointer switch and health check cannot be converted into a failed upgrade by late cleanup/audit work.
- Protected the running updater runtime release from pruning during the same PHP process.
- Kept recovery mode file operations inside the stable updater boundary instead of requiring a separate Recovery class to be autoloadable during rollback/recovery.
- Preserved the 1.2.69 upgrade floor for the patch candidate.

## 1.2.70 - 2026-09-26

- Added Plugin SDK Foundation V1 public APIs for webhook raw bodies, plugin content access, front-user/external identity access, scheduled tasks, block renderers, formal event classes, and context-scoped commercial license checks.
- Added Core-owned commercial license verification through `$context->license()` with signed feature gates, public-key rotation config, local activation cache, finite offline grace, and fail-closed tamper handling.
- Added official plugin dogfood coverage proving `official.wechat` can use public SDK boundaries without PDO, private Core code, direct Session writes, guessed event names, or plugin-local license crypto.
- Preserved the 1.2.52 cross-version upgrade floor.
- Public install package: not yet published.
- Release URL: not yet published.

## 1.2.69 - 2026-09-24

- Added the Theme Audio Assets contract so themes can serve bundled MP3, OGG, WAV, M4A, and AAC assets through the existing theme asset runtime.
- Added HTTP byte-range support for theme assets so HTML5 audio playback can request partial content safely.
- Kept theme asset serving fail-closed: only installed theme `assets/` files with approved extensions are public, while PHP, manifests, hidden files, traversal, symlink escapes, and executable files remain blocked.
- Documented theme audio asset packaging, playback, autoplay, and mobile fallback rules in the Theme API and Theme Framework docs.
- Preserved the 1.2.52 cross-version upgrade floor.

## 1.2.68 - 2026-09-24

- Closed P1 Core technical debt around active-release integrity by making the active release the current Core integrity target when a valid pointer exists.
- Hardened root launchers so Web, CLI, and scheduled publishing only load active releases from `storage/updates/releases`.
- Fixed paragraph textarea rendering so single newlines become line breaks, blank lines become paragraphs, and user text remains escaped.
- Added P1 closeout regression coverage for active release integrity, launcher boundaries, pointer permissions, and multiline paragraph rendering.
- Preserved the 1.2.52 cross-version upgrade floor.

## 1.2.67 - 2026-09-21

- Added generic `site.base_path` deployment support for subdirectory, demo-platform, and reverse-proxy path-prefix deployments while preserving root deployment behavior.
- Added official market server-side search and pagination contracts for plugin, payment provider, and theme browsing.
- Preserved the 1.2.52 cross-version upgrade floor.

## 1.2.66 - 2026-09-20

- Added a generic remote media provider capability gate so Core admin media pages and provider JSON endpoints can enforce provider-declared list, select, and write permissions before exposing remote media operations.
- Hardened admin session capabilities so new sessions carry explicit capabilities, while legacy sessions without capabilities only retain superadmin compatibility for the first/founder admin account.
- Registered `official.storage.baidu` in the official plugin registry as an API-trust storage provider namespace without moving Baidu Netdisk business logic into Core.
- Preserved the 1.2.52 cross-version upgrade floor.
- Public install package: `daiying-cms-1.2.66-stable.zip`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.66>.

## 1.2.65 - 2026-09-19

- Added article-detail `previous` and `next` ViewModel fields for Theme API v1 so themes can render adjacent article navigation without querying Core repositories or private tables.
- Preserved existing article, page, list, category, tag, and search ViewModel contracts; adjacent fields are only added to article detail renders.
- Documented adjacent article ordering, permalink requirements, and theme-side usage rules.
- Preserved the 1.2.52 cross-version upgrade floor.
- Public install package: `daiying-cms-1.2.65-stable.zip`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.65>.

## 1.2.64 - 2026-09-17

- Added a generic Core theme asset serving contract for `/content/themes/{theme_id}/assets/**` so market-installed themes can load CSS, JavaScript, images, and fonts without per-theme Apache or Nginx aliases.
- Kept theme templates, PHP files, `theme.json`, hidden files, environment files, and source/config files private.
- Updated Apache and Nginx deployment examples to forward only public theme assets to the Core front controller while keeping the rest of `content/themes` denied.
- Documented the stable `TemplateContext::asset()` contract and market theme packaging rules.
- Preserved the 1.2.52 cross-version upgrade floor.
- Public install package: `daiying-cms-1.2.64-stable.zip`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.64>.

## 1.2.63 - 2026-09-16

- Fixed runtime version display so active Core releases are read from `storage/updates/current-release.json` before falling back to the installed app config version.
- Added `ActiveReleaseResolver` to keep frontend, admin health checks, and update pages aligned with the currently activated release.
- Refreshed Core manifest entries for the new resolver and settings loader.
- Preserved the 1.2.52 cross-version upgrade floor.
- Public install package: `daiying-cms-1.2.63-stable.zip`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.63>.

## 1.2.62 - 2026-09-15

- Registered `official.ai-customer-service` through the existing Official Plugin Registry with the `ai_customer_service_` table namespace and `ai_customer_service` capability namespace.
- Added the generic `frontend.asset` plugin capability and frontend extension API so enabled plugins can register body-end scripts, styles, and snippets without modifying themes.
- Injected frontend extensions only into normal frontend HTML responses, with API, admin, XML, redirect, download-style, and HEAD responses excluded.
- Added frontend extension isolation, deduplication, and regression tests for enabled/disabled plugins, multiple plugins, duplicate assets, callback failures, and zero theme adaptation.
- Preserved the 1.2.0 cross-version upgrade floor.
- Public install package: not yet published.
- Release URL: not yet published.

## 1.2.61 - 2026-09-15

- Added Release Gate V1 preflight checks for Core-owned full release snapshots, package completeness, manifest parity, migration declarations, PHP syntax, Core import references, and public interface compatibility.
- Hardened Core update package reading so modern update packages must include every `system/core-manifest.json` Core file and declare `release_gate_v1`.
- Changed release preparation to build active release directories from the verified update package itself instead of copying the root Core shell first, preventing mixed old/new Core releases like the 1.2.58 incident.
- Added active-release bootstrap behavior for CLI and scheduled publish cron entry points so Web and CLI use the same activated Core after updates.
- Preserved the 1.2.0 cross-version upgrade floor.
- Public install package: not yet published.
- Release URL: not yet published.

## 1.2.60 - 2026-09-14

- Fixed the collapsible admin sidebar so plugin menu items using an existing Core section, such as `平台`, are appended instead of replacing Core links.
- Restored the Platform sidebar entries for Site Settings, AI Settings, Import/Export, Update, and Recovery when `official.seo.baidu-submit` is installed.
- Added regression coverage for Core and plugin menu coexistence in the same admin section.
- Preserved the 1.2.0 cross-version upgrade floor.
- Public install package: `daiying-cms-1.2.60-stable.zip`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.60>.

## 1.2.59 - 2026-09-14

- Fixed Core route registration so the shared event dispatcher is passed into admin controllers during boot.
- Rebuilt the official Core update path as a complete Core-owned snapshot after the 1.2.58 partial package left active release directories with stale Core interfaces.
- Preserved the 1.2.0 cross-version upgrade floor.
- Public install package: `daiying-cms-1.2.59-stable.zip`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.59>.

## 1.2.58 - 2026-09-14

- Added a generic Core `ContentPublishedEvent` so official plugins can react to newly published articles and pages without embedding provider-specific SEO logic in Core.
- Added the `official.seo.baidu-submit` V1 plugin for Baidu Search Resource Platform URL submission, with encrypted token storage, same-site URL validation, dedupe, queue integration, and admin-visible Baidu response fields.
- Kept existing `sitemap.xml`, `robots.txt`, Google SEO, and Bing SEO behavior unchanged.
- Preserved the 1.2.0 cross-version upgrade floor.
- Public install package: `daiying-cms-1.2.58-stable.zip`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.58>.

## 1.2.57 - 2026-09-13

- Fixed custom Groq/OpenAI-compatible test connections for GPT-OSS reasoning models by using a safe test token budget while keeping the shared OpenAI-compatible adapter.
- Kept Groq reasoning hidden by default for both the Groq preset and custom OpenAI-compatible configurations pointing at `api.groq.com`.
- Preserved the shared adapter architecture and the 1.2.0 cross-version upgrade floor.
- Public install package: `daiying-cms-1.2.57-stable.zip`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.57>.

## 1.2.56 - 2026-09-13

- Added a Groq Provider preset that uses the shared OpenAI-compatible adapter with `https://api.groq.com/openai/v1` and `openai/gpt-oss-20b`.
- Updated OpenAI-compatible requests for Groq/GPT-OSS reasoning models to request final content without exposing reasoning by default.
- Improved OpenAI-compatible response parsing and empty-response diagnostics without logging API keys.
- Preserved the shared adapter architecture for DeepSeek, OpenAI, Groq, xAI, Qwen, Tencent Hunyuan, and Local Model endpoints.
- Re-aligned Core update packaging so admin CSS, admin JS, and `system/official-plugins.php` all remain valid Core-owned operational support files.
- Preserved the 1.2.0 cross-version upgrade floor.
- Public install package: `daiying-cms-1.2.56-stable.zip`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.56>.

## 1.2.55 - 2026-09-13

- Superseded by 1.2.56 before GitHub release publication because the official update server allowlist was missing `public/assets/admin/admin.js`.
- Use 1.2.56 as the public stable Groq/OpenAI-compatible adapter release.

## 1.2.54 - 2026-09-13

- Superseded by 1.2.55 before GitHub release publication because the initial update-server package was narrower than the final release parity gate expected.
- Use 1.2.55 as the public stable Groq/OpenAI-compatible adapter release.

## 1.2.53 - 2026-09-13

- Added Local Model and OpenClaw to the unified site AI provider foundation.
- Kept Local Model providers on the shared OpenAI-compatible adapter so Ollama, LM Studio, llama.cpp server, vLLM, and similar endpoints do not need provider-specific business code.
- Added an OpenClaw gateway adapter for external agent/provider routing without making Core depend on OpenClaw being installed.
- Added provider model discovery contracts and an admin model detection action.
- Kept Cloud fallback administrator-controlled and default off.
- Preserved official update server and Marketplace AI Review isolation from site-level AI settings.
- Preserved the 1.2.0 cross-version upgrade floor.
- Public install package: `daiying-cms-1.2.53-stable.zip`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.53>.

## 1.2.52 - 2026-09-11

- Fixed the admin Marketplace authorize install path so signed official Trust Grants are preserved when constructing the final install authorization.
- Added compatibility for the legacy admin Marketplace install endpoint to accept serialized `trust_grant` / `official_trust_grant` payloads.
- Added regression coverage proving a new official API plugin can install through Marketplace Trust Grant without static Core registry entries, while unsigned official-like packages remain blocked.
- Preserved reserved table-prefix security, official plugin decoupling, and the 1.2.0 cross-version upgrade floor.
- Public install package: `daiying-cms-1.2.52-stable.zip`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.52>.

## 1.2.51 - 2026-09-10

- Added regression coverage confirming trusted official Marketplace plugins keep their Trust Grant table-prefix permissions during the normal enable-time migration backfill.
- Confirmed `official.affiliate-hub` can install and enable with its granted `affiliate_` namespace without adding platform plugin IDs or Core whitelist entries.
- Confirmed official-like plugins without an active Trust Grant remain blocked from reserved prefixes during enable.
- Preserved the global database safety boundary and the 1.2.0 cross-version upgrade floor.
- Public install package: `daiying-cms-1.2.51-stable.zip`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.51>.

## 1.2.50 - 2026-09-10

- Finalized official plugin decoupling so new trusted official plugins can be installed through signed Marketplace Trust Grants without Core plugin ID edits.
- Added the public `payment.provider` capability and `PluginContext::registerPaymentProvider()` registration path for payment plugins.
- Added regression coverage for a brand-new `official.decoupled-pay` provider that Core does not know statically, including Trust Grant install, migration, schema-rendered settings, encrypted secrets, provider-owned redirects, and payment creation.
- Added Core migration runner compatibility for existing array-style migration definitions without modifying frozen historical migrations.
- Preserved legacy Stripe, PayPal, WeChat Pay, and Alipay compatibility fallbacks while keeping new Payment Providers schema/policy-driven.
- Preserved the 1.2.0 cross-version upgrade floor.
- Public install package: `daiying-cms-1.2.50-stable.zip`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.50>.

## 1.2.49 - 2026-09-10

- Added the official extension Trust Grant foundation so trusted Marketplace packages can receive signed capabilities, table prefixes, route prefixes, and admin menu declarations from the official update server.
- Decoupled new official plugin installation from Core static plugin ID edits when the Marketplace package carries a valid signed Trust Grant.
- Kept reserved Core table prefixes and unsafe admin route protections in place for untrusted or tampered packages.
- Added migration storage for official extension trust grants and regression coverage for Marketplace install, tamper rejection, and non-official package boundaries.
- Preserved the 1.2.0 cross-version upgrade floor.
- Public install package: `daiying-cms-1.2.49-stable.zip`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.49>.

## 1.2.48 - 2026-09-10

- Published a legacy-verifier bridge update that delivers the collapsible admin sidebar runtime through `system/core/*` only.
- Avoided public asset and operational support file targets so sites still running older update validators can install the bridge cleanly.
- Kept Affiliate Hub trusted registry support in the built-in Core registry without requiring the root support registry file during the bridge update.
- Preserved the 1.2.0 cross-version upgrade floor.
- Public install package: `daiying-cms-1.2.48-stable.zip`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.48>.

## 1.2.47 - 2026-09-10

- Restored cross-version delivery of the admin sidebar collapse UI by ensuring admin CSS and JS are both treated as Core-owned operational support files.
- Repaired the release builder and parity gate so future exact Core update packages keep backend assets in lockstep with runtime update validation.
- Re-delivered the collapsible admin sidebar layout for sites that upgraded directly to 1.2.46 without receiving the 1.2.45 admin layout files.
- Preserved the 1.2.0 cross-version upgrade floor.
- Public install package: `daiying-cms-1.2.47-stable.zip`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.47>.

## 1.2.46 - 2026-09-10

- Added `official.affiliate-hub` to the trusted official plugin registry with the `affiliate_` table prefix and `affiliate` capability namespace.
- Restored official Marketplace install/upgrade compatibility for Affiliate Hub packages that declare `affiliate_` migrations.
- Added regression coverage proving registered Affiliate Hub packages can use `affiliate_` while unregistered official-like packages are still blocked from reserved prefixes.
- Preserved the official plugin database safety boundary and the 1.2.0 cross-version upgrade floor.
- Public install package: `daiying-cms-1.2.46-stable.zip`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.46>.

## 1.2.45 - 2026-09-10

- Added collapsible admin sidebar sections for the main dashboard, content, appearance, extensions, commerce, platform, Marketplace, and plugin-provided menu groups.
- Kept the current page group expanded automatically while remembering administrator collapse preferences in the browser.
- Fixed the admin security sidebar label so it displays `后台安全` instead of the internal icon name.
- Preserved the existing admin sidebar icon-only mode and long-page scrolling behavior.
- Preserved the 1.2.0 cross-version upgrade floor.
- Public install package: `daiying-cms-1.2.45-stable.zip`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.45>.

## 1.2.44 - 2026-09-10

- Fixed official Marketplace plugin installs so trusted official plugins can run migrations against table prefixes registered in the built-in official plugin registry.
- Restored the `official.commerce` Marketplace upgrade path for packages declaring the `commerce_` table prefix without weakening reserved-prefix protection for ordinary plugins.
- Added regression coverage for official Marketplace plugin migrations using trusted official table prefixes.
- Preserved the 1.2.0 cross-version upgrade floor.
- Public install package: `daiying-cms-1.2.44-stable.zip`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.44>.

## 1.2.43 - 2026-09-09

- Published a bridge Core update for sites whose existing update verifier does not yet allow backend public asset paths.
- Kept the Core runtime, exact update builder, release parity gate, and update server aligned on `public/assets/admin/admin.css` as an operational support file for future updates.
- The signed online update package intentionally avoids targeting `public/assets/admin/admin.css` directly so older sites can install the bridge before public admin assets are delivered by later Core updates.
- Preserved the 1.2.0 cross-version upgrade floor.
- Public install package: `daiying-cms-1.2.43-stable.zip`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.43>.

## 1.2.42 - 2026-09-09

- Added the shared admin stylesheet to the Core update operational-support allow-list so signed online updates can deliver backend layout fixes.
- Kept the 1.2.41 long-page scrolling fix and extension/media/theme grid clipping fix.
- Added a release contract check that requires `public/assets/admin/admin.css` to be included in exact Core update packages.
- Preserved the 1.2.0 cross-version upgrade floor.
- Public install package: `daiying-cms-1.2.42-stable.zip`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.42>.

## 1.2.41 - 2026-09-09

- Fixed the shared admin layout so long backend pages can scroll to the final control on desktop and mobile.
- Added bottom safe-area padding to admin content to keep final fields and buttons away from the browser edge.
- Kept the sidebar independently scrollable while preserving the sticky topbar and mobile natural scrolling.
- Fixed extension/media/theme card grids so plugin management and similar pages do not clip cards horizontally.
- Added an admin layout scroll contract test.
- Public install package: `daiying-cms-1.2.41-stable.zip`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.41>.

## 1.2.40 - 2026-09-09

- Added Passkey passwordless admin login for administrator accounts with registered Passkeys while preserving the existing password login path.
- Added an article/page editor "AI write with me" action that uses the Core site-level AI service.
- Added Commerce product-description AI drafting from administrator-provided product fields, with external product URLs treated as context only.
- Bumped the bundled `official.commerce` source to `0.1.0-alpha.16` for the product-description drafting workflow.
- Kept AI Provider configuration optional, API Keys masked/encrypted, and official update-server AI Review isolated from site AI settings.
- Preserved payment, order, inventory, fulfillment, signed-update, and 1.2.0 cross-version upgrade boundaries.
- Public install package: `daiying-cms-1.2.40-stable.zip`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.40>.

## 1.2.39 - 2026-09-09

- Added the Core notification center foundation for reusable admin notifications.
- Added admin notification UI, unread counts, read/archive operations, plugin notification contracts, dedupe support, action URL validation, and sensitive payload redaction.
- Added official.mail integration points for new-mail notifications without storing OAuth tokens or full message bodies in Core notifications.
- Preserved the 1.2.0 cross-version upgrade floor.
- Public install package: `daiying-cms-1.2.39-stable.zip`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.39>.

## 1.2.38 - 2026-09-09

- Fixed official Marketplace plugin installs and upgrades to run plugin-declared migrations before leaving the package installed.
- Added migration checksum validation, plugin-owned table-prefix checks, and rollback preservation for Marketplace plugin migration failures.
- Added an enable-time migration backfill for trusted official Marketplace plugins so plugins cannot become Enabled while declared tables are missing.
- Added regression coverage for Marketplace migration install, upgrade, checksum mismatch, rollback, and official.mail table creation.
- Preserved Core/plugin data, official update isolation, and the 1.2.0 cross-version upgrade floor.
- Public install package: `daiying-cms-1.2.38-stable.zip`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.38>.

## 1.2.37 - 2026-09-09

- Fixed post-switch Core update health checks to inspect the active release directory instead of stale root Core files.
- Fixed Site Health migration pending counts on upgraded sites whose migration table uses `migration_name`.
- Preserved rollback behavior, package integrity checks, and the 1.2.0 cross-version upgrade floor.
- Public install package: `daiying-cms-1.2.37-stable.zip`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.37>.

## 1.2.36 - 2026-09-09

- Fixed direct cross-version Core updates for older sites that cannot write root-level operational registry files during migrations.
- Marked the historical official plugin registry migration as deprecated for update-package required migration manifests.
- Preserved the built-in official plugin registry fallback, rollback behavior, package integrity checks, and the 1.2.0 cross-version upgrade floor.
- Public install package: `daiying-cms-1.2.36-stable.zip`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.36>.

## 1.2.35 - 2026-09-09

- Increased the Gemini test connection token budget so current Gemini models can return visible text instead of stopping at `MAX_TOKENS`.
- Kept the Gemini test connection deterministic with low temperature and safe diagnostics.
- Preserved the 1.2.0 cross-version upgrade floor and the existing AI public API.
- Public install package: `daiying-cms-1.2.35-stable.zip`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.35>.

## 1.2.34 - 2026-09-09

- Stabilized the Gemini test connection path with deterministic low-temperature test settings.
- Improved Gemini empty-response diagnostics by showing the safe Gemini finish reason when no text is returned.
- Preserved the 1.2.0 cross-version upgrade floor and the existing AI public API.
- Public install package: `daiying-cms-1.2.34-stable.zip`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.34>.

## 1.2.33 - 2026-09-09

- Updated the Google Gemini preset from the retired `gemini-2.5-flash` default to `gemini-3.6-flash`.
- Added a safe migration that updates only the obsolete Gemini default model while preserving existing encrypted API Keys and custom AI settings.
- Improved Gemini 404 diagnostics so administrators see the provider's safe model guidance instead of only a generic endpoint error.
- Accepted `models/...` Gemini model names without generating an invalid `models%2F...` request path.
- Removed PHP 8.5 `curl_close()` deprecation noise from AI provider HTTP clients.
- Preserved the 1.2.0 cross-version upgrade floor.
- Public install package: `daiying-cms-1.2.33-stable.zip`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.33>.

## 1.2.32 - 2026-09-09

- Restored the released `2026_09_07_000002_core_ai_settings` migration checksum so sites that already applied the 1.2.28/1.2.29 AI settings migration can continue direct Core updates.
- Added regression coverage for frozen migration checksums to prevent mutating already-published migrations.
- Preserved the 1.2.0 cross-version upgrade floor.
- Public install package: `daiying-cms-1.2.32-stable.zip`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.32>.

## 1.2.31 - 2026-09-08

- Restored the released `2026_09_07_000001_official_plugins_registry` migration checksum so sites that already applied the 1.2.25 registry migration can continue cross-version Core updates.
- Added a new `2026_09_08_000007_official_plugins_registry_sync` migration for best-effort official plugin registry synchronization without mutating the historical migration.
- Preserved the 1.2.0 cross-version upgrade floor.
- Public install package: `daiying-cms-1.2.31-stable.zip`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.31>.

## 1.2.30 - 2026-09-08

- Added AI Foundation V1 as a stable Core foundation layer for site-level AI reuse.
- Added AI Gateway, provider/model registry, usage ledger, quota policies, queue-backed AI jobs, AI Tool/Agent/Prompt registries, and AI audit records.
- Published AI API v1 contracts for plugins while preserving the existing global AI settings and encrypted API Key storage.
- Kept DeepSeek, OpenAI, Grok/xAI, Tencent Hunyuan, and custom providers on the shared OpenAI-compatible adapter; Gemini remains on the native Gemini adapter.
- Official update server and Marketplace AI Review remain isolated from site AI configuration.
- Added cross-version fixtures for `1.2.0` and `1.2.22`, plus RSA-compatible local update package support for old updater smoke tests.
- Public install package: `daiying-cms-1.2.30-stable.zip`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.30>.

## 1.2.29 - 2026-09-07

- Reissued the Global AI Core update with the migration manifest narrowed to the new AI settings migration.
- Keeps the complete Core file payload for cross-version file completeness while avoiding legacy migration replays on existing sites.
- Public install package: `daiying-cms-1.2.29-stable.zip`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.29>.

## 1.2.28 - 2026-09-07

- Added site-level Global AI Provider settings for CMS and plugin reuse.
- Added the `Cms\Core\Ai` service API and `PluginContext::ai()` runtime entry point.
- Added DeepSeek and OpenAI-compatible Provider support with masked API Key storage and safe test connection handling.
- Added cross-version AI settings migration defaults and regression coverage for upgrade/rollback compatibility.
- Public install package: `daiying-cms-1.2.28-stable.zip`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.28>.

## 1.2.27 - 2026-09-07

- Cleared stale, non-active Core release directories before preparing an update retry.
- Made the official plugin registry migration best-effort when the root `system/` directory is not writable by the PHP process; runtime trust still comes from the built-in registry fallback.
- Preserved the 1.2.26 Stripe Checkout URL compatibility fix.
- Public install package: `daiying-cms-1.2.27-stable.zip`.
- SHA-256: `bd70bcab0b6700c521835af319b31c34847a158fe0168b4cba965531ecbc0eb1`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.27>.

## 1.2.26 - 2026-09-07

- Allowed official Stripe Checkout Session URLs using `https://checkout.stripe.com/pay/cs_...` in addition to the existing `https://checkout.stripe.com/c/pay/cs_...` form.
- Preserved Stripe redirect safety checks for HTTPS, official host, default port, userinfo rejection, lookalike host rejection, and secret-looking query or fragment data.
- Public install package: `daiying-cms-1.2.26-stable.zip`.
- SHA-256: `3c4d5ef19f4b5658c7156c2b7f369054691714f3d84efcd8022dffa232c04ed4`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.26>.

## 1.2.25 - 2026-09-07

- Added `official.commerce` to the built-in official plugin registry fallback so trusted bundled Commerce installs are recognized even when older sites have an outdated root registry file.
- Allowed `system/official-plugins.php` as a signed Core operational support file for future Core update packages.
- Public install package: `daiying-cms-1.2.25-stable.zip`.
- SHA-256: `95d22a6c5636e3be63153789f41531abc81cb745bf8f5616c00cf122fd3b1986`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.25>.

## 1.2.24 - 2026-09-06

- Released `Daiying CMS 1.2.24` as the latest stable GitHub release.
- Public install package: `daiying-cms-1.2.24-stable.zip`.
- SHA-256: `689ecb05b0a461bc5cdc5393589baf9eac8fdf2bb3c1b75e7e4b159e609b79ee`.
- Release URL: <https://github.com/daixingwei920/daiying-cms/releases/tag/v1.2.24>.

## Previous Tags

The local repository also contains previous tags including:

- `v1.2.19`
- `v1.2.18`
- `v1.2.17`
- `v1.2.16`
- `v1.2.12`
- `v1.2.11`
- `v1.2.8`
- `v1.2.4`

Use GitHub Releases for public download artifacts.

## Product retirement — 2026-10-09 (development candidate)

- DAIYING_NOVEL = RETIRED: stop novel theme/collector maintenance and exclude new installer distributions; preserve historical source, installed assets, trust records and licenses.
- Remove only novel assertions from the shared productization gate; retain video assertions and shared infrastructure tests. Archive product-only novel tests outside the active Core suite.

- Owner also retires `daiying-video` and `official.video-collector`; exclude new installer distributions, archive product-only acceptance tests and preserve legacy trust/source/assets.

## Official mail notification contract — 1.2.82-rc1 testing

- Correct isolated mail test setup to include the existing notification recipient migration; preserve the four original notification assertions. Verify distinct events, encoded local links, safe metadata, failure fallback, route authentication, capabilities and CSRF without live provider calls. No runtime mail/Core changes.
