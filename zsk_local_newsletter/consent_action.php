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
 * Newsletter consent popup action endpoint.
 *
 * @package    local_zsk_local_newsletter
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/lib.php');

require_login();
require_sesskey();

$action = required_param('action', PARAM_ALPHA);
$ajax = optional_param('ajax', 0, PARAM_INT);
$returnurl = optional_param('returnurl', '', PARAM_LOCALURL);

$userid = (int) $USER->id;
$status = 'ok';

switch ($action) {
    case 'optin':
        if (local_zsk_local_newsletter_user_is_blocked($userid)) {
            $status = 'error';
            $message = get_string('subscribe_blocked', 'local_zsk_local_newsletter');
            break;
        }
        $sent = local_zsk_local_newsletter_request_opt_in($userid, 'popup');
        $message = $sent
            ? get_string('doi_mail_sent', 'local_zsk_local_newsletter')
            : get_string('doi_mail_failed', 'local_zsk_local_newsletter');
        if (!$sent) {
            $status = 'error';
        }
        break;
    case 'optout':
        local_zsk_local_newsletter_opt_out_user($userid);
        $message = get_string('consent_popup_optout_done', 'local_zsk_local_newsletter');
        break;
    case 'dismiss':
        // Snooze until next login (Moodle session ends on logout).
        local_zsk_local_newsletter_snooze_consent_popup();
        $message = get_string('consent_popup_dismissed', 'local_zsk_local_newsletter');
        break;
    default:
        $status = 'error';
        $message = get_string('error');
        break;
}

if ($ajax) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'status' => $status,
        'action' => $action,
        'message' => $message,
    ]);
    die;
}

if ($returnurl !== '') {
    redirect(new moodle_url($returnurl), $message, null,
        $status === 'ok' ? \core\output\notification::NOTIFY_SUCCESS : \core\output\notification::NOTIFY_ERROR);
}

redirect(new moodle_url('/'), $message, null,
    $status === 'ok' ? \core\output\notification::NOTIFY_SUCCESS : \core\output\notification::NOTIFY_ERROR);
