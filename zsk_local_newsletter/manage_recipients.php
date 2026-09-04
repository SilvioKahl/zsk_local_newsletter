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
 * Manage newsletter recipients (opt-in/out, admin block).
 *
 * @package    local_zsk_local_newsletter
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/lib.php');

use local_zsk_local_newsletter\local\recipient_manager;

require_login();
local_zsk_local_newsletter_require_manage();

$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/zsk_local_newsletter/manage_recipients.php'));
$PAGE->set_pagelayout('admin');
$PAGE->set_title(get_string('manage_recipients', 'local_zsk_local_newsletter'));
$PAGE->set_heading(get_string('manage_recipients', 'local_zsk_local_newsletter'));

$q = optional_param('q', '', PARAM_TEXT);
$status = optional_param('status', recipient_manager::STATUS_ALL, PARAM_ALPHAEXT);
$page = optional_param('page', 0, PARAM_INT);
$action = optional_param('action', '', PARAM_ALPHAEXT);
$userid = optional_param('userid', 0, PARAM_INT);

$allowedstatuses = [
    recipient_manager::STATUS_ALL,
    recipient_manager::STATUS_OPTED_IN,
    recipient_manager::STATUS_OPTED_OUT,
    recipient_manager::STATUS_PENDING,
    recipient_manager::STATUS_BLOCKED,
];
if (!in_array($status, $allowedstatuses, true)) {
    $status = recipient_manager::STATUS_ALL;
}
if ($page < 0) {
    $page = 0;
}

$baseurl = new moodle_url('/local/zsk_local_newsletter/manage_recipients.php');
$listparams = [];
if ($q !== '') {
    $listparams['q'] = $q;
}
if ($status !== recipient_manager::STATUS_ALL) {
    $listparams['status'] = $status;
}
$listurl = new moodle_url($baseurl, $listparams);

if ($action !== '' && $userid > 1) {
    require_sesskey();

    $message = '';
    $msgtype = \core\output\notification::NOTIFY_SUCCESS;

    switch ($action) {
        case 'block':
            local_zsk_local_newsletter_block_user($userid);
            $message = get_string('manage_recipients_blocked', 'local_zsk_local_newsletter');
            break;
        case 'unblock':
            local_zsk_local_newsletter_unblock_user($userid);
            $message = get_string('manage_recipients_unblocked', 'local_zsk_local_newsletter');
            break;
        case 'force_optin':
            local_zsk_local_newsletter_opt_in_user($userid, 'admin');
            $message = get_string('manage_recipients_force_optin_done', 'local_zsk_local_newsletter');
            break;
        case 'force_optout':
            local_zsk_local_newsletter_opt_out_user($userid);
            $message = get_string('manage_recipients_force_optout_done', 'local_zsk_local_newsletter');
            break;
        default:
            $message = get_string('invalidaction', 'error');
            $msgtype = \core\output\notification::NOTIFY_ERROR;
            break;
    }

    $redirectparams = $listparams;
    if ($page > 0) {
        $redirectparams['page'] = $page;
    }
    redirect(new moodle_url($baseurl, $redirectparams), $message, null, $msgtype);
}

echo $OUTPUT->header();

if (!recipient_manager::blocked_table_exists() || !local_zsk_local_newsletter_optin_table_exists()) {
    echo $OUTPUT->notification(
        get_string('manage_recipients_tables_missing', 'local_zsk_local_newsletter'),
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

echo html_writer::div(
    html_writer::link(
        new moodle_url('/local/zsk_local_newsletter/index.php'),
        '« ' . get_string('back', 'local_zsk_local_newsletter')
    ),
    'mb-3'
);

echo html_writer::tag('p', get_string('manage_recipients_intro', 'local_zsk_local_newsletter'), [
    'class' => 'local-zsk-local-newsletter-manage-recipients-intro',
]);

$statusoptions = [
    recipient_manager::STATUS_ALL => get_string('manage_recipients_filter_all', 'local_zsk_local_newsletter'),
    recipient_manager::STATUS_OPTED_IN => get_string('status_optedin', 'local_zsk_local_newsletter'),
    recipient_manager::STATUS_OPTED_OUT => get_string('status_optedout', 'local_zsk_local_newsletter'),
    recipient_manager::STATUS_PENDING => get_string('status_pending', 'local_zsk_local_newsletter'),
    recipient_manager::STATUS_BLOCKED => get_string('status_blocked', 'local_zsk_local_newsletter'),
];

$formattrs = [
    'method' => 'get',
    'action' => $baseurl->out(false),
    'class' => 'local-zsk-local-newsletter-manage-recipients-filter mb-3',
];
echo html_writer::start_tag('form', $formattrs);
echo html_writer::start_div('form-inline');
echo html_writer::label(get_string('search', 'core'), 'id_q', false, ['class' => 'mr-2']);
echo html_writer::empty_tag('input', [
    'type' => 'search',
    'name' => 'q',
    'id' => 'id_q',
    'value' => $q,
    'class' => 'form-control mr-2',
    'size' => 30,
    'placeholder' => get_string('manage_recipients_search_placeholder', 'local_zsk_local_newsletter'),
    'autocomplete' => 'off',
]);
echo html_writer::label(get_string('manage_recipients_status_filter', 'local_zsk_local_newsletter'), 'id_status', false, [
    'class' => 'mr-2',
]);
echo html_writer::select($statusoptions, 'status', $status, false, [
    'id' => 'id_status',
    'class' => 'form-control mr-2',
]);
echo html_writer::empty_tag('input', [
    'type' => 'submit',
    'value' => get_string('manage_recipients_filter_submit', 'local_zsk_local_newsletter'),
    'class' => 'btn btn-secondary',
]);
echo html_writer::end_div();
echo html_writer::end_tag('form');

$PAGE->requires->js_call_amd(
    'local_zsk_local_newsletter/recipient_search',
    'init',
    [
        '.local-zsk-local-newsletter-manage-recipients-filter',
        '#id_q',
        '#id_status',
    ]
);

$total = recipient_manager::count($q, $status);
$perpage = recipient_manager::PER_PAGE;
$rows = recipient_manager::get_page($q, $status, $page, $perpage);

echo html_writer::tag('p', get_string('manage_recipients_count', 'local_zsk_local_newsletter', $total), [
    'class' => 'mb-2',
]);

$table = new html_table();
$table->attributes['class'] = 'generaltable local-zsk-local-newsletter-manage-recipients-table';
$table->head = [
    get_string('lastname'),
    get_string('firstname'),
    get_string('email'),
    get_string('manage_recipients_col_optin', 'local_zsk_local_newsletter'),
    get_string('manage_recipients_col_consent', 'local_zsk_local_newsletter'),
    get_string('manage_recipients_col_optout', 'local_zsk_local_newsletter'),
    get_string('status'),
    get_string('manage_recipients_col_block', 'local_zsk_local_newsletter'),
    get_string('manage_recipients_col_actions', 'local_zsk_local_newsletter'),
];

$dash = get_string('manage_recipients_dash', 'local_zsk_local_newsletter');
$statuslabels = [
    recipient_manager::STATUS_OPTED_IN => get_string('status_optedin', 'local_zsk_local_newsletter'),
    recipient_manager::STATUS_OPTED_OUT => get_string('status_optedout', 'local_zsk_local_newsletter'),
    recipient_manager::STATUS_PENDING => get_string('status_pending', 'local_zsk_local_newsletter'),
    recipient_manager::STATUS_BLOCKED => get_string('status_blocked', 'local_zsk_local_newsletter'),
];

foreach ($rows as $row) {
    $rowstatus = recipient_manager::resolve_status($row);
    $isblocked = ($rowstatus === recipient_manager::STATUS_BLOCKED);

    $optin = !empty($row->optin_time)
        ? userdate((int) $row->optin_time, get_string('strftimedatetimeshort', 'langconfig'))
        : $dash;
    $optout = !empty($row->optout_time)
        ? userdate((int) $row->optout_time, get_string('strftimedatetimeshort', 'langconfig'))
        : $dash;

    $consentcell = $dash;
    if (!empty($row->optin_time)) {
        $version = trim((string) ($row->consent_version ?? ''));
        $consenttext = trim((string) ($row->consent_text ?? ''));
        $consentlang = trim((string) ($row->consent_lang ?? ''));

        if ($version === '' && $consenttext === '') {
            $consentcell = get_string('manage_recipients_consent_unknown', 'local_zsk_local_newsletter');
        } else {
            $summary = $version !== ''
                ? get_string('manage_recipients_consent_version', 'local_zsk_local_newsletter', s($version))
                : get_string('manage_recipients_consent_no_version', 'local_zsk_local_newsletter');
            if ($consentlang !== '') {
                $summary .= ' · ' . get_string('manage_recipients_consent_lang', 'local_zsk_local_newsletter', s($consentlang));
            }
            if ($consenttext !== '') {
                $consentcell = html_writer::tag(
                    'details',
                    html_writer::tag('summary', $summary) .
                    html_writer::tag('pre', s($consenttext), [
                        'class' => 'local-zsk-local-newsletter-consent-snapshot',
                    ]),
                    ['class' => 'local-zsk-local-newsletter-consent-details']
                );
            } else {
                $consentcell = $summary;
            }
        }
    }

    $actionparams = array_merge($listparams, [
        'userid' => (int) $row->id,
        'sesskey' => sesskey(),
    ]);
    if ($page > 0) {
        $actionparams['page'] = $page;
    }

    if ($isblocked) {
        $blockurl = new moodle_url($baseurl, array_merge($actionparams, ['action' => 'unblock']));
        $blockcell = html_writer::link($blockurl, get_string('manage_recipients_unblock', 'local_zsk_local_newsletter'), [
            'class' => 'btn btn-sm btn-secondary',
        ]);
    } else {
        $blockurl = new moodle_url($baseurl, array_merge($actionparams, ['action' => 'block']));
        $blockcell = html_writer::link($blockurl, get_string('manage_recipients_block', 'local_zsk_local_newsletter'), [
            'class' => 'btn btn-sm btn-warning',
        ]);
    }

    $forceoptin = html_writer::link(
        new moodle_url($baseurl, array_merge($actionparams, ['action' => 'force_optin'])),
        get_string('manage_recipients_force_optin', 'local_zsk_local_newsletter'),
        ['class' => 'local-zsk-local-newsletter-secondary-action']
    );
    $forceoptout = html_writer::link(
        new moodle_url($baseurl, array_merge($actionparams, ['action' => 'force_optout'])),
        get_string('manage_recipients_force_optout', 'local_zsk_local_newsletter'),
        ['class' => 'local-zsk-local-newsletter-secondary-action']
    );
    $actionscell = $forceoptin . ' · ' . $forceoptout;

    $statuscell = html_writer::span(
        $statuslabels[$rowstatus],
        'local-zsk-local-newsletter-status local-zsk-local-newsletter-status-' . $rowstatus
    );

    $table->data[] = [
        s($row->lastname),
        s($row->firstname),
        s($row->email),
        $optin,
        $consentcell,
        $optout,
        $statuscell,
        $blockcell,
        $actionscell,
    ];
}

if (empty($rows)) {
    $empty = new html_table_row([
        new html_table_cell(get_string('manage_recipients_empty', 'local_zsk_local_newsletter')),
    ]);
    $empty->cells[0]->colspan = count($table->head);
    $table->data[] = $empty;
}

echo html_writer::table($table);

echo $OUTPUT->paging_bar($total, $page, $perpage, $listurl);

echo $OUTPUT->footer();
