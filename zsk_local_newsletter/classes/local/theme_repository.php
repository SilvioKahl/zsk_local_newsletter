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
 * Newsletter design themes (multiple masks).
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
    public const CONFIG_ACTIVE = 'design_active_themeid';

    /**
     * @return bool
     */
    public static function table_exists(): bool {
        global $DB;
        return $DB->get_manager()->table_exists(self::TABLE);
    }

    /**
     * Ensure at least one theme exists (migrate legacy config if needed).
     *
     * @return void
     */
    public static function ensure_ready(): void {
        if (!self::table_exists()) {
            return;
        }
        global $DB;
        if ($DB->count_records(self::TABLE) > 0) {
            self::ensure_active_valid();
            return;
        }
        self::migrate_from_config();
    }

    /**
     * Import legacy design_html / design_blocks / design_logourl into theme #1.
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
        $id = (int) $DB->insert_record(self::TABLE, $record);
        set_config(self::CONFIG_ACTIVE, $id, 'local_zsk_local_newsletter');

        // Move legacy logo files from itemid 0 → theme id.
        self::copy_logo_area(0, $id);

        return $id;
    }

    /**
     * @return void
     */
    public static function ensure_active_valid(): void {
        global $DB;
        $active = (int) get_config('local_zsk_local_newsletter', self::CONFIG_ACTIVE);
        if ($active > 0 && $DB->record_exists(self::TABLE, ['id' => $active])) {
            return;
        }
        $first = $DB->get_field_sql('SELECT MIN(id) FROM {' . self::TABLE . '}');
        if ($first) {
            set_config(self::CONFIG_ACTIVE, (int) $first, 'local_zsk_local_newsletter');
        }
    }

    /**
     * @return int
     */
    public static function get_active_id(): int {
        self::ensure_ready();
        return (int) get_config('local_zsk_local_newsletter', self::CONFIG_ACTIVE);
    }

    /**
     * @param int $themeid
     * @return void
     */
    public static function set_active(int $themeid): void {
        global $DB;
        if ($themeid <= 0 || !$DB->record_exists(self::TABLE, ['id' => $themeid])) {
            throw new \moodle_exception('invalidtheme', 'local_zsk_local_newsletter');
        }
        set_config(self::CONFIG_ACTIVE, $themeid, 'local_zsk_local_newsletter');
    }

    /**
     * @param int $themeid
     * @return \stdClass
     */
    public static function get(int $themeid): \stdClass {
        global $DB;
        self::ensure_ready();
        $record = $DB->get_record(self::TABLE, ['id' => $themeid]);
        if (!$record) {
            throw new \moodle_exception('invalidtheme', 'local_zsk_local_newsletter');
        }
        return $record;
    }

    /**
     * @return \stdClass
     */
    public static function get_active(): \stdClass {
        return self::get(self::get_active_id());
    }

    /**
     * @return array<int,string>
     */
    public static function get_menu(): array {
        global $DB;
        self::ensure_ready();
        $menu = [];
        foreach ($DB->get_records(self::TABLE, null, 'name ASC, id ASC') as $theme) {
            $menu[(int) $theme->id] = $theme->name;
        }
        return $menu;
    }

    /**
     * @param string $name
     * @param int|null $fromid Duplicate source theme id.
     * @return int
     */
    public static function create(string $name, ?int $fromid = null): int {
        global $DB;
        self::ensure_ready();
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
        return (int) $DB->insert_record(self::TABLE, $record);
    }

    /**
     * @param int $themeid
     * @param array $fields name|html|blocks|logourl
     * @return void
     */
    public static function update(int $themeid, array $fields): void {
        global $DB;
        $record = self::get($themeid);
        foreach (['name', 'html', 'blocks', 'logourl'] as $key) {
            if (array_key_exists($key, $fields)) {
                $record->{$key} = $fields[$key];
            }
        }
        $record->timemodified = time();
        $DB->update_record(self::TABLE, $record);
    }

    /**
     * @param int $themeid
     * @return void
     */
    public static function delete(int $themeid): void {
        global $DB;
        self::ensure_ready();
        if ($DB->count_records(self::TABLE) <= 1) {
            throw new \moodle_exception('theme_cannot_delete_last', 'local_zsk_local_newsletter');
        }
        self::get($themeid); // Throws if missing.
        $DB->delete_records(self::TABLE, ['id' => $themeid]);
        self::delete_logo_area($themeid);
        if (self::get_active_id() === $themeid) {
            self::ensure_active_valid();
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
