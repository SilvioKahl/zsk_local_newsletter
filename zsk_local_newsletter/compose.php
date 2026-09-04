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
 * Compose and send newsletter page.
 *
 * @package    local_zsk_local_newsletter
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/lib.php');
require_once($CFG->libdir . '/filelib.php');

use local_zsk_local_newsletter\form\compose_form;
use local_zsk_local_newsletter\local\design;
use local_zsk_local_newsletter\local\theme_repository;
use local_zsk_local_newsletter\mailer;
use local_zsk_local_newsletter\recipient_filter;

require_login();
local_zsk_local_newsletter_require_send();

$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/zsk_local_newsletter/compose.php'));
$PAGE->set_pagelayout('report');
$PAGE->set_title(get_string('compose_title', 'local_zsk_local_newsletter'));
$PAGE->set_heading(get_string('compose_title', 'local_zsk_local_newsletter'));

global $DB, $USER;

theme_repository::ensure_ready(theme_repository::PURPOSE_NEWSLETTER);
$themes = theme_repository::get_menu(theme_repository::PURPOSE_NEWSLETTER);
$activethemeid = theme_repository::get_active_id(theme_repository::PURPOSE_NEWSLETTER);
foreach ($themes as $id => $name) {
    if ((int) $id === $activethemeid) {
        $themes[$id] = $name . ' (' . get_string('theme_is_active', 'local_zsk_local_newsletter') . ')';
    }
}

$footers = [];
foreach ($DB->get_records('local_zsk_local_newsletter_footer', null, 'name ASC') as $footer) {
    $footers[$footer->id] = $footer->name;
}

$editoroptions = design::compose_editor_options($context);

$draftid = file_get_submitted_draft_itemid('body');
file_prepare_draft_area($draftid, $context->id, 'local_zsk_local_newsletter', design::FILEAREA_MESSAGE, 0, $editoroptions);

$form = new compose_form(null, [
    'footers' => $footers,
    'editoroptions' => $editoroptions,
    'themes' => $themes,
    'defaultthemeid' => $activethemeid,
]);

if ($form->is_cancelled()) {
    redirect(new moodle_url('/local/zsk_local_newsletter/index.php'));
}

/**
 * Build HTML/plain from form data, persisting images for mail clients.
 *
 * @param \stdClass $data
 * @param bool $fortest Use per-user test file area.
 * @return array{0: string, 1: string}
 */
$build_message = static function(\stdClass $data, bool $fortest = false): array {
    global $USER;

    $draftid = (int) ($data->body['itemid'] ?? 0);
    $bodyraw = (string) ($data->body['text'] ?? '');
    $headline = trim((string) ($data->headline ?? ''));
    $themeid = (int) ($data->themeid ?? 0);

    if ($fortest) {
        $itemid = (int) $USER->id;
        $filearea = design::FILEAREA_MESSAGE_TEST;
    } else {
        $itemid = (int) (microtime(true) * 1000) + random_int(0, 999);
        $filearea = design::FILEAREA_MESSAGE;
    }

    $bodyhtml = design::persist_body_images($bodyraw, $draftid, $itemid, $filearea);
    [$html, $plain] = design::render_message($headline, $bodyhtml, $themeid);
    return mailer::append_footer($html, $plain, (int) ($data->footerid ?? 0));
};

if ($data = $form->get_data()) {
    $includes = local_zsk_local_newsletter_parse_patterns($data->includepatterns ?? '');
    $excludes = local_zsk_local_newsletter_parse_patterns($data->excludepatterns ?? '');
    $users = recipient_filter::filter_users($includes, $excludes);
    $count = count($users);

    $navextra = '';
    if (local_zsk_local_newsletter_user_can_manage()) {
        $navextra = ' | ' . html_writer::link(
            new moodle_url('/local/zsk_local_newsletter/design.php'),
            get_string('menu_design', 'local_zsk_local_newsletter')
        );
    }

    $redisplaycompose = function($recipientcount = null, $previewhtml = null) use ($OUTPUT, $form, $data, $navextra, $activethemeid) {
        $toform = (object) [
            'subject' => $data->subject,
            'headline' => $data->headline,
            'body' => $data->body,
            'footerid' => $data->footerid,
            'themeid' => $data->themeid ?? $activethemeid,
            'includepatterns' => $data->includepatterns,
            'excludepatterns' => $data->excludepatterns,
        ];
        echo $OUTPUT->header();
        echo html_writer::div(
            html_writer::link(new moodle_url('/local/zsk_local_newsletter/index.php'), '« ' . get_string('back', 'local_zsk_local_newsletter'))
            . ' | '
            . html_writer::link(new moodle_url('/local/zsk_local_newsletter/help.php'), get_string('menu_help', 'local_zsk_local_newsletter'))
            . $navextra,
            'mb-3'
        );
        if ($recipientcount !== null) {
            echo $OUTPUT->notification(
                get_string('compose_recipient_count', 'local_zsk_local_newsletter', $recipientcount),
                'info'
            );
        }
        if ($previewhtml !== null) {
            echo html_writer::tag('h3', get_string('compose_preview_heading', 'local_zsk_local_newsletter'));
            echo html_writer::div($previewhtml, 'local-zsk-local-newsletter-compose-preview border p-3 mb-4 bg-white');
        }
        $form->set_data($toform);
        $form->display();
        echo $OUTPUT->footer();
        die;
    };

    if (!empty($data->previewbutton)) {
        // Preview: rewrite draft URLs for logged-in browser (no permanent save required).
        $draftid = (int) ($data->body['itemid'] ?? 0);
        $bodyraw = (string) ($data->body['text'] ?? '');
        $usercontext = context_user::instance((int) $USER->id);
        $bodypreview = file_rewrite_pluginfile_urls(
            $bodyraw,
            'draftfile.php',
            $usercontext->id,
            'user',
            'draft',
            $draftid
        );
        [$previewhtml] = design::render_message(
            trim((string) $data->headline),
            $bodypreview,
            (int) ($data->themeid ?? 0)
        );
        [$previewhtml] = mailer::append_footer($previewhtml, '', (int) $data->footerid);
        $redisplaycompose($count, $previewhtml);
    }

    if (!empty($data->testbutton)) {
        if (!local_zsk_local_newsletter_email_delivery_enabled()) {
            \core\notification::error(get_string('email_delivery_disabled', 'local_zsk_local_newsletter'));
            $redisplaycompose();
        }
        [$bodyhtml, $bodyplain] = $build_message($data, true);
        $subject = get_string('compose_test_subject_prefix', 'local_zsk_local_newsletter') . $data->subject;
        $sent = mailer::send_to_user($USER, $subject, $bodyhtml, $bodyplain);
        if ($sent) {
            \core\notification::success(get_string('compose_test_sent', 'local_zsk_local_newsletter', $USER->email));
        } else {
            \core\notification::error(get_string('compose_test_failed', 'local_zsk_local_newsletter'));
        }
        $redisplaycompose();
    }

    if (!empty($data->sendbutton)) {
        if (!local_zsk_local_newsletter_email_delivery_enabled()) {
            \core\notification::error(get_string('email_delivery_disabled', 'local_zsk_local_newsletter'));
            $redisplaycompose($count);
        } else if ($count === 0) {
            \core\notification::error(get_string('compose_no_recipients', 'local_zsk_local_newsletter'));
            $redisplaycompose($count);
        } else {
            [$bodyhtml, $bodyplain] = $build_message($data, false);
            $userids = array_keys($users);
            local_zsk_local_newsletter_queue_send($data->subject, $bodyhtml, $bodyplain, $userids, 'manual');
            \core\notification::success(get_string('compose_queued', 'local_zsk_local_newsletter', $count));
            redirect(new moodle_url('/local/zsk_local_newsletter/index.php'));
        }
    }
}

$navextra = '';
if (local_zsk_local_newsletter_user_can_manage()) {
    $navextra = ' | ' . html_writer::link(
        new moodle_url('/local/zsk_local_newsletter/design.php'),
        get_string('menu_design', 'local_zsk_local_newsletter')
    );
}

if (!$form->is_submitted()) {
    $form->set_data((object) [
        'themeid' => $activethemeid,
        'body' => [
            'text' => '',
            'format' => FORMAT_HTML,
            'itemid' => $draftid,
        ],
    ]);
}

echo $OUTPUT->header();
echo html_writer::div(
    html_writer::link(new moodle_url('/local/zsk_local_newsletter/index.php'), '« ' . get_string('back', 'local_zsk_local_newsletter'))
    . ' | '
    . html_writer::link(new moodle_url('/local/zsk_local_newsletter/help.php'), get_string('menu_help', 'local_zsk_local_newsletter'))
    . $navextra,
    'mb-3'
);
$form->display();
echo $OUTPUT->footer();
