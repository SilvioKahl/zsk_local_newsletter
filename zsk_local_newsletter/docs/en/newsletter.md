# Newsletter – administrator guide

This guide describes the **ZSK Newsletter** plugin (`local_zsk_local_newsletter`) for manual mailings and the weekly “New content” digest.

| | |
|---|---|
| **Frankenstyle** | `local_zsk_local_newsletter` |
| **Server path** | `moodle/local/zsk_local_newsletter/` |
| **Current version** | 1.1.0 (see plugin `version.php`, build 2025060613) |
| **Moodle** | 4.1 or later (4.4+ recommended) |
| **Interface languages** | German, English, Spanish, Russian, Portuguese, French, Italian |

### Further guides

| Guide | Audience | Link |
|-------|----------|------|
| **Installation and settings** | Administrators (click guide) | [installation-settings.md](help.php?doc=installation) |
| **Guide for recipients** | Users without admin rights | [user-guide.md](help.php?doc=user) |
| **This reference** | Administrators (full) | [newsletter.md](help.php?doc=admin) |

---

## 1. Installing the plugin

> **Click guide:** Step-by-step under [Installation and settings](help.php?doc=installation).

1. Copy the folder **`zsk_local_newsletter`** to `moodle/local/zsk_local_newsletter/` (not `local_newsletter`, not `newsletter` alone).
2. Log in as administrator.
3. Open **Site administration → Notifications** and run the upgrade.
4. **Site administration → Development → Purge all caches**.
5. Ensure **cron** is running on the server (required for batch sending and the weekly digest).
6. Test e-mail delivery in Moodle (SMTP configured, no “suppress e-mail” test mode).

**Entry point (top navigation):** **Newsletter** – visible only to authorised users.

Alternatively: **Site administration → ZSK Newsletter** or `/local/zsk_local_newsletter/index.php`

### Submitting to moodle.org

You only need **one** plugin entry:

| Field | Value |
|-------|--------|
| Plugin type | `local` |
| Frankenstyle | `local_zsk_local_newsletter` |
| ZIP contents | Folder `zsk_local_newsletter/` with `version.php`, `README.md`, `lang/en/local_zsk_local_newsletter.php` |

No additional plugins, no bridge under `mod/`.

### Migration from `local_newsletter`

Legacy plugin with component `local_newsletter` (folder often `local/newsletter/`). On first upgrade to the new version, data is copied automatically **if the old plugin is still installed**. See `docs/MIGRATION.md`.

---

## 2. Controlling access (navigation & sending)

**Path:** Newsletter → **Manage newsletter access**  
**URL:** `/local/zsk_local_newsletter/manageaccess.php`

| List | Meaning |
|------|---------|
| **Navigation visible** | Top menu entry + overview/help |
| **Send newsletters** | Compose, footers, send |

Site administrators **always** have both permissions.

**Settings:** Site administration → ZSK Newsletter → **Settings**

| Setting | Description |
|---------|-------------|
| **Show entry in navigation** | Master switch for the menu item |
| **Navigation: access control** | Allowlist only (recommended) or also roles with `local/zsk_local_newsletter:view` |
| **Sending: access control** | Allowlist only or also roles with `local/zsk_local_newsletter:send` |

### Capabilities (roles)

| Capability | Meaning |
|------------|---------|
| `local/zsk_local_newsletter:view` | Overview and help |
| `local/zsk_local_newsletter:send` | Compose and send |
| `local/zsk_local_newsletter:manage` | Manage access lists |

Default: manager role. Additionally or instead, use allowlists under **Manage newsletter access**.

---

## 3. E-mail delivery (master switch)

> The settings page shows sections in this order: **E-mail delivery → Navigation and access → Digest**.

**Path:** Site administration → ZSK Newsletter → **Settings** → **E-mail delivery** section

| Setting | Description |
|---------|-------------|
| **Enable e-mail delivery** | On/off for **all** outbound mail from this plugin |

When disabled: no manual send, no test mail, no weekly digest – not even via cron. Compose and settings remain usable.

**Recommendation:** Disable on test systems with mirrored user data.

---

## 4. Composing a newsletter

**Path:** Newsletter → **Compose newsletter**  
**URL:** `/local/zsk_local_newsletter/compose.php`

| Field | Description |
|-------|-------------|
| **Subject** | E-mail subject line |
| **Message** | Content (HTML editor) |
| **Insert footer** | Optionally append a predefined footer |
| **Include** | One substring per line (OR) |
| **Exclude** | One substring per line (OR) |

### Filter logic

1. Base set: all active users with a valid e-mail address, not opted out
2. **Exclude first:** if the e-mail contains any exclude substring → no send
3. **Then include:** if include lines exist, the e-mail must match **at least one** include substring
4. **No include lines** → all remaining users (after exclude)

**Examples:**

- Include only `smith` → only addresses containing “smith”
- Exclude `@example.com` → no addresses containing “@example.com”
- Both: exclude `@example.com` first, then only smith addresses remain

Matching is **case-insensitive**.

### Buttons

| Action | Effect |
|--------|--------|
| **Count recipients** | Shows how many users match the filters (no send) |
| **Send test to me** | Sends **one e-mail immediately to you** (filters ignored); subject prefixed with `[Test]` |
| **Send newsletter** | Queues send to all filtered recipients (batches of 50) |

---

## 5. E-mail footers

**Path:** Newsletter → **Manage e-mail footers**  
**URL:** `/local/zsk_local_newsletter/footers.php`

- Create any number of footers (HTML + optional plain text)
- Placeholders: `{sitename}`, `{siteurl}`
- Select in the compose form dropdown

---

## 6. Opt-out (unsubscribe)

> **Click guide for recipients:** [Guide for recipients](help.php?doc=user)

Every newsletter e-mail includes an **“Unsubscribe from newsletter”** link at the bottom.

- Link is individually signed per user
- Unsubscribe works without logging in
- Opted-out users receive neither manual newsletters nor the weekly digest

Opt-outs are stored in `local_zsk_local_newsletter_optout`. Links from older mails of the legacy `local_newsletter` plugin remain valid.

---

## 7. Weekly digest “New content”

**Path:** Site administration → ZSK Newsletter → **Settings** → **Digest** section

| Setting | Description |
|---------|-------------|
| **Enable automatic weekly digest** | On/off |
| **Weekday / hour** | When to send (cron checks hourly) |
| **Last digest run** | Status display in settings |
| **Subject template** | e.g. `New content on {sitename}` |
| **Footer for digest** | Optional |
| **Include / exclude** | Same logic as manual newsletter |

### Digest content

Site-wide **visible** new content since the last run:

- new courses
- new forums (`forum` module)
- new forum posts (discussion starters)
- **new events** (plugin `local_zsk_termine`, **Pro**): upcoming events with `timecreated` since the last digest run

All recipients receive the **same** content block (not personalised by enrolment).

If **nothing new** was found since the last run, **no** digest is sent (`lastrun` is still updated).

### Digest not arriving – diagnosis

The digest has **several filters**. Task logs may show “success” even when **no e-mail** was sent.

| Stage | Typical cause |
|-------|----------------|
| 1 | **E-mail delivery disabled** (`email_delivery_enabled`) |
| 2 | **Digest disabled** (`digest_enabled`) |
| 3 | **Wrong time** – task runs hourly, sends only on configured **weekday + hour** (server timezone) |
| 4 | **No new content** since `lastrun` |
| 5 | **No recipients** (include filter too narrow, opt-out, all suspended) |
| 6 | **Cron** did not process `send_batch` |
| 7 | **noemailever** / SMTP |

**CLI diagnosis:**

```bash
cd /var/www/html/moodle
php local/zsk_local_newsletter/cli/digest_debug.php --force
```

With send (test):

```bash
php local/zsk_local_newsletter/cli/digest_debug.php --force --send
php admin/cli/cron.php
```

`--force` ignores weekday/hour. Without `--send`, analysis only.

---

## 8. Technical notes

- **Layout:** Newsletter pages do **not** show course tiles (dedicated page area, layout `report`).
- **Sending:** Asynchronous via ad-hoc tasks (`local_zsk_local_newsletter\task\send_batch`), batches of 50 recipients; large mailings may take minutes.
- **Cron:** Must run regularly (`php admin/cli/cron.php`); without cron, tasks stay queued.
- **SMTP:** Misconfiguration causes failed test sends.
- **Dependencies:** No other plugin required. Optional: `local_zsk_termine` for events in the digest.

---

## 9. Failed send tasks (`Send batch`)

If Moodle reports failed **`Send batch`** ad-hoc tasks:

### Typical signs

| Sign | Meaning |
|------|---------|
| Duration **0 seconds** | Usually a PHP error at task start (not SMTP timeout) |
| Several task IDs in a row | One newsletter split into multiple batches |
| **Fail delay** 1 day | Moodle retries automatically later |

### Task logs ≠ queue

| Location | What it is | Delete? |
|----------|------------|---------|
| **Task logs** | History of past runs | Usually **no** per-row delete |
| **Ad-hoc tasks** | Pending / retry jobs | Delete failed newsletter batches **here** |

### Steps

1. **Keep plugin up to date** (robust batch sending from version 2025052905)
2. Read **task logs** for the error message
3. **Clear the queue** after fixing:
   - **Site administration → Server → Tasks → Ad hoc tasks**  
     URL: `/admin/tool/task/adhoctasks.php`
   - Open class **`local_zsk_local_newsletter\task\send_batch`**
   - **Delete** failed entries
4. **Resend the newsletter** if batches never completed
5. Check **SMTP** if tasks run for a while then fail

### Server (SSH, optional)

```bash
cd /var/www/html/moodle
php admin/cli/adhoc_task.php --list
grep -i "send_batch\|local_zsk_local_newsletter" /var/www/html/moodle/moodledata/error.log | tail -30
```

---

## 10. Checklist before the first live send

1. **Enable e-mail delivery** (except on test systems)
2. Create and test a footer
3. **Send test to me** – check layout and opt-out link
4. **Count recipients** – is the number plausible?
5. Only then **Send newsletter**

---

## 11. URLs (quick reference)

| Page | URL |
|------|-----|
| Overview | `/local/zsk_local_newsletter/index.php` |
| Manage access | `/local/zsk_local_newsletter/manageaccess.php` |
| Compose | `/local/zsk_local_newsletter/compose.php` |
| Footers | `/local/zsk_local_newsletter/footers.php` |
| Settings | `/admin/settings.php?section=local_zsk_local_newsletter` |
| Help (administrator) | `/local/zsk_local_newsletter/help.php` |
| Installation & settings | `/local/zsk_local_newsletter/help.php?doc=installation` |
| Guide for recipients | `/local/zsk_local_newsletter/help.php?doc=user` |
| Unsubscribe | `/local/zsk_local_newsletter/unsubscribe.php?token=…` |

---

*Silvio Kuhn – die-schulungsexperten.de*
