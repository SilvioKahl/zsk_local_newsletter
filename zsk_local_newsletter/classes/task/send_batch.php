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
 * Send newsletter batch task.
 *
 * @package    local_zsk_local_newsletter
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
namespace local_zsk_local_newsletter\task;

defined('MOODLE_INTERNAL') || die();

/**
 * Adhoc task: send newsletter to a batch of users.
 */
class send_batch extends \core\task\adhoc_task {

    /**
     * @return string
     */
    public function get_name(): string {
        return get_string('task_send_batch', 'local_zsk_local_newsletter');
    }

    /**
     * @return void
     */
    public function execute(): void {
        global $CFG;

        require_once($CFG->dirroot . '/local/zsk_local_newsletter/lib.php');

        if (!local_zsk_local_newsletter_email_delivery_enabled()) {
            mtrace('local_zsk_local_newsletter send_batch: email delivery disabled in settings, skipping.');
            return;
        }

        $data = $this->get_custom_data();
        if (empty($data) || empty($data->userids) || !is_array($data->userids)) {
            mtrace('local_zsk_local_newsletter send_batch: no recipients in task data, skipping.');
            return;
        }

        $subject = trim((string) ($data->subject ?? ''));
        $bodyhtml = (string) ($data->bodyhtml ?? '');
        $bodyplain = (string) ($data->bodyplain ?? '');

        if ($subject === '') {
            mtrace('local_zsk_local_newsletter send_batch: empty subject, skipping.');
            return;
        }

        $sent = 0;
        $skipped = 0;
        $failed = 0;

        foreach ($data->userids as $userid) {
            $userid = (int) $userid;
            if ($userid <= 1) {
                $skipped++;
                continue;
            }

            $user = \core_user::get_user($userid, '*', IGNORE_MISSING);
            if (!$user || !empty($user->deleted) || empty($user->email)) {
                mtrace("local_zsk_local_newsletter send_batch: skip user {$userid} (missing, deleted or no email).");
                $skipped++;
                continue;
            }

            if (local_zsk_local_newsletter_user_is_blocked($userid)) {
                $skipped++;
                continue;
            }

            if (!local_zsk_local_newsletter_user_opted_in($userid)) {
                $skipped++;
                continue;
            }

            if (local_zsk_local_newsletter_user_opted_out($userid)) {
                $skipped++;
                continue;
            }

            try {
                $ok = \local_zsk_local_newsletter\mailer::send_to_user($user, $subject, $bodyhtml, $bodyplain);
                if ($ok) {
                    $sent++;
                } else {
                    $failed++;
                    mtrace("local_zsk_local_newsletter send_batch: email_to_user returned false for user {$userid}.");
                }
            } catch (\Throwable $e) {
                $failed++;
                mtrace('local_zsk_local_newsletter send_batch: exception for user ' . $userid . ': ' . $e->getMessage());
            }
        }

        mtrace("local_zsk_local_newsletter send_batch: sent={$sent}, skipped={$skipped}, failed={$failed}.");
    }
}
