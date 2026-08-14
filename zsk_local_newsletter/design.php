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
 * Manage newsletter design mask (HTML template).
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

require_login();
local_zsk_local_newsletter_require_manage();

$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/zsk_local_newsletter/design.php'));
$PAGE->set_pagelayout('admin');
$PAGE->set_title(get_string('design_title', 'local_zsk_local_newsletter'));
$PAGE->set_heading(get_string('design_title', 'local_zsk_local_newsletter'));

global $CFG;

$filemanageroptions = [
    'subdirs' => 0,
    'maxbytes' => (int) $CFG->maxbytes,
    'maxfiles' => 1,
    'accepted_types' => ['.png', '.jpg', '.jpeg', '.gif', '.webp'],
];

$form = new design_form(null, ['filemanageroptions' => $filemanageroptions]);

$draftid = file_get_submitted_draft_itemid('design_logo');
file_prepare_draft_area(
    $draftid,
    $context->id,
    'local_zsk_local_newsletter',
    design::FILEAREA_LOGO,
    0,
    $filemanageroptions
);

$form->set_data((object) [
    'design_html' => design::get_html(),
    'design_logourl' => design::get_manual_logourl(),
    'design_logo' => $draftid,
]);

if ($form->is_cancelled()) {
    redirect(new moodle_url('/local/zsk_local_newsletter/index.php'));
}

if ($data = $form->get_data()) {
    require_sesskey();

    if (!empty($data->resetdefault)) {
        set_config('design_html', design::default_html(), 'local_zsk_local_newsletter');
        \core\notification::success(get_string('design_reset_done', 'local_zsk_local_newsletter'));
        redirect(new moodle_url('/local/zsk_local_newsletter/design.php'));
    }

    $html = isset($data->design_html) ? (string) $data->design_html : '';
    if (trim($html) === '') {
        $html = design::default_html();
    }
    set_config('design_html', $html, 'local_zsk_local_newsletter');

    $logourl = isset($data->design_logourl) ? trim((string) $data->design_logourl) : '';
    set_config('design_logourl', $logourl, 'local_zsk_local_newsletter');

    file_save_draft_area_files(
        $data->design_logo,
        $context->id,
        'local_zsk_local_newsletter',
        design::FILEAREA_LOGO,
        0,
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
    redirect(new moodle_url('/local/zsk_local_newsletter/design.php'));
}

echo $OUTPUT->header();
echo html_writer::div(
    html_writer::link(
        new moodle_url('/local/zsk_local_newsletter/index.php'),
        '« ' . get_string('back', 'local_zsk_local_newsletter')
    ),
    'mb-3'
);

$preview = design::apply(
    get_string('design_preview_headline', 'local_zsk_local_newsletter'),
    get_string('design_preview_body', 'local_zsk_local_newsletter')
);
echo html_writer::tag('h3', get_string('design_preview', 'local_zsk_local_newsletter'));
echo html_writer::div($preview, 'local-zsk-local-newsletter-design-preview border p-3 mb-4 bg-white');

echo html_writer::tag('h3', get_string('design_edit', 'local_zsk_local_newsletter'));
$form->display();
echo $OUTPUT->footer();
