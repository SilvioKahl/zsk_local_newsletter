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
 * Language strings for local_zsk_local_newsletter.
 *
 * @package    local_zsk_local_newsletter
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'ZSK Newsletter';
$string['admin_category'] = 'ZSK Newsletter';
$string['zsk_local_newsletter:view'] = 'View newsletter area';
$string['zsk_local_newsletter:send'] = 'Compose and send newsletters';
$string['zsk_local_newsletter:manage'] = 'Manage newsletter access and settings';

$string['shownavigation'] = 'Show navigation entry';
$string['shownavigation_desc'] = 'Shows a link in the top navigation bar for authorised users (like Statistics & Reports).';
$string['accessmode_nav'] = 'Navigation: access control';
$string['accessmode_nav_desc'] = 'Who may see the menu entry and overview.';
$string['accessmode_send'] = 'Sending: access control';
$string['accessmode_send_desc'] = 'Who may compose and send newsletters.';
$string['accessmode_allowlist'] = 'Allowlisted users only (recommended)';
$string['accessmode_capability'] = 'Allowlisted users and roles with capability';

$string['manageaccess'] = 'Manage newsletter access';
$string['manageaccess_intro'] = 'Set separately who sees the menu entry and who may send newsletters. Site administrators always have both.';
$string['manageaccess_saved'] = 'Access lists have been saved.';
$string['manageaccess_tables_missing'] = 'Database tables for access management are missing. Please run the plugin upgrade.';
$string['manageaccess_run_upgrade'] = 'Go to plugin upgrade';
$string['manageaccess_nav_heading'] = 'Navigation visible';
$string['manageaccess_nav_desc'] = 'These users see the “Newsletter” entry in the top navigation and may open overview/help.';
$string['manageaccess_send_heading'] = 'Send newsletters';
$string['manageaccess_send_desc'] = 'These users may compose newsletters, manage footers, and send mailings.';
$string['allownavusers'] = 'Authorised users (navigation)';
$string['allownavusers_help'] = 'Access to menu entry and overview. Site administrators are always authorised.';
$string['allowsendusers'] = 'Authorised users (sending)';
$string['allowsendusers_help'] = 'Permission to compose and send newsletters. Site administrators are always authorised.';

$string['manage_recipients'] = 'Manage newsletter recipients';
$string['manage_recipients_intro'] = 'Newsletter delivery requires an explicit opt-in. Administrators can also block users so they never receive newsletters and no longer see the consent popup. This list also shows why the popup may not appear (already opted in, opted out, or blocked).';
$string['manage_recipients_tables_missing'] = 'Database tables for recipient management are missing. Please run the plugin upgrade.';
$string['manage_recipients_status_filter'] = 'Status';
$string['manage_recipients_filter_all'] = 'All';
$string['manage_recipients_filter_submit'] = 'Filter';
$string['manage_recipients_search_placeholder'] = 'Enter name or email…';
$string['manage_recipients_count'] = '{$a} users';
$string['manage_recipients_empty'] = 'No users match the current filters.';
$string['manage_recipients_col_optin'] = 'Opt-in';
$string['manage_recipients_col_optout'] = 'Opt-out';
$string['manage_recipients_col_block'] = 'Admin block';
$string['manage_recipients_col_actions'] = 'Further actions';
$string['manage_recipients_dash'] = '–';
$string['manage_recipients_block'] = 'Block';
$string['manage_recipients_unblock'] = 'Unblock';
$string['manage_recipients_force_optin'] = 'Force opt-in';
$string['manage_recipients_force_optout'] = 'Force opt-out';
$string['manage_recipients_blocked'] = 'User has been blocked from newsletters.';
$string['manage_recipients_unblocked'] = 'Admin block has been removed.';
$string['manage_recipients_force_optin_done'] = 'User has been opted in.';
$string['manage_recipients_force_optout_done'] = 'User has been opted out.';
$string['status_optedin'] = 'Opt-in';
$string['status_optedout'] = 'Opt-out';
$string['status_pending'] = 'Pending';
$string['status_blocked'] = 'Blocked';

$string['nopermissionview'] = 'You do not have permission to view the newsletter area.';
$string['nopermissionsend'] = 'You do not have permission to send newsletters.';
$string['nopermissionmanage'] = 'You do not have permission to manage newsletter access.';

$string['menu_overview'] = 'Overview';
$string['settings_access_heading'] = 'Navigation and access';
$string['settings_access_intro'] = 'Controls the top navigation entry and access rules. See Manage newsletter access for details.';

$string['index_intro'] = 'Manual newsletters and weekly “New content” digest for users who have opted in (opt-out always available).';
$string['menu_compose'] = 'Compose newsletter';
$string['menu_design'] = 'Design mask';
$string['menu_footers'] = 'Manage e-mail footers';
$string['menu_settings'] = 'Settings (digest)';
$string['menu_help'] = 'Administrator guide';
$string['help_title'] = 'Newsletter – administrator help';
$string['help_title_installation'] = 'Newsletter – installation and settings';
$string['help_title_user'] = 'Newsletter – guide for recipients';
$string['help_link_admin'] = 'Administrator guide';
$string['help_link_installation'] = 'Installation and settings';
$string['help_link_user'] = 'Guide for recipients';
$string['help_notfound'] = 'Documentation could not be loaded.';
$string['back'] = 'Back';

$string['compose_title'] = 'Compose newsletter';
$string['compose_intro'] = 'Subject, headline and body are inserted into the design mask. HTML is optional; images can be uploaded in the editor.';
$string['compose_subject'] = 'Subject';
$string['compose_headline'] = 'Headline';
$string['compose_headline_help'] = 'Inserted at {headline} in the design mask.';
$string['compose_body'] = 'Content';
$string['compose_body_help'] = 'Plain text is enough. Formatting and image upload are optional. Content replaces {body} in the design mask. Images are served as public pluginfile URLs in the e-mail (no CID).';
$string['compose_footer'] = 'Insert footer';
$string['compose_preview'] = 'Preview';
$string['compose_preview_heading'] = 'E-mail preview (with design mask)';
$string['compose_preview_count'] = 'Count recipients';
$string['compose_test_send'] = 'Send test to me';
$string['compose_test_subject_prefix'] = '[Test] ';
$string['compose_test_sent'] = 'Test e-mail was sent to {$a}.';
$string['compose_test_failed'] = 'Test e-mail could not be sent. Check SMTP settings.';
$string['compose_send'] = 'Send newsletter';
$string['compose_recipient_count'] = '{$a} recipients will receive this message (after filters, opt-in and opt-out).';
$string['compose_no_recipients'] = 'No recipients match the selected filters.';
$string['compose_queued'] = 'Sending to {$a} recipients has been queued.';

$string['design_title'] = 'Design mask';
$string['design_edit'] = 'Edit template';
$string['design_intro'] = 'One HTML template for all manual newsletters. Placeholders are replaced when composing. No drag-and-drop builder and no multiple themes in this version.';
$string['design_placeholders'] = 'Placeholders: {headline}, {body}, {sitename}, {siteurl}, {logo} (ready img tag), {logourl} (URL only)';
$string['design_html'] = 'HTML template';
$string['design_logourl'] = 'Logo URL (optional)';
$string['design_logourl_help'] = 'Public https URL. Takes precedence over an uploaded logo.';
$string['design_logo'] = 'Upload logo (optional)';
$string['design_logo_help'] = 'Provided as {logo}/{logourl} when no manual logo URL is set. Publicly reachable via pluginfile.';
$string['design_reset_default'] = 'Load default template';
$string['design_reset_done'] = 'Default template has been loaded and saved.';
$string['design_saved'] = 'Design mask saved.';
$string['design_missing_body'] = 'Note: The template is missing the {body} placeholder. Newsletter content will be appended at the bottom – please insert {body} where the content should appear.';
$string['design_missing_headline'] = 'Note: The template is missing the {headline} placeholder. The headline will be prepended – please insert {headline} where it should appear.';
$string['design_preview'] = 'Live preview';
$string['design_preview_headline'] = 'Sample headline';
$string['design_preview_body'] = '<p>This is sample newsletter body text.</p>';
$string['privacy:metadata:messagefiles'] = 'Images from newsletter content and optionally the design logo (site-wide, public for e-mail clients).';

$string['filter_heading'] = 'Recipient filters (e-mail)';
$string['filter_help'] = 'One pattern per line. Include: OR (at least one match). Exclude first, then include. Empty include = all (after exclude).';
$string['filter_include'] = 'Include (e-mail contains …)';
$string['filter_exclude'] = 'Exclude (e-mail contains …)';

$string['footers_title'] = 'E-mail footers';
$string['footer_list'] = 'Existing footers';
$string['footer_add'] = 'Add / edit footer';
$string['footer_name'] = 'Name';
$string['footer_body'] = 'Footer (HTML)';
$string['footer_body_plain'] = 'Footer (plain text, optional)';
$string['footer_placeholders'] = 'Placeholders: {sitename}, {siteurl}';
$string['footer_image_hint'] = 'Pasted images are not supported. Embed logos via HTML with a public image URL (e.g. &lt;img src="https://…"&gt;).';
$string['footer_none'] = '— No footer —';
$string['footer_none_defined'] = 'No footers defined yet.';
$string['footer_created'] = 'Footer saved.';
$string['footer_updated'] = 'Footer updated.';
$string['footer_deleted'] = 'Footer deleted.';
$string['footer_delete_confirm'] = 'Delete this footer?';

$string['optin_required'] = 'Newsletter delivery requires an explicit opt-in.';
$string['optout_title'] = 'Unsubscribe from newsletter';
$string['optout_link'] = 'Unsubscribe from newsletter';
$string['optout_html'] = 'Do not want to receive newsletters? {$a}';
$string['optout_plain'] = 'Unsubscribe: {$a}';
$string['optout_success'] = 'You have been unsubscribed.';
$string['optout_already'] = 'You are already unsubscribed.';
$string['optout_invalid'] = 'Invalid unsubscribe link.';
$string['optout_missing_token'] = 'The unsubscribe token is missing from the URL. Email click tracking (e.g. Brevo/sendibt2) often strips it – please copy the plain URL from the email or disable tracking for transactional mail.';

$string['subscribe_title'] = 'Newsletter subscription';
$string['subscribe_intro'] = 'Choose whether you want to receive newsletters and digests from this site.';
$string['subscribe_status_optedin'] = 'You are subscribed (opted in).';
$string['subscribe_status_optedout'] = 'You are unsubscribed (opted out).';
$string['subscribe_status_none'] = 'You have not chosen yet. You will not receive newsletters until you opt in.';
$string['subscribe_optin_button'] = 'Opt in / subscribe';
$string['subscribe_optout_button'] = 'Opt out / unsubscribe';
$string['subscribe_optin_success'] = 'You have opted in to newsletters.';
$string['subscribe_optout_success'] = 'You have opted out of newsletters.';

$string['consent_popup_title'] = 'Newsletter consent';
$string['consent_popup_body'] = 'Would you like to receive newsletters and digests from this learning platform by e-mail?';
$string['consent_popup_accept'] = 'Yes, opt in';
$string['consent_popup_later'] = 'Not now';
$string['consent_popup_decline'] = 'No thanks';
$string['consent_popup_optin_done'] = 'Thank you – you are subscribed to newsletters.';
$string['consent_popup_optout_done'] = 'You will not receive newsletters.';
$string['consent_popup_dismissed'] = 'You can decide later. You will be asked again at your next login.';

$string['email_delivery_heading'] = 'Email delivery';
$string['email_delivery_intro'] = 'Master switch for all outbound e-mails from this plugin (manual newsletter, test mail and weekly digest). Disable on test systems with mirrored user data.';
$string['email_delivery_enabled'] = 'Enable email delivery';
$string['email_delivery_enabled_desc'] = 'When disabled, no newsletter e-mails are sent – including via cron. Compose and digest remain usable otherwise.';
$string['email_delivery_disabled'] = 'Email delivery is disabled in the plugin settings.';

$string['digest_settings_heading'] = 'Weekly “New content” digest';
$string['digest_settings_intro'] = 'Automatically sends an overview of new courses, forums and forum posts (site-wide visible).';
$string['digest_enabled'] = 'Enable automatic weekly digest';
$string['digest_enabled_desc'] = 'Server cron must be running. The scheduled task runs hourly; mail is sent only on the configured weekday at the configured hour (server timezone) when new content exists.';
$string['digest_status_heading'] = 'Digest status';
$string['digest_status_desc'] = 'Last digest run (timestamp used to find new content since): {$a}. In the task log, “successful” only means the task finished without error – not that e-mails were sent. See cron output (mtrace) for details.';
$string['digest_last_run_never'] = 'never';
$string['digest_day'] = 'Weekday';
$string['digest_hour'] = 'Time';
$string['mail_sender_fallback'] = 'Moodle learning platform';
$string['digest_subject'] = 'Subject template';
$string['digest_subject_desc'] = 'Placeholders: {sitename}, {siteurl}';
$string['digest_footer'] = 'Footer for digest';
$string['digest_filter_desc'] = 'Optional – same logic as manual newsletter.';
$string['digest_heading'] = 'New content';
$string['digest_intro_html'] = '<p>Here are the new items from the past week:</p>';
$string['digest_intro_plain'] = 'Here are the new items from the past week:';
$string['digest_new_courses'] = 'New courses';
$string['digest_new_forums'] = 'New forums';
$string['digest_new_posts'] = 'New forum posts';
$string['task_weekly_digest'] = 'Newsletter: weekly digest';
$string['task_send_batch'] = 'Newsletter: send batch';

$string['digest_subject_default'] = 'New content on {sitename}';

$string['digest_diag_email_disabled'] = 'Email delivery is disabled in the plugin settings (email_delivery_enabled).';
$string['digest_diag_digest_disabled'] = 'The weekly digest is disabled in the settings (digest_enabled).';
$string['digest_diag_timezone'] = 'Timezone: {$a}';
$string['digest_diag_now'] = 'Now: wday={$a->wday}, hour={$a->hour} | Configured: wday={$a->configuredwday}, hour={$a->configuredhour}';
$string['digest_diag_wrong_schedule'] = 'Not the configured send slot (task runs hourly, sends only in the configured slot).';
$string['digest_diag_schedule_tip'] = 'Tip: set digest_hour to the current hour or use the CLI with --force.';
$string['digest_diag_noemailever'] = 'CFG->noemailever is enabled – Moodle will not send any e-mails.';
$string['digest_diag_last_run'] = 'Last digest run (since): {$a}';
$string['digest_diag_new_courses'] = 'New courses: {$a}';
$string['digest_diag_new_forums'] = 'New forums: {$a}';
$string['digest_diag_new_posts'] = 'New forum posts: {$a}';
$string['digest_diag_new_termine'] = 'New events (ZSK Termine, Pro): {$a->count}{$a->suffix}';
$string['digest_diag_termine_nopro'] = ' [Pro license or plugin missing]';
$string['digest_diag_no_content'] = 'No new content since the last run – no send.';
$string['digest_diag_lastrun_updated'] = 'lastrun was updated (same as in the normal task).';
$string['digest_diag_include_filter'] = 'Include filter active: {$a}';
$string['digest_diag_exclude_filter'] = 'Exclude filter active: {$a}';
$string['digest_diag_recipients'] = 'Recipients after filter: {$a}';
$string['digest_diag_no_recipients'] = 'No recipients (filter, missing opt-in or opt-out).';
$string['digest_diag_dryrun'] = 'Dry-run: send would happen now.';
$string['digest_diag_queued'] = 'Queued: {$a->count} recipients (sendlog id {$a->logid}).';
$string['digest_diag_run_cron'] = 'Then run php admin/cli/cron.php (send_batch).';

$string['digest_cli_help_heading'] = 'Digest diagnostics for local_zsk_local_newsletter';
$string['digest_cli_usage'] = '  php local/zsk_local_newsletter/cli/digest_debug.php           Diagnose (no send)';
$string['digest_cli_usage_force'] = '  php local/zsk_local_newsletter/cli/digest_debug.php --force  Diagnose, ignore time slot';
$string['digest_cli_usage_send'] = '  php local/zsk_local_newsletter/cli/digest_debug.php --send   Queue digest';
$string['digest_cli_usage_send_force'] = '  php local/zsk_local_newsletter/cli/digest_debug.php --force --send';
$string['digest_cli_run_cron_after'] = 'Then: php admin/cli/cron.php';
$string['digest_cli_heading'] = 'Newsletter digest diagnostics';
$string['digest_cli_result'] = 'Result: reason={$a->reason}, success={$a->success}';
$string['digest_cli_running_cron'] = 'Running cron.php …';

$string['privacy:metadata'] = 'The newsletter plugin stores newsletter opt-in and opt-out records, admin blocks, access allowlists and send logs that may contain personal data.';
$string['privacy:metadata:userid'] = 'The ID of the user.';
$string['privacy:metadata:timecreated'] = 'The time the record was created.';
$string['privacy:metadata:source'] = 'How the opt-in was recorded (popup, subscribe page, admin or other).';
$string['privacy:metadata:optin'] = 'Users who opted in to receive newsletters.';
$string['privacy:metadata:optout'] = 'Users who unsubscribed from newsletters.';
$string['privacy:metadata:blocked'] = 'Users blocked from newsletters by an administrator.';
$string['privacy:metadata:usermodified'] = 'The administrator who last changed the record.';
$string['privacy:metadata:allownav'] = 'Users allowed to see the newsletter navigation entry.';
$string['privacy:metadata:allowsend'] = 'Users allowed to compose and send newsletters.';
$string['privacy:metadata:sendlog'] = 'Log entries for newsletter sends initiated by administrators.';
$string['privacy:metadata:senderid'] = 'The user who queued the newsletter send.';
$string['privacy:metadata:subject'] = 'The subject line of the sent newsletter.';
$string['privacy:metadata:sendtype'] = 'Whether the send was manual or a digest.';
$string['privacy:metadata:recipientcount'] = 'The number of recipients in the send batch.';
$string['privacy:metadata:timesent'] = 'The time the send was queued.';
$string['privacy:export:navigationallowlist'] = 'Listed on the newsletter navigation allowlist.';
$string['privacy:export:sendallowlist'] = 'Listed on the newsletter send allowlist.';
