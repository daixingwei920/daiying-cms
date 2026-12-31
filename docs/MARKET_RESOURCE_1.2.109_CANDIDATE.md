# Core 1.2.109 market resource delivery (candidate)

Status: local candidate, not a formal Core release. Existing published Core 1.2.108 remains the official baseline until its successor completes release gates.

- Market ordinary package/upload and independent resources use 500,000,000 bytes (decimal MB) as the application cap. The web/PHP transport must allow multipart headroom above that cap. Large executable source keeps normal review and resource constraints; this does not waive review or package rules.
- Ordinary market package download and installed package digest verification/extraction use bounded streaming; prior authorization, package and per-file identity checks remain. Local upload scanning has distinct per-entry memory limits, and is not a claim that any executable file of any size can be reviewed in 128 MiB.
- Resource attachments are version-bound, independently reviewed, signed descriptors and are privately retrieved under the existing buyer entitlement. They do not install executable plugin/theme code. Legacy releases with no attachment continue using the original protocol. Required resource products are not advertised as complete to clients that do not support the resource protocol.
- Existing Core/SDK contracts stay; no Core database migration is added by the candidate. Server resource tables are separate market service implementation. Formal Core signing, signed installation/upgrade/rollback, native compatibility and actual purchase/download evidence are separate gates.

Knowledge status: this records candidate contract and validation scope, not deployed Core or user-facing official availability. The unified product knowledge exports retain the current officially released Core baseline until a verified official release; no index or production consumer changes were made.
