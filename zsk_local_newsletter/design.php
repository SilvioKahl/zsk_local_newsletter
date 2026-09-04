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
 * Manage newsletter design themes (drag&drop builder + HTML).
 *
 * @package    local_zsk_local_newsletter
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/lib.php');
require_once($CFG->libdir . '/filelib.php');

use local_zsk_local_newsletter\form\design_form;
use local_zsk_local_newsletter\local\design;
use local_zsk_local_newsletter\local\design_builder;
use local_zsk_local_newsletter\local\theme_repository;

require_login();
local_zsk_local_newsletter_require_manage();

if (!isset($designpurpose)) {
    $designpurpose = theme_repository::PURPOSE_NEWSLETTER;
}
$designpurpose = theme_repository::normalize_purpose((string) $designpurpose);
$designscript = ($designpurpose === theme_repository::PURPOSE_DIGEST) ? 'design_digest.php' : 'design.php';
$designtitlekey = ($designpurpose === theme_repository::PURPOSE_DIGEST) ? 'menu_design_digest' : 'menu_design';
$designintrokey = ($designpurpose === theme_repository::PURPOSE_DIGEST) ? 'design_digest_intro' : 'design_intro';
$previewheadlinekey = ($designpurpose === theme_repository::PURPOSE_DIGEST)
    ? 'design_digest_preview_headline'
    : 'design_preview_headline';
$previewbodykey = ($designpurpose === theme_repository::PURPOSE_DIGEST)
    ? 'design_digest_preview_body'
    : 'design_preview_body';

$context = context_system::instance();
theme_repository::ensure_ready($designpurpose);

$themeid = optional_param('themeid', 0, PARAM_INT);
$action = optional_param('action', '', PARAM_ALPHA);

$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/zsk_local_newsletter/' . $designscript, $themeid ? ['themeid' => $themeid] : []));
$PAGE->set_pagelayout('admin');
$PAGE->set_title(get_string($designtitlekey, 'local_zsk_local_newsletter'));
$PAGE->set_heading(get_string($designtitlekey, 'local_zsk_local_newsletter'));

global $CFG, $SITE;

if ($action !== '' && confirm_sesskey()) {
    try {
        if ($action === 'activate' && $themeid > 0) {
            theme_repository::set_active($themeid, $designpurpose);
            \core\notification::success(get_string('theme_activated', 'local_zsk_local_newsletter'));
        } else if ($action === 'create') {
            $themeid = theme_repository::create(get_string('theme_untitled', 'local_zsk_local_newsletter'), null, $designpurpose);
            \core\notification::success(get_string('theme_created', 'local_zsk_local_newsletter'));
        } else if ($action === 'duplicate' && $themeid > 0) {
            $source = theme_repository::get($themeid);
            $themeid = theme_repository::create($source->name . ' (Copy)', $themeid, $designpurpose);
            \core\notification::success(get_string('theme_duplicated', 'local_zsk_local_newsletter'));
        } else if ($action === 'delete' && $themeid > 0) {
            theme_repository::delete($themeid, $designpurpose);
            $themeid = theme_repository::get_active_id($designpurpose);
            \core\notification::success(get_string('theme_deleted', 'local_zsk_local_newsletter'));
        }
    } catch (moodle_exception $e) {
        \core\notification::error($e->getMessage());
        $themeid = theme_repository::get_active_id($designpurpose);
    }
    redirect(new moodle_url('/local/zsk_local_newsletter/' . $designscript, ['themeid' => $themeid]));
}

if ($themeid <= 0 || !array_key_exists($themeid, theme_repository::get_menu($designpurpose))) {
    $themeid = theme_repository::get_active_id($designpurpose);
}
$theme = theme_repository::get($themeid);
$activeid = theme_repository::get_active_id($designpurpose);

$filemanageroptions = [
    'subdirs' => 0,
    'maxbytes' => (int) $CFG->maxbytes,
    'maxfiles' => 1,
    'accepted_types' => ['.png', '.jpg', '.jpeg', '.gif', '.webp'],
];

$form = new design_form(null, [
    'filemanageroptions' => $filemanageroptions,
    'introkey' => $designintrokey,
]);

$draftid = file_get_submitted_draft_itemid('design_logo');
file_prepare_draft_area(
    $draftid,
    $context->id,
    'local_zsk_local_newsletter',
    design::FILEAREA_LOGO,
    $themeid,
    $filemanageroptions
);

$doc = null;
$preservehtml = false;
$storedblocks = trim((string) ($theme->blocks ?? ''));
if ($storedblocks !== '') {
    $doc = design_builder::get_document($themeid);
} else {
    $currenthtml = trim((string) $theme->html);
    $defaultrendered = trim(design_builder::render_html(design_builder::default_document()));
    $defaulthtml = trim(design::default_html());
    $doc = design_builder::default_document();
    if ($currenthtml !== '' && $currenthtml !== $defaulthtml && $currenthtml !== $defaultrendered) {
        $preservehtml = true;
    }
}

$form->set_data((object) [
    'themeid' => $themeid,
    'theme_name' => $theme->name,
    'design_html' => design::get_html($themeid),
    'design_blocks' => $preservehtml ? '' : json_encode($doc, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
    'design_logourl' => design::get_manual_logourl($themeid),
    'design_logo' => $draftid,
]);

if ($form->is_cancelled()) {
    redirect(new moodle_url('/local/zsk_local_newsletter/index.php'));
}

    if ($data = $form->get_data()) {
    require_sesskey();
    $themeid = (int) ($data->themeid ?? $themeid);

    if (!empty($data->resetdefault)) {
        $defaultdoc = design_builder::default_document();
        design_builder::save_document($defaultdoc, $themeid);
        \core\notification::success(get_string('design_reset_done', 'local_zsk_local_newsletter'));
        redirect(new moodle_url('/local/zsk_local_newsletter/' . $designscript, ['themeid' => $themeid]));
    }

    $name = trim((string) ($data->theme_name ?? ''));
    if ($name === '') {
        $name = get_string('theme_untitled', 'local_zsk_local_newsletter');
    }

    $rawblocks = isset($data->design_blocks) ? trim((string) $data->design_blocks) : '';
    $doc = $rawblocks !== '' ? design_builder::decode_json($rawblocks) : null;

    if ($doc !== null) {
        design_builder::save_document($doc, $themeid);
        $html = design_builder::render_html($doc);
    } else {
        // Accidental empty builder payload: keep existing blocks, update HTML only if provided.
        $existing = theme_repository::get($themeid);
        $html = isset($data->design_html) ? (string) $data->design_html : (string) $existing->html;
        if (trim($html) === '') {
            $html = design::default_html();
        }
        $update = [
            'html' => $html,
        ];
        // Only clear blocks when the admin explicitly edited HTML without builder JSON.
        if ($rawblocks === '' && trim((string) ($existing->blocks ?? '')) !== ''
                && trim($html) !== trim((string) $existing->html)) {
            // Manual HTML edit without builder sync — keep blocks for round-trip safety.
            // Do not wipe structured layout.
        }
        theme_repository::update($themeid, $update);
    }

    $logourl = isset($data->design_logourl) ? trim((string) $data->design_logourl) : '';
    theme_repository::update($themeid, [
        'name' => $name,
        'logourl' => $logourl,
        'html' => $html,
    ]);

    file_save_draft_area_files(
        $data->design_logo,
        $context->id,
        'local_zsk_local_newsletter',
        design::FILEAREA_LOGO,
        $themeid,
        $filemanageroptions
    );

    $normalized = design::normalize_placeholders($html);
    if (strpos($normalized, '{body}') === false && strpos($normalized, '{{body}}') === false) {
        \core\notification::warning(get_string('design_missing_body', 'local_zsk_local_newsletter'));
    }
    if (strpos($normalized, '{headline}') === false && strpos($normalized, '{{headline}}') === false) {
        \core\notification::warning(get_string('design_missing_headline', 'local_zsk_local_newsletter'));
    }

    \core\notification::success(get_string('design_saved', 'local_zsk_local_newsletter'));
    redirect(new moodle_url('/local/zsk_local_newsletter/' . $designscript, ['themeid' => $themeid]));
}

echo $OUTPUT->header();
echo html_writer::div(
    html_writer::link(
        new moodle_url('/local/zsk_local_newsletter/index.php'),
        '« ' . get_string('back', 'local_zsk_local_newsletter')
    ),
    'mb-3'
);

// Theme toolbar.
$menu = theme_repository::get_menu($designpurpose);
$themelinks = [];
foreach ($menu as $id => $label) {
    $name = format_string($label);
    if ((int) $id === $activeid) {
        $name .= ' ★';
    }
    $class = ((int) $id === $themeid) ? 'btn btn-sm btn-primary mr-1 mb-1' : 'btn btn-sm btn-outline-secondary mr-1 mb-1';
    $themelinks[] = html_writer::link(
        new moodle_url('/local/zsk_local_newsletter/' . $designscript, ['themeid' => $id]),
        $name,
        ['class' => $class]
    );
}
echo html_writer::div(
    html_writer::tag('strong', get_string('theme_list', 'local_zsk_local_newsletter') . ': ') .
    implode('', $themelinks),
    'mb-2'
);

$actions = [];
$actions[] = html_writer::link(
    new moodle_url('/local/zsk_local_newsletter/' . $designscript, ['action' => 'create', 'sesskey' => sesskey()]),
    get_string('theme_create', 'local_zsk_local_newsletter'),
    ['class' => 'btn btn-sm btn-secondary mr-1 mb-1']
);
$actions[] = html_writer::link(
    new moodle_url('/local/zsk_local_newsletter/' . $designscript, [
        'action' => 'duplicate', 'themeid' => $themeid, 'sesskey' => sesskey(),
    ]),
    get_string('theme_duplicate', 'local_zsk_local_newsletter'),
    ['class' => 'btn btn-sm btn-secondary mr-1 mb-1']
);
if ($themeid !== $activeid) {
    $actions[] = html_writer::link(
        new moodle_url('/local/zsk_local_newsletter/' . $designscript, [
            'action' => 'activate', 'themeid' => $themeid, 'sesskey' => sesskey(),
        ]),
        get_string('theme_activate', 'local_zsk_local_newsletter'),
        ['class' => 'btn btn-sm btn-success mr-1 mb-1']
    );
} else {
    $actions[] = html_writer::span(
        get_string('theme_is_active', 'local_zsk_local_newsletter'),
        'badge badge-success mr-1 mb-1'
    );
}
if (count($menu) > 1) {
    $actions[] = html_writer::link(
        new moodle_url('/local/zsk_local_newsletter/' . $designscript, [
            'action' => 'delete', 'themeid' => $themeid, 'sesskey' => sesskey(),
        ]),
        get_string('theme_delete', 'local_zsk_local_newsletter'),
        [
            'class' => 'btn btn-sm btn-outline-danger mr-1 mb-1',
            'onclick' => 'return confirm(' . json_encode(get_string('theme_delete_confirm', 'local_zsk_local_newsletter')) . ');',
        ]
    );
}
echo html_writer::div(implode('', $actions), 'mb-3');

$previewid = 'local-zsk-nl-design-preview';
echo html_writer::tag('h3', get_string('design_preview', 'local_zsk_local_newsletter'));
echo html_writer::div('', 'local-zsk-local-newsletter-design-preview border p-3 mb-4 bg-white', ['id' => $previewid]);

echo html_writer::tag('h3', get_string('design_builder_title', 'local_zsk_local_newsletter'));

if ($preservehtml) {
    echo $OUTPUT->notification(get_string('design_legacy_html_notice', 'local_zsk_local_newsletter'), 'info');
}

$blocktypes = [
    'logo', 'headline', 'body', 'text', 'image', 'button', 'spacer', 'divider', 'siteinfo',
];
$palette = '';
foreach ($blocktypes as $type) {
    $palette .= html_writer::tag(
        'button',
        get_string('design_block_' . $type, 'local_zsk_local_newsletter'),
        [
            'type' => 'button',
            'class' => 'btn btn-sm btn-outline-secondary mr-1 mb-1',
            'data-add-block' => $type,
        ]
    );
}

$builderhtml = html_writer::div($palette, 'local-zsk-nl-db-palette mb-3');
$builderhtml .= html_writer::start_div('local-zsk-nl-db-layout');
$builderhtml .= html_writer::div(
    html_writer::tag('h4', get_string('design_builder_canvas', 'local_zsk_local_newsletter'), ['class' => 'h6']) .
    html_writer::div('', 'local-zsk-nl-db-list', ['data-role' => 'block-list']),
    'local-zsk-nl-db-canvas'
);
$builderhtml .= html_writer::start_div('local-zsk-nl-db-side');
$builderhtml .= html_writer::div(
    html_writer::tag('h4', get_string('design_builder_settings', 'local_zsk_local_newsletter'), ['class' => 'h6']) .
    html_writer::div(
        '<div class="mb-2"><label class="form-label">' . get_string('design_field_outerbg', 'local_zsk_local_newsletter') .
        '</label><input class="form-control form-control-sm" type="color" name="outerBg" /></div>' .
        '<div class="mb-2"><label class="form-label">' . get_string('design_field_contentbg', 'local_zsk_local_newsletter') .
        '</label><input class="form-control form-control-sm" type="color" name="contentBg" /></div>' .
        '<div class="mb-2"><label class="form-label">' . get_string('design_field_width', 'local_zsk_local_newsletter') .
        '</label><input class="form-control form-control-sm" type="number" name="contentWidth" min="320" max="800" /></div>' .
        '<div class="mb-2"><label class="form-label">' . get_string('design_field_font', 'local_zsk_local_newsletter') .
        '</label><input class="form-control form-control-sm" type="text" name="fontFamily" /></div>',
        '',
        ['data-role' => 'settings']
    ),
    'local-zsk-nl-db-settings mb-3'
);
$builderhtml .= html_writer::div(
    html_writer::tag('h4', get_string('design_builder_inspector', 'local_zsk_local_newsletter'), ['class' => 'h6']) .
    html_writer::div('', '', ['data-role' => 'inspector']),
    'local-zsk-nl-db-inspector'
);
$builderhtml .= html_writer::end_div();
$builderhtml .= html_writer::end_div();

$builderhtml .= html_writer::tag(
    'button',
    get_string('design_toggle_html', 'local_zsk_local_newsletter'),
    [
        'type' => 'button',
        'class' => 'btn btn-link btn-sm px-0 mt-2',
        'data-role' => 'toggle-html',
        'aria-expanded' => 'false',
    ]
);

echo html_writer::div($builderhtml, 'local-zsk-nl-design-builder border rounded p-3 mb-3 bg-light', [
    'id' => 'local-zsk-nl-design-builder',
]);

echo html_writer::start_div('d-none mb-3', ['id' => 'local-zsk-nl-design-advanced']);
echo html_writer::tag('h3', get_string('design_edit', 'local_zsk_local_newsletter'));
echo html_writer::end_div();

$form->display();

$strings = [
    'block_logo' => get_string('design_block_logo', 'local_zsk_local_newsletter'),
    'block_headline' => get_string('design_block_headline', 'local_zsk_local_newsletter'),
    'block_body' => get_string('design_block_body', 'local_zsk_local_newsletter'),
    'block_text' => get_string('design_block_text', 'local_zsk_local_newsletter'),
    'block_image' => get_string('design_block_image', 'local_zsk_local_newsletter'),
    'block_button' => get_string('design_block_button', 'local_zsk_local_newsletter'),
    'block_spacer' => get_string('design_block_spacer', 'local_zsk_local_newsletter'),
    'block_divider' => get_string('design_block_divider', 'local_zsk_local_newsletter'),
    'block_siteinfo' => get_string('design_block_siteinfo', 'local_zsk_local_newsletter'),
    'block_image_empty' => get_string('design_block_image_empty', 'local_zsk_local_newsletter'),
    'drag_hint' => get_string('design_drag_hint', 'local_zsk_local_newsletter'),
    'select_block' => get_string('design_select_block', 'local_zsk_local_newsletter'),
    'field_align' => get_string('design_field_align', 'local_zsk_local_newsletter'),
    'field_padding' => get_string('design_field_padding', 'local_zsk_local_newsletter'),
    'field_color' => get_string('design_field_color', 'local_zsk_local_newsletter'),
    'field_size' => get_string('design_field_size', 'local_zsk_local_newsletter'),
    'field_html' => get_string('design_field_html', 'local_zsk_local_newsletter'),
    'field_url' => get_string('design_field_url', 'local_zsk_local_newsletter'),
    'field_alt' => get_string('design_field_alt', 'local_zsk_local_newsletter'),
    'field_width' => get_string('design_field_imgwidth', 'local_zsk_local_newsletter'),
    'field_label' => get_string('design_field_label', 'local_zsk_local_newsletter'),
    'field_bg' => get_string('design_field_bg', 'local_zsk_local_newsletter'),
    'field_height' => get_string('design_field_height', 'local_zsk_local_newsletter'),
    'field_bordertop' => get_string('design_field_bordertop', 'local_zsk_local_newsletter'),
    'help_logo' => get_string('design_help_logo_block', 'local_zsk_local_newsletter'),
    'align_left' => get_string('design_align_left', 'local_zsk_local_newsletter'),
    'align_center' => get_string('design_align_center', 'local_zsk_local_newsletter'),
    'align_right' => get_string('design_align_right', 'local_zsk_local_newsletter'),
];

$PAGE->requires->js_call_amd('local_zsk_local_newsletter/design_builder', 'init', [[
    'rootId' => 'local-zsk-nl-design-builder',
    'previewId' => $previewid,
    'jsonFieldId' => 'id_design_blocks',
    'htmlFieldId' => 'id_design_html',
    'advancedId' => 'local-zsk-nl-design-advanced',
    'document' => $doc,
    'preserveHtml' => $preservehtml,
    'strings' => $strings,
    'samples' => [
        'headline' => get_string($previewheadlinekey, 'local_zsk_local_newsletter'),
        'body' => get_string($previewbodykey, 'local_zsk_local_newsletter'),
        'sitename' => format_string($SITE->fullname),
        'siteurl' => $CFG->wwwroot,
        'logourl' => design::get_logourl($themeid, $designpurpose),
    ],
]]);

echo $OUTPUT->footer();
