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
 * Newsletter help page.
 *
 * @package    local_zsk_local_newsletter
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/lib.php');

$doc = optional_param('doc', 'admin', PARAM_ALPHA);
if (!in_array($doc, ['admin', 'installation', 'user'], true)) {
    $doc = 'admin';
}

if (!local_zsk_local_newsletter_doc_is_public($doc)) {
    require_login();
    local_zsk_local_newsletter_require_view_nav();
}

$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/zsk_local_newsletter/help.php', ['doc' => $doc]));
$PAGE->set_pagelayout(local_zsk_local_newsletter_doc_is_public($doc) ? 'base' : 'report');
$PAGE->set_title(local_zsk_local_newsletter_get_help_title($doc));
$PAGE->set_heading(local_zsk_local_newsletter_get_help_title($doc));

$content = local_zsk_local_newsletter_get_doc_content($doc);
$rendered = format_text(
    $content,
    FORMAT_MARKDOWN,
    [
        'context' => $context,
        'noclean' => false,
        'filter' => true,
    ]
);

echo $OUTPUT->header();

if (!local_zsk_local_newsletter_doc_is_public($doc)) {
    echo html_writer::div(
        html_writer::link(new moodle_url('/local/zsk_local_newsletter/index.php'), '« ' . get_string('back', 'local_zsk_local_newsletter')),
        'mb-3'
    );
}

$navlinks = [];
foreach (['admin', 'installation', 'user'] as $doctype) {
    if ($doctype === $doc) {
        continue;
    }
    $stringkey = 'help_link_' . $doctype;
    $navlinks[] = html_writer::link(
        new moodle_url('/local/zsk_local_newsletter/help.php', ['doc' => $doctype]),
        get_string($stringkey, 'local_zsk_local_newsletter')
    );
}
if ($navlinks !== []) {
    echo html_writer::div(implode(' · ', $navlinks), 'mb-3 local-zsk-local-newsletter-help-nav');
}

echo html_writer::div($rendered, 'local-zsk-local-newsletter-help');
echo $OUTPUT->footer();
