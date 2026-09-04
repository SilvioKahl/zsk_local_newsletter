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
 * Weekly digest runner.
 *
 * @package    local_zsk_local_newsletter
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
namespace local_zsk_local_newsletter;

defined('MOODLE_INTERNAL') || die();

/**
 * Shared digest execution and diagnostics.
 */
class digest_runner {

    /**
     * @param bool $ignoreschedule Skip weekday/hour check (for CLI tests).
     * @param bool $dryrun Do not queue e-mails or update lastrun.
     * @return \stdClass
     */
    public static function run(bool $ignoreschedule = false, bool $dryrun = false): \stdClass {
        global $CFG;

        require_once($CFG->dirroot . '/local/zsk_local_newsletter/lib.php');

        $report = (object) [
            'success' => false,
            'reason' => '',
            'queued' => 0,
            'recipients' => 0,
            'matched_events' => 0,
            'diagnostics' => [],
        ];

        if (!local_zsk_local_newsletter_email_delivery_enabled()) {
            $report->reason = 'email_delivery_disabled';
            $report->diagnostics[] = get_string('digest_diag_email_disabled', 'local_zsk_local_newsletter');
            return $report;
        }

        if (!(bool) get_config('local_zsk_local_newsletter', 'digest_enabled')) {
            $report->reason = 'digest_disabled';
            $report->diagnostics[] = get_string('digest_diag_digest_disabled', 'local_zsk_local_newsletter');
            return $report;
        }

        $configuredday = (int) get_config('local_zsk_local_newsletter', 'digest_day');
        $configuredhour = (int) get_config('local_zsk_local_newsletter', 'digest_hour');
        $timezone = \core_date::get_server_timezone();
        $now = usergetdate(time(), $timezone);

        $report->diagnostics[] = get_string('digest_diag_timezone', 'local_zsk_local_newsletter', $timezone);
        $report->diagnostics[] = get_string('digest_diag_now', 'local_zsk_local_newsletter', (object) [
            'wday' => (int) $now['wday'],
            'hour' => (int) $now['hours'],
            'configuredwday' => $configuredday,
            'configuredhour' => $configuredhour,
        ]);

        if (!$ignoreschedule
            && ((int) $now['wday'] !== $configuredday || (int) $now['hours'] !== $configuredhour)) {
            $report->reason = 'wrong_schedule';
            $report->diagnostics[] = get_string('digest_diag_wrong_schedule', 'local_zsk_local_newsletter');
            $report->diagnostics[] = get_string('digest_diag_schedule_tip', 'local_zsk_local_newsletter');
            return $report;
        }

        if (!empty($CFG->noemailever)) {
            $report->reason = 'noemailever';
            $report->diagnostics[] = get_string('digest_diag_noemailever', 'local_zsk_local_newsletter');
            return $report;
        }

        $since = digest_builder::get_last_run();
        $report->diagnostics[] = get_string('digest_diag_last_run', 'local_zsk_local_newsletter', userdate($since));

        $preview = self::preview_content($since);
        $report->matched_events = $preview->termine_count;
        $report->diagnostics[] = get_string('digest_diag_new_courses', 'local_zsk_local_newsletter', $preview->courses);
        $report->diagnostics[] = get_string('digest_diag_new_forums', 'local_zsk_local_newsletter', $preview->forums);
        $report->diagnostics[] = get_string('digest_diag_new_posts', 'local_zsk_local_newsletter', $preview->posts);
        $report->diagnostics[] = get_string(
            'digest_diag_new_termine',
            'local_zsk_local_newsletter',
            (object) [
                'count' => $preview->termine_count,
                'suffix' => $preview->termine_pro ? '' : get_string('digest_diag_termine_nopro', 'local_zsk_local_newsletter'),
            ]
        );

        $content = digest_builder::build_since($since);
        if (!$content['hascontent']) {
            $report->reason = 'no_content';
            $report->diagnostics[] = get_string('digest_diag_no_content', 'local_zsk_local_newsletter');
            if (!$dryrun) {
                digest_builder::set_last_run(time());
                $report->diagnostics[] = get_string('digest_diag_lastrun_updated', 'local_zsk_local_newsletter');
            }
            return $report;
        }

        $includes = local_zsk_local_newsletter_parse_patterns((string) get_config('local_zsk_local_newsletter', 'digest_include'));
        $excludes = local_zsk_local_newsletter_parse_patterns((string) get_config('local_zsk_local_newsletter', 'digest_exclude'));
        $users = recipient_filter::filter_users($includes, $excludes);
        $report->recipients = count($users);

        if (!empty($includes)) {
            $report->diagnostics[] = get_string('digest_diag_include_filter', 'local_zsk_local_newsletter', implode(', ', $includes));
        }
        if (!empty($excludes)) {
            $report->diagnostics[] = get_string('digest_diag_exclude_filter', 'local_zsk_local_newsletter', implode(', ', $excludes));
        }
        $report->diagnostics[] = get_string('digest_diag_recipients', 'local_zsk_local_newsletter', $report->recipients);

        if (empty($users)) {
            $report->reason = 'no_recipients';
            $report->diagnostics[] = get_string('digest_diag_no_recipients', 'local_zsk_local_newsletter');
            return $report;
        }

        if ($dryrun) {
            $report->success = true;
            $report->reason = 'dryrun_ok';
            $report->diagnostics[] = get_string('digest_diag_dryrun', 'local_zsk_local_newsletter');
            return $report;
        }

        [$subject, $bodyhtml, $bodyplain] = self::compose_mail_parts($content);
        $userids = array_keys($users);
        $logid = local_zsk_local_newsletter_queue_send($subject, $bodyhtml, $bodyplain, $userids, 'digest');
        digest_builder::set_last_run(time());

        $report->success = true;
        $report->reason = 'queued';
        $report->queued = count($userids);
        $report->diagnostics[] = get_string('digest_diag_queued', 'local_zsk_local_newsletter', (object) [
            'count' => $report->queued,
            'logid' => $logid,
        ]);
        $report->diagnostics[] = get_string('digest_diag_run_cron', 'local_zsk_local_newsletter');

        return $report;
    }

    /**
     * Send a test digest immediately to one user (does not change lastrun).
     *
     * Content = latest published items (default 5), independent of prior digest runs.
     *
     * @param \stdClass $user
     * @param int $limit
     * @return \stdClass
     */
    public static function send_test_to_user(\stdClass $user, int $limit = digest_builder::TEST_ITEM_LIMIT): \stdClass {
        global $CFG;

        require_once($CFG->dirroot . '/local/zsk_local_newsletter/lib.php');

        $report = (object) [
            'success' => false,
            'reason' => '',
            'itemcount' => 0,
            'diagnostics' => [],
        ];

        if (!local_zsk_local_newsletter_email_delivery_enabled()) {
            $report->reason = 'email_delivery_disabled';
            $report->diagnostics[] = get_string('digest_diag_email_disabled', 'local_zsk_local_newsletter');
            return $report;
        }

        if (!empty($CFG->noemailever)) {
            $report->reason = 'noemailever';
            $report->diagnostics[] = get_string('digest_diag_noemailever', 'local_zsk_local_newsletter');
            return $report;
        }

        $content = digest_builder::build_latest($limit);
        $report->itemcount = (int) ($content['itemcount'] ?? 0);
        if (!$content['hascontent']) {
            $report->reason = 'no_content';
            $report->diagnostics[] = get_string('digest_test_no_content', 'local_zsk_local_newsletter');
            return $report;
        }

        [$subject, $bodyhtml, $bodyplain] = self::compose_mail_parts($content);
        $subject = get_string('compose_test_subject_prefix', 'local_zsk_local_newsletter') . $subject;

        $sent = mailer::send_to_user($user, $subject, $bodyhtml, $bodyplain);
        if (!$sent) {
            $report->reason = 'send_failed';
            $report->diagnostics[] = get_string('compose_test_failed', 'local_zsk_local_newsletter');
            return $report;
        }

        $report->success = true;
        $report->reason = 'sent';
        $report->diagnostics[] = get_string('digest_test_sent', 'local_zsk_local_newsletter', (object) [
            'email' => $user->email,
            'count' => $report->itemcount,
        ]);
        return $report;
    }

    /**
     * Build subject + HTML/plain bodies for digest content (design + footer).
     *
     * @param array{html: string, plain: string, hascontent?: bool} $content
     * @return array{0: string, 1: string, 2: string} subject, html, plain
     */
    public static function compose_mail_parts(array $content): array {
        $subject = local_zsk_local_newsletter_get_digest_subject();
        $introhtml = local_zsk_local_newsletter_get_digest_intro_html();
        $introplain = local_zsk_local_newsletter_get_digest_intro_plain();
        $innerhtml = $introhtml . $content['html'];
        $innerplain = $introplain . "\n\n" . $content['plain'];
        $headline = local_zsk_local_newsletter_get_digest_headline();

        $themeid = \local_zsk_local_newsletter\local\theme_repository::get_active_id(
            \local_zsk_local_newsletter\local\theme_repository::PURPOSE_DIGEST
        );
        [$bodyhtml] = \local_zsk_local_newsletter\local\design::render_message(
            $headline,
            $innerhtml,
            $themeid,
            \local_zsk_local_newsletter\local\theme_repository::PURPOSE_DIGEST
        );
        $bodyplain = $headline . "\n\n" . $innerplain;

        $footerid = (int) get_config('local_zsk_local_newsletter', 'digest_footerid');
        [$bodyhtml, $bodyplain] = \local_zsk_local_newsletter\mailer::append_footer($bodyhtml, $bodyplain, $footerid);

        return [$subject, $bodyhtml, $bodyplain];
    }

    /**
     * @param int $since
     * @return \stdClass
     */
    public static function preview_content(int $since): \stdClass {
        global $CFG;

        $preview = (object) [
            'courses' => count(digest_builder::get_new_courses($since)),
            'forums' => count(digest_builder::get_new_forums($since)),
            'posts' => count(digest_builder::get_new_forum_posts($since)),
            'termine_count' => 0,
            'termine_pro' => false,
        ];

        $lib = $CFG->dirroot . '/local/zsk_termine/lib.php';
        if (is_readable($lib)) {
            require_once($lib);
            if (function_exists('local_zsk_termine_digest_build_section')) {
                if (class_exists(\local_zsk_termine\util\license::class)) {
                    $preview->termine_pro = \local_zsk_termine\util\license::can_use_digest();
                }
                $section = local_zsk_termine_digest_build_section($since);
                if (!empty($section['hascontent'])) {
                    $preview->termine_count = substr_count($section['html'], '<li>');
                }
            }
        }

        return $preview;
    }
}
