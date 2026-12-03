# Core 1.2.105 preparation

PR #117 repairs the native plugin installer homepage lifecycle. Disabling a selected plugin restores the previous homepage and pauses its lease. Re-enabling resumes only if the administrator has not changed the homepage. Code uninstall and permanent purge restore the previous homepage and remove the lease. The additive homepage migration already exists; this release adds no migration or public API.

The focused installer, homepage, scheduler, plugin enable, market lock and Core preflight subset checks passed locally. A copy of the Slingshot cms.22 isolated database confirmed immediate homepage restoration on native disable and lease deletion with preserved plugin data on native uninstall. Re-enable on that copy was blocked by its expired isolated test trust grant and is not a PASS.

Formal Core Release Gate, signing, signed upgrade/rollback, publication and independent Slingshot cms.24 installation remain separate gates. No production website upgrade is included.
