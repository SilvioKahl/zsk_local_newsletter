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
 * CID embedding helpers for newsletter images.
 *
 * @package    local_zsk_local_newsletter
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_zsk_local_newsletter\local;

defined('MOODLE_INTERNAL') || die();

/**
 * Rewrite pluginfile images to cid:… and collect embed payloads.
 */
class cid_embed {

    public const MODE_URL = 'url';
    public const MODE_CID = 'cid';

    /**
     * Configured embed mode.
     *
     * @return string
     */
    public static function get_mode(): string {
        $mode = get_config('local_zsk_local_newsletter', 'image_embed_mode');
        if ($mode === self::MODE_CID) {
            return self::MODE_CID;
        }
        return self::MODE_URL;
    }

    /**
     * Whether CID embedding is active.
     *
     * @return bool
     */
    public static function enabled(): bool {
        return self::get_mode() === self::MODE_CID;
    }

    /**
     * Rewrite HTML img src for local Moodle files to cid: and return embeds.
     *
     * Supports newsletter design/message files plus digest course/forum images.
     * External URLs that e-mail clients cannot fetch (auth / private host) are
     * inlined so logos and course overview images display reliably.
     *
     * @param string $html
     * @return array{0: string, 1: array<int, array{cid:string, content:string, filename:string, mimetype:string}>}
     */
    public static function prepare(string $html): array {
        if (!self::enabled() || $html === '') {
            return [$html, []];
        }

        $embeds = [];
        $byurl = [];

        $html = (string) preg_replace_callback('/<img\b[^>]*>/i', static function(array $matches) use (&$embeds, &$byurl) {
            $tag = $matches[0];
            if (!preg_match('/\bsrc\s*=\s*(["\'])([^"\']*)\1/i', $tag, $srcmatch)) {
                return $tag;
            }
            $quote = $srcmatch[1];
            $src = html_entity_decode($srcmatch[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if ($src === '' || stripos($src, 'cid:') === 0 || stripos($src, 'data:') === 0) {
                return $tag;
            }

            if (isset($byurl[$src])) {
                $cid = $byurl[$src];
                return preg_replace(
                    '/\bsrc\s*=\s*(["\'])([^"\']*)\1/i',
                    'src=' . $quote . 'cid:' . $cid . $quote,
                    $tag,
                    1
                );
            }

            $file = self::resolve_stored_file($src);
            if (!$file) {
                return $tag;
            }

            $cid = 'nl' . sha1($file->get_contenthash() . '|' . $file->get_id());
            $byurl[$src] = $cid;
            $embeds[] = [
                'cid' => $cid,
                'content' => $file->get_content(),
                'filename' => $file->get_filename(),
                'mimetype' => $file->get_mimetype() ?: 'application/octet-stream',
            ];

            return preg_replace(
                '/\bsrc\s*=\s*(["\'])([^"\']*)\1/i',
                'src=' . $quote . 'cid:' . $cid . $quote,
                $tag,
                1
            );
        }, $html);

        return [$html, $embeds];
    }

    /**
     * Whether this component/filearea may be CID-embedded into outgoing mail.
     *
     * @param string $component
     * @param string $filearea
     * @return bool
     */
    public static function is_allowed_area(string $component, string $filearea): bool {
        if ($component === 'local_zsk_local_newsletter') {
            return in_array($filearea, [
                design::FILEAREA_LOGO,
                design::FILEAREA_MESSAGE,
                design::FILEAREA_MESSAGE_TEST,
            ], true);
        }
        // Digest / course card images (pluginfile URLs are often unreachable from mail clients).
        if ($component === 'course' && $filearea === 'overviewfiles') {
            return true;
        }
        if ($component === 'mod_forum' && in_array($filearea, ['intro', 'attachment', 'post'], true)) {
            return true;
        }
        return false;
    }

    /**
     * Areas where Moodle omits itemid from the pluginfile URL (stored as itemid 0).
     *
     * @param string $component
     * @param string $filearea
     * @return bool
     */
    protected static function url_omits_itemid(string $component, string $filearea): bool {
        if ($component === 'course' && $filearea === 'overviewfiles') {
            return true;
        }
        if ($component === 'mod_forum' && $filearea === 'intro') {
            return true;
        }
        return false;
    }

    /**
     * Resolve a Moodle pluginfile / tokenpluginfile URL to a stored_file.
     *
     * @param string $src
     * @return \stored_file|null
     */
    public static function resolve_stored_file(string $src): ?\stored_file {
        global $CFG;

        $path = parse_url($src, PHP_URL_PATH);
        if (!is_string($path) || $path === '') {
            $path = $src;
        }

        // Strip wwwroot prefix if absolute.
        $rootpath = parse_url($CFG->wwwroot, PHP_URL_PATH);
        if (is_string($rootpath) && $rootpath !== '' && $rootpath !== '/' && strpos($path, $rootpath) === 0) {
            $path = substr($path, strlen($rootpath));
        }
        $path = '/' . ltrim($path, '/');

        $parts = null;
        if (preg_match('#/(?:token)?pluginfile\.php/(.+)$#', $path, $m)) {
            $parts = explode('/', $m[1]);
        }
        if (empty($parts) || count($parts) < 4) {
            return null;
        }

        // tokenpluginfile: token / contextid / component / filearea / …
        // pluginfile: contextid / component / filearea / …
        if (!ctype_digit($parts[0]) && isset($parts[1]) && ctype_digit($parts[1])) {
            array_shift($parts); // Drop token.
        }

        if (count($parts) < 4) {
            return null;
        }

        $contextid = (int) array_shift($parts);
        $component = (string) array_shift($parts);
        $filearea = (string) array_shift($parts);

        if (!self::is_allowed_area($component, $filearea)) {
            return null;
        }

        if (self::url_omits_itemid($component, $filearea)) {
            $itemid = 0;
        } else {
            if (empty($parts) || !ctype_digit((string) $parts[0])) {
                // Tolerant fallback: treat missing itemid as 0 for allowed areas.
                $itemid = 0;
            } else {
                $itemid = (int) array_shift($parts);
            }
        }

        if (empty($parts)) {
            return null;
        }

        $filename = urldecode((string) array_pop($parts));
        $filepath = $parts ? '/' . implode('/', array_map('urldecode', $parts)) . '/' : '/';

        $fs = get_file_storage();
        $file = $fs->get_file($contextid, $component, $filearea, $itemid, $filepath, $filename);
        if ($file && !$file->is_directory()) {
            return $file;
        }

        // Fallback: match by filename in the area (any filepath).
        $candidates = $fs->get_area_files($contextid, $component, $filearea, $itemid, 'filename', false);
        foreach ($candidates as $candidate) {
            if ($candidate->get_filename() === $filename) {
                return $candidate;
            }
        }

        // overviewfiles sometimes queried with false itemid filter — try all itemids.
        if ($itemid === 0 && self::url_omits_itemid($component, $filearea)) {
            $candidates = $fs->get_area_files($contextid, $component, $filearea, false, 'filename', false);
            foreach ($candidates as $candidate) {
                if ($candidate->get_filename() === $filename && !$candidate->is_directory()) {
                    return $candidate;
                }
            }
        }

        return null;
    }
}
