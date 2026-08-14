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
 * Manage newsletter footers.
 *
 * @package    local_zsk_local_newsletter
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/lib.php');

use local_zsk_local_newsletter\form\footer_form;

require_login();
local_zsk_local_newsletter_require_send();

$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/zsk_local_newsletter/footers.php'));
$PAGE->set_pagelayout('report');
$PAGE->set_title(get_string('footers_title', 'local_zsk_local_newsletter'));
$PAGE->set_heading(get_string('footers_title', 'local_zsk_local_newsletter'));

global $DB;

$action = optional_param('action', '', PARAM_ALPHA);
$id = optional_param('id', 0, PARAM_INT);
$delete = optional_param('delete', 0, PARAM_INT);
$confirm = optional_param('confirm', 0, PARAM_INT);

if ($delete && $confirm) {
    require_sesskey();
    $DB->delete_records('local_zsk_local_newsletter_footer', ['id' => $delete]);
    \core\notification::success(get_string('footer_deleted', 'local_zsk_local_newsletter'));
    redirect(new moodle_url('/local/zsk_local_newsletter/footers.php'));
}

$editoroptions = [
    'subdirs' => 0,
    'maxbytes' => 0,
    'maxfiles' => 0,
    'context' => $context,
];

$form = new footer_form(null, ['editoroptions' => $editoroptions]);

$draftitemid = file_get_submitted_draft_itemid('bodyhtml');

if ($id > 0) {
    $footer = $DB->get_record('local_zsk_local_newsletter_footer', ['id' => $id], '*', MUST_EXIST);
    $form->set_data((object) [
        'id' => $footer->id,
        'name' => $footer->name,
        'bodyhtml' => [
            'text' => $footer->bodyhtml,
            'format' => FORMAT_HTML,
            'itemid' => $draftitemid,
        ],
        'bodyplain' => $footer->bodyplain,
    ]);
}

if ($data = $form->get_data()) {
    require_sesskey();
    $record = (object) [
        'name' => $data->name,
        'bodyhtml' => $data->bodyhtml['text'],
        'bodyplain' => $data->bodyplain ?? html_to_text($data->bodyhtml['text']),
        'timemodified' => time(),
    ];
    if (!empty($data->id)) {
        $record->id = $data->id;
        $DB->update_record('local_zsk_local_newsletter_footer', $record);
        \core\notification::success(get_string('footer_updated', 'local_zsk_local_newsletter'));
    } else {
        $record->timecreated = time();
        $DB->insert_record('local_zsk_local_newsletter_footer', $record);
        \core\notification::success(get_string('footer_created', 'local_zsk_local_newsletter'));
    }
    redirect(new moodle_url('/local/zsk_local_newsletter/footers.php'));
}

echo $OUTPUT->header();
echo html_writer::div(
    html_writer::link(new moodle_url('/local/zsk_local_newsletter/index.php'), '« ' . get_string('back', 'local_zsk_local_newsletter')),
    'mb-3'
);

if ($delete && !$confirm) {
    echo $OUTPUT->confirm(
        get_string('footer_delete_confirm', 'local_zsk_local_newsletter'),
        new moodle_url('/local/zsk_local_newsletter/footers.php', ['delete' => $delete, 'confirm' => 1, 'sesskey' => sesskey()]),
        new moodle_url('/local/zsk_local_newsletter/footers.php')
    );
} else {
    echo html_writer::tag('h3', get_string('footer_list', 'local_zsk_local_newsletter'));
    $footers = $DB->get_records('local_zsk_local_newsletter_footer', null, 'name ASC');
    if (empty($footers)) {
        echo $OUTPUT->notification(get_string('footer_none_defined', 'local_zsk_local_newsletter'), 'info');
    } else {
        $table = new html_table();
        $table->head = [get_string('footer_name', 'local_zsk_local_newsletter'), get_string('actions')];
        foreach ($footers as $footer) {
            $edit = html_writer::link(
                new moodle_url('/local/zsk_local_newsletter/footers.php', ['id' => $footer->id]),
                get_string('edit')
            );
            $del = html_writer::link(
                new moodle_url('/local/zsk_local_newsletter/footers.php', ['delete' => $footer->id, 'sesskey' => sesskey()]),
                get_string('delete')
            );
            $table->data[] = [format_string($footer->name), $edit . ' | ' . $del];
        }
        echo html_writer::table($table);
    }

    echo html_writer::tag('h3', get_string('footer_add', 'local_zsk_local_newsletter'), ['class' => 'mt-4']);
    $form->display();
}

echo $OUTPUT->footer();
