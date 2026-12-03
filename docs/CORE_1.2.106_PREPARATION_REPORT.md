# Core 1.2.106 preparation

The scheduler binds the same UTC time separately for the due-time and lease-expiry checks. This fixes `SQLSTATE[HY093]` on native MySQL PDO prepares. The scheduler API, task cadence, lease predicate, and schema have no changes.

The isolated candidate passed native scheduler regressions. The AI Operator 2.0.1 candidate passed normal upgrade and two installer rollback cases from the signed 2.0.0 package on SQLite and MySQL, on PHP 8.3 and 8.5. That evidence uses local test installation authorization for the independent plugin.

Core 1.2.106 remains an unpublished candidate. Formal exact-main Release Gate, private signing, and signed Core upgrade, rollback, and retry have separate acceptance evidence. The governed knowledge projection pins reviewed candidate source and preserves the published Core 1.2.105 evidence. No production knowledge import or deployment is included.
