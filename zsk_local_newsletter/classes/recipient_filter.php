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
 * Recipient filter helpers.
 *
 * @package    local_zsk_local_newsletter
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
namespace local_zsk_local_newsletter;

defined('MOODLE_INTERNAL') || die();

/**
 * Resolve newsletter recipients with include/exclude e-mail patterns (OR logic).
 */
class recipient_filter {

    /**
     * All eligible users (not deleted, not guest, has email, opted in, not opted out).
     *
     * @return \stdClass[] userid => user record
     */
    public static function get_base_users(): array {
        global $DB;

        $sql = "SELECT u.id, u.email, u.firstname, u.lastname, u.maildisplay, u.mailformat,
                       u.suspended, u.auth, u.deleted
                  FROM {user} u
                 WHERE u.deleted = 0
                   AND u.id > 1
                   AND u.email <> ''
                   AND u.email IS NOT NULL";

        $users = $DB->get_records_sql($sql);
        $result = [];

        foreach ($users as $user) {
            if (!empty($user->suspended)) {
                continue;
            }
            if (local_zsk_local_newsletter_user_is_blocked((int) $user->id)) {
                continue;
            }
            if (!local_zsk_local_newsletter_user_opted_in((int) $user->id)) {
                continue;
            }
            if (local_zsk_local_newsletter_user_opted_out((int) $user->id)) {
                continue;
            }
            if (!validate_email($user->email)) {
                continue;
            }
            $result[(int) $user->id] = $user;
        }

        return $result;
    }

    /**
     * Apply include (OR) and exclude (OR) rules. Exclude first, then include.
     *
     * @param string[] $includepatterns Empty = all (after exclude).
     * @param string[] $excludepatterns
     * @return \stdClass[] userid => user
     */
    public static function filter_users(array $includepatterns, array $excludepatterns): array {
        $users = self::get_base_users();

        if (!empty($excludepatterns)) {
            foreach ($users as $id => $user) {
                if (self::email_matches_any($user->email, $excludepatterns)) {
                    unset($users[$id]);
                }
            }
        }

        if (!empty($includepatterns)) {
            $filtered = [];
            foreach ($users as $id => $user) {
                if (self::email_matches_any($user->email, $includepatterns)) {
                    $filtered[$id] = $user;
                }
            }
            $users = $filtered;
        }

        return $users;
    }

    /**
     * @param string $email
     * @param string[] $patterns
     * @return bool
     */
    public static function email_matches_any(string $email, array $patterns): bool {
        $email = \core_text::strtolower(trim($email));
        foreach ($patterns as $pattern) {
            $pattern = \core_text::strtolower(trim($pattern));
            if ($pattern === '') {
                continue;
            }
            if (strpos($email, $pattern) !== false) {
                return true;
            }
        }
        return false;
    }

    /**
     * Count recipients for preview.
     *
     * @param string[] $includepatterns
     * @param string[] $excludepatterns
     * @return int
     */
    public static function count_recipients(array $includepatterns, array $excludepatterns): int {
        return count(self::filter_users($includepatterns, $excludepatterns));
    }
}
