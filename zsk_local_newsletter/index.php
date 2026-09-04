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
 * Newsletter overview page.
 *
 * @package    local_zsk_local_newsletter
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/lib.php');

require_login();
local_zsk_local_newsletter_require_view_nav();

$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/zsk_local_newsletter/index.php'));
$PAGE->set_pagelayout('report');
$PAGE->set_title(get_string('pluginname', 'local_zsk_local_newsletter'));
$PAGE->set_heading(get_string('pluginname', 'local_zsk_local_newsletter'));

echo $OUTPUT->header();

echo html_writer::tag('p', get_string('index_intro', 'local_zsk_local_newsletter'));

$links = [];
if (local_zsk_local_newsletter_user_can_send()) {
    $links[] = html_writer::link(new moodle_url('/local/zsk_local_newsletter/compose.php'), get_string('menu_compose', 'local_zsk_local_newsletter'));
    $links[] = html_writer::link(new moodle_url('/local/zsk_local_newsletter/digest_test.php'), get_string('digest_test_title', 'local_zsk_local_newsletter'));
    $links[] = html_writer::link(new moodle_url('/local/zsk_local_newsletter/footers.php'), get_string('menu_footers', 'local_zsk_local_newsletter'));
}
$links[] = html_writer::link(new moodle_url('/local/zsk_local_newsletter/help.php'), get_string('menu_help', 'local_zsk_local_newsletter'));
$links[] = html_writer::link(new moodle_url('/local/zsk_local_newsletter/help.php', ['doc' => 'installation']), get_string('help_link_installation', 'local_zsk_local_newsletter'));
$links[] = html_writer::link(new moodle_url('/local/zsk_local_newsletter/help.php', ['doc' => 'user']), get_string('help_link_user', 'local_zsk_local_newsletter'));
if (local_zsk_local_newsletter_user_can_manage()) {
    $links[] = html_writer::link(new moodle_url('/local/zsk_local_newsletter/design.php'), get_string('menu_design', 'local_zsk_local_newsletter'));
    $links[] = html_writer::link(new moodle_url('/local/zsk_local_newsletter/design_digest.php'), get_string('menu_design_digest', 'local_zsk_local_newsletter'));
    $links[] = html_writer::link(new moodle_url('/local/zsk_local_newsletter/manageaccess.php'), get_string('manageaccess', 'local_zsk_local_newsletter'));
    $links[] = html_writer::link(new moodle_url('/local/zsk_local_newsletter/manage_recipients.php'), get_string('manage_recipients', 'local_zsk_local_newsletter'));
    $links[] = html_writer::link(new moodle_url('/admin/settings.php', ['section' => 'local_zsk_local_newsletter']), get_string('menu_settings', 'local_zsk_local_newsletter'));
}

echo html_writer::alist($links);

echo $OUTPUT->footer();
