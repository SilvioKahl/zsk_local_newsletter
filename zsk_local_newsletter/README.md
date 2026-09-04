# ZSK Newsletter (`local_zsk_local_newsletter`)

Site-wide newsletter tool for Moodle: manual mailings to filtered user groups, reusable e-mail footers, required opt-in with login consent popup, opt-out links, and an optional weekly digest of new courses and forum activity.

## Requirements

- Moodle 4.1 or later (4.4+ recommended for navigation hooks)
- PHP 8.1–8.3 (aligned with supported Moodle releases)
- Moodle cron enabled (required for sending and weekly digest)
- No other plugins required

## Installation

1. Copy the folder `zsk_local_newsletter` into `moodle/local/`.
2. Log in as administrator and open **Site administration → Notifications**.
3. Configure the plugin under **Site administration → Newsletter** (admin category).

## Main features

- Navigation entry for authorised users
- Compose newsletters (subject, headline, body) into a chosen HTML design theme
- Multiple design themes with drag-and-drop builder (blocks → table HTML)
- CID embedding of logo/body images in outgoing mail (or public pluginfile URLs)
- Image upload in the content editor
- Reusable footers with placeholders `{sitename}`, `{siteurl}`
- Per-user double opt-in (confirmation e-mail) and opt-out with signed unsubscribe links
- Profile page link for self-service newsletter preferences
- Login consent popup for users who have not yet chosen
- Admin recipient management (search, status filter, block/unblock)
- Subscribe page at `/local/zsk_local_newsletter/subscribe.php`
- Access control via allowlists and/or capabilities
- Optional weekly digest (new courses, forums, posts)
- Asynchronous sending via ad-hoc tasks (batches of 50)

## URLs

| Page | Path |
|------|------|
| Overview | `/local/zsk_local_newsletter/index.php` |
| Compose | `/local/zsk_local_newsletter/compose.php` |
| Design mask | `/local/zsk_local_newsletter/design.php` |
| Footers | `/local/zsk_local_newsletter/footers.php` |
| Manage access | `/local/zsk_local_newsletter/manageaccess.php` |
| Manage recipients | `/local/zsk_local_newsletter/manage_recipients.php` |
| Help | `/local/zsk_local_newsletter/help.php` |
| Subscribe / preferences | `/local/zsk_local_newsletter/subscribe.php` |
| Confirm double opt-in | `/local/zsk_local_newsletter/confirm.php` |
| Unsubscribe | `/local/zsk_local_newsletter/unsubscribe.php` |

## Migration from `local_newsletter`

See [docs/MIGRATION.md](docs/MIGRATION.md).

## License

GNU GPL v3 or later. See [LICENSE](LICENSE).

## Author

Silvio Kuhn
