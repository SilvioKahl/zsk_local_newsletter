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
 * Design themes for newsletter and digest.
 *
 * @package    local_zsk_local_newsletter
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_zsk_local_newsletter\local;

defined('MOODLE_INTERNAL') || die();

/**
 * CRUD and migration for design themes.
 */
class theme_repository {

    public const TABLE = 'local_zsk_local_newsletter_theme';
    public const PURPOSE_NEWSLETTER = 'newsletter';
    public const PURPOSE_DIGEST = 'digest';

    public const CONFIG_ACTIVE = 'design_active_themeid';
    public const CONFIG_ACTIVE_DIGEST = 'design_active_digest_themeid';

    /**
     * @return bool
     */
    public static function table_exists(): bool {
        global $DB;
        return $DB->get_manager()->table_exists(self::TABLE);
    }

    /**
     * Whether the purpose column exists.
     *
     * @return bool
     */
    public static function purpose_field_exists(): bool {
        global $DB;
        static $exists = null;
        if ($exists !== null) {
            return $exists;
        }
        if (!self::table_exists()) {
            $exists = false;
            return false;
        }
        $exists = $DB->get_manager()->field_exists(self::TABLE, 'purpose');
        return $exists;
    }

    /**
     * Normalize purpose to a known value.
     *
     * @param string $purpose
     * @return string
     */
    public static function normalize_purpose(string $purpose): string {
        return $purpose === self::PURPOSE_DIGEST ? self::PURPOSE_DIGEST : self::PURPOSE_NEWSLETTER;
    }

    /**
     * Config key for the active theme of a purpose.
     *
     * @param string $purpose
     * @return string
     */
    public static function active_config_key(string $purpose): string {
        $purpose = self::normalize_purpose($purpose);
        return $purpose === self::PURPOSE_DIGEST ? self::CONFIG_ACTIVE_DIGEST : self::CONFIG_ACTIVE;
    }

    /**
     * Ensure themes exist for a purpose (migrate / seed samples if needed).
     *
     * @param string $purpose
     * @return void
     */
    public static function ensure_ready(string $purpose = self::PURPOSE_NEWSLETTER): void {
        if (!self::table_exists()) {
            return;
        }
        $purpose = self::normalize_purpose($purpose);
        global $DB;

        $count = self::count_for_purpose($purpose);
        if ($count > 0) {
            self::ensure_active_valid($purpose);
            return;
        }

        if ($purpose === self::PURPOSE_NEWSLETTER) {
            // Prefer legacy single-theme migration; then add remaining sample presets.
            if ($DB->count_records(self::TABLE) === 0) {
                self::migrate_from_config();
            }
            self::seed_presets($purpose, false);
        } else {
            self::seed_presets($purpose, true);
        }
        self::ensure_active_valid($purpose);
    }

    /**
     * Count themes for a purpose (or all rows if purpose column missing).
     *
     * @param string $purpose
     * @return int
     */
    public static function count_for_purpose(string $purpose): int {
        global $DB;
        $purpose = self::normalize_purpose($purpose);
        if (!self::purpose_field_exists()) {
            return $purpose === self::PURPOSE_NEWSLETTER ? (int) $DB->count_records(self::TABLE) : 0;
        }
        return (int) $DB->count_records(self::TABLE, ['purpose' => $purpose]);
    }

    /**
     * Import legacy design_html / design_blocks / design_logourl into theme #1 (newsletter).
     *
     * @return int New theme id.
     */
    public static function migrate_from_config(): int {
        global $DB;

        $now = time();
        $html = get_config('local_zsk_local_newsletter', 'design_html');
        $blocks = get_config('local_zsk_local_newsletter', design_builder::CONFIG_KEY);
        $logourl = get_config('local_zsk_local_newsletter', 'design_logourl');

        if (!is_string($html) || trim($html) === '') {
            $html = design_builder::render_html(design_builder::default_document());
        }
        if (!is_string($blocks) || trim($blocks) === '') {
            $blocks = json_encode(design_builder::default_document(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }
        if (!is_string($logourl)) {
            $logourl = '';
        }

        $defaultname = 'Standard';
        if (get_string_manager()->string_exists('theme_default_name', 'local_zsk_local_newsletter')) {
            $defaultname = get_string('theme_default_name', 'local_zsk_local_newsletter');
        }

        $record = (object) [
            'name' => $defaultname,
            'html' => $html,
            'blocks' => $blocks,
            'logourl' => trim($logourl),
            'timecreated' => $now,
            'timemodified' => $now,
        ];
        if (self::purpose_field_exists()) {
            $record->purpose = self::PURPOSE_NEWSLETTER;
        }
        $id = (int) $DB->insert_record(self::TABLE, $record);
        set_config(self::CONFIG_ACTIVE, $id, 'local_zsk_local_newsletter');

        self::copy_logo_area(0, $id);

        return $id;
    }

    /**
     * Seed built-in sample themes for a purpose.
     *
     * @param string $purpose
     * @param bool $forceemptycreate Create even when themes already exist (only missing presets by name).
     * @return int Number of themes created
     */
    public static function seed_presets(string $purpose, bool $forceemptycreate = true): int {
        global $DB;

        if (!self::table_exists()) {
            return 0;
        }
        $purpose = self::normalize_purpose($purpose);
        $created = 0;
        $existingnames = [];
        foreach (self::get_records_for_purpose($purpose) as $theme) {
            $existingnames[\core_text::strtolower(trim($theme->name))] = true;
        }

        $firstid = 0;
        foreach (theme_presets::all() as $preset) {
            $name = get_string($preset['namekey'], 'local_zsk_local_newsletter');
            $key = \core_text::strtolower(trim($name));
            if (isset($existingnames[$key])) {
                continue;
            }

            $doc = design_builder::normalize_document($preset['document']);
            $now = time();
            $record = (object) [
                'name' => $name,
                'html' => design_builder::render_html($doc),
                'blocks' => json_encode($doc, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'logourl' => '',
                'timecreated' => $now,
                'timemodified' => $now,
            ];
            if (self::purpose_field_exists()) {
                $record->purpose = $purpose;
            }
            $id = (int) $DB->insert_record(self::TABLE, $record);
            if ($firstid === 0) {
                $firstid = $id;
            }
            $existingnames[$key] = true;
            $created++;
        }

        if ($created > 0) {
            $cfg = self::active_config_key($purpose);
            $active = (int) get_config('local_zsk_local_newsletter', $cfg);
            if ($active <= 0 || !$DB->record_exists(self::TABLE, ['id' => $active])) {
                if ($firstid > 0) {
                    set_config($cfg, $firstid, 'local_zsk_local_newsletter');
                } else {
                    self::ensure_active_valid($purpose);
                }
            }
        }

        return $created;
    }

    /**
     * @param string $purpose
     * @return \stdClass[]
     */
    public static function get_records_for_purpose(string $purpose): array {
        global $DB;
        $purpose = self::normalize_purpose($purpose);
        if (!self::purpose_field_exists()) {
            return $purpose === self::PURPOSE_NEWSLETTER
                ? $DB->get_records(self::TABLE, null, 'name ASC, id ASC')
                : [];
        }
        return $DB->get_records(self::TABLE, ['purpose' => $purpose], 'name ASC, id ASC');
    }

    /**
     * @param string $purpose
     * @return void
     */
    public static function ensure_active_valid(string $purpose = self::PURPOSE_NEWSLETTER): void {
        global $DB;
        $purpose = self::normalize_purpose($purpose);
        $cfg = self::active_config_key($purpose);
        $active = (int) get_config('local_zsk_local_newsletter', $cfg);

        if ($active > 0) {
            if (self::purpose_field_exists()) {
                if ($DB->record_exists(self::TABLE, ['id' => $active, 'purpose' => $purpose])) {
                    return;
                }
            } else if ($DB->record_exists(self::TABLE, ['id' => $active])) {
                return;
            }
        }

        $records = self::get_records_for_purpose($purpose);
        if (!empty($records)) {
            $first = reset($records);
            set_config($cfg, (int) $first->id, 'local_zsk_local_newsletter');
        }
    }

    /**
     * @param string $purpose
     * @return int
     */
    public static function get_active_id(string $purpose = self::PURPOSE_NEWSLETTER): int {
        self::ensure_ready($purpose);
        return (int) get_config('local_zsk_local_newsletter', self::active_config_key($purpose));
    }

    /**
     * @param int $themeid
     * @param string $purpose
     * @return void
     */
    public static function set_active(int $themeid, string $purpose = self::PURPOSE_NEWSLETTER): void {
        global $DB;
        $purpose = self::normalize_purpose($purpose);
        $params = ['id' => $themeid];
        if (self::purpose_field_exists()) {
            $params['purpose'] = $purpose;
        }
        if ($themeid <= 0 || !$DB->record_exists(self::TABLE, $params)) {
            throw new \moodle_exception('invalidtheme', 'local_zsk_local_newsletter');
        }
        set_config(self::active_config_key($purpose), $themeid, 'local_zsk_local_newsletter');
    }

    /**
     * @param int $themeid
     * @return \stdClass
     */
    public static function get(int $themeid): \stdClass {
        global $DB;
        $record = $DB->get_record(self::TABLE, ['id' => $themeid]);
        if (!$record) {
            throw new \moodle_exception('invalidtheme', 'local_zsk_local_newsletter');
        }
        if (!isset($record->purpose) || $record->purpose === '') {
            $record->purpose = self::PURPOSE_NEWSLETTER;
        }
        return $record;
    }

    /**
     * @param string $purpose
     * @return \stdClass
     */
    public static function get_active(string $purpose = self::PURPOSE_NEWSLETTER): \stdClass {
        return self::get(self::get_active_id($purpose));
    }

    /**
     * @param string $purpose
     * @return array<int,string>
     */
    public static function get_menu(string $purpose = self::PURPOSE_NEWSLETTER): array {
        self::ensure_ready($purpose);
        $menu = [];
        foreach (self::get_records_for_purpose($purpose) as $theme) {
            $menu[(int) $theme->id] = $theme->name;
        }
        return $menu;
    }

    /**
     * @param string $name
     * @param int|null $fromid Duplicate source theme id.
     * @param string $purpose
     * @return int
     */
    public static function create(string $name, ?int $fromid = null, string $purpose = self::PURPOSE_NEWSLETTER): int {
        global $DB;
        $purpose = self::normalize_purpose($purpose);
        self::ensure_ready($purpose);
        $name = trim($name);
        if ($name === '') {
            $name = get_string('theme_untitled', 'local_zsk_local_newsletter');
        }

        $now = time();
        if ($fromid) {
            $source = self::get($fromid);
            $record = (object) [
                'name' => $name,
                'html' => $source->html,
                'blocks' => $source->blocks,
                'logourl' => $source->logourl,
                'timecreated' => $now,
                'timemodified' => $now,
            ];
            if (self::purpose_field_exists()) {
                $record->purpose = $purpose;
            }
            $id = (int) $DB->insert_record(self::TABLE, $record);
            self::copy_logo_area($fromid, $id);
            return $id;
        }

        $doc = design_builder::default_document();
        $record = (object) [
            'name' => $name,
            'html' => design_builder::render_html($doc),
            'blocks' => json_encode($doc, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'logourl' => '',
            'timecreated' => $now,
            'timemodified' => $now,
        ];
        if (self::purpose_field_exists()) {
            $record->purpose = $purpose;
        }
        return (int) $DB->insert_record(self::TABLE, $record);
    }

    /**
     * @param int $themeid
     * @param array $fields name|html|blocks|logourl|purpose
     * @return void
     */
    public static function update(int $themeid, array $fields): void {
        global $DB;
        $record = self::get($themeid);
        foreach (['name', 'html', 'blocks', 'logourl', 'purpose'] as $key) {
            if (array_key_exists($key, $fields)) {
                $record->{$key} = $fields[$key];
            }
        }
        $record->timemodified = time();
        $DB->update_record(self::TABLE, $record);
    }

    /**
     * @param int $themeid
     * @param string $purpose
     * @return void
     */
    public static function delete(int $themeid, string $purpose = self::PURPOSE_NEWSLETTER): void {
        global $DB;
        $purpose = self::normalize_purpose($purpose);
        self::ensure_ready($purpose);
        if (self::count_for_purpose($purpose) <= 1) {
            throw new \moodle_exception('theme_cannot_delete_last', 'local_zsk_local_newsletter');
        }
        $theme = self::get($themeid);
        if (self::purpose_field_exists() && self::normalize_purpose((string) $theme->purpose) !== $purpose) {
            throw new \moodle_exception('invalidtheme', 'local_zsk_local_newsletter');
        }
        $DB->delete_records(self::TABLE, ['id' => $themeid]);
        self::delete_logo_area($themeid);
        if (self::get_active_id($purpose) === $themeid) {
            self::ensure_active_valid($purpose);
        }
    }

    /**
     * Copy logo files between theme itemids.
     *
     * @param int $fromitemid
     * @param int $toitemid
     * @return void
     */
    public static function copy_logo_area(int $fromitemid, int $toitemid): void {
        if ($fromitemid === $toitemid) {
            return;
        }
        $context = \context_system::instance();
        $fs = get_file_storage();
        $files = $fs->get_area_files($context->id, 'local_zsk_local_newsletter', design::FILEAREA_LOGO, $fromitemid, 'id', false);
        foreach ($files as $file) {
            $fs->create_file_from_storedfile([
                'contextid' => $context->id,
                'component' => 'local_zsk_local_newsletter',
                'filearea' => design::FILEAREA_LOGO,
                'itemid' => $toitemid,
                'filepath' => $file->get_filepath(),
                'filename' => $file->get_filename(),
            ], $file);
        }
    }

    /**
     * @param int $itemid
     * @return void
     */
    public static function delete_logo_area(int $itemid): void {
        $fs = get_file_storage();
        $fs->delete_area_files(
            \context_system::instance()->id,
            'local_zsk_local_newsletter',
            design::FILEAREA_LOGO,
            $itemid
        );
    }
}
