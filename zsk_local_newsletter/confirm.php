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
 * Double opt-in confirmation endpoint.
 *
 * @package    local_zsk_local_newsletter
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/lib.php');

$token = optional_param('token', '', PARAM_ALPHANUM);

$PAGE->set_url(new moodle_url('/local/zsk_local_newsletter/confirm.php', $token !== '' ? ['token' => $token] : []));
$PAGE->set_context(context_system::instance());
$PAGE->set_pagelayout('standard');
$PAGE->set_title(get_string('doi_confirm_title', 'local_zsk_local_newsletter'));
$PAGE->set_heading(get_string('doi_confirm_title', 'local_zsk_local_newsletter'));

echo $OUTPUT->header();

if ($token === '') {
    echo $OUTPUT->notification(get_string('doi_confirm_missing', 'local_zsk_local_newsletter'), 'error');
} else {
    $userid = local_zsk_local_newsletter_confirm_opt_in_token($token);
    if ($userid > 0) {
        echo $OUTPUT->notification(get_string('doi_confirm_success', 'local_zsk_local_newsletter'), 'success');
    } else if (isloggedin() && !isguestuser() && local_zsk_local_newsletter_user_opted_in((int) $USER->id)) {
        echo $OUTPUT->notification(get_string('doi_confirm_already', 'local_zsk_local_newsletter'), 'info');
    } else {
        echo $OUTPUT->notification(get_string('doi_confirm_invalid', 'local_zsk_local_newsletter'), 'error');
    }
}

echo html_writer::div(
    html_writer::link(
        new moodle_url('/local/zsk_local_newsletter/subscribe.php'),
        get_string('subscribe_title', 'local_zsk_local_newsletter'),
        ['class' => 'btn btn-primary mt-3']
    ),
    'mt-3'
);

echo $OUTPUT->footer();
