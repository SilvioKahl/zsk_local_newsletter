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

    /** Max characters for item descriptions in the digest. */
    public const DESCRIPTION_MAXLEN = 320;

    /** Default number of items for test digests. */
    public const TEST_ITEM_LIMIT = 5;

    /**
     * @param int $since Unix timestamp.
     * @return array{html: string, plain: string, hascontent: bool}
     */
    public static function build_since(int $since): array {
        $courses = self::get_new_courses($since);
        $forums = self::get_new_forums($since);
        $posts = self::get_new_forum_posts($since);
        $pluginsection = self::build_plugin_sections($since);

        return self::render_grouped_content($courses, $forums, $posts, $pluginsection);
    }

    /**
     * Build digest content from the latest published items (ignores last-run / prior digests).
     *
     * Used for test mails so admins always see recent cards even when cron already
     * advanced lastrun past that content.
     *
     * @param int $limit Max items across all content types
     * @return array{html: string, plain: string, hascontent: bool, itemcount: int}
     */
    public static function build_latest(int $limit = self::TEST_ITEM_LIMIT): array {
        $limit = max(1, min(50, $limit));
        $poolsize = max($limit, 20);

        $pool = [];
        foreach (self::get_new_courses(0, $poolsize) as $item) {
            $item['_group'] = 'courses';
            $pool[] = $item;
        }
        foreach (self::get_new_forums(0, $poolsize) as $item) {
            $item['_group'] = 'forums';
            $pool[] = $item;
        }
        foreach (self::get_new_forum_posts(0, $poolsize) as $item) {
            $item['_group'] = 'posts';
            $pool[] = $item;
        }
        foreach (self::get_recent_termine_items($poolsize) as $item) {
            $item['_group'] = 'termine';
            $pool[] = $item;
        }

        usort($pool, static function(array $a, array $b): int {
            return ((int) ($b['published'] ?? 0)) <=> ((int) ($a['published'] ?? 0));
        });

        $top = array_slice($pool, 0, $limit);
        $courses = [];
        $forums = [];
        $posts = [];
        $termine = [];
        foreach ($top as $item) {
            $group = $item['_group'] ?? '';
            unset($item['_group']);
            if ($group === 'courses') {
                $courses[] = $item;
            } else if ($group === 'forums') {
                $forums[] = $item;
            } else if ($group === 'posts') {
                $posts[] = $item;
            } else if ($group === 'termine') {
                $termine[] = $item;
            }
        }

        $pluginsection = ['html' => '', 'plain' => '', 'hascontent' => false];
        if (!empty($termine)) {
            $heading = get_string_manager()->string_exists('digest_heading', 'local_zsk_termine')
                ? get_string('digest_heading', 'local_zsk_termine')
                : get_string('digest_type_event', 'local_zsk_local_newsletter');
            $pluginsection = self::render_section($heading, $termine);
            $pluginsection['hascontent'] = true;
        }

        $content = self::render_grouped_content($courses, $forums, $posts, $pluginsection);
        $content['itemcount'] = count($top);
        return $content;
    }

    /**
     * @param array $courses
     * @param array $forums
     * @param array $posts
     * @param array{html: string, plain: string, hascontent: bool} $pluginsection
     * @return array{html: string, plain: string, hascontent: bool}
     */
    protected static function render_grouped_content(
        array $courses,
        array $forums,
        array $posts,
        array $pluginsection
    ): array {
        $hascontent = !empty($courses) || !empty($forums) || !empty($posts) || !empty($pluginsection['hascontent']);
        if (!$hascontent) {
            return [
                'html' => '',
                'plain' => '',
                'hascontent' => false,
            ];
        }

        $html = '';
        $plain = '';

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
        if (!empty($pluginsection['hascontent'])) {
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
     * @param int|null $limit
     * @return array<int, array{type: string, title: string, url: string, imageurl: string, description: string, published: int}>
     */
    public static function get_new_courses(int $since, ?int $limit = null): array {
        global $DB, $CFG;

        require_once($CFG->libdir . '/filelib.php');
        require_once($CFG->libdir . '/weblib.php');

        $items = [];
        $courses = $DB->get_records_select(
            'course',
            'id > 1 AND visible = 1 AND timecreated >= :since',
            ['since' => $since],
            'timecreated DESC',
            'id, fullname, shortname, summary, summaryformat, timecreated',
            0,
            $limit ?? 0
        );

        $typelabel = get_string('digest_type_course', 'local_zsk_local_newsletter');
        foreach ($courses as $course) {
            $context = \context_course::instance($course->id);
            $summaryhtml = format_text($course->summary ?? '', (int) ($course->summaryformat ?? FORMAT_HTML), [
                'context' => $context,
                'filter' => false,
                'para' => false,
            ]);
            $items[] = [
                'type' => $typelabel,
                'title' => format_string($course->fullname),
                'url' => (new \moodle_url('/course/view.php', ['id' => $course->id]))->out(false),
                'imageurl' => self::get_course_image_url($course),
                'description' => self::plain_description_from_html($summaryhtml),
                'published' => (int) $course->timecreated,
            ];
        }

        return $items;
    }

    /**
     * @param int $since
     * @param int|null $limit
     * @return array<int, array{type: string, title: string, url: string, imageurl: string, description: string, published: int}>
     */
    public static function get_new_forums(int $since, ?int $limit = null): array {
        global $DB, $CFG;

        require_once($CFG->libdir . '/filelib.php');
        require_once($CFG->libdir . '/weblib.php');

        $items = [];
        $sql = "SELECT cm.id AS cmid, cm.course, cm.added, f.id AS forumid, f.name AS forumname,
                       f.intro, f.introformat, c.fullname AS coursename
                  FROM {course_modules} cm
                  JOIN {modules} m ON m.id = cm.module AND m.name = 'forum'
                  JOIN {forum} f ON f.id = cm.instance
                  JOIN {course} c ON c.id = cm.course
                 WHERE cm.deletioninprogress = 0
                   AND cm.visible = 1
                   AND c.visible = 1
                   AND cm.added >= :since
              ORDER BY cm.added DESC";

        $typelabel = get_string('digest_type_forum', 'local_zsk_local_newsletter');
        $records = $DB->get_records_sql($sql, ['since' => $since], 0, $limit ?? 0);
        foreach ($records as $row) {
            $modcontext = \context_module::instance((int) $row->cmid);
            $introhtml = format_text($row->intro ?? '', (int) ($row->introformat ?? FORMAT_HTML), [
                'context' => $modcontext,
                'filter' => false,
                'para' => false,
            ]);
            $url = new \moodle_url('/mod/forum/view.php', ['id' => $row->cmid]);
            $items[] = [
                'type' => $typelabel,
                'title' => format_string($row->coursename) . ': ' . format_string($row->forumname),
                'url' => $url->out(false),
                'imageurl' => self::get_module_intro_image_url($modcontext),
                'description' => self::plain_description_from_html($introhtml),
                'published' => (int) $row->added,
            ];
        }

        return $items;
    }

    /**
     * @param int $since
     * @param int|null $limit
     * @return array<int, array{type: string, title: string, url: string, imageurl: string, description: string, published: int}>
     */
    public static function get_new_forum_posts(int $since, ?int $limit = null): array {
        global $DB, $CFG;

        require_once($CFG->libdir . '/filelib.php');
        require_once($CFG->libdir . '/weblib.php');

        $items = [];
        $sql = "SELECT DISTINCT p.id, p.subject, p.message, p.messageformat, p.created, p.attachment,
                       d.id AS discussionid, d.name AS discussionname,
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

        $typelabel = get_string('digest_type_forum_post', 'local_zsk_local_newsletter');
        $records = $DB->get_records_sql($sql, ['since' => $since], 0, $limit ?? 100);
        foreach ($records as $row) {
            $modcontext = \context_module::instance((int) $row->cmid);
            $messagehtml = format_text($row->message ?? '', (int) ($row->messageformat ?? FORMAT_HTML), [
                'context' => $modcontext,
                'filter' => false,
                'para' => false,
            ]);
            $subject = $row->subject ?: $row->discussionname;
            $url = new \moodle_url('/mod/forum/discuss.php', ['d' => $row->discussionid]);
            $items[] = [
                'type' => $typelabel,
                'title' => format_string($row->coursename) . ' – ' . format_string($subject),
                'url' => $url->out(false),
                'imageurl' => self::get_forum_post_image_url($modcontext, (int) $row->id),
                'description' => self::plain_description_from_html($messagehtml),
                'published' => (int) $row->created,
            ];
        }

        return $items;
    }

    /**
     * Recent ZSK Termine events for test digests (optional plugin).
     *
     * @param int $limit
     * @return array<int, array{type: string, title: string, url: string, imageurl: string, description: string, published: int}>
     */
    protected static function get_recent_termine_items(int $limit = 20): array {
        global $CFG;

        $lib = $CFG->dirroot . '/local/zsk_termine/lib.php';
        if (!is_readable($lib)) {
            return [];
        }

        try {
            require_once($lib);
            if (!function_exists('local_zsk_termine_get_upcoming_events')
                || !class_exists(\local_zsk_termine\util\license::class)
                || !\local_zsk_termine\util\license::can_use_digest()) {
                return [];
            }

            // Older Termine builds used a define(); newer ones use a class constant.
            $courseall = -1;
            if (class_exists(\local_zsk_termine\local\constants::class)) {
                $courseall = \local_zsk_termine\local\constants::COURSE_ALL;
            } else if (defined('LOCAL_ZSK_TERMINE_COURSE_ALL')) {
                $courseall = (int) constant('LOCAL_ZSK_TERMINE_COURSE_ALL');
            }

            $events = local_zsk_termine_get_upcoming_events(
                null,
                max($limit, 20),
                false,
                $courseall
            );
            if (empty($events) || !is_array($events)) {
                return [];
            }

            $typelabel = get_string('digest_type_event', 'local_zsk_local_newsletter');
            if (!get_string_manager()->string_exists('digest_type_event', 'local_zsk_local_newsletter')) {
                $typelabel = get_string('pluginname', 'local_zsk_termine');
            }

            $items = [];
            foreach ($events as $event) {
                if (!is_object($event) || empty($event->id)) {
                    continue;
                }
                $url = (new \moodle_url('/local/zsk_termine/view.php', ['id' => $event->id]))->out(false);
                $title = format_string($event->title ?? '');
                if (function_exists('local_zsk_termine_format_event_datetime')) {
                    $title .= ' – ' . local_zsk_termine_format_event_datetime($event);
                }
                $description = function_exists('local_zsk_termine_format_event_preview')
                    ? local_zsk_termine_format_event_preview($event, 320)
                    : '';
                $items[] = [
                    'type' => $typelabel,
                    'title' => $title,
                    'url' => $url,
                    'imageurl' => function_exists('local_zsk_termine_digest_event_image_url')
                        ? local_zsk_termine_digest_event_image_url($event)
                        : '',
                    'description' => $description,
                    'published' => (int) ($event->timecreated ?? 0),
                ];
            }

            usort($items, static function(array $a, array $b): int {
                return ((int) ($b['published'] ?? 0)) <=> ((int) ($a['published'] ?? 0));
            });

            return array_slice($items, 0, $limit);
        } catch (\Throwable $e) {
            debugging('local_zsk_local_newsletter digest termine preview skipped: ' . $e->getMessage(), DEBUG_DEVELOPER);
            return [];
        }
    }

    /**
     * Render a digest section from structured items (also usable by other plugins).
     *
     * @param string $heading
     * @param array $items Each: type, title, url, imageurl?, description?
     * @return array{html: string, plain: string}
     */
    public static function render_section(string $heading, array $items): array {
        return [
            'html' => self::render_section_html($heading, $items),
            'plain' => self::render_section_plain($heading, $items),
        ];
    }

    /**
     * @param string $heading
     * @param array $items
     * @return string
     */
    protected static function render_section_html(string $heading, array $items): string {
        $cards = '';
        foreach ($items as $item) {
            $cards .= self::render_item_html($item);
        }
        return \html_writer::div(
            \html_writer::tag('h3', $heading) . $cards,
            'local-zsk-local-newsletter-digest-section'
        );
    }

    /**
     * @param string $heading
     * @param array $items
     * @return string
     */
    protected static function render_section_plain(string $heading, array $items): string {
        $out = $heading . "\n";
        foreach ($items as $item) {
            $type = trim((string) ($item['type'] ?? ''));
            $title = trim((string) ($item['title'] ?? ''));
            $url = trim((string) ($item['url'] ?? ''));
            $description = trim((string) ($item['description'] ?? ''));
            $line = ($type !== '' ? '[' . $type . '] ' : '') . $title;
            if ($url !== '') {
                $line .= ' ' . $url;
            }
            $out .= '- ' . $line . "\n";
            if ($description !== '') {
                $out .= '  ' . $description . "\n";
            }
        }
        return $out . "\n";
    }

    /**
     * @param array $item
     * @return string
     */
    protected static function render_item_html(array $item): string {
        $type = trim((string) ($item['type'] ?? ''));
        $title = trim((string) ($item['title'] ?? ''));
        $url = trim((string) ($item['url'] ?? ''));
        $imageurl = trim((string) ($item['imageurl'] ?? ''));
        $description = trim((string) ($item['description'] ?? ''));

        $rich = ($imageurl !== '' && $description !== '');

        $parts = [];
        if ($rich) {
            $parts[] = \html_writer::div(
                \html_writer::empty_tag('img', [
                    'src' => $imageurl,
                    'alt' => '',
                    'width' => 560,
                    'style' => 'display:block;max-width:100%;height:auto;border:0;',
                ]),
                'local-zsk-nl-digest-item-image'
            );
        }

        if ($type !== '') {
            $parts[] = \html_writer::div(s($type), '', [
                'style' => 'font-size:12px;line-height:1.4;color:#666666;text-transform:uppercase;'
                    . 'letter-spacing:0.04em;margin:10px 0 4px 0;',
            ]);
        }

        $titlehtml = $url !== ''
            ? \html_writer::link($url, s($title), ['style' => 'color:#0b3d91;text-decoration:underline;'])
            : s($title);
        $parts[] = \html_writer::div($titlehtml, '', [
            'style' => 'font-size:16px;line-height:1.35;font-weight:bold;margin:0 0 8px 0;',
        ]);

        if ($rich) {
            $parts[] = \html_writer::div(s($description), '', [
                'style' => 'font-size:14px;line-height:1.45;color:#333333;margin:0;',
            ]);
        }

        return \html_writer::div(implode('', $parts), 'local-zsk-nl-digest-item', [
            'style' => 'margin:0 0 22px 0;padding:0 0 18px 0;border-bottom:1px solid #eeeeee;',
        ]);
    }

    /**
     * Absolute public URL for the course overview image, if any.
     *
     * @param \stdClass $course
     * @return string
     */
    protected static function get_course_image_url(\stdClass $course): string {
        $context = \context_course::instance((int) $course->id);
        $fs = get_file_storage();
        // Prefer file API with explicit itemid so CID embedding can resolve the URL.
        $files = $fs->get_area_files($context->id, 'course', 'overviewfiles', 0, 'filepath, filename', false);
        foreach ($files as $file) {
            if (!$file->is_valid_image()) {
                continue;
            }
            $url = \moodle_url::make_pluginfile_url(
                $file->get_contextid(),
                $file->get_component(),
                $file->get_filearea(),
                $file->get_itemid(),
                $file->get_filepath(),
                $file->get_filename()
            );
            return $url->out(false);
        }

        // Fallback: core helper (Moodle 3.9+ / 4.x) – may omit itemid in the path.
        if (class_exists('\core_course\external\course_summary_exporter')) {
            try {
                $url = \core_course\external\course_summary_exporter::get_course_image($course);
                if (is_string($url) && $url !== '') {
                    return self::absolutize_url($url);
                }
            } catch (\Throwable $e) {
                // No image.
            }
        }

        return '';
    }

    /**
     * First image attached to a module intro, if any.
     *
     * @param \context_module $context
     * @return string
     */
    protected static function get_module_intro_image_url(\context_module $context): string {
        $fs = get_file_storage();
        $files = $fs->get_area_files($context->id, 'mod_forum', 'intro', 0, 'filepath, filename', false);
        foreach ($files as $file) {
            if (!$file->is_valid_image()) {
                continue;
            }
            $url = \moodle_url::make_pluginfile_url(
                $file->get_contextid(),
                $file->get_component(),
                $file->get_filearea(),
                $file->get_itemid(),
                $file->get_filepath(),
                $file->get_filename()
            );
            return $url->out(false);
        }
        return '';
    }

    /**
     * First image attachment on a forum post, if any.
     *
     * @param \context_module $context
     * @param int $postid
     * @return string
     */
    protected static function get_forum_post_image_url(\context_module $context, int $postid): string {
        $fs = get_file_storage();
        $files = $fs->get_area_files($context->id, 'mod_forum', 'attachment', $postid, 'filepath, filename', false);
        foreach ($files as $file) {
            if (!$file->is_valid_image()) {
                continue;
            }
            $url = \moodle_url::make_pluginfile_url(
                $file->get_contextid(),
                $file->get_component(),
                $file->get_filearea(),
                $postid,
                $file->get_filepath(),
                $file->get_filename()
            );
            return $url->out(false);
        }
        return '';
    }

    /**
     * @param string $html
     * @return string
     */
    protected static function plain_description_from_html(string $html): string {
        global $CFG;
        require_once($CFG->libdir . '/weblib.php');

        $plain = trim(html_to_text($html, 0, false));
        $plain = preg_replace("/[ \t]+/", ' ', $plain);
        $plain = preg_replace("/\n{2,}/", "\n", (string) $plain);
        $plain = trim((string) $plain);
        if ($plain === '') {
            return '';
        }
        return shorten_text($plain, self::DESCRIPTION_MAXLEN, true);
    }

    /**
     * @param string $url
     * @return string
     */
    protected static function absolutize_url(string $url): string {
        global $CFG;
        if ($url === '') {
            return '';
        }
        if (preg_match('#^https?://#i', $url)) {
            return $url;
        }
        if (strpos($url, '//') === 0) {
            $scheme = parse_url($CFG->wwwroot, PHP_URL_SCHEME) ?: 'https';
            return $scheme . ':' . $url;
        }
        return rtrim($CFG->wwwroot, '/') . '/' . ltrim($url, '/');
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
