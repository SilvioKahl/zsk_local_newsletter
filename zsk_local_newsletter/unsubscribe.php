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
 * Newsletter unsubscribe endpoint.
 *
 * @package    local_zsk_local_newsletter
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/lib.php');

// Prefer raw query string so tokens are never altered by aggressive param cleaning.
$token = '';
if (!empty($_GET['token'])) {
    $token = clean_param($_GET['token'], PARAM_RAW);
} else if (!empty($_SERVER['QUERY_STRING']) && preg_match('/(?:^|&)token=([^&]*)/', $_SERVER['QUERY_STRING'], $m)) {
    $token = clean_param(rawurldecode($m[1]), PARAM_RAW);
} else {
    $token = optional_param('token', '', PARAM_RAW);
}
$token = trim($token);

$userid = $token !== '' ? local_zsk_local_newsletter_validate_unsubscribe_token($token) : 0;

$PAGE->set_url(new moodle_url('/local/zsk_local_newsletter/unsubscribe.php', $token !== '' ? ['token' => $token] : []));
$PAGE->set_context(context_system::instance());
$PAGE->set_pagelayout('base');
$PAGE->set_title(get_string('optout_title', 'local_zsk_local_newsletter'));

echo $OUTPUT->header();

if ($token === '') {
    echo $OUTPUT->notification(get_string('optout_missing_token', 'local_zsk_local_newsletter'), 'error');
} else if ($userid <= 0) {
    echo $OUTPUT->notification(get_string('optout_invalid', 'local_zsk_local_newsletter'), 'error');
} else if (local_zsk_local_newsletter_user_opted_out($userid)) {
    echo $OUTPUT->notification(get_string('optout_already', 'local_zsk_local_newsletter'), 'info');
} else {
    local_zsk_local_newsletter_opt_out_user($userid);
    echo $OUTPUT->notification(get_string('optout_success', 'local_zsk_local_newsletter'), 'success');
}

echo html_writer::div(
    html_writer::link(
        new moodle_url('/local/zsk_local_newsletter/help.php', ['doc' => 'user']),
        get_string('help_link_user', 'local_zsk_local_newsletter')
    ),
    'mt-3'
);

echo $OUTPUT->footer();
