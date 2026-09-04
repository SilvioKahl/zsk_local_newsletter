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
 * Newsletter preference page (profile / double opt-in / opt-out).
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

$userid = (int) $USER->id;
$action = optional_param('action', '', PARAM_ALPHA);

if ($action === 'optin' || $action === 'optout' || $action === 'resend') {
    require_sesskey();

    if (local_zsk_local_newsletter_user_is_blocked($userid)) {
        redirect($PAGE->url, get_string('subscribe_blocked', 'local_zsk_local_newsletter'), null,
            \core\output\notification::NOTIFY_ERROR);
    }

    if ($action === 'optout') {
        local_zsk_local_newsletter_opt_out_user($userid);
        redirect($PAGE->url, get_string('subscribe_optout_success', 'local_zsk_local_newsletter'), null,
            \core\output\notification::NOTIFY_SUCCESS);
    }

    // optin or resend → double opt-in mail.
    $sent = local_zsk_local_newsletter_request_opt_in($userid, 'profile');
    if ($sent) {
        redirect($PAGE->url, get_string('doi_mail_sent', 'local_zsk_local_newsletter'), null,
            \core\output\notification::NOTIFY_SUCCESS);
    }
    redirect($PAGE->url, get_string('doi_mail_failed', 'local_zsk_local_newsletter'), null,
        \core\output\notification::NOTIFY_ERROR);
}

$optedin = local_zsk_local_newsletter_user_opted_in($userid);
$optedout = local_zsk_local_newsletter_user_opted_out($userid);
$pending = local_zsk_local_newsletter_user_pending_optin($userid);
$blocked = local_zsk_local_newsletter_user_is_blocked($userid);

echo $OUTPUT->header();

echo html_writer::div(
    local_zsk_local_newsletter_get_consent_copy_html(true),
    'local-zsk-local-newsletter-subscribe-copy'
);

if ($blocked) {
    echo $OUTPUT->notification(get_string('subscribe_blocked', 'local_zsk_local_newsletter'), 'error');
} else if ($optedin) {
    echo $OUTPUT->notification(get_string('subscribe_status_optedin', 'local_zsk_local_newsletter'), 'success');
} else if ($pending) {
    echo $OUTPUT->notification(get_string('subscribe_status_pending', 'local_zsk_local_newsletter'), 'info');
} else if ($optedout) {
    echo $OUTPUT->notification(get_string('subscribe_status_optedout', 'local_zsk_local_newsletter'), 'info');
} else {
    echo $OUTPUT->notification(get_string('subscribe_status_none', 'local_zsk_local_newsletter'), 'warning');
}

if (!$blocked) {
    $buttons = '';
    if ($optedin) {
        $optouturl = new moodle_url('/local/zsk_local_newsletter/subscribe.php', [
            'action' => 'optout',
            'sesskey' => sesskey(),
        ]);
        $buttons .= html_writer::link(
            $optouturl,
            get_string('subscribe_optout_button', 'local_zsk_local_newsletter'),
            ['class' => 'btn btn-outline-secondary mb-2']
        );
    } else {
        $optinurl = new moodle_url('/local/zsk_local_newsletter/subscribe.php', [
            'action' => $pending ? 'resend' : 'optin',
            'sesskey' => sesskey(),
        ]);
        $optinlabel = $pending
            ? get_string('subscribe_resend_button', 'local_zsk_local_newsletter')
            : get_string('consent_popup_accept', 'local_zsk_local_newsletter');
        $buttons .= html_writer::link($optinurl, $optinlabel, ['class' => 'btn btn-primary mr-2 mb-2']);

        $laterurl = new moodle_url('/user/profile.php');
        $buttons .= html_writer::link(
            $laterurl,
            get_string('consent_popup_later', 'local_zsk_local_newsletter'),
            ['class' => 'btn btn-secondary mr-2 mb-2']
        );

        $optouturl = new moodle_url('/local/zsk_local_newsletter/subscribe.php', [
            'action' => 'optout',
            'sesskey' => sesskey(),
        ]);
        $buttons .= html_writer::link(
            $optouturl,
            get_string('consent_popup_decline', 'local_zsk_local_newsletter'),
            ['class' => 'btn btn-outline-secondary mb-2']
        );
    }
    echo html_writer::div($buttons, 'mt-3 local-zsk-local-newsletter-subscribe-actions');
}

echo html_writer::div(
    html_writer::link(
        new moodle_url('/user/profile.php'),
        '« ' . get_string('profile')
    ),
    'mt-3'
);

echo $OUTPUT->footer();
