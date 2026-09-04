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
 * Add newsletter preferences link to the user profile page.
 *
 * @param \core_user\output\myprofile\tree $tree
 * @param stdClass $user
 * @param bool $iscurrentuser
 * @param stdClass|null $course
 * @return void
 */
function local_zsk_local_newsletter_myprofile_navigation(\core_user\output\myprofile\tree $tree, $user, $iscurrentuser, $course) {
    if (!$iscurrentuser || !isloggedin() || isguestuser()) {
        return;
    }
    if (local_zsk_local_newsletter_user_is_blocked((int) $user->id)) {
        // Still show the page so the user sees the blocked status.
    }

    $url = new moodle_url('/local/zsk_local_newsletter/subscribe.php');
    $node = new \core_user\output\myprofile\node(
        'contact',
        'local_zsk_local_newsletter_prefs',
        get_string('profile_newsletter', 'local_zsk_local_newsletter'),
        null,
        $url
    );
    $tree->add_node($node);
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
 * Record opt-in and remove any opt-out / pending row.
 *
 * @param int $userid
 * @param string $source popup|subscribe|confirm|admin|other
 * @param array|null $consent Optional keys: consent_version, consent_text, consent_lang
 */
function local_zsk_local_newsletter_opt_in_user(int $userid, string $source = 'other', ?array $consent = null): void {
    global $DB;

    if ($userid <= 1 || !local_zsk_local_newsletter_optin_table_exists()) {
        return;
    }

    $allowed = ['popup', 'subscribe', 'confirm', 'admin', 'profile', 'other'];
    if (!in_array($source, $allowed, true)) {
        $source = 'other';
    }

    $DB->delete_records('local_zsk_local_newsletter_optout', ['userid' => $userid]);
    local_zsk_local_newsletter_clear_pending_optin($userid);

    if (local_zsk_local_newsletter_user_opted_in($userid)) {
        return;
    }

    if ($consent === null) {
        $includemanageintro = in_array($source, ['subscribe', 'profile'], true);
        $consent = local_zsk_local_newsletter_build_consent_snapshot($includemanageintro);
    }

    $record = (object) [
        'userid' => $userid,
        'timecreated' => time(),
        'source' => $source,
    ];

    if (local_zsk_local_newsletter_consent_fields_exist('local_zsk_local_newsletter_optin')) {
        $record->consent_version = (string) ($consent['consent_version'] ?? '');
        $record->consent_text = (string) ($consent['consent_text'] ?? '');
        $record->consent_lang = (string) ($consent['consent_lang'] ?? '');
    }

    $DB->insert_record('local_zsk_local_newsletter_optin', $record);
}

/**
 * Record opt-out and remove any opt-in / pending row.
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
    local_zsk_local_newsletter_clear_pending_optin($userid);

    if (local_zsk_local_newsletter_user_opted_out($userid)) {
        return;
    }

    $DB->insert_record('local_zsk_local_newsletter_optout', (object) [
        'userid' => $userid,
        'timecreated' => time(),
    ]);
}

/**
 * Whether the pending double-opt-in table exists.
 *
 * @return bool
 */
function local_zsk_local_newsletter_pending_table_exists(): bool {
    global $DB;
    return $DB->get_manager()->table_exists('local_zsk_local_newsletter_pending');
}

/**
 * Whether user has a non-expired pending confirmation.
 *
 * @param int $userid
 * @return bool
 */
function local_zsk_local_newsletter_user_pending_optin(int $userid): bool {
    global $DB;
    if ($userid <= 1 || !local_zsk_local_newsletter_pending_table_exists()) {
        return false;
    }
    $record = $DB->get_record('local_zsk_local_newsletter_pending', ['userid' => $userid]);
    if (!$record) {
        return false;
    }
    if ((int) $record->timeexpires > 0 && (int) $record->timeexpires < time()) {
        $DB->delete_records('local_zsk_local_newsletter_pending', ['id' => $record->id]);
        return false;
    }
    return true;
}

/**
 * Clear pending confirmation for a user.
 *
 * @param int $userid
 * @return void
 */
function local_zsk_local_newsletter_clear_pending_optin(int $userid): void {
    global $DB;
    if ($userid <= 1 || !local_zsk_local_newsletter_pending_table_exists()) {
        return;
    }
    $DB->delete_records('local_zsk_local_newsletter_pending', ['userid' => $userid]);
}

/**
 * Start double opt-in: store pending token and send confirmation e-mail.
 *
 * Does not create a final opt-in row.
 *
 * @param int $userid
 * @param string $source
 * @return bool True if confirmation mail was queued/sent (or already opted in).
 */
function local_zsk_local_newsletter_request_opt_in(int $userid, string $source = 'other'): bool {
    global $DB, $CFG;

    if ($userid <= 1) {
        return false;
    }
    if (local_zsk_local_newsletter_user_is_blocked($userid)) {
        return false;
    }
    if (local_zsk_local_newsletter_user_opted_in($userid)) {
        return true;
    }
    if (!local_zsk_local_newsletter_pending_table_exists()) {
        // Fallback without table: immediate opt-in (should not happen after upgrade).
        local_zsk_local_newsletter_opt_in_user($userid, $source);
        return true;
    }

    $allowed = ['popup', 'subscribe', 'profile', 'other'];
    if (!in_array($source, $allowed, true)) {
        $source = 'other';
    }

    // Snapshot the consent copy shown at the moment of acceptance (legal audit).
    $includemanageintro = in_array($source, ['subscribe', 'profile'], true);
    $consent = local_zsk_local_newsletter_build_consent_snapshot($includemanageintro);

    // Remove opt-out so a renewed signup can complete after confirmation.
    $DB->delete_records('local_zsk_local_newsletter_optout', ['userid' => $userid]);

    $token = bin2hex(random_bytes(32));
    $tokenhash = hash('sha256', $token);
    $now = time();
    $expires = $now + DAYSECS * 2;

    $existing = $DB->get_record('local_zsk_local_newsletter_pending', ['userid' => $userid]);
    if ($existing) {
        $existing->tokenhash = $tokenhash;
        $existing->source = $source;
        $existing->timecreated = $now;
        $existing->timeexpires = $expires;
        if (local_zsk_local_newsletter_consent_fields_exist('local_zsk_local_newsletter_pending')) {
            $existing->consent_version = $consent['consent_version'];
            $existing->consent_text = $consent['consent_text'];
            $existing->consent_lang = $consent['consent_lang'];
        }
        $DB->update_record('local_zsk_local_newsletter_pending', $existing);
    } else {
        $pending = (object) [
            'userid' => $userid,
            'tokenhash' => $tokenhash,
            'source' => $source,
            'timecreated' => $now,
            'timeexpires' => $expires,
        ];
        if (local_zsk_local_newsletter_consent_fields_exist('local_zsk_local_newsletter_pending')) {
            $pending->consent_version = $consent['consent_version'];
            $pending->consent_text = $consent['consent_text'];
            $pending->consent_lang = $consent['consent_lang'];
        }
        $DB->insert_record('local_zsk_local_newsletter_pending', $pending);
    }

    return local_zsk_local_newsletter_send_confirm_email($userid, $token);
}

/**
 * Confirm pending opt-in via e-mail token.
 *
 * @param string $token Raw token from URL.
 * @return int User id on success, 0 on failure.
 */
function local_zsk_local_newsletter_confirm_opt_in_token(string $token): int {
    global $DB;

    $token = trim($token);
    if ($token === '' || !local_zsk_local_newsletter_pending_table_exists()) {
        return 0;
    }

    $tokenhash = hash('sha256', $token);
    $record = $DB->get_record('local_zsk_local_newsletter_pending', ['tokenhash' => $tokenhash]);
    if (!$record) {
        return 0;
    }
    if ((int) $record->timeexpires > 0 && (int) $record->timeexpires < time()) {
        $DB->delete_records('local_zsk_local_newsletter_pending', ['id' => $record->id]);
        return 0;
    }

    $userid = (int) $record->userid;
    if ($userid <= 1 || !$DB->record_exists('user', ['id' => $userid, 'deleted' => 0])) {
        return 0;
    }
    if (local_zsk_local_newsletter_user_is_blocked($userid)) {
        local_zsk_local_newsletter_clear_pending_optin($userid);
        return 0;
    }

    // Keep the consent text from the moment of acceptance (not confirmation).
    $consent = null;
    if (local_zsk_local_newsletter_consent_fields_exist('local_zsk_local_newsletter_pending')) {
        $consent = [
            'consent_version' => (string) ($record->consent_version ?? ''),
            'consent_text' => (string) ($record->consent_text ?? ''),
            'consent_lang' => (string) ($record->consent_lang ?? ''),
        ];
        if ($consent['consent_text'] === '' && $consent['consent_version'] === '') {
            $consent = null;
        }
    }

    // Prefer original request source (popup/subscribe); fall back to confirm.
    $source = (string) ($record->source ?? '');
    if ($source === '' || $source === 'other') {
        $source = 'confirm';
    }

    local_zsk_local_newsletter_opt_in_user($userid, $source, $consent);
    return $userid;
}

/**
 * Send double-opt-in confirmation e-mail.
 *
 * @param int $userid
 * @param string $token Raw confirmation token.
 * @return bool
 */
function local_zsk_local_newsletter_send_confirm_email(int $userid, string $token): bool {
    global $CFG, $SITE;

    require_once($CFG->libdir . '/moodlelib.php');

    if (!local_zsk_local_newsletter_email_delivery_enabled() || !empty($CFG->noemailever)) {
        return false;
    }

    $user = \core_user::get_user($userid, '*', IGNORE_MISSING);
    if (!$user || empty($user->email) || !empty($user->deleted)) {
        return false;
    }

    $confirmurl = (new moodle_url('/local/zsk_local_newsletter/confirm.php', [
        'token' => $token,
    ]))->out(false);

    $sitename = format_string($SITE->fullname, true, ['context' => context_system::instance()]);
    $subject = get_string('doi_mail_subject', 'local_zsk_local_newsletter', $sitename);
    $plain = get_string('doi_mail_plain', 'local_zsk_local_newsletter', (object) [
        'sitename' => $sitename,
        'url' => $confirmurl,
    ]);
    $html = get_string('doi_mail_html', 'local_zsk_local_newsletter', (object) [
        'sitename' => s($sitename),
        'url' => s($confirmurl),
        'link' => html_writer::link($confirmurl, get_string('doi_mail_linklabel', 'local_zsk_local_newsletter')),
    ]);

    $touser = clone $user;
    $touser->customheaders = [
        'X-Mailin-Track: false',
        'X-Mailin-Track-Clicks: false',
        'X-Mailin-Track-Opens: false',
    ];

    $from = \local_zsk_local_newsletter\mailer::get_from_user();
    return (bool) email_to_user($touser, $from, $subject, $plain, $html);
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
    if (local_zsk_local_newsletter_user_pending_optin($userid)) {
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
 * Build shared consent / subscribe copy (lead, optional manage intro, DOI, revoke, privacy).
 *
 * @param bool $includemanageintro Include the “manage independently of popup” paragraph.
 * @return string Safe HTML
 */
function local_zsk_local_newsletter_get_consent_copy_html(bool $includemanageintro = false): string {
    $plugin = 'local_zsk_local_newsletter';
    $sitename = trim((string) get_config($plugin, 'consent_website_name'));
    $privacyurl = trim((string) get_config($plugin, 'consent_privacy_url'));

    // Accept http(s) URLs; avoid clean_param(PARAM_URL) wiping valid local/pluginfile links.
    if ($privacyurl !== '' && !preg_match('#^https?://#i', $privacyurl)) {
        $privacyurl = '';
    }

    $parts = [];

    if ($sitename !== '') {
        $safename = format_string($sitename);
        $parts[] = html_writer::tag('p', get_string('consent_popup_lead', $plugin, $safename));
    } else {
        $parts[] = html_writer::tag(
            'p',
            get_string('consent_popup_sitename_missing', $plugin, get_string('consent_settings_path_sitename', $plugin)),
            ['class' => 'alert alert-warning mb-2']
        );
    }

    if ($includemanageintro) {
        $parts[] = html_writer::tag('p', get_string('subscribe_intro', $plugin));
    }

    $parts[] = html_writer::tag('p', get_string('consent_popup_doi', $plugin));

    if ($sitename !== '') {
        $parts[] = html_writer::tag('p', get_string('consent_popup_revoke', $plugin, format_string($sitename)));
    }

    if ($privacyurl !== '') {
        $link = html_writer::link(
            new moodle_url($privacyurl),
            get_string('consent_popup_privacy_link', $plugin),
            ['target' => '_blank', 'rel' => 'noopener noreferrer']
        );
        $parts[] = html_writer::tag(
            'p',
            get_string('consent_popup_privacy_before', $plugin) . ' ' . $link . get_string('consent_popup_privacy_after', $plugin),
            ['class' => 'local-zsk-local-newsletter-privacy-note']
        );
    } else {
        $parts[] = html_writer::tag(
            'p',
            get_string('consent_popup_privacy_missing', $plugin, get_string('consent_settings_path_privacy', $plugin)),
            ['class' => 'alert alert-warning mb-0 local-zsk-local-newsletter-privacy-note']
        );
    }

    return implode("\n", $parts);
}

/**
 * Build HTML body for the newsletter consent popup.
 *
 * @return string Safe HTML for modal body
 */
function local_zsk_local_newsletter_get_consent_popup_body_html(): string {
    return local_zsk_local_newsletter_get_consent_copy_html(false);
}

/**
 * Whether consent audit fields exist on a table.
 *
 * @param string $tablename
 * @return bool
 */
function local_zsk_local_newsletter_consent_fields_exist(string $tablename): bool {
    global $DB;
    static $cache = [];

    if (array_key_exists($tablename, $cache)) {
        return $cache[$tablename];
    }

    $dbman = $DB->get_manager();
    $table = new \xmldb_table($tablename);
    $cache[$tablename] = $dbman->table_exists($table)
        && $dbman->field_exists($table, new \xmldb_field('consent_version'))
        && $dbman->field_exists($table, new \xmldb_field('consent_text'))
        && $dbman->field_exists($table, new \xmldb_field('consent_lang'));

    return $cache[$tablename];
}

/**
 * Current admin-managed consent text version number.
 *
 * @return string
 */
function local_zsk_local_newsletter_get_consent_text_version(): string {
    $version = trim((string) get_config('local_zsk_local_newsletter', 'consent_text_version'));
    return $version !== '' ? $version : '1';
}

/**
 * Snapshot of the consent wording currently shown to the user.
 *
 * Stores plain text so later language-string edits do not rewrite historical proof.
 *
 * @param bool $includemanageintro Match popup (false) or profile/subscribe page (true).
 * @return array{consent_version: string, consent_text: string, consent_lang: string}
 */
function local_zsk_local_newsletter_build_consent_snapshot(bool $includemanageintro = false): array {
    global $CFG;

    require_once($CFG->libdir . '/weblib.php');

    $html = local_zsk_local_newsletter_get_consent_copy_html($includemanageintro);
    $plain = trim(html_to_text($html, 0, false));
    // Normalise whitespace for stable storage / comparison.
    $plain = preg_replace("/[ \t]+/", ' ', $plain);
    $plain = preg_replace("/\n{3,}/", "\n\n", (string) $plain);

    return [
        'consent_version' => local_zsk_local_newsletter_get_consent_text_version(),
        'consent_text' => (string) $plain,
        'consent_lang' => current_language(),
    ];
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

    $contact = local_zsk_local_newsletter_get_contact_email();
    $contacthtml = '';
    if ($contact !== '') {
        $mailto = html_writer::link('mailto:' . $contact, s($contact));
        $contacthtml = html_writer::tag(
            'p',
            get_string('optout_notice_html', 'local_zsk_local_newsletter', $mailto),
            ['style' => 'margin-top:12px;']
        );
    } else {
        $contacthtml = html_writer::tag(
            'p',
            get_string('optout_followup', 'local_zsk_local_newsletter'),
            ['style' => 'margin-top:12px;']
        );
    }

    return html_writer::div(
        get_string('optout_html', 'local_zsk_local_newsletter', $link) . $plainurl . $contacthtml,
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
    $text = get_string('optout_plain', 'local_zsk_local_newsletter', $url);

    $contact = local_zsk_local_newsletter_get_contact_email();
    if ($contact !== '') {
        $text .= "\n\n" . get_string('optout_notice_plain', 'local_zsk_local_newsletter', $contact);
    } else {
        $text .= "\n\n" . get_string('optout_followup', 'local_zsk_local_newsletter');
    }

    return $text;
}

/**
 * Configured contact e-mail for newsletter/digest footers.
 *
 * @return string Valid address or empty string
 */
function local_zsk_local_newsletter_get_contact_email(): string {
    $email = trim((string) get_config('local_zsk_local_newsletter', 'consent_contact_email'));
    if ($email === '' || !validate_email($email)) {
        return '';
    }
    return $email;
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
        '{sitename}' => \local_zsk_local_newsletter\mailer::get_sender_display_name(),
        '{siteurl}' => $CFG->wwwroot,
    ];

    return str_replace(array_keys($replacements), array_values($replacements), $text);
}

/**
 * Digest subject from setting (customisable), with default "Neue Inhalte auf {sitename}".
 *
 * @return string Resolved subject (placeholders replaced)
 */
function local_zsk_local_newsletter_get_digest_subject(): string {
    $template = trim((string) get_config('local_zsk_local_newsletter', 'digest_subject'));
    if ($template === '') {
        $template = get_string('digest_subject_default', 'local_zsk_local_newsletter');
    }
    return local_zsk_local_newsletter_replace_placeholders($template);
}

/**
 * Digest e-mail headline ({headline} in the digest design).
 *
 * @return string
 */
function local_zsk_local_newsletter_get_digest_headline(): string {
    $headline = trim((string) get_config('local_zsk_local_newsletter', 'digest_headline'));
    if ($headline === '') {
        $headline = get_string('digest_heading', 'local_zsk_local_newsletter');
    }
    return local_zsk_local_newsletter_replace_placeholders($headline);
}

/**
 * Digest intro HTML placed before the generated content list (part of {body}).
 *
 * @return string Safe-ish HTML (admin-configured)
 */
function local_zsk_local_newsletter_get_digest_intro_html(): string {
    $intro = trim((string) get_config('local_zsk_local_newsletter', 'digest_intro'));
    if ($intro === '') {
        $intro = get_string('digest_intro_html', 'local_zsk_local_newsletter');
    }
    return local_zsk_local_newsletter_replace_placeholders($intro);
}

/**
 * Plain-text variant of the digest intro.
 *
 * @return string
 */
function local_zsk_local_newsletter_get_digest_intro_plain(): string {
    global $CFG;
    require_once($CFG->libdir . '/weblib.php');
    $html = local_zsk_local_newsletter_get_digest_intro_html();
    $plain = trim(html_to_text($html, 0, false));
    return $plain !== '' ? $plain : get_string('digest_intro_plain', 'local_zsk_local_newsletter');
}

/**
 * Reset obviously incomplete digest subject defaults to the proper template.
 *
 * @return bool True if the config value was changed
 */
function local_zsk_local_newsletter_fix_digest_subject_default(): bool {
    $current = trim((string) get_config('local_zsk_local_newsletter', 'digest_subject'));
    $default = get_string('digest_subject_default', 'local_zsk_local_newsletter');

    // Empty or truncated "Neue Inhalte auf" / "New content on" without site name placeholder.
    $broken = [
        '',
        'Neue Inhalte auf',
        'New content on',
    ];
    if (!in_array($current, $broken, true)) {
        return false;
    }

    set_config('digest_subject', $default, 'local_zsk_local_newsletter');
    return true;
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
        'digest_headline' => get_string('digest_heading', 'local_zsk_local_newsletter'),
        'digest_intro' => get_string('digest_intro_html', 'local_zsk_local_newsletter'),
        'digest_footerid' => '0',
        'digest_include' => '',
        'digest_exclude' => '',
        'consent_website_name' => '',
        'consent_contact_email' => '',
        'consent_privacy_url' => '',
        'consent_text_version' => '1',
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
