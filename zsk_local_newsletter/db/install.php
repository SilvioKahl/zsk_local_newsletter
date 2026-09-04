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
 * Install hooks for local_zsk_local_newsletter.
 *
 * @package    local_zsk_local_newsletter
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
defined('MOODLE_INTERNAL') || die();

/**
 * Post-install defaults.
 */
function xmldb_local_zsk_local_newsletter_install() {
    global $CFG, $DB;

    if (!$DB->record_exists('local_zsk_local_newsletter_digest_state', ['id' => 1])) {
        $DB->insert_record('local_zsk_local_newsletter_digest_state', (object) [
            'id' => 1,
            'lastrun' => strtotime('-7 days'),
        ]);
    }

    require_once($CFG->dirroot . '/local/zsk_local_newsletter/lib.php');
    local_zsk_local_newsletter_seed_config_defaults();

    require_once($CFG->dirroot . '/local/zsk_local_newsletter/classes/local/theme_repository.php');
    \local_zsk_local_newsletter\local\theme_repository::ensure_ready(
        \local_zsk_local_newsletter\local\theme_repository::PURPOSE_NEWSLETTER
    );
    \local_zsk_local_newsletter\local\theme_repository::seed_presets(
        \local_zsk_local_newsletter\local\theme_repository::PURPOSE_NEWSLETTER,
        true
    );
    \local_zsk_local_newsletter\local\theme_repository::ensure_ready(
        \local_zsk_local_newsletter\local\theme_repository::PURPOSE_DIGEST
    );
    \local_zsk_local_newsletter\local\theme_repository::seed_presets(
        \local_zsk_local_newsletter\local\theme_repository::PURPOSE_DIGEST,
        true
    );

    return true;
}
