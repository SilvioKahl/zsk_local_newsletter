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
 * Newsletter subscribe / preference page.
 *
 * @package    local_zsk_local_newsletter
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/lib.php');

require_login();

$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/zsk_local_newsletter/subscribe.php'));
$PAGE->set_pagelayout('standard');
$PAGE->set_title(get_string('subscribe_title', 'local_zsk_local_newsletter'));
$PAGE->set_heading(get_string('subscribe_title', 'local_zsk_local_newsletter'));

$action = optional_param('action', '', PARAM_ALPHA);
if ($action === 'optin' || $action === 'optout') {
    require_sesskey();
    if ($action === 'optin') {
        local_zsk_local_newsletter_opt_in_user((int) $USER->id, 'subscribe');
        redirect($PAGE->url, get_string('subscribe_optin_success', 'local_zsk_local_newsletter'), null,
            \core\output\notification::NOTIFY_SUCCESS);
    }
    local_zsk_local_newsletter_opt_out_user((int) $USER->id);
    redirect($PAGE->url, get_string('subscribe_optout_success', 'local_zsk_local_newsletter'), null,
        \core\output\notification::NOTIFY_SUCCESS);
}

$optedin = local_zsk_local_newsletter_user_opted_in((int) $USER->id);
$optedout = local_zsk_local_newsletter_user_opted_out((int) $USER->id);

echo $OUTPUT->header();

echo html_writer::tag('p', get_string('subscribe_intro', 'local_zsk_local_newsletter'));

if ($optedin) {
    echo $OUTPUT->notification(get_string('subscribe_status_optedin', 'local_zsk_local_newsletter'), 'success');
} else if ($optedout) {
    echo $OUTPUT->notification(get_string('subscribe_status_optedout', 'local_zsk_local_newsletter'), 'info');
} else {
    echo $OUTPUT->notification(get_string('subscribe_status_none', 'local_zsk_local_newsletter'), 'warning');
}

$optinurl = new moodle_url('/local/zsk_local_newsletter/subscribe.php', [
    'action' => 'optin',
    'sesskey' => sesskey(),
]);
$optouturl = new moodle_url('/local/zsk_local_newsletter/subscribe.php', [
    'action' => 'optout',
    'sesskey' => sesskey(),
]);

echo html_writer::div(
    html_writer::link($optinurl, get_string('subscribe_optin_button', 'local_zsk_local_newsletter'),
        ['class' => 'btn btn-primary mr-2 mb-2']) .
    html_writer::link($optouturl, get_string('subscribe_optout_button', 'local_zsk_local_newsletter'),
        ['class' => 'btn btn-secondary mb-2']),
    'mt-3'
);

echo html_writer::div(
    html_writer::link(
        new moodle_url('/local/zsk_local_newsletter/help.php', ['doc' => 'user']),
        get_string('help_link_user', 'local_zsk_local_newsletter')
    ),
    'mt-3'
);

echo $OUTPUT->footer();
