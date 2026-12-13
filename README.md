# AdamSmartSearchUI

<p align="center">
  <img src="Public/img/smartsearchui.png" width="180" alt="AdamSmartSearchUI module icon">
</p>

<p align="center">
  Enhanced unified conversation search for FreeScout.
</p>

<p align="center">
  <strong>Version 2.8.7</strong> ·
  <a href="https://adamcoffeeoverflow.com">AdamCoffeeOverflow</a> ·
  AGPL-3.0
</p>

## Overview

AdamSmartSearchUI adds an always-visible navbar search and a dedicated Smart Search workspace without modifying FreeScout core files.

Version 2.8.2 is the FreeScout 1.8.233 compatibility and source-reverification release. The 2.8.0 security, privacy, search-bound, wildcard, throttling, and bulk-truthfulness hardening remains intact; the FreeScout contracts used by Smart Search were rechecked against the exact 1.8.233 source before this release.

## Advanced Search access (2.8.7)

- The original desktop and mobile search bars stay unchanged; there is no additional Advanced button.
- Focus the search field and select **Advanced Search** at the top of the suggestions dropdown to open the full workspace, with or without a query. The shortcut remains visible even when there are no recent searches or suggestions.
- `Ctrl+Shift+F` / `Cmd+Shift+F` opens the workspace from non-editable areas when the browser delivers the shortcut. The native quick-search keyboard shortcut remains unchanged.
- Normal quick search retains exact-ticket redirects; explicit Advanced Search stays in the workspace for numeric queries too.
- English and French labels, native appearance styling, no migration or authorization changes.

## Advanced workspace redesign (2.8.7)

- Larger search input with a reset-all action; common filters are immediately visible, with folder, custom field and message-content options grouped under More filters.
- Applied filter chips can be removed individually; Clear filters preserves the search query. Results show mailbox names, page indicators, sorting and useful empty states.
- Mailbox changes reset dependent selections; stale field responses are ignored and content search availability updates when selecting a custom field.
- Responsive native-theme styling, translated labels and accessible form controls. Existing bulk actions and search visibility rules remain unchanged.

## Screenshots

### Always-visible navbar search

<img width="477" height="68" alt="AdamSmartSearchUI navbar search" src="https://github.com/user-attachments/assets/ac5b5581-0166-45cd-8414-817c7226ea3c">

### Smart Search workspace

<img width="1536" height="1024" alt="AdamSmartSearchUI search workspace" src="https://github.com/user-attachments/assets/2e2e291e-b1b0-4872-b723-0a74ed7a431a">

### Suggestions and recent searches

<img width="468" height="255" alt="AdamSmartSearchUI suggestions dropdown" src="https://github.com/user-attachments/assets/edbad90f-f7fb-4765-9287-bfb79d48d263">

## Features

- Conversation ID, number, subject, and preview search
- Customer name, email, and phone search
- Optional Custom Fields search
- Optional message, reply, and internal-note search
- Mailbox, status, folder, and assignee filters
- Deleted-conversation display
- Always-visible navbar search with suggestions
- Page-based bulk assignment, status, and internal-note actions
- Responsive desktop and mobile interface
- English and French translations

## What changed in 2.8.1

- Reverified Smart Search against FreeScout 1.8.233 (`9492779dfc83fde23073f7faa7d0d44700581f15`)
- Confirmed assigned-only core search still enforces `conversations.user_id = current user`
- Confirmed FreeScout's `sqlEscapeLike()` contract, route throttling, CSRF/CSP web middleware, layout asset hooks, assignee lookup, conversation-number helper, and bulk save/event ordering remain compatible
- Preserved all 2.8.0 authorization, privacy, wildcard, pagination, throttling, invalid-ID, and post-commit truthfulness protections
- No database schema change and no new migration

## 2.8.0 hardening retained

- Matched the prior FreeScout 1.8.232 assigned-only search authorization exactly (`conversations.user_id = current user`)
- Prevented `%` and `_` from acting as implicit SQL wildcards in user search text
- Added maximum query-length and deep-page bounds
- Added authenticated throttling to the search workspace, suggestions, custom-field metadata, recent metadata, and bulk mutation endpoints
- Made bulk assignment/status/note outcomes truthful when persistence succeeds but a later hook/event fails
- Added developer diagnostics for post-save bulk side-effect failures without logging exception messages, SQL, bindings, customer text, or message content
- Scoped recent-search localStorage to the authenticated user and removed the old browser-global history keys
- Preserved PostgreSQL-safe numeric normalization and the existing invalid/undefined ID defenses
- Streamlined the public release package while preserving all runtime files and user-facing documentation
- No new database migration; the existing optional `(mailbox_id, updated_at)` index migration is unchanged

## Compatibility

- FreeScout 1.8.255 native search and appearance integration: uses the core desktop and mobile search forms while retaining Smart Search routing, suggestions and recent searches. Core quick links are removed only when Smart Search takes over the native forms. The legacy navbar fallback remains available on earlier layouts. Source checked; live FreeScout verification pending.

- FreeScout 1.8.233 target baseline (`9492779dfc83fde23073f7faa7d0d44700581f15`)
- PHP 7.1-compatible syntax
- Laravel 5.5-compatible APIs
- Bootstrap 3 and jQuery
- Custom Fields module optional

No FreeScout core files are modified.

## Installation

1. Download and extract the release archive.
2. Upload the `AdamSmartSearchUI` folder to:

   ```text
   Modules/AdamSmartSearchUI
   ```

3. Activate the module under **Manage → Modules**.
4. Clear caches if required:

   ```bash
   php artisan freescout:build
   php artisan freescout:module-build
   php artisan view:clear
   php artisan cache:clear
   php artisan config:clear
   ```

The module can also be updated from **Manage → Modules** when an update is available.

## UpdateGuard

[Modules Updates Guard](https://github.com/00MY00/UpdateGuard) can verify this module without a custom integration.

The read-only installation/integration health check is registered as `adamsmartsearchui:health` (`healthCommand` in `module.json`):

```bash
php artisan adamsmartsearchui:health
php artisan adamsmartsearchui:health --json
```

Exit code 0 means healthy. Exit code 1 means unhealthy. The check does not write, migrate, or contact the network. It confirms the module files, classes, views, routes, a read of `conversations`, and the readability of published CSS/JS files. This verifies installation and integration wiring only; it does not execute searches, validate search results, or exercise bulk-action functionality.

Release archives are checked with `SHA256SUMS` (`sha256sumsUrl`), in `sha256sum` form:

```text
<64 hex>  AdamSmartSearchUI.zip
```

### Release procedure

1. Create a draft release and attach the final `AdamSmartSearchUI.zip`.
2. Publish the release and confirm the SHA256SUMS workflow succeeds.
3. Confirm `SHA256SUMS` is attached to the same release.

If the ZIP was attached after publication or the workflow failed, open Actions → Publish SHA256SUMS → Run workflow and enter the exact release tag. Matching existing checksums are left unchanged; mismatches fail without replacing assets. Never replace a published ZIP or checksum; publish a new version if correction is needed.

## Support

- Website: [adamcoffeeoverflow.com](https://adamcoffeeoverflow.com)
- Releases: [GitHub releases](https://github.com/AdamCoffeeOverflow/freescout-Adam-Smart-SearchUI/releases)
- Issues: [GitHub issues](https://github.com/AdamCoffeeOverflow/freescout-Adam-Smart-SearchUI/issues)

## License

AdamSmartSearchUI is released under the [GNU Affero General Public License v3.0](LICENSE).
