<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Library functions for local_zsk_local_newsletter.
 *
 * @package    local_zsk_local_newsletter
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
defined('MOODLE_INTERNAL') || die();

/**
 * Extend navigation (legacy Moodle &lt; 4.4).
 *
 * @param global_navigation $navigation
 */
function local_zsk_local_newsletter_extend_navigation(global_navigation $navigation): void {
    if (!local_zsk_local_newsletter_should_show_navigation()) {
        return;
    }

    if (class_exists(\core\hook\navigation\primary_extend::class)) {
        return;
    }

    if ($navigation->find('local_zsk_local_newsletter', navigation_node::TYPE_CUSTOM)) {
        return;
    }

    $node = navigation_node::create(
        get_string('pluginname', 'local_zsk_local_newsletter'),
        new moodle_url('/local/zsk_local_newsletter/index.php'),
        navigation_node::TYPE_CUSTOM,
        null,
        'local_zsk_local_newsletter',
        local_zsk_local_newsletter_get_navigation_pix_icon()
    );
    $node->showinflatnavigation = true;
    $navigation->add_node($node);
}

/**
 * @return pix_icon
 */
function local_zsk_local_newsletter_get_navigation_pix_icon(): pix_icon {
    return new pix_icon('i/email', '');
}

/**
 * Whether outbound e-mails may be sent (master switch for test systems).
 *
 * @return bool
 */
function local_zsk_local_newsletter_email_delivery_enabled(): bool {
    $enabled = get_config('local_zsk_local_newsletter', 'email_delivery_enabled');
    if ($enabled === false || $enabled === null || $enabled === '') {
        return true;
    }
    return (bool) $enabled;
}

/**
 * Whether the newsletter link should appear in the top navigation.
 *
 * @return bool
 */
function local_zsk_local_newsletter_should_show_navigation(): bool {
    $shownav = get_config('local_zsk_local_newsletter', 'shownavigation');
    if ($shownav === false || $shownav === null || $shownav === '') {
        $shownav = 1;
    }
    if ((string) $shownav === '0') {
        return false;
    }

    if (!isloggedin() || isguestuser()) {
        return false;
    }

    return local_zsk_local_newsletter_user_can_view_nav();
}

/**
 * May the user see the navigation entry and overview/help?
 *
 * @param int|null $userid
 * @return bool
 */
function local_zsk_local_newsletter_user_can_view_nav(?int $userid = null): bool {
    global $USER, $DB;

    $userid = $userid ?? (int) $USER->id;

    if (is_siteadmin($userid)) {
        return true;
    }

    if (local_zsk_local_newsletter_allow_nav_table_exists() && $DB->record_exists('local_zsk_local_newsletter_allow_nav', ['userid' => $userid])) {
        return true;
    }

    if (get_config('local_zsk_local_newsletter', 'accessmode_nav')) {
        $context = context_system::instance();
        if (has_capability('local/zsk_local_newsletter:view', $context, $userid)) {
            return true;
        }
    }

    return false;
}

/**
 * May the user compose and send newsletters?
 *
 * @param int|null $userid
 * @return bool
 */
function local_zsk_local_newsletter_user_can_send(?int $userid = null): bool {
    global $USER, $DB;

    $userid = $userid ?? (int) $USER->id;

    if (is_siteadmin($userid)) {
        return true;
    }

    if (local_zsk_local_newsletter_allow_send_table_exists() && $DB->record_exists('local_zsk_local_newsletter_allow_send', ['userid' => $userid])) {
        return true;
    }

    if (get_config('local_zsk_local_newsletter', 'accessmode_send')) {
        $context = context_system::instance();
        if (has_capability('local/zsk_local_newsletter:send', $context, $userid)) {
            return true;
        }
    }

    return false;
}

/**
 * May the user manage access lists and plugin settings?
 *
 * @return bool
 */
function local_zsk_local_newsletter_user_can_manage(): bool {
    $context = context_system::instance();
    return has_capability('local/zsk_local_newsletter:manage', $context) || is_siteadmin();
}

/**
 * @throws moodle_exception
 */
function local_zsk_local_newsletter_require_view_nav(): void {
    if (!local_zsk_local_newsletter_user_can_view_nav()) {
        throw new moodle_exception('nopermissionview', 'local_zsk_local_newsletter');
    }
}

/**
 * @throws moodle_exception
 */
function local_zsk_local_newsletter_require_send(): void {
    if (!local_zsk_local_newsletter_user_can_send()) {
        throw new moodle_exception('nopermissionsend', 'local_zsk_local_newsletter');
    }
}

/**
 * @throws moodle_exception
 */
function local_zsk_local_newsletter_require_manage(): void {
    if (!local_zsk_local_newsletter_user_can_manage()) {
        throw new moodle_exception('nopermissionmanage', 'local_zsk_local_newsletter');
    }
}

/**
 * @return bool
 */
function local_zsk_local_newsletter_allow_nav_table_exists(): bool {
    global $DB;
    return $DB->get_manager()->table_exists('local_zsk_local_newsletter_allow_nav');
}

/**
 * @return bool
 */
function local_zsk_local_newsletter_allow_send_table_exists(): bool {
    global $DB;
    return $DB->get_manager()->table_exists('local_zsk_local_newsletter_allow_send');
}

/**
 * @return int[]
 */
function local_zsk_local_newsletter_get_allow_nav_userids(): array {
    global $DB;
    if (!local_zsk_local_newsletter_allow_nav_table_exists()) {
        return [];
    }
    return $DB->get_fieldset_select('local_zsk_local_newsletter_allow_nav', 'userid', '1=1', null, 'userid ASC');
}

/**
 * @return int[]
 */
function local_zsk_local_newsletter_get_allow_send_userids(): array {
    global $DB;
    if (!local_zsk_local_newsletter_allow_send_table_exists()) {
        return [];
    }
    return $DB->get_fieldset_select('local_zsk_local_newsletter_allow_send', 'userid', '1=1', null, 'userid ASC');
}

/**
 * @param int[] $userids
 */
function local_zsk_local_newsletter_set_allow_nav_userids(array $userids): void {
    global $DB;

    if (!local_zsk_local_newsletter_allow_nav_table_exists()) {
        return;
    }

    $DB->delete_records('local_zsk_local_newsletter_allow_nav');
    $now = time();
    foreach (array_unique(array_map('intval', $userids)) as $userid) {
        if ($userid <= 1) {
            continue;
        }
        $DB->insert_record('local_zsk_local_newsletter_allow_nav', (object) [
            'userid' => $userid,
            'timecreated' => $now,
        ]);
    }
}

/**
 * @param int[] $userids
 */
function local_zsk_local_newsletter_set_allow_send_userids(array $userids): void {
    global $DB;

    if (!local_zsk_local_newsletter_allow_send_table_exists()) {
        return;
    }

    $DB->delete_records('local_zsk_local_newsletter_allow_send');
    $now = time();
    foreach (array_unique(array_map('intval', $userids)) as $userid) {
        if ($userid <= 1) {
            continue;
        }
        $DB->insert_record('local_zsk_local_newsletter_allow_send', (object) [
            'userid' => $userid,
            'timecreated' => $now,
        ]);
    }
}

/**
 * @param int[] $userids
 * @return array<int, string>
 */
function local_zsk_local_newsletter_userids_to_options(array $userids): array {
    global $DB;

    if (empty($userids)) {
        return [];
    }

    list($insql, $params) = $DB->get_in_or_equal($userids, SQL_PARAMS_NAMED);
    $users = $DB->get_records_select('user', "id $insql", $params, '', 'id, firstname, lastname, email');
    $options = [];
    foreach ($users as $user) {
        $options[(int) $user->id] = fullname($user) . ' (' . $user->email . ')';
    }
    return $options;
}

/**
 * Parse textarea with one pattern per line.
 *
 * @param string $text
 * @return string[]
 */
function local_zsk_local_newsletter_parse_patterns(string $text): array {
    $lines = preg_split('/\r\n|\r|\n/', $text);
    $patterns = [];
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line !== '') {
            $patterns[] = $line;
        }
    }
    return $patterns;
}

/**
 * Unsubscribe URL for a user.
 *
 * @param int $userid
 * @return moodle_url
 */
function local_zsk_local_newsletter_unsubscribe_url(int $userid): moodle_url {
    return new moodle_url('/local/zsk_local_newsletter/unsubscribe.php', [
        'token' => local_zsk_local_newsletter_make_unsubscribe_token($userid),
    ]);
}

/**
 * Create signed unsubscribe token (self-contained HMAC, no DB lookup).
 *
 * Format: "{userid}-{sha256hmac}" (hyphen survives PARAM_ALPHANUMEXT; no dot).
 *
 * @param int $userid
 * @return string
 */
function local_zsk_local_newsletter_make_unsubscribe_token(int $userid): string {
    $mac = hash_hmac('sha256', 'unsub|' . $userid, local_zsk_local_newsletter_secret());
    return $userid . '-' . $mac;
}

/**
 * Secrets that may have been used for HMAC tokens.
 *
 * @return string[]
 */
function local_zsk_local_newsletter_unsubscribe_hmac_secrets(): array {
    global $CFG;

    $secrets = [];
    // Primary: persisted plugin secret (preferred).
    $secrets[] = local_zsk_local_newsletter_secret();

    $stored = get_config('local_zsk_local_newsletter', 'unsubsecret');
    if (is_string($stored) && $stored !== '') {
        $secrets[] = $stored;
    }

    $siteid = (string) ($CFG->siteidentifier ?? '');
    if ($siteid !== '') {
        $secrets[] = $siteid . '_local_zsk_local_newsletter';
        $secrets[] = $siteid . '_local_newsletter';
        $secrets[] = $siteid . '_newsletter';
    }

    if (!empty($CFG->passwordsaltmain)) {
        $secrets[] = $CFG->passwordsaltmain . '_local_zsk_local_newsletter';
        $secrets[] = $CFG->passwordsaltmain . '_local_newsletter';
    }

    return array_values(array_unique(array_filter($secrets)));
}

/**
 * Validate token and return user id or 0.
 *
 * @param string $token
 * @return int
 */
function local_zsk_local_newsletter_validate_unsubscribe_token(string $token): int {
    global $DB;

    $token = trim($token);
    if ($token === '') {
        return 0;
    }

    // Current: "{userid}-{hmac}" or legacy "{userid}.{hmac}".
    if (preg_match('/^(\d+)[-.]([a-f0-9]{32,128})$/i', $token, $matches)) {
        $userid = (int) $matches[1];
        $hash = strtolower($matches[2]);
        if ($userid > 1 && $DB->record_exists('user', ['id' => $userid, 'deleted' => 0])) {
            foreach (local_zsk_local_newsletter_unsubscribe_hmac_secrets() as $secret) {
                $candidates = [
                    hash_hmac('sha256', 'unsub|' . $userid, $secret),
                    hash_hmac('sha256', (string) $userid, $secret),
                    hash_hmac('sha256', $userid . '|' . $secret, $secret),
                    hash('sha256', (string) $userid . $secret),
                    hash('sha256', $secret . (string) $userid),
                ];
                foreach ($candidates as $expected) {
                    if (hash_equals(strtolower($expected), $hash)) {
                        return $userid;
                    }
                }
            }
        }
    }

    // Moodle user keys (1.3.4 interim format).
    try {
        $userid = (int) validate_user_key($token, 'local_zsk_local_newsletter_unsub', null);
        if ($userid > 1 && $DB->record_exists('user', ['id' => $userid, 'deleted' => 0])) {
            return $userid;
        }
    } catch (\Throwable $e) {
        // Ignore.
    }

    return 0;
}

/**
 * Persisted site secret for unsubscribe HMAC tokens.
 *
 * @return string
 */
function local_zsk_local_newsletter_secret(): string {
    global $CFG;

    $stored = get_config('local_zsk_local_newsletter', 'unsubsecret');
    if (is_string($stored) && $stored !== '') {
        return $stored;
    }

    $secret = (string) ($CFG->siteidentifier ?? '') . '_local_zsk_local_newsletter';
    if ($secret === '_local_zsk_local_newsletter' && !empty($CFG->passwordsaltmain)) {
        $secret = $CFG->passwordsaltmain . '_local_zsk_local_newsletter';
    }
    set_config('unsubsecret', $secret, 'local_zsk_local_newsletter');
    return $secret;
}

/**
 * Whether the opt-in table exists.
 *
 * @return bool
 */
function local_zsk_local_newsletter_optin_table_exists(): bool {
    global $DB;
    return $DB->get_manager()->table_exists('local_zsk_local_newsletter_optin');
}

/**
 * Whether user opted in.
 *
 * @param int $userid
 * @return bool
 */
function local_zsk_local_newsletter_user_opted_in(int $userid): bool {
    global $DB;
    if ($userid <= 1 || !local_zsk_local_newsletter_optin_table_exists()) {
        return false;
    }
    return $DB->record_exists('local_zsk_local_newsletter_optin', ['userid' => $userid]);
}

/**
 * Whether user opted out.
 *
 * @param int $userid
 * @return bool
 */
function local_zsk_local_newsletter_user_opted_out(int $userid): bool {
    global $DB;
    return $DB->record_exists('local_zsk_local_newsletter_optout', ['userid' => $userid]);
}

/**
 * Whether the admin-blocked table exists.
 *
 * @return bool
 */
function local_zsk_local_newsletter_blocked_table_exists(): bool {
    global $DB;
    return $DB->get_manager()->table_exists('local_zsk_local_newsletter_blocked');
}

/**
 * Whether the user is blocked from newsletters by an administrator.
 *
 * @param int $userid
 * @return bool
 */
function local_zsk_local_newsletter_user_is_blocked(int $userid): bool {
    global $DB;
    if ($userid <= 1 || !local_zsk_local_newsletter_blocked_table_exists()) {
        return false;
    }
    return $DB->record_exists('local_zsk_local_newsletter_blocked', ['userid' => $userid]);
}

/**
 * Block a user from receiving newsletters (admin).
 *
 * @param int $userid
 * @param int|null $usermodified
 * @return bool
 */
function local_zsk_local_newsletter_block_user(int $userid, ?int $usermodified = null): bool {
    return \local_zsk_local_newsletter\local\recipient_manager::block($userid, $usermodified);
}

/**
 * Remove admin newsletter block for a user.
 *
 * @param int $userid
 * @return bool
 */
function local_zsk_local_newsletter_unblock_user(int $userid): bool {
    return \local_zsk_local_newsletter\local\recipient_manager::unblock($userid);
}

/**
 * Record opt-in and remove any opt-out row.
 *
 * @param int $userid
 * @param string $source popup|subscribe|other
 */
function local_zsk_local_newsletter_opt_in_user(int $userid, string $source = 'other'): void {
    global $DB;

    if ($userid <= 1 || !local_zsk_local_newsletter_optin_table_exists()) {
        return;
    }

    $allowed = ['popup', 'subscribe', 'admin', 'other'];
    if (!in_array($source, $allowed, true)) {
        $source = 'other';
    }

    $DB->delete_records('local_zsk_local_newsletter_optout', ['userid' => $userid]);

    if (local_zsk_local_newsletter_user_opted_in($userid)) {
        return;
    }

    $DB->insert_record('local_zsk_local_newsletter_optin', (object) [
        'userid' => $userid,
        'timecreated' => time(),
        'source' => $source,
    ]);
}

/**
 * Record opt-out and remove any opt-in row.
 *
 * @param int $userid
 */
function local_zsk_local_newsletter_opt_out_user(int $userid): void {
    global $DB;

    if ($userid <= 1) {
        return;
    }

    if (local_zsk_local_newsletter_optin_table_exists()) {
        $DB->delete_records('local_zsk_local_newsletter_optin', ['userid' => $userid]);
    }

    if (local_zsk_local_newsletter_user_opted_out($userid)) {
        return;
    }

    $DB->insert_record('local_zsk_local_newsletter_optout', (object) [
        'userid' => $userid,
        'timecreated' => time(),
    ]);
}

/**
 * Whether a logged-in real user still needs the consent popup (ignores session snooze).
 *
 * @param int $userid
 * @return bool
 */
function local_zsk_local_newsletter_user_needs_consent_prompt(int $userid): bool {
    if ($userid <= 1) {
        return false;
    }
    if (!isloggedin() || isguestuser($userid)) {
        return false;
    }
    if (local_zsk_local_newsletter_user_is_blocked($userid)) {
        return false;
    }
    if (local_zsk_local_newsletter_user_opted_in($userid)) {
        return false;
    }
    if (local_zsk_local_newsletter_user_opted_out($userid)) {
        return false;
    }
    return true;
}

/**
 * Whether the consent popup may be shown on this request.
 *
 * After "Later", the prompt is snoozed for the rest of the Moodle session and
 * appears again only after the next login (new session).
 *
 * @param int $userid
 * @return bool
 */
function local_zsk_local_newsletter_should_show_consent_popup(int $userid): bool {
    global $SESSION;

    if (!local_zsk_local_newsletter_user_needs_consent_prompt($userid)) {
        return false;
    }

    if (!empty($SESSION->local_zsk_local_newsletter_consent_later)) {
        return false;
    }

    return true;
}

/**
 * Snooze the consent popup until the next login (current session only).
 *
 * @return void
 */
function local_zsk_local_newsletter_snooze_consent_popup(): void {
    global $SESSION;
    $SESSION->local_zsk_local_newsletter_consent_later = 1;
}

/**
 * HTML opt-out block appended to every newsletter.
 *
 * @param int $userid
 * @return string
 */
function local_zsk_local_newsletter_optout_html(int $userid): string {
    $url = local_zsk_local_newsletter_unsubscribe_url($userid);
    $urlout = $url->out(false);
    // Brevo/Sendinblue may rewrite links; keep a plain URL copy that users can copy.
    $link = html_writer::link($url, get_string('optout_link', 'local_zsk_local_newsletter'), [
        'raw' => 'true',
    ]);
    $plainurl = html_writer::tag('div', s($urlout), [
        'style' => 'font-size:12px;word-break:break-all;margin-top:8px;color:#666666;',
    ]);
    return html_writer::div(
        get_string('optout_html', 'local_zsk_local_newsletter', $link) . $plainurl,
        'local-zsk-local-newsletter-optout'
    );
}

/**
 * Plain opt-out block.
 *
 * @param int $userid
 * @return string
 */
function local_zsk_local_newsletter_optout_plain(int $userid): string {
    $url = local_zsk_local_newsletter_unsubscribe_url($userid)->out(false);
    return get_string('optout_plain', 'local_zsk_local_newsletter', $url);
}

/**
 * Replace footer placeholders.
 *
 * @param string $text
 * @return string
 */
function local_zsk_local_newsletter_replace_placeholders(string $text): string {
    global $CFG;

    $replacements = [
        '{sitename}' => format_string($CFG->fullname),
        '{siteurl}' => $CFG->wwwroot,
    ];

    return str_replace(array_keys($replacements), array_values($replacements), $text);
}

/**
 * Serve newsletter files (design logo + message images for e-mail clients).
 *
 * Public read access for logo/message areas so images work in mail without login.
 *
 * @param stdClass $course
 * @param stdClass|null $cm
 * @param context $context
 * @param string $filearea
 * @param array $args
 * @param bool $forcedownload
 * @param array $options
 * @return bool
 */
function local_zsk_local_newsletter_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options = []) {
    global $CFG;

    require_once($CFG->libdir . '/filelib.php');

    if ($context->contextlevel != CONTEXT_SYSTEM) {
        return false;
    }

    $publicareas = [
        \local_zsk_local_newsletter\local\design::FILEAREA_LOGO,
        \local_zsk_local_newsletter\local\design::FILEAREA_MESSAGE,
        \local_zsk_local_newsletter\local\design::FILEAREA_MESSAGE_TEST,
    ];
    if (!in_array($filearea, $publicareas, true)) {
        return false;
    }

    $itemid = (int) array_shift($args);
    $filename = array_pop($args);
    if ($filename === null || $filename === '') {
        return false;
    }
    $filename = urldecode($filename);
    $filepath = $args ? '/' . implode('/', array_map('urldecode', $args)) . '/' : '/';

    $fs = get_file_storage();
    $file = $fs->get_file($context->id, 'local_zsk_local_newsletter', $filearea, $itemid, $filepath, $filename);
    if (!$file || $file->is_directory()) {
        // Fallback: search by filename in the area (filepath mismatches from editors).
        $candidates = $fs->get_area_files($context->id, 'local_zsk_local_newsletter', $filearea, $itemid, 'filename', false);
        $file = null;
        foreach ($candidates as $candidate) {
            if ($candidate->get_filename() === $filename) {
                $file = $candidate;
                break;
            }
        }
        if (!$file) {
            return false;
        }
    }

    // Images in e-mails must load without a Moodle session.
    send_stored_file($file, 0, 0, $forcedownload, $options);
    return true;
}

/**
 * Get footer by id.
 *
 * @param int $footerid
 * @return \stdClass|null
 */
function local_zsk_local_newsletter_get_footer(int $footerid): ?\stdClass {
    global $DB;
    if ($footerid <= 0) {
        return null;
    }
    return $DB->get_record('local_zsk_local_newsletter_footer', ['id' => $footerid]) ?: null;
}

/**
 * Queue newsletter send as adhoc tasks.
 *
 * @param string $subject
 * @param string $bodyhtml
 * @param string $bodyplain
 * @param array $userids
 * @param string $sendtype
 * @return int sendlog id
 */
function local_zsk_local_newsletter_queue_send(string $subject, string $bodyhtml, string $bodyplain,
        array $userids, string $sendtype = 'manual'): int {
    global $DB, $USER;

    if (!local_zsk_local_newsletter_email_delivery_enabled()) {
        return 0;
    }

    $senderid = 0;
    if (!empty($USER) && !empty($USER->id)) {
        $senderid = (int) $USER->id;
    }

    $log = (object) [
        'subject' => $subject,
        'sendtype' => $sendtype,
        'recipientcount' => count($userids),
        'timesent' => time(),
        'senderid' => $senderid,
    ];
    $logid = $DB->insert_record('local_zsk_local_newsletter_sendlog', $log);

    $batchsize = 50;
    $chunks = array_chunk($userids, $batchsize);
    foreach ($chunks as $chunk) {
        $task = new \local_zsk_local_newsletter\task\send_batch();
        $task->set_custom_data([
            'logid' => $logid,
            'subject' => $subject,
            'bodyhtml' => $bodyhtml,
            'bodyplain' => $bodyplain,
            'userids' => $chunk,
        ]);
        \core\task\manager::queue_adhoc_task($task);
    }

    return $logid;
}

/**
 * Load plugin documentation markdown.
 *
 * @param string $doc One of: admin, installation, user.
 * @return string
 */
function local_zsk_local_newsletter_get_doc_content(string $doc = 'admin'): string {
    global $CFG;

    $files = [
        'admin' => 'newsletter.md',
        'installation' => 'installation-settings.md',
        'user' => 'user-guide.md',
    ];
    if (!isset($files[$doc])) {
        $doc = 'admin';
    }
    $filename = $files[$doc];

    $candidates = [
        $CFG->dirroot . '/local/zsk_local_newsletter/docs/' . current_language() . '/' . $filename,
        $CFG->dirroot . '/local/zsk_local_newsletter/docs/de/' . $filename,
        $CFG->dirroot . '/local/zsk_local_newsletter/docs/en/' . $filename,
    ];

    foreach ($candidates as $path) {
        if (is_readable($path)) {
            return (string) file_get_contents($path);
        }
    }

    return get_string('help_notfound', 'local_zsk_local_newsletter');
}

/**
 * Load admin help markdown.
 *
 * @return string
 */
function local_zsk_local_newsletter_get_help_content(): string {
    return local_zsk_local_newsletter_get_doc_content('admin');
}

/**
 * Help page title for a documentation type.
 *
 * @param string $doc
 * @return string
 */
function local_zsk_local_newsletter_get_help_title(string $doc): string {
    $map = [
        'admin' => 'help_title',
        'installation' => 'help_title_installation',
        'user' => 'help_title_user',
    ];
    $key = $map[$doc] ?? 'help_title';
    return get_string($key, 'local_zsk_local_newsletter');
}

/**
 * Whether a documentation page is public (no login required).
 *
 * @param string $doc
 * @return bool
 */
function local_zsk_local_newsletter_doc_is_public(string $doc): bool {
    return $doc === 'user';
}

/**
 * Write default plugin config so admin/upgradesettings.php does not redirect-loop.
 *
 * @return int Number of config keys inserted.
 */
function local_zsk_local_newsletter_seed_config_defaults(): int {
    $defaults = [
        'email_delivery_enabled' => '1',
        'image_embed_mode' => 'cid',
        'shownavigation' => '1',
        'accessmode_nav' => '0',
        'accessmode_send' => '0',
        'digest_enabled' => '0',
        'digest_day' => '1',
        'digest_hour' => '8',
        'digest_subject' => get_string('digest_subject_default', 'local_zsk_local_newsletter'),
        'digest_footerid' => '0',
        'digest_include' => '',
        'digest_exclude' => '',
    ];

    $inserted = 0;
    foreach ($defaults as $name => $value) {
        if (get_config('local_zsk_local_newsletter', $name) !== false) {
            continue;
        }
        set_config($name, $value, 'local_zsk_local_newsletter');
        $inserted++;
    }

    return $inserted;
}

/**
 * Register plugin stylesheet via Moodle core callback.
 *
 * @param context $context
 * @return string[]
 */
function local_zsk_local_newsletter_get_stylesheets_for_context(context $context): array {
    return ['/local/zsk_local_newsletter/styles.css'];
}
