# Core 1.2.110 bounded plugin snapshot lookup (candidate)

Core 1.2.109 remains the previously published stable baseline. This candidate adds two read-only SDK methods and preserves the existing complete-history `all()` contract. No migration, authentication, payment, scheduler, permissions, or production settings change. The paired novel plugin 1.0.16 uses newest-only lookups for TXT import history and selects one batch by its exact key. Older Core versions use the existing fallback and are not represented as fixing the memory problem.

The isolated admin route was tested with 4,603 synthetic historical rows (~99.3 MB; 98 batches), 341 chapters, PHP 8.3 and 8.5 at 128 MiB. Peak 8 MiB on both; larger 119.6 MB history reproduces exhaustion on old Core and passes on the candidate. Source and native publication gates remain distinct; no official package or production deployment is claimed by this document. No history is pruned.
