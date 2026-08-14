# Installation and settings – click guide

Step-by-step guide for site administrators setting up the **ZSK Newsletter** plugin (`local_zsk_local_newsletter`).

| | |
|---|---|
| **Version** | 1.1.0 (`version.php`) |
| **Moodle** | 4.1 or later (4.4+ recommended) |
| **Interface languages** | German, English, Spanish, Russian, Portuguese, French, Italian |

Further documentation:

- [Administrator guide (reference)](help.php?doc=admin) – full feature description
- [Recipient guide](help.php?doc=user) – opt-out and notes for users

---

## Part 1: Installing the plugin

### Step 1 – Upload files

1. Copy the folder **`zsk_local_newsletter`** to `moodle/local/zsk_local_newsletter/`.
2. The folder name must be exactly **`zsk_local_newsletter`** (not `local_newsletter` or `newsletter`).

### Step 2 – Run the upgrade

1. Log in as **administrator**.
2. Open **Site administration** (gear icon, top right).
3. Click **Notifications** – Moodle detects the new plugin.
4. Confirm the upgrade until installation completes.

### Step 3 – Purge caches

1. **Site administration → Development → Purge all caches**.
2. Confirm **Purge all caches**.

### Step 4 – Check prerequisites

| Check | Where |
|-------|--------|
| **Cron running** | Server: run `php admin/cli/cron.php` regularly (every 5–15 min.) |
| **SMTP configured** | **Site administration → Server → Email → Outgoing mail configuration** |
| **No test mode** | `$CFG->noemailever` must not be active |

### Step 5 – Verify the plugin menu

After installation, **Site administration** shows the **ZSK Newsletter** category with:

- Overview
- Compose newsletter
- Manage e-mail footers
- Manage newsletter access
- Settings

Authorised users also see **Newsletter** in the **top navigation bar**.

---

## Part 2: Initial setup (recommended order)

### Step 1 – Enable or disable e-mail delivery

1. **Site administration → ZSK Newsletter → Settings**  
   Direct URL: `/admin/settings.php?section=local_zsk_local_newsletter`
2. Section **E-mail delivery**:
3. **Enable e-mail delivery**:
   - **Yes** on production systems
   - **No** on test systems with real user data (prevents mass mailings)
4. Click **Save changes** at the bottom.

### Step 2 – Navigation and access

In the same settings form, section **Navigation and access**:

| Setting | Recommendation |
|---------|------------------|
| **Show entry in navigation** | Yes |
| **Navigation: access control** | Allowlisted users only (recommended) |
| **Sending: access control** | Allowlisted users only (recommended) |

Save.

### Step 3 – Assign authorised users

1. Click **Newsletter** in the top navigation **or**  
   **Site administration → ZSK Newsletter → Manage newsletter access**
2. URL: `/local/zsk_local_newsletter/manageaccess.php`
3. Maintain two lists:

| List | Who may … |
|------|-----------|
| **Navigation visible** | See menu entry, open overview and help |
| **Send newsletters** | Compose, manage footers, send |

4. Search users via autocomplete and add them.
5. Click **Save**.

> Site administrators **always** have both permissions regardless of the lists.

### Step 4 – Create an e-mail footer (optional, recommended)

1. **Newsletter → Manage e-mail footers**  
   URL: `/local/zsk_local_newsletter/footers.php`
2. **Add / edit footer**:
   - Enter a **Name** (internal label)
   - Enter **Footer (HTML)**
   - Optionally **Footer (plain text)**
   - Placeholders: `{sitename}`, `{siteurl}`
3. **Save**

> Pasted images are not supported. Embed logos via `<img src="https://…">` with a public URL.

### Step 5 – Test send

1. **Newsletter → Compose newsletter**  
   URL: `/local/zsk_local_newsletter/compose.php`
2. Enter a short **Subject** and **Message**.
3. Optionally choose **Insert footer**.
4. Click **Send test to me** – you receive one e-mail immediately (subject prefix `[Test]`).
5. Check the e-mail: layout, footer, **Unsubscribe from newsletter** link.

### Step 6 – Configure the weekly digest (optional)

Return to **Site administration → ZSK Newsletter → Settings**, section **Weekly “New content” digest**:

| Setting | Description |
|---------|-------------|
| **Enable automatic weekly digest** | On/off |
| **Weekday** | e.g. Monday |
| **Hour** | e.g. 08:00 (server timezone!) |
| **Subject template** | e.g. `New content on {sitename}` |
| **Footer for digest** | Optional from dropdown |
| **Include / exclude** | Optional, same logic as manual send |

**Last digest run** is shown in settings – check after the first cron run.

> The digest is sent only when **new content** was found since the last run. Optional: events from `local_zsk_termine` (Pro).

Save.

---

## Part 3: Settings page – all fields

**Path:** Site administration → ZSK Newsletter → **Settings**

Fields appear in this order:

### E-mail delivery

- **Enable e-mail delivery** – master switch for all plugin e-mails

### Navigation and access

- **Show entry in navigation**
- **Navigation: access control**
- **Sending: access control**

### Weekly digest

- **Enable automatic weekly digest**
- **Last digest run** (display only)
- **Weekday** / **Hour**
- **Subject template**
- **Footer for digest**
- **Include** / **Exclude** (e-mail filters)

---

## Part 4: Go-live checklist

- [ ] Plugin installed and upgrade completed
- [ ] Cron active
- [ ] SMTP works (test e-mail successful)
- [ ] E-mail delivery **enabled** on production
- [ ] Authorised users added to allowlists
- [ ] Footer created and checked in test
- [ ] Opt-out link tested in test e-mail
- [ ] Optional: digest schedule and filters set
- [ ] On test system: e-mail delivery **disabled**

---

*Silvio Kuhn – die-schulungsexperten.de*
