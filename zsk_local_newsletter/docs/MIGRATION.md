# Migration: `local_newsletter` → `local_zsk_local_newsletter`

## Recommended order (keeps data)

1. **Upload** `local/zsk_local_newsletter/` to the server (keep `local/newsletter/` installed).
2. **Site administration → Notifications** – install the new plugin.
3. Confirm footers, allowlists, opt-outs and settings in the new plugin.
4. **Deactivate or uninstall** `local_newsletter` only after verification.
5. **Purge all caches**.
6. Test compose, test send, and unsubscribe links.

On first upgrade to version `2025060600`, data is copied automatically from the legacy tables and configuration **if `local_newsletter` is still present**.

## If you already uninstalled `local_newsletter`

The legacy database tables were removed. Automatic migration is **no longer possible**. Restore from a database backup or re-enter footers, access lists and settings manually.

Unsubscribe links in **already sent** e-mails from the old plugin remain valid (legacy token support is built in).

## Capabilities

| Legacy | New |
|--------|-----|
| `local/newsletter:view` | `local/zsk_local_newsletter:view` |
| `local/newsletter:send` | `local/zsk_local_newsletter:send` |
| `local/newsletter:manage` | `local/zsk_local_newsletter:manage` |

If you used **capability-based** access (not only allowlists), review role permissions after migration.

## Cron

No change required – the scheduled task runs under the new component name after upgrade.
