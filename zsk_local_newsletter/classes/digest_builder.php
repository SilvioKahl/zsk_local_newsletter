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
 * Weekly digest builder.
 *
 * @package    local_zsk_local_newsletter
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
namespace local_zsk_local_newsletter;

defined('MOODLE_INTERNAL') || die();

/**
 * Build "Neue Inhalte" section for weekly digest (site-wide visible content).
 */
class digest_builder {

    /**
     * @param int $since Unix timestamp.
     * @return array{html: string, plain: string, hascontent: bool}
     */
    public static function build_since(int $since): array {
        $courses = self::get_new_courses($since);
        $forums = self::get_new_forums($since);
        $posts = self::get_new_forum_posts($since);
        $pluginsection = self::build_plugin_sections($since);

        $hascontent = !empty($courses) || !empty($forums) || !empty($posts) || $pluginsection['hascontent'];
        if (!$hascontent) {
            return [
                'html' => '',
                'plain' => '',
                'hascontent' => false,
            ];
        }

        $html = \html_writer::tag('h2', get_string('digest_heading', 'local_zsk_local_newsletter'));
        $plain = get_string('digest_heading', 'local_zsk_local_newsletter') . "\n\n";

        if (!empty($courses)) {
            $html .= self::render_section_html(get_string('digest_new_courses', 'local_zsk_local_newsletter'), $courses);
            $plain .= self::render_section_plain(get_string('digest_new_courses', 'local_zsk_local_newsletter'), $courses);
        }
        if (!empty($forums)) {
            $html .= self::render_section_html(get_string('digest_new_forums', 'local_zsk_local_newsletter'), $forums);
            $plain .= self::render_section_plain(get_string('digest_new_forums', 'local_zsk_local_newsletter'), $forums);
        }
        if (!empty($posts)) {
            $html .= self::render_section_html(get_string('digest_new_posts', 'local_zsk_local_newsletter'), $posts);
            $plain .= self::render_section_plain(get_string('digest_new_posts', 'local_zsk_local_newsletter'), $posts);
        }
        if ($pluginsection['hascontent']) {
            $html .= $pluginsection['html'];
            $plain .= $pluginsection['plain'];
        }

        return [
            'html' => $html,
            'plain' => $plain,
            'hascontent' => true,
        ];
    }

    /**
     * @param int $since
     * @return array<int, array{title: string, url: string}>
     */
    public static function get_new_courses(int $since): array {
        global $DB;

        $items = [];
        $courses = $DB->get_records_select(
            'course',
            'id > 1 AND visible = 1 AND timecreated >= :since',
            ['since' => $since],
            'timecreated DESC',
            'id, fullname, shortname'
        );

        foreach ($courses as $course) {
            $items[] = [
                'title' => format_string($course->fullname),
                'url' => (new \moodle_url('/course/view.php', ['id' => $course->id]))->out(false),
            ];
        }

        return $items;
    }

    /**
     * @param int $since
     * @return array<int, array{title: string, url: string}>
     */
    public static function get_new_forums(int $since): array {
        global $DB;

        $items = [];
        $sql = "SELECT cm.id AS cmid, cm.course, cm.added, f.name AS forumname, c.fullname AS coursename
                  FROM {course_modules} cm
                  JOIN {modules} m ON m.id = cm.module AND m.name = 'forum'
                  JOIN {forum} f ON f.id = cm.instance
                  JOIN {course} c ON c.id = cm.course
                 WHERE cm.deletioninprogress = 0
                   AND cm.visible = 1
                   AND c.visible = 1
                   AND cm.added >= :since
              ORDER BY cm.added DESC";

        $records = $DB->get_records_sql($sql, ['since' => $since]);
        foreach ($records as $row) {
            $url = new \moodle_url('/mod/forum/view.php', ['id' => $row->cmid]);
            $items[] = [
                'title' => format_string($row->coursename) . ': ' . format_string($row->forumname),
                'url' => $url->out(false),
            ];
        }

        return $items;
    }

    /**
     * @param int $since
     * @return array<int, array{title: string, url: string}>
     */
    public static function get_new_forum_posts(int $since): array {
        global $DB;

        $items = [];
        $sql = "SELECT DISTINCT p.id, p.subject, p.created, d.id AS discussionid, d.name AS discussionname,
                       cm.id AS cmid, c.id AS courseid, c.fullname AS coursename
                  FROM {forum_posts} p
                  JOIN {forum_discussions} d ON d.id = p.discussion
                  JOIN {forum} f ON f.id = d.forum
                  JOIN {course_modules} cm ON cm.instance = f.id
                  JOIN {modules} m ON m.id = cm.module AND m.name = 'forum'
                  JOIN {course} c ON c.id = cm.course
                 WHERE p.created >= :since
                   AND p.parent = 0
                   AND cm.deletioninprogress = 0
                   AND cm.visible = 1
                   AND c.visible = 1
              ORDER BY p.created DESC";

        $records = $DB->get_records_sql($sql, ['since' => $since], 0, 100);
        foreach ($records as $row) {
            $subject = $row->subject ?: $row->discussionname;
            $url = new \moodle_url('/mod/forum/discuss.php', ['d' => $row->discussionid]);
            $items[] = [
                'title' => format_string($row->coursename) . ' – ' . format_string($subject),
                'url' => $url->out(false),
            ];
        }

        return $items;
    }

    /**
     * @param string $heading
     * @param array $items
     * @return string
     */
    protected static function render_section_html(string $heading, array $items): string {
        $list = \html_writer::start_tag('ul');
        foreach ($items as $item) {
            $list .= \html_writer::tag('li', \html_writer::link($item['url'], $item['title']));
        }
        $list .= \html_writer::end_tag('ul');
        return \html_writer::div(\html_writer::tag('h3', $heading) . $list, 'local-zsk-local-newsletter-digest-section');
    }

    /**
     * @param string $heading
     * @param array $items
     * @return string
     */
    protected static function render_section_plain(string $heading, array $items): string {
        $out = $heading . "\n";
        foreach ($items as $item) {
            $out .= '- ' . $item['title'] . ' ' . $item['url'] . "\n";
        }
        return $out . "\n";
    }

    /**
     * Optional sections from other ZSK plugins (e.g. local_zsk_termine).
     *
     * @param int $since
     * @return array{html: string, plain: string, hascontent: bool}
     */
    protected static function build_plugin_sections(int $since): array {
        global $CFG;

        $lib = $CFG->dirroot . '/local/zsk_termine/lib.php';
        if (is_readable($lib)) {
            require_once($lib);
            if (function_exists('local_zsk_termine_digest_build_section')) {
                return local_zsk_termine_digest_build_section($since);
            }
        }

        return ['html' => '', 'plain' => '', 'hascontent' => false];
    }

    /**
     * @return int
     */
    public static function get_last_run(): int {
        global $DB;
        $record = $DB->get_record('local_zsk_local_newsletter_digest_state', ['id' => 1]);
        if ($record) {
            return (int) $record->lastrun;
        }
        return strtotime('-7 days');
    }

    /**
     * @param int $timestamp
     */
    public static function set_last_run(int $timestamp): void {
        global $DB;
        $record = $DB->get_record('local_zsk_local_newsletter_digest_state', ['id' => 1]);
        if ($record) {
            $record->lastrun = $timestamp;
            $DB->update_record('local_zsk_local_newsletter_digest_state', $record);
        } else {
            $DB->insert_record('local_zsk_local_newsletter_digest_state', (object) [
                'id' => 1,
                'lastrun' => $timestamp,
            ]);
        }
    }
}
