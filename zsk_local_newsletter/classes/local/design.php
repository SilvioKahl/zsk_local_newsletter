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
 * Newsletter design mask helpers.
 *
 * @package    local_zsk_local_newsletter
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_zsk_local_newsletter\local;

defined('MOODLE_INTERNAL') || die();

/**
 * Single site-wide HTML design mask with placeholders.
 */
class design {

    public const FILEAREA_LOGO = 'designlogo';
    public const FILEAREA_MESSAGE = 'message';
    public const FILEAREA_MESSAGE_TEST = 'messagetest';

    /**
     * Default e-mail HTML mask (table-based for clients).
     *
     * @return string
     */
    public static function default_html(): string {
        return <<<'HTML'
<!DOCTYPE html>
<html lang="de">
<head><meta charset="utf-8"><title>{headline}</title></head>
<body style="margin:0;padding:0;background:#f5f5f5;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f5f5f5;">
<tr><td align="center" style="padding:24px 12px;">
<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-collapse:collapse;">
<tr><td style="padding:24px 28px 8px 28px;">{logo}</td></tr>
<tr><td style="padding:8px 28px 16px 28px;">
<h1 style="margin:0;font-family:Arial,Helvetica,sans-serif;font-size:22px;line-height:1.3;color:#222222;">{headline}</h1>
</td></tr>
<tr><td style="padding:0 28px 28px 28px;font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:1.5;color:#333333;">
{body}
</td></tr>
<tr><td style="padding:16px 28px 24px 28px;font-family:Arial,Helvetica,sans-serif;font-size:12px;line-height:1.4;color:#777777;border-top:1px solid #eeeeee;">
{sitename}<br>{siteurl}
</td></tr>
</table>
</td></tr>
</table>
</body>
</html>
HTML;
    }

    /**
     * Resolve theme id (active when null/0).
     *
     * @param int|null $themeid
     * @return int
     */
    public static function resolve_themeid(?int $themeid = null, string $purpose = theme_repository::PURPOSE_NEWSLETTER): int {
        if ($themeid && $themeid > 0) {
            return $themeid;
        }
        if (theme_repository::table_exists()) {
            return theme_repository::get_active_id($purpose);
        }
        return 0;
    }

    /**
     * Stored design HTML or default.
     *
     * @param int|null $themeid
     * @param string $purpose
     * @return string
     */
    public static function get_html(?int $themeid = null, string $purpose = theme_repository::PURPOSE_NEWSLETTER): string {
        if (theme_repository::table_exists()) {
            if ($themeid && $themeid > 0) {
                $theme = theme_repository::get($themeid);
                if (trim((string) $theme->html) !== '') {
                    return (string) $theme->html;
                }
            }
            theme_repository::ensure_ready($purpose);
            $themeid = self::resolve_themeid(null, $purpose);
            if ($themeid > 0) {
                $theme = theme_repository::get($themeid);
                if (trim((string) $theme->html) !== '') {
                    return (string) $theme->html;
                }
            }
        }

        $html = get_config('local_zsk_local_newsletter', 'design_html');
        if ($html === false || $html === null || trim((string) $html) === '') {
            return self::default_html();
        }
        return (string) $html;
    }

    /**
     * Manual logo URL from theme / settings (optional override).
     *
     * @param int|null $themeid
     * @param string $purpose
     * @return string
     */
    public static function get_manual_logourl(?int $themeid = null, string $purpose = theme_repository::PURPOSE_NEWSLETTER): string {
        if (theme_repository::table_exists()) {
            if (!($themeid && $themeid > 0)) {
                theme_repository::ensure_ready($purpose);
                $themeid = self::resolve_themeid(null, $purpose);
            }
            if ($themeid > 0) {
                $theme = theme_repository::get($themeid);
                return trim((string) ($theme->logourl ?? ''));
            }
        }
        $url = get_config('local_zsk_local_newsletter', 'design_logourl');
        return is_string($url) ? trim($url) : '';
    }

    /**
     * Absolute logo URL: manual config first, else uploaded file.
     *
     * @param int|null $themeid
     * @param string $purpose
     * @return string Empty if none.
     */
    public static function get_logourl(?int $themeid = null, string $purpose = theme_repository::PURPOSE_NEWSLETTER): string {
        $manual = self::get_manual_logourl($themeid, $purpose);
        if ($manual !== '') {
            return $manual;
        }

        $itemid = 0;
        if (theme_repository::table_exists()) {
            $itemid = self::resolve_themeid($themeid, $purpose);
        }

        $context = \context_system::instance();
        $fs = get_file_storage();
        $files = $fs->get_area_files(
            $context->id,
            'local_zsk_local_newsletter',
            self::FILEAREA_LOGO,
            $itemid,
            'itemid, filepath, filename',
            false
        );
        if (empty($files) && $itemid > 0) {
            // Legacy fallback: itemid 0.
            $files = $fs->get_area_files(
                $context->id,
                'local_zsk_local_newsletter',
                self::FILEAREA_LOGO,
                0,
                'itemid, filepath, filename',
                false
            );
        }
        if (empty($files)) {
            return '';
        }

        $file = reset($files);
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

    /**
     * Apply design placeholders.
     *
     * @param string $headline Plain headline (escaped into HTML).
     * @param string $bodyhtml Message HTML (may contain images).
     * @param int|null $themeid
     * @param string $purpose
     * @return string
     */
    public static function apply(
        string $headline,
        string $bodyhtml,
        ?int $themeid = null,
        string $purpose = theme_repository::PURPOSE_NEWSLETTER
    ): string {
        global $CFG;

        $logourl = self::get_logourl($themeid, $purpose);
        $logohtml = '';
        if ($logourl !== '') {
            $logohtml = '<img src="' . s($logourl) . '" alt="" style="max-width:240px;height:auto;border:0;" />';
        }

        $template = self::normalize_placeholders(self::get_html($themeid, $purpose));
        $headlinehtml = s($headline);
        $sitename = format_string($CFG->fullname);
        $siteurl = $CFG->wwwroot;

        $replacements = [
            '{headline}' => $headlinehtml,
            '{{headline}}' => $headlinehtml,
            '{body}' => $bodyhtml,
            '{{body}}' => $bodyhtml,
            '{sitename}' => $sitename,
            '{{sitename}}' => $sitename,
            '{siteurl}' => $siteurl,
            '{{siteurl}}' => $siteurl,
            '{logourl}' => s($logourl),
            '{{logourl}}' => s($logourl),
            '{logo}' => $logohtml,
            '{{logo}}' => $logohtml,
        ];

        $html = strtr($template, $replacements);

        // If the mask has no body placeholder, append content so compose text is never dropped.
        if (strpos($template, '{body}') === false && strpos($template, '{{body}}') === false) {
            $html .= '<div style="font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:1.5;color:#333333;padding:16px;">'
                . $bodyhtml . '</div>';
        }
        if ($headline !== '' && strpos($template, '{headline}') === false && strpos($template, '{{headline}}') === false) {
            $html = '<h1 style="font-family:Arial,Helvetica,sans-serif;font-size:22px;color:#222222;">'
                . $headlinehtml . '</h1>' . $html;
        }

        return $html;
    }

    /**
     * Decode common HTML-entity forms of placeholders (e.g. &#123;body&#125;).
     *
     * @param string $html
     * @return string
     */
    public static function normalize_placeholders(string $html): string {
        $decoded = html_entity_decode($html, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        // Only restore known placeholders if entity-decoding changed braces.
        $keys = ['headline', 'body', 'sitename', 'siteurl', 'logo', 'logourl'];
        foreach ($keys as $key) {
            $decoded = str_ireplace(
                ['&#123;' . $key . '&#125;', '&#x7b;' . $key . '&#x7d;'],
                '{' . $key . '}',
                $decoded
            );
        }
        return $decoded;
    }

    /**
     * Whether the current design contains a body placeholder.
     *
     * @param int|null $themeid
     * @return bool
     */
    public static function has_body_placeholder(?int $themeid = null): bool {
        $html = self::normalize_placeholders(self::get_html($themeid));
        return strpos($html, '{body}') !== false || strpos($html, '{{body}}') !== false;
    }

    /**
     * Editor options for compose body (images allowed).
     *
     * @param \context $context
     * @return array
     */
    public static function compose_editor_options(\context $context): array {
        global $CFG;

        return [
            'subdirs' => 1,
            'maxbytes' => (int) $CFG->maxbytes,
            'maxfiles' => 20,
            'changeformat' => 0,
            'context' => $context,
            // Keep editor HTML (incl. img src) intact on submit.
            'noclean' => true,
            'trusttext' => true,
        ];
    }

    /**
     * Persist draft editor files and rewrite to absolute pluginfile URLs for e-mail.
     *
     * @param string $bodyhtml Editor HTML (may use @@PLUGINFILE@@ or draftfile.php).
     * @param int $draftid Draft item id.
     * @param int $itemid Permanent file area item id.
     * @param string $filearea FILEAREA_MESSAGE or FILEAREA_MESSAGE_TEST
     * @return string
     */
    public static function persist_body_images(string $bodyhtml, int $draftid, int $itemid, string $filearea = self::FILEAREA_MESSAGE): string {
        global $CFG, $USER;

        require_once($CFG->libdir . '/filelib.php');

        $context = \context_system::instance();
        $options = self::compose_editor_options($context);

        if ($draftid > 0) {
            // TinyMCE/Atto often embeds draftfile.php URLs; convert those to @@PLUGINFILE@@ first.
            $bodyhtml = file_rewrite_urls_to_pluginfile($bodyhtml, $draftid);
            file_save_draft_area_files(
                $draftid,
                $context->id,
                'local_zsk_local_newsletter',
                $filearea,
                $itemid,
                $options
            );
            // Guarantee files exist even if save_draft missed some references.
            self::copy_missing_draft_files($draftid, $context->id, $filearea, $itemid);
        }

        $tokenuserid = (!empty($USER->id) && (int) $USER->id > 1) ? (int) $USER->id : true;

        $bodyhtml = file_rewrite_pluginfile_urls(
            $bodyhtml,
            'pluginfile.php',
            $context->id,
            'local_zsk_local_newsletter',
            $filearea,
            $itemid
        );

        $bodyhtml = self::rewrite_all_img_sources($bodyhtml, $context->id, $filearea, $itemid, $tokenuserid);

        return self::ensure_absolute_urls($bodyhtml);
    }

    /**
     * Copy any draft files that are not yet in the permanent area.
     *
     * @param int $draftid
     * @param int $contextid
     * @param string $filearea
     * @param int $itemid
     * @return void
     */
    public static function copy_missing_draft_files(int $draftid, int $contextid, string $filearea, int $itemid): void {
        global $USER;

        if (empty($USER->id) || $draftid <= 0) {
            return;
        }

        $fs = get_file_storage();
        $usercontext = \context_user::instance((int) $USER->id);
        $draftfiles = $fs->get_area_files($usercontext->id, 'user', 'draft', $draftid, 'id', false);
        if (empty($draftfiles)) {
            return;
        }

        foreach ($draftfiles as $draftfile) {
            $filename = $draftfile->get_filename();
            if ($filename === '.' || $filename === '') {
                continue;
            }
            $filepath = $draftfile->get_filepath();
            if ($fs->file_exists($contextid, 'local_zsk_local_newsletter', $filearea, $itemid, $filepath, $filename)) {
                continue;
            }
            $fs->create_file_from_storedfile([
                'contextid' => $contextid,
                'component' => 'local_zsk_local_newsletter',
                'filearea' => $filearea,
                'itemid' => $itemid,
                'filepath' => $filepath,
                'filename' => $filename,
            ], $draftfile);
        }
    }

    /**
     * Rewrite every img src that points at draft/plugin placeholders to a public/token pluginfile URL.
     *
     * @param string $html
     * @param int $contextid
     * @param string $filearea
     * @param int $itemid
     * @param int|true $tokenuserid
     * @return string
     */
    public static function rewrite_all_img_sources(string $html, int $contextid, string $filearea, int $itemid, $tokenuserid = true): string {
        $fs = get_file_storage();
        $files = $fs->get_area_files($contextid, 'local_zsk_local_newsletter', $filearea, $itemid, 'filename', false);
        if (empty($files)) {
            return $html;
        }

        $byname = [];
        foreach ($files as $file) {
            $name = \core_text::strtolower($file->get_filename());
            if ($name === '.' || $name === '') {
                continue;
            }
            $byname[$name] = $file;
        }
        if (empty($byname)) {
            return $html;
        }

        return (string) preg_replace_callback('/<img\b[^>]*>/i', static function(array $matches) use ($byname, $tokenuserid) {
            $tag = $matches[0];
            if (!preg_match('/\bsrc\s*=\s*(["\'])([^"\']*)\1/i', $tag, $srcmatch)) {
                return $tag;
            }
            $quote = $srcmatch[1];
            $src = html_entity_decode($srcmatch[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if ($src === '' || stripos($src, 'data:') === 0) {
                return $tag;
            }

            $filename = '';
            if (preg_match('#@@PLUGINFILE@@/?(.+)$#', $src, $m)) {
                $filename = urldecode($m[1]);
            } else {
                $path = parse_url($src, PHP_URL_PATH);
                if (is_string($path) && $path !== '') {
                    $filename = urldecode(basename($path));
                } else {
                    $filename = urldecode(basename($src));
                }
            }
            // Strip leftover query fragments from basename.
            $filename = preg_replace('/[?#].*$/', '', $filename);
            $key = \core_text::strtolower((string) $filename);
            if ($key === '' || !isset($byname[$key])) {
                return $tag;
            }

            $file = $byname[$key];
            $url = \moodle_url::make_pluginfile_url(
                $file->get_contextid(),
                $file->get_component(),
                $file->get_filearea(),
                $file->get_itemid(),
                $file->get_filepath(),
                $file->get_filename(),
                false,
                $tokenuserid
            )->out(false);

            return preg_replace(
                '/\bsrc\s*=\s*(["\'])([^"\']*)\1/i',
                'src=' . $quote . $url . $quote,
                $tag,
                1
            );
        }, $html);
    }

    /**
     * Ensure img/src and href starting with /pluginfile.php become absolute.
     *
     * @param string $html
     * @return string
     */
    public static function ensure_absolute_urls(string $html): string {
        global $CFG;

        $root = rtrim($CFG->wwwroot, '/');
        $html = preg_replace('#(["\'])(/?pluginfile\.php/)#', '$1' . $root . '/pluginfile.php/', $html);
        $html = preg_replace('#(["\'])(/?tokenpluginfile\.php/)#', '$1' . $root . '/tokenpluginfile.php/', $html);
        $html = preg_replace('#(["\'])(/?draftfile\.php/)#', '$1' . $root . '/draftfile.php/', $html);

        return $html;
    }

    /**
     * Build full HTML + plain from compose fields (design + optional footer later).
     *
     * @param string $headline
     * @param string $bodyhtml
     * @param int|null $themeid
     * @param string $purpose
     * @return array{0: string, 1: string}
     */
    public static function render_message(
        string $headline,
        string $bodyhtml,
        ?int $themeid = null,
        string $purpose = theme_repository::PURPOSE_NEWSLETTER
    ): array {
        $html = self::apply($headline, $bodyhtml, $themeid, $purpose);
        $plain = $headline . "\n\n" . html_to_text($bodyhtml);
        return [$html, $plain];
    }
}
