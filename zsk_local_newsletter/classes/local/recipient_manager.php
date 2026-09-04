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
 * Recipient listing and admin block helpers.
 *
 * @package    local_zsk_local_newsletter
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_zsk_local_newsletter\local;

defined('MOODLE_INTERNAL') || die();

/**
 * Query helpers for the manage recipients admin page.
 */
class recipient_manager {

    public const STATUS_ALL = '';
    public const STATUS_OPTED_IN = 'opted_in';
    public const STATUS_OPTED_OUT = 'opted_out';
    public const STATUS_PENDING = 'pending';
    public const STATUS_BLOCKED = 'blocked';

    public const PER_PAGE = 50;

    /**
     * @return bool
     */
    public static function blocked_table_exists(): bool {
        global $DB;
        return $DB->get_manager()->table_exists('local_zsk_local_newsletter_blocked');
    }

    /**
     * Count users matching search and status filter.
     *
     * @param string $query
     * @param string $status
     * @return int
     */
    public static function count(string $query = '', string $status = self::STATUS_ALL): int {
        global $DB;

        list($sql, $params) = self::build_from_where($query, $status);
        return (int) $DB->count_records_sql("SELECT COUNT(1) {$sql}", $params);
    }

    /**
     * Get one page of recipient rows.
     *
     * @param string $query
     * @param string $status
     * @param int $page 0-based page index
     * @param int $perpage
     * @return \stdClass[]
     */
    public static function get_page(string $query = '', string $status = self::STATUS_ALL,
            int $page = 0, int $perpage = self::PER_PAGE): array {
        global $DB;

        list($fromwhere, $params) = self::build_from_where($query, $status);

        $consentselect = '';
        if (self::optin_consent_fields_exist()) {
            $consentselect = ', oi.consent_version AS consent_version,
                       oi.consent_text AS consent_text,
                       oi.consent_lang AS consent_lang';
        }

        $sql = "SELECT u.id, u.firstname, u.lastname, u.email,
                       oi.timecreated AS optin_time,
                       oi.source AS optin_source
                       {$consentselect},
                       oo.timecreated AS optout_time,
                       bl.timecreated AS blocked_time
                {$fromwhere}
                ORDER BY u.lastname ASC, u.firstname ASC, u.id ASC";

        $limitfrom = max(0, $page) * max(1, $perpage);
        return $DB->get_records_sql($sql, $params, $limitfrom, $perpage);
    }

    /**
     * Whether opt-in consent audit columns exist.
     *
     * @return bool
     */
    public static function optin_consent_fields_exist(): bool {
        global $DB;
        static $exists = null;

        if ($exists !== null) {
            return $exists;
        }

        $dbman = $DB->get_manager();
        $table = new \xmldb_table('local_zsk_local_newsletter_optin');
        $exists = $dbman->table_exists($table)
            && $dbman->field_exists($table, new \xmldb_field('consent_version'))
            && $dbman->field_exists($table, new \xmldb_field('consent_text'))
            && $dbman->field_exists($table, new \xmldb_field('consent_lang'));

        return $exists;
    }

    /**
     * Derive display status key for a listing row.
     *
     * @param \stdClass $row
     * @return string opted_in|opted_out|pending|blocked
     */
    public static function resolve_status(\stdClass $row): string {
        if (!empty($row->blocked_time)) {
            return self::STATUS_BLOCKED;
        }
        if (!empty($row->optin_time)) {
            return self::STATUS_OPTED_IN;
        }
        if (!empty($row->optout_time)) {
            return self::STATUS_OPTED_OUT;
        }
        return self::STATUS_PENDING;
    }

    /**
     * Block a user from receiving newsletters.
     *
     * @param int $userid
     * @param int|null $usermodified
     * @return bool True if a new block row was created
     */
    public static function block(int $userid, ?int $usermodified = null): bool {
        global $DB, $USER;

        if ($userid <= 1 || !self::blocked_table_exists()) {
            return false;
        }
        if ($DB->record_exists('local_zsk_local_newsletter_blocked', ['userid' => $userid])) {
            return false;
        }

        $DB->insert_record('local_zsk_local_newsletter_blocked', (object) [
            'userid' => $userid,
            'timecreated' => time(),
            'usermodified' => $usermodified ?? (int) ($USER->id ?? 0),
        ]);
        return true;
    }

    /**
     * Remove admin block for a user.
     *
     * @param int $userid
     * @return bool True if a row was deleted
     */
    public static function unblock(int $userid): bool {
        global $DB;

        if ($userid <= 1 || !self::blocked_table_exists()) {
            return false;
        }
        return (bool) $DB->delete_records('local_zsk_local_newsletter_blocked', ['userid' => $userid]);
    }

    /**
     * Build FROM/WHERE fragment and params.
     *
     * @param string $query
     * @param string $status
     * @return array{0: string, 1: array}
     */
    protected static function build_from_where(string $query, string $status): array {
        global $DB;

        $params = [];
        $sql = "FROM {user} u
                LEFT JOIN {local_zsk_local_newsletter_optin} oi ON oi.userid = u.id
                LEFT JOIN {local_zsk_local_newsletter_optout} oo ON oo.userid = u.id
                LEFT JOIN {local_zsk_local_newsletter_blocked} bl ON bl.userid = u.id
               WHERE u.deleted = 0
                 AND u.id > 1";

        $query = trim($query);
        if ($query !== '') {
            $params['qfn'] = '%' . $query . '%';
            $params['qln'] = '%' . $query . '%';
            $params['qem'] = '%' . $query . '%';
            $sql .= ' AND (' . $DB->sql_like('u.firstname', ':qfn', false)
                . ' OR ' . $DB->sql_like('u.lastname', ':qln', false)
                . ' OR ' . $DB->sql_like('u.email', ':qem', false) . ')';
        }

        switch ($status) {
            case self::STATUS_OPTED_IN:
                $sql .= ' AND oi.userid IS NOT NULL AND bl.userid IS NULL';
                break;
            case self::STATUS_OPTED_OUT:
                $sql .= ' AND oo.userid IS NOT NULL AND bl.userid IS NULL';
                break;
            case self::STATUS_PENDING:
                $sql .= ' AND oi.userid IS NULL AND oo.userid IS NULL AND bl.userid IS NULL';
                break;
            case self::STATUS_BLOCKED:
                $sql .= ' AND bl.userid IS NOT NULL';
                break;
            default:
                break;
        }

        return [$sql, $params];
    }
}
