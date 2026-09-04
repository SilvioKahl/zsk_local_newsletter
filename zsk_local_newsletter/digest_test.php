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
 * Send a test digest to the current user.
 *
 * @package    local_zsk_local_newsletter
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/lib.php');

use local_zsk_local_newsletter\digest_builder;
use local_zsk_local_newsletter\digest_runner;

require_login();
local_zsk_local_newsletter_require_send();

$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/zsk_local_newsletter/digest_test.php'));
$PAGE->set_pagelayout('report');
$PAGE->set_title(get_string('digest_test_title', 'local_zsk_local_newsletter'));
$PAGE->set_heading(get_string('digest_test_title', 'local_zsk_local_newsletter'));

$action = optional_param('action', '', PARAM_ALPHA);

if ($action === 'send' && confirm_sesskey()) {
    $report = digest_runner::send_test_to_user($USER, digest_builder::TEST_ITEM_LIMIT);
    if ($report->success) {
        \core\notification::success(implode(' ', $report->diagnostics));
    } else {
        $msg = !empty($report->diagnostics)
            ? implode(' ', $report->diagnostics)
            : get_string('compose_test_failed', 'local_zsk_local_newsletter');
        \core\notification::error($msg);
    }
    redirect(new moodle_url('/local/zsk_local_newsletter/digest_test.php'));
}

$preview = digest_builder::build_latest(digest_builder::TEST_ITEM_LIMIT);
$itemcount = (int) ($preview['itemcount'] ?? 0);

echo $OUTPUT->header();

echo html_writer::tag('p', get_string('digest_test_intro', 'local_zsk_local_newsletter', digest_builder::TEST_ITEM_LIMIT));
echo html_writer::tag(
    'p',
    get_string('digest_test_preview_count', 'local_zsk_local_newsletter', $itemcount)
);

if ($itemcount > 0) {
    echo html_writer::div($preview['html'], 'local-zsk-local-newsletter-digest-test-preview border p-3 mb-3');
} else {
    echo $OUTPUT->notification(get_string('digest_test_no_content', 'local_zsk_local_newsletter'), 'warning');
}

$sendurl = new moodle_url('/local/zsk_local_newsletter/digest_test.php', [
    'action' => 'send',
    'sesskey' => sesskey(),
]);
echo html_writer::div(
    $OUTPUT->single_button($sendurl, get_string('digest_test_send', 'local_zsk_local_newsletter'), 'post', [
        'disabled' => $itemcount === 0,
    ]),
    'mb-3'
);

echo html_writer::div(
    html_writer::link(
        new moodle_url('/admin/settings.php', ['section' => 'local_zsk_local_newsletter']),
        '« ' . get_string('menu_settings', 'local_zsk_local_newsletter')
    ) . ' | ' .
    html_writer::link(
        new moodle_url('/local/zsk_local_newsletter/index.php'),
        get_string('menu_overview', 'local_zsk_local_newsletter')
    ),
    'mt-3'
);

echo $OUTPUT->footer();
