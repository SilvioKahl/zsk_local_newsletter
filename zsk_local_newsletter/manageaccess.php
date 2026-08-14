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
 * Manage newsletter access allowlists.
 *
 * @package    local_zsk_local_newsletter
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/lib.php');

use local_zsk_local_newsletter\form\manage_access_form;

require_login();
local_zsk_local_newsletter_require_manage();

$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/zsk_local_newsletter/manageaccess.php'));
$PAGE->set_pagelayout('report');
$PAGE->set_title(get_string('manageaccess', 'local_zsk_local_newsletter'));
$PAGE->set_heading(get_string('manageaccess', 'local_zsk_local_newsletter'));

if (!local_zsk_local_newsletter_allow_nav_table_exists() || !local_zsk_local_newsletter_allow_send_table_exists()) {
    echo $OUTPUT->header();
    echo $OUTPUT->notification(
        get_string('manageaccess_tables_missing', 'local_zsk_local_newsletter'),
        'error'
    );
    echo html_writer::div(
        html_writer::link(
            new moodle_url('/admin/index.php'),
            get_string('manageaccess_run_upgrade', 'local_zsk_local_newsletter')
        ),
        'mt-3'
    );
    echo $OUTPUT->footer();
    die;
}

$navoptions = local_zsk_local_newsletter_userids_to_options(local_zsk_local_newsletter_get_allow_nav_userids());
$sendoptions = local_zsk_local_newsletter_userids_to_options(local_zsk_local_newsletter_get_allow_send_userids());

$form = new manage_access_form(null, [
    'navoptions' => $navoptions,
    'sendoptions' => $sendoptions,
]);
$form->set_data((object) [
    'allownavusers' => array_keys($navoptions),
    'allowsendusers' => array_keys($sendoptions),
]);

if ($form->is_cancelled()) {
    redirect(new moodle_url('/local/zsk_local_newsletter/index.php'));
}

if ($data = $form->get_data()) {
    $navusers = $data->allownavusers ?? [];
    $sendusers = $data->allowsendusers ?? [];
    if (!is_array($navusers)) {
        $navusers = [$navusers];
    }
    if (!is_array($sendusers)) {
        $sendusers = [$sendusers];
    }
    local_zsk_local_newsletter_set_allow_nav_userids($navusers);
    local_zsk_local_newsletter_set_allow_send_userids($sendusers);
    redirect(
        new moodle_url('/local/zsk_local_newsletter/manageaccess.php'),
        get_string('manageaccess_saved', 'local_zsk_local_newsletter'),
        null,
        \core\output\notification::NOTIFY_SUCCESS
    );
}

echo $OUTPUT->header();
echo html_writer::div(
    html_writer::link(new moodle_url('/local/zsk_local_newsletter/index.php'), '« ' . get_string('back', 'local_zsk_local_newsletter')),
    'mb-3'
);
echo html_writer::tag('p', get_string('manageaccess_intro', 'local_zsk_local_newsletter'), ['class' => 'lead']);
$form->display();
echo $OUTPUT->footer();
