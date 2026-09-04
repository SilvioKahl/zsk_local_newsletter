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
 * Sample design theme presets (newsletter + digest).
 *
 * @package    local_zsk_local_newsletter
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_zsk_local_newsletter\local;

defined('MOODLE_INTERNAL') || die();

/**
 * Built-in sample layouts for the design builder.
 */
class theme_presets {

    /**
     * Preset definitions: string key + document factory.
     *
     * @return array<int, array{namekey: string, document: array}>
     */
    public static function all(): array {
        return [
            [
                'namekey' => 'theme_preset_classic',
                'document' => self::classic(),
            ],
            [
                'namekey' => 'theme_preset_blue',
                'document' => self::blue_compact(),
            ],
            [
                'namekey' => 'theme_preset_fresh',
                'document' => self::fresh_green(),
            ],
        ];
    }

    /**
     * Classic light layout (matches historical default).
     *
     * @return array
     */
    public static function classic(): array {
        return design_builder::default_document();
    }

    /**
     * Blue, centered header accent.
     *
     * @return array
     */
    public static function blue_compact(): array {
        return [
            'version' => design_builder::SCHEMA_VERSION,
            'settings' => [
                'outerBg' => '#e8eef5',
                'contentBg' => '#ffffff',
                'contentWidth' => 600,
                'fontFamily' => 'Arial,Helvetica,sans-serif',
            ],
            'blocks' => [
                design_builder::make_block('logo', [
                    'align' => 'center',
                    'padding' => '28px 28px 12px 28px',
                ]),
                design_builder::make_block('headline', [
                    'color' => '#0b3d91',
                    'size' => 24,
                    'align' => 'center',
                    'padding' => '8px 28px 12px 28px',
                ]),
                design_builder::make_block('divider', [
                    'color' => '#0d6efd',
                    'padding' => '4px 28px 16px 28px',
                ]),
                design_builder::make_block('body', [
                    'color' => '#333333',
                    'size' => 15,
                    'padding' => '0 28px 24px 28px',
                ]),
                design_builder::make_block('button', [
                    'label' => 'Zur Plattform',
                    'url' => '{siteurl}',
                    'bg' => '#0d6efd',
                    'color' => '#ffffff',
                    'align' => 'center',
                    'padding' => '8px 28px 24px 28px',
                ]),
                design_builder::make_block('siteinfo', [
                    'color' => '#6c757d',
                    'size' => 12,
                    'align' => 'center',
                    'padding' => '12px 28px 28px 28px',
                    'borderTop' => '1px solid #dbe4f0',
                ]),
            ],
        ];
    }

    /**
     * Fresh green / teal accent.
     *
     * @return array
     */
    public static function fresh_green(): array {
        return [
            'version' => design_builder::SCHEMA_VERSION,
            'settings' => [
                'outerBg' => '#eef6f2',
                'contentBg' => '#ffffff',
                'contentWidth' => 620,
                'fontFamily' => 'Georgia,Times,serif',
            ],
            'blocks' => [
                design_builder::make_block('text', [
                    'html' => '<p style="margin:0;font-family:Arial,Helvetica,sans-serif;font-size:12px;letter-spacing:0.04em;text-transform:uppercase;">{sitename}</p>',
                    'color' => '#1b7a4e',
                    'size' => 12,
                    'align' => 'left',
                    'padding' => '24px 28px 4px 28px',
                ]),
                design_builder::make_block('logo', [
                    'align' => 'left',
                    'padding' => '8px 28px 8px 28px',
                ]),
                design_builder::make_block('headline', [
                    'color' => '#143d2b',
                    'size' => 26,
                    'align' => 'left',
                    'padding' => '8px 28px 16px 28px',
                ]),
                design_builder::make_block('body', [
                    'color' => '#2c3e36',
                    'size' => 15,
                    'padding' => '0 28px 20px 28px',
                ]),
                design_builder::make_block('spacer', [
                    'height' => 8,
                ]),
                design_builder::make_block('siteinfo', [
                    'color' => '#5f7368',
                    'size' => 12,
                    'align' => 'left',
                    'padding' => '16px 28px 28px 28px',
                    'borderTop' => '2px solid #1b7a4e',
                ]),
            ],
        ];
    }
}
