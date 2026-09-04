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
 * Privacy provider for newsletter user data.
 *
 * @package    local_zsk_local_newsletter
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_zsk_local_newsletter\privacy;

defined('MOODLE_INTERNAL') || die();

use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\transform;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;

/**
 * Privacy provider for opt-in, opt-out, access lists and send logs.
 */
class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\plugin\provider,
    \core_privacy\local\request\core_userlist_provider {

    public const TABLE_OPTIN = 'local_zsk_local_newsletter_optin';
    public const TABLE_OPTOUT = 'local_zsk_local_newsletter_optout';
    public const TABLE_PENDING = 'local_zsk_local_newsletter_pending';
    public const TABLE_BLOCKED = 'local_zsk_local_newsletter_blocked';
    public const TABLE_ALLOW_NAV = 'local_zsk_local_newsletter_allow_nav';
    public const TABLE_ALLOW_SEND = 'local_zsk_local_newsletter_allow_send';
    public const TABLE_SENDLOG = 'local_zsk_local_newsletter_sendlog';

    /**
     * @param \core_privacy\local\metadata\collection $collection
     * @return \core_privacy\local\metadata\collection
     */
    public static function get_metadata(\core_privacy\local\metadata\collection $collection): \core_privacy\local\metadata\collection {
        $collection->add_database_table(self::TABLE_OPTIN, [
            'userid' => 'privacy:metadata:userid',
            'timecreated' => 'privacy:metadata:timecreated',
            'source' => 'privacy:metadata:source',
            'consent_version' => 'privacy:metadata:consent_version',
            'consent_text' => 'privacy:metadata:consent_text',
            'consent_lang' => 'privacy:metadata:consent_lang',
        ], 'privacy:metadata:optin');

        $collection->add_database_table(self::TABLE_OPTOUT, [
            'userid' => 'privacy:metadata:userid',
            'timecreated' => 'privacy:metadata:timecreated',
        ], 'privacy:metadata:optout');

        $collection->add_database_table(self::TABLE_PENDING, [
            'userid' => 'privacy:metadata:userid',
            'timecreated' => 'privacy:metadata:timecreated',
            'timeexpires' => 'privacy:metadata:timeexpires',
            'source' => 'privacy:metadata:source',
            'consent_version' => 'privacy:metadata:consent_version',
            'consent_text' => 'privacy:metadata:consent_text',
            'consent_lang' => 'privacy:metadata:consent_lang',
        ], 'privacy:metadata:pending');

        $collection->add_database_table(self::TABLE_BLOCKED, [
            'userid' => 'privacy:metadata:userid',
            'timecreated' => 'privacy:metadata:timecreated',
            'usermodified' => 'privacy:metadata:usermodified',
        ], 'privacy:metadata:blocked');

        $collection->add_database_table(self::TABLE_ALLOW_NAV, [
            'userid' => 'privacy:metadata:userid',
            'timecreated' => 'privacy:metadata:timecreated',
        ], 'privacy:metadata:allownav');

        $collection->add_database_table(self::TABLE_ALLOW_SEND, [
            'userid' => 'privacy:metadata:userid',
            'timecreated' => 'privacy:metadata:timecreated',
        ], 'privacy:metadata:allowsend');

        $collection->add_database_table(self::TABLE_SENDLOG, [
            'senderid' => 'privacy:metadata:senderid',
            'subject' => 'privacy:metadata:subject',
            'sendtype' => 'privacy:metadata:sendtype',
            'recipientcount' => 'privacy:metadata:recipientcount',
            'timesent' => 'privacy:metadata:timesent',
        ], 'privacy:metadata:sendlog');

        $collection->add_subsystem_link('core_files', [], 'privacy:metadata:messagefiles');

        return $collection;
    }

    /**
     * @param contextlist $contextlist
     * @param int $userid
     * @return void
     */
    public static function get_contexts_for_userid(contextlist $contextlist, int $userid): void {
        if (self::user_has_stored_data($userid)) {
            $contextlist->add_system_context();
        }
    }

    /**
     * @param approved_contextlist $contextlist
     * @return void
     */
    public static function export_user_data(approved_contextlist $contextlist): void {
        global $DB;

        if ($contextlist->count() === 0) {
            return;
        }

        $userid = $contextlist->get_user()->id;
        $context = \context_system::instance();
        $data = (object) [];

        if ($DB->get_manager()->table_exists(self::TABLE_OPTIN)) {
            $optin = $DB->get_record(self::TABLE_OPTIN, ['userid' => $userid]);
            if ($optin) {
                $data->optin = (object) [
                    'timecreated' => transform::datetime($optin->timecreated),
                    'source' => $optin->source,
                    'consent_version' => $optin->consent_version ?? '',
                    'consent_text' => $optin->consent_text ?? '',
                    'consent_lang' => $optin->consent_lang ?? '',
                ];
            }
        }

        if ($DB->get_manager()->table_exists(self::TABLE_PENDING)) {
            $pending = $DB->get_record(self::TABLE_PENDING, ['userid' => $userid]);
            if ($pending) {
                $data->pending = (object) [
                    'timecreated' => transform::datetime($pending->timecreated),
                    'timeexpires' => transform::datetime($pending->timeexpires),
                    'source' => $pending->source,
                    'consent_version' => $pending->consent_version ?? '',
                    'consent_text' => $pending->consent_text ?? '',
                    'consent_lang' => $pending->consent_lang ?? '',
                ];
            }
        }

        $optout = $DB->get_record(self::TABLE_OPTOUT, ['userid' => $userid]);
        if ($optout) {
            $data->optout = (object) [
                'timecreated' => transform::datetime($optout->timecreated),
            ];
        }

        if ($DB->get_manager()->table_exists(self::TABLE_BLOCKED)) {
            $blocked = $DB->get_record(self::TABLE_BLOCKED, ['userid' => $userid]);
            if ($blocked) {
                $data->blocked = (object) [
                    'timecreated' => transform::datetime($blocked->timecreated),
                    'usermodified' => (int) $blocked->usermodified,
                ];
            }
        }

        if ($DB->record_exists(self::TABLE_ALLOW_NAV, ['userid' => $userid])) {
            $data->navigationallowlist = get_string('privacy:export:navigationallowlist', 'local_zsk_local_newsletter');
        }

        if ($DB->record_exists(self::TABLE_ALLOW_SEND, ['userid' => $userid])) {
            $data->sendallowlist = get_string('privacy:export:sendallowlist', 'local_zsk_local_newsletter');
        }

        $sendlogs = $DB->get_records(self::TABLE_SENDLOG, ['senderid' => $userid], 'timesent ASC');
        if (!empty($sendlogs)) {
            $entries = [];
            foreach ($sendlogs as $log) {
                $entries[] = (object) [
                    'subject' => $log->subject,
                    'sendtype' => $log->sendtype,
                    'recipientcount' => (int) $log->recipientcount,
                    'timesent' => transform::datetime($log->timesent),
                ];
            }
            $data->sendlog = $entries;
        }

        if (!empty((array) $data)) {
            writer::with_context($context)->export_data([], $data);
        }
    }

    /**
     * @param \context $context
     * @return void
     */
    public static function delete_data_for_all_users_in_context(\context $context): void {
        if ($context->contextlevel !== CONTEXT_SYSTEM) {
            return;
        }

        global $DB;
        if ($DB->get_manager()->table_exists(self::TABLE_OPTIN)) {
            $DB->delete_records(self::TABLE_OPTIN);
        }
        if ($DB->get_manager()->table_exists(self::TABLE_PENDING)) {
            $DB->delete_records(self::TABLE_PENDING);
        }
        $DB->delete_records(self::TABLE_OPTOUT);
        if ($DB->get_manager()->table_exists(self::TABLE_BLOCKED)) {
            $DB->delete_records(self::TABLE_BLOCKED);
        }
        $DB->delete_records(self::TABLE_ALLOW_NAV);
        $DB->delete_records(self::TABLE_ALLOW_SEND);
        $DB->delete_records(self::TABLE_SENDLOG);
    }

    /**
     * @param approved_contextlist $contextlist
     * @return void
     */
    public static function delete_data_for_user(approved_contextlist $contextlist): void {
        if ($contextlist->count() === 0) {
            return;
        }

        self::delete_user_data($contextlist->get_user()->id);
    }

    /**
     * @param userlist $userlist
     * @return void
     */
    public static function get_users_in_context(userlist $userlist): void {
        if ($userlist->get_context()->contextlevel !== CONTEXT_SYSTEM) {
            return;
        }

        global $DB;

        $userids = [];
        if ($DB->get_manager()->table_exists(self::TABLE_OPTIN)) {
            $userids = array_merge($userids, $DB->get_fieldset_select(self::TABLE_OPTIN, 'userid', '1=1'));
        }
        if ($DB->get_manager()->table_exists(self::TABLE_PENDING)) {
            $userids = array_merge($userids, $DB->get_fieldset_select(self::TABLE_PENDING, 'userid', '1=1'));
        }
        $userids = array_merge($userids, $DB->get_fieldset_select(self::TABLE_OPTOUT, 'userid', '1=1'));
        if ($DB->get_manager()->table_exists(self::TABLE_BLOCKED)) {
            $userids = array_merge($userids, $DB->get_fieldset_select(self::TABLE_BLOCKED, 'userid', '1=1'));
        }
        $userids = array_merge($userids, $DB->get_fieldset_select(self::TABLE_ALLOW_NAV, 'userid', '1=1'));
        $userids = array_merge($userids, $DB->get_fieldset_select(self::TABLE_ALLOW_SEND, 'userid', '1=1'));
        $userids = array_merge($userids, $DB->get_fieldset_select(self::TABLE_SENDLOG, 'senderid', 'senderid > 0'));

        foreach (array_unique(array_map('intval', $userids)) as $userid) {
            if ($userid > 0) {
                $userlist->add_user($userid);
            }
        }
    }

    /**
     * @param approved_userlist $userlist
     * @return void
     */
    public static function delete_data_for_users(approved_userlist $userlist): void {
        foreach ($userlist->get_userids() as $userid) {
            self::delete_user_data((int) $userid);
        }
    }

    /**
     * @param int $userid
     * @return bool
     */
    protected static function user_has_stored_data(int $userid): bool {
        global $DB;

        if ($DB->get_manager()->table_exists(self::TABLE_OPTIN)
                && $DB->record_exists(self::TABLE_OPTIN, ['userid' => $userid])) {
            return true;
        }
        if ($DB->get_manager()->table_exists(self::TABLE_PENDING)
                && $DB->record_exists(self::TABLE_PENDING, ['userid' => $userid])) {
            return true;
        }
        if ($DB->record_exists(self::TABLE_OPTOUT, ['userid' => $userid])) {
            return true;
        }
        if ($DB->get_manager()->table_exists(self::TABLE_BLOCKED)
                && $DB->record_exists(self::TABLE_BLOCKED, ['userid' => $userid])) {
            return true;
        }
        if ($DB->record_exists(self::TABLE_ALLOW_NAV, ['userid' => $userid])) {
            return true;
        }
        if ($DB->record_exists(self::TABLE_ALLOW_SEND, ['userid' => $userid])) {
            return true;
        }
        if ($DB->record_exists(self::TABLE_SENDLOG, ['senderid' => $userid])) {
            return true;
        }

        return false;
    }

    /**
     * @param int $userid
     * @return void
     */
    protected static function delete_user_data(int $userid): void {
        global $DB;

        if ($DB->get_manager()->table_exists(self::TABLE_OPTIN)) {
            $DB->delete_records(self::TABLE_OPTIN, ['userid' => $userid]);
        }
        if ($DB->get_manager()->table_exists(self::TABLE_PENDING)) {
            $DB->delete_records(self::TABLE_PENDING, ['userid' => $userid]);
        }
        $DB->delete_records(self::TABLE_OPTOUT, ['userid' => $userid]);
        if ($DB->get_manager()->table_exists(self::TABLE_BLOCKED)) {
            $DB->delete_records(self::TABLE_BLOCKED, ['userid' => $userid]);
        }
        $DB->delete_records(self::TABLE_ALLOW_NAV, ['userid' => $userid]);
        $DB->delete_records(self::TABLE_ALLOW_SEND, ['userid' => $userid]);
        $DB->delete_records(self::TABLE_SENDLOG, ['senderid' => $userid]);

        $fs = get_file_storage();
        $context = \context_system::instance();
        $fs->delete_area_files(
            $context->id,
            'local_zsk_local_newsletter',
            \local_zsk_local_newsletter\local\design::FILEAREA_MESSAGE_TEST,
            $userid
        );
    }
}
