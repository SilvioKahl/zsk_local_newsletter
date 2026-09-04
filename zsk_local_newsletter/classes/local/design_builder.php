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
 * Drag-and-drop newsletter design builder (JSON → table HTML).
 *
 * @package    local_zsk_local_newsletter
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_zsk_local_newsletter\local;

defined('MOODLE_INTERNAL') || die();

/**
 * Structured e-mail layout stored as JSON and rendered to HTML.
 */
class design_builder {

    public const CONFIG_KEY = 'design_blocks';
    public const SCHEMA_VERSION = 1;

    /** @var string[] */
    public const BLOCK_TYPES = [
        'logo',
        'headline',
        'body',
        'text',
        'image',
        'button',
        'spacer',
        'divider',
        'siteinfo',
    ];

    /**
     * Default builder document matching the classic design mask.
     *
     * @return array
     */
    public static function default_document(): array {
        return [
            'version' => self::SCHEMA_VERSION,
            'settings' => [
                'outerBg' => '#f5f5f5',
                'contentBg' => '#ffffff',
                'contentWidth' => 600,
                'fontFamily' => 'Arial,Helvetica,sans-serif',
            ],
            'blocks' => [
                self::make_block('logo', [
                    'align' => 'left',
                    'padding' => '24px 28px 8px 28px',
                ]),
                self::make_block('headline', [
                    'color' => '#222222',
                    'size' => 22,
                    'padding' => '8px 28px 16px 28px',
                ]),
                self::make_block('body', [
                    'color' => '#333333',
                    'size' => 15,
                    'padding' => '0 28px 28px 28px',
                ]),
                self::make_block('siteinfo', [
                    'color' => '#777777',
                    'size' => 12,
                    'padding' => '16px 28px 24px 28px',
                    'borderTop' => '1px solid #eeeeee',
                ]),
            ],
        ];
    }

    /**
     * Create a block with a fresh id.
     *
     * @param string $type
     * @param array $props
     * @return array
     */
    public static function make_block(string $type, array $props = []): array {
        $block = array_merge([
            'id' => 'b' . substr(sha1(uniqid((string) mt_rand(), true)), 0, 12),
            'type' => $type,
        ], $props);

        switch ($type) {
            case 'text':
                $block += ['html' => '<p>Statischer Text</p>', 'color' => '#333333', 'size' => 15, 'align' => 'left', 'padding' => '12px 28px'];
                break;
            case 'image':
                $block += ['url' => '', 'alt' => '', 'width' => 552, 'align' => 'center', 'padding' => '12px 28px'];
                break;
            case 'button':
                $block += [
                    'label' => 'Mehr erfahren',
                    'url' => '{siteurl}',
                    'bg' => '#0d6efd',
                    'color' => '#ffffff',
                    'align' => 'center',
                    'padding' => '16px 28px',
                ];
                break;
            case 'spacer':
                $block += ['height' => 16];
                break;
            case 'divider':
                $block += ['color' => '#eeeeee', 'padding' => '8px 28px'];
                break;
            case 'logo':
                $block += ['align' => 'left', 'padding' => '24px 28px 8px 28px'];
                break;
            case 'headline':
                $block += ['color' => '#222222', 'size' => 22, 'align' => 'left', 'padding' => '8px 28px 16px 28px'];
                break;
            case 'body':
                $block += ['color' => '#333333', 'size' => 15, 'align' => 'left', 'padding' => '0 28px 28px 28px'];
                break;
            case 'siteinfo':
                $block += [
                    'color' => '#777777',
                    'size' => 12,
                    'align' => 'left',
                    'padding' => '16px 28px 24px 28px',
                    'borderTop' => '1px solid #eeeeee',
                ];
                break;
        }

        return $block;
    }

    /**
     * Load stored document or default.
     *
     * @param int|null $themeid
     * @return array
     */
    public static function get_document(?int $themeid = null): array {
        if (theme_repository::table_exists()) {
            if ($themeid && $themeid > 0) {
                $theme = theme_repository::get($themeid);
                $raw = (string) ($theme->blocks ?? '');
                if (trim($raw) !== '') {
                    $decoded = json_decode($raw, true);
                    if (is_array($decoded) && !empty($decoded['blocks']) && is_array($decoded['blocks'])) {
                        return self::normalize_document($decoded);
                    }
                }
                return self::default_document();
            }
            theme_repository::ensure_ready(theme_repository::PURPOSE_NEWSLETTER);
            $themeid = design::resolve_themeid(null, theme_repository::PURPOSE_NEWSLETTER);
            if ($themeid > 0) {
                $theme = theme_repository::get($themeid);
                $raw = (string) ($theme->blocks ?? '');
                if (trim($raw) !== '') {
                    $decoded = json_decode($raw, true);
                    if (is_array($decoded) && !empty($decoded['blocks']) && is_array($decoded['blocks'])) {
                        return self::normalize_document($decoded);
                    }
                }
            }
            return self::default_document();
        }

        $raw = get_config('local_zsk_local_newsletter', self::CONFIG_KEY);
        if (!is_string($raw) || trim($raw) === '') {
            return self::default_document();
        }
        $decoded = json_decode($raw, true);
        if (!is_array($decoded) || empty($decoded['blocks']) || !is_array($decoded['blocks'])) {
            return self::default_document();
        }
        return self::normalize_document($decoded);
    }

    /**
     * Normalize and sanitize a document array.
     *
     * @param array $doc
     * @return array
     */
    public static function normalize_document(array $doc): array {
        $defaults = self::default_document();
        $settings = is_array($doc['settings'] ?? null) ? $doc['settings'] : [];
        $out = [
            'version' => self::SCHEMA_VERSION,
            'settings' => [
                'outerBg' => self::sanitize_color($settings['outerBg'] ?? $defaults['settings']['outerBg']),
                'contentBg' => self::sanitize_color($settings['contentBg'] ?? $defaults['settings']['contentBg']),
                'contentWidth' => max(320, min(800, (int) ($settings['contentWidth'] ?? 600))),
                'fontFamily' => self::sanitize_font($settings['fontFamily'] ?? $defaults['settings']['fontFamily']),
            ],
            'blocks' => [],
        ];

        foreach ($doc['blocks'] as $block) {
            if (!is_array($block)) {
                continue;
            }
            $type = (string) ($block['type'] ?? '');
            if (!in_array($type, self::BLOCK_TYPES, true)) {
                continue;
            }
            $normalized = self::make_block($type);
            foreach ($block as $key => $value) {
                if ($key === 'type') {
                    continue;
                }
                if ($key === 'id' && is_string($value) && preg_match('/^[a-zA-Z0-9_-]{1,40}$/', $value)) {
                    $normalized['id'] = $value;
                    continue;
                }
                if (is_scalar($value) || $value === null) {
                    $normalized[$key] = $value;
                }
            }
            $out['blocks'][] = $normalized;
        }

        if (empty($out['blocks'])) {
            return $defaults;
        }

        return $out;
    }

    /**
     * Decode JSON string from the form.
     *
     * @param string $json
     * @return array|null
     */
    public static function decode_json(string $json): ?array {
        $decoded = json_decode($json, true);
        if (!is_array($decoded)) {
            return null;
        }
        return self::normalize_document($decoded);
    }

    /**
     * Persist document JSON (theme table when available).
     *
     * @param array $doc
     * @param int|null $themeid
     * @return void
     */
    public static function save_document(array $doc, ?int $themeid = null): void {
        $doc = self::normalize_document($doc);
        $json = json_encode($doc, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $html = self::render_html($doc);

        if (theme_repository::table_exists()) {
            if (!($themeid && $themeid > 0)) {
                theme_repository::ensure_ready(theme_repository::PURPOSE_NEWSLETTER);
                $themeid = design::resolve_themeid(null, theme_repository::PURPOSE_NEWSLETTER);
            }
            if ($themeid > 0) {
                theme_repository::update($themeid, [
                    'blocks' => $json,
                    'html' => $html,
                ]);
            }
            return;
        }

        set_config(self::CONFIG_KEY, $json, 'local_zsk_local_newsletter');
        set_config('design_html', $html, 'local_zsk_local_newsletter');
    }

    /**
     * Render document to e-mail HTML (table layout).
     *
     * @param array|null $doc
     * @return string
     */
    public static function render_html(?array $doc = null): string {
        $doc = self::normalize_document($doc ?? self::get_document());
        $s = $doc['settings'];
        $width = (int) $s['contentWidth'];
        $font = s($s['fontFamily']);
        $outer = s($s['outerBg']);
        $content = s($s['contentBg']);

        $rows = '';
        foreach ($doc['blocks'] as $block) {
            $rows .= self::render_block($block, $font);
        }

        return <<<HTML
<!DOCTYPE html>
<html lang="de">
<head><meta charset="utf-8"><title>{headline}</title></head>
<body style="margin:0;padding:0;background:{$outer};">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:{$outer};">
<tr><td align="center" style="padding:24px 12px;">
<table role="presentation" width="{$width}" cellpadding="0" cellspacing="0" style="max-width:{$width}px;width:100%;background:{$content};border-collapse:collapse;">
{$rows}</table>
</td></tr>
</table>
</body>
</html>
HTML;
    }

    /**
     * Render one block as a table row.
     *
     * @param array $block
     * @param string $font Escaped font family
     * @return string
     */
    protected static function render_block(array $block, string $font): string {
        $type = $block['type'];
        $padding = s((string) ($block['padding'] ?? '12px 28px'));
        $align = in_array(($block['align'] ?? 'left'), ['left', 'center', 'right'], true)
            ? $block['align'] : 'left';

        switch ($type) {
            case 'logo':
                $inner = '{logo}';
                break;
            case 'headline':
                $color = s(self::sanitize_color($block['color'] ?? '#222222'));
                $size = (int) ($block['size'] ?? 22);
                $inner = '<h1 style="margin:0;font-family:' . $font . ';font-size:' . $size
                    . 'px;line-height:1.3;color:' . $color . ';">{headline}</h1>';
                break;
            case 'body':
                $color = s(self::sanitize_color($block['color'] ?? '#333333'));
                $size = (int) ($block['size'] ?? 15);
                $inner = '<div style="font-family:' . $font . ';font-size:' . $size
                    . 'px;line-height:1.5;color:' . $color . ';">{body}</div>';
                break;
            case 'text':
                $color = s(self::sanitize_color($block['color'] ?? '#333333'));
                $size = (int) ($block['size'] ?? 15);
                $html = self::sanitize_block_html((string) ($block['html'] ?? ''));
                $inner = '<div style="font-family:' . $font . ';font-size:' . $size
                    . 'px;line-height:1.5;color:' . $color . ';">' . $html . '</div>';
                break;
            case 'image':
                $url = trim((string) ($block['url'] ?? ''));
                if ($url === '') {
                    $inner = '<span style="font-family:' . $font . ';font-size:12px;color:#999999;">'
                        . '[Bild-URL fehlt]</span>';
                } else {
                    $alt = s((string) ($block['alt'] ?? ''));
                    $imgw = max(40, min(800, (int) ($block['width'] ?? 552)));
                    $safeurl = self::sanitize_url($url);
                    $inner = '<img src="' . s($safeurl) . '" alt="' . $alt . '" width="' . $imgw
                        . '" style="display:block;max-width:100%;height:auto;border:0;" />';
                }
                break;
            case 'button':
                $label = s((string) ($block['label'] ?? 'Button'));
                $url = self::sanitize_url((string) ($block['url'] ?? '{siteurl}'));
                $bg = s(self::sanitize_color($block['bg'] ?? '#0d6efd'));
                $color = s(self::sanitize_color($block['color'] ?? '#ffffff'));
                $inner = '<a href="' . s($url) . '" style="display:inline-block;background:' . $bg
                    . ';color:' . $color . ';font-family:' . $font
                    . ';font-size:15px;font-weight:bold;text-decoration:none;padding:12px 22px;border-radius:4px;">'
                    . $label . '</a>';
                break;
            case 'spacer':
                $height = max(4, min(120, (int) ($block['height'] ?? 16)));
                return '<tr><td style="height:' . $height . 'px;line-height:' . $height
                    . 'px;font-size:0;">&nbsp;</td></tr>' . "\n";
            case 'divider':
                $dcolor = s(self::sanitize_color($block['color'] ?? '#eeeeee'));
                $inner = '<hr style="border:none;border-top:1px solid ' . $dcolor . ';margin:0;" />';
                break;
            case 'siteinfo':
                $color = s(self::sanitize_color($block['color'] ?? '#777777'));
                $size = (int) ($block['size'] ?? 12);
                $border = s((string) ($block['borderTop'] ?? '1px solid #eeeeee'));
                $style = 'padding:' . $padding . ';font-family:' . $font . ';font-size:' . $size
                    . 'px;line-height:1.4;color:' . $color . ';border-top:' . $border . ';';
                return '<tr><td align="' . $align . '" style="' . $style . '">{sitename}<br>{siteurl}</td></tr>' . "\n";
            default:
                return '';
        }

        return '<tr><td align="' . $align . '" style="padding:' . $padding . ';">' . $inner . '</td></tr>' . "\n";
    }

    /**
     * Allow limited HTML in static text blocks.
     *
     * @param string $html
     * @return string
     */
    protected static function sanitize_block_html(string $html): string {
        $html = clean_text($html, FORMAT_HTML);
        return $html;
    }

    /**
     * @param string $color
     * @return string
     */
    protected static function sanitize_color(string $color): string {
        $color = trim($color);
        if (preg_match('/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $color)) {
            return $color;
        }
        return '#333333';
    }

    /**
     * @param string $font
     * @return string
     */
    protected static function sanitize_font(string $font): string {
        $font = trim($font);
        if ($font === '' || !preg_match('/^[a-zA-Z0-9 ,\-]+$/', $font)) {
            return 'Arial,Helvetica,sans-serif';
        }
        return $font;
    }

    /**
     * Allow http(s) URLs and known placeholders.
     *
     * @param string $url
     * @return string
     */
    protected static function sanitize_url(string $url): string {
        $url = trim($url);
        if ($url === '{siteurl}' || $url === '{logourl}') {
            return $url;
        }
        if (preg_match('#^https?://#i', $url)) {
            return $url;
        }
        return '';
    }
}
