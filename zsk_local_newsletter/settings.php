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
 * Admin settings for local_zsk_local_newsletter.
 *
 * @package    local_zsk_local_newsletter
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
defined('MOODLE_INTERNAL') || die();

use local_zsk_local_newsletter\admin\admin_nav;

if ($hassiteconfig) {
    global $CFG, $DB;

    // Prevent admin/upgradesettings.php redirect loops when new config keys are missing.
    require_once($CFG->dirroot . '/local/zsk_local_newsletter/lib.php');
    local_zsk_local_newsletter_seed_config_defaults();

    admin_nav::ensure_category($ADMIN);

    $settings = new admin_settingpage(
        'local_zsk_local_newsletter',
        get_string('pluginname', 'local_zsk_local_newsletter')
    );

    $settings->add(new admin_setting_heading(
        'local_zsk_local_newsletter/email_delivery_heading',
        get_string('email_delivery_heading', 'local_zsk_local_newsletter'),
        get_string('email_delivery_intro', 'local_zsk_local_newsletter')
    ));

    $settings->add(new admin_setting_configcheckbox(
        'local_zsk_local_newsletter/email_delivery_enabled',
        get_string('email_delivery_enabled', 'local_zsk_local_newsletter'),
        get_string('email_delivery_enabled_desc', 'local_zsk_local_newsletter'),
        1
    ));

    $settings->add(new admin_setting_configselect(
        'local_zsk_local_newsletter/image_embed_mode',
        get_string('image_embed_mode', 'local_zsk_local_newsletter'),
        get_string('image_embed_mode_desc', 'local_zsk_local_newsletter'),
        'cid',
        [
            'cid' => get_string('image_embed_mode_cid', 'local_zsk_local_newsletter'),
            'url' => get_string('image_embed_mode_url', 'local_zsk_local_newsletter'),
        ]
    ));

    $settings->add(new admin_setting_heading(
        'local_zsk_local_newsletter/access_heading',
        get_string('settings_access_heading', 'local_zsk_local_newsletter'),
        get_string('settings_access_intro', 'local_zsk_local_newsletter')
    ));

    $settings->add(new admin_setting_configcheckbox(
        'local_zsk_local_newsletter/shownavigation',
        get_string('shownavigation', 'local_zsk_local_newsletter'),
        get_string('shownavigation_desc', 'local_zsk_local_newsletter'),
        1
    ));

    $settings->add(new admin_setting_heading(
        'local_zsk_local_newsletter/consent_heading',
        get_string('consent_settings_heading', 'local_zsk_local_newsletter'),
        get_string('consent_settings_intro', 'local_zsk_local_newsletter')
    ));

    $settings->add(new admin_setting_configtext(
        'local_zsk_local_newsletter/consent_website_name',
        get_string('consent_website_name', 'local_zsk_local_newsletter'),
        get_string('consent_website_name_desc', 'local_zsk_local_newsletter'),
        '',
        PARAM_TEXT
    ));

    $settings->add(new admin_setting_configtext(
        'local_zsk_local_newsletter/consent_contact_email',
        get_string('consent_contact_email', 'local_zsk_local_newsletter'),
        get_string('consent_contact_email_desc', 'local_zsk_local_newsletter'),
        '',
        PARAM_RAW_TRIMMED
    ));

    $settings->add(new admin_setting_configtext(
        'local_zsk_local_newsletter/consent_privacy_url',
        get_string('consent_privacy_url', 'local_zsk_local_newsletter'),
        get_string('consent_privacy_url_desc', 'local_zsk_local_newsletter'),
        '',
        PARAM_RAW_TRIMMED
    ));

    $settings->add(new admin_setting_configtext(
        'local_zsk_local_newsletter/consent_text_version',
        get_string('consent_text_version', 'local_zsk_local_newsletter'),
        get_string('consent_text_version_desc', 'local_zsk_local_newsletter'),
        '1',
        PARAM_TEXT
    ));

    $settings->add(new admin_setting_configselect(
        'local_zsk_local_newsletter/accessmode_nav',
        get_string('accessmode_nav', 'local_zsk_local_newsletter'),
        get_string('accessmode_nav_desc', 'local_zsk_local_newsletter'),
        0,
        [
            0 => get_string('accessmode_allowlist', 'local_zsk_local_newsletter'),
            1 => get_string('accessmode_capability', 'local_zsk_local_newsletter'),
        ]
    ));

    $settings->add(new admin_setting_configselect(
        'local_zsk_local_newsletter/accessmode_send',
        get_string('accessmode_send', 'local_zsk_local_newsletter'),
        get_string('accessmode_send_desc', 'local_zsk_local_newsletter'),
        0,
        [
            0 => get_string('accessmode_allowlist', 'local_zsk_local_newsletter'),
            1 => get_string('accessmode_capability', 'local_zsk_local_newsletter'),
        ]
    ));

    $settings->add(new admin_setting_heading(
        'local_zsk_local_newsletter/digest_heading',
        get_string('digest_settings_heading', 'local_zsk_local_newsletter'),
        get_string('digest_settings_intro', 'local_zsk_local_newsletter')
    ));

    $settings->add(new admin_setting_configcheckbox(
        'local_zsk_local_newsletter/digest_enabled',
        get_string('digest_enabled', 'local_zsk_local_newsletter'),
        get_string('digest_enabled_desc', 'local_zsk_local_newsletter'),
        0
    ));

    $lastrun = 0;
    if ($DB->get_manager()->table_exists('local_zsk_local_newsletter_digest_state')) {
        $state = $DB->get_record('local_zsk_local_newsletter_digest_state', ['id' => 1]);
        if ($state) {
            $lastrun = (int) $state->lastrun;
        }
    }
    $lastrunlabel = $lastrun > 0
        ? userdate($lastrun, get_string('strftimedatetimeshort', 'langconfig'))
        : get_string('digest_last_run_never', 'local_zsk_local_newsletter');
    $settings->add(new admin_setting_heading(
        'local_zsk_local_newsletter/digest_status',
        get_string('digest_status_heading', 'local_zsk_local_newsletter'),
        get_string('digest_status_desc', 'local_zsk_local_newsletter', $lastrunlabel)
        . '<br />'
        . html_writer::link(
            new moodle_url('/local/zsk_local_newsletter/digest_test.php'),
            get_string('digest_test_send', 'local_zsk_local_newsletter')
        )
        . ' – '
        . get_string('digest_test_settings_hint', 'local_zsk_local_newsletter', 5)
    ));

    $days = [
        0 => get_string('sunday', 'calendar'),
        1 => get_string('monday', 'calendar'),
        2 => get_string('tuesday', 'calendar'),
        3 => get_string('wednesday', 'calendar'),
        4 => get_string('thursday', 'calendar'),
        5 => get_string('friday', 'calendar'),
        6 => get_string('saturday', 'calendar'),
    ];
    $settings->add(new admin_setting_configselect(
        'local_zsk_local_newsletter/digest_day',
        get_string('digest_day', 'local_zsk_local_newsletter'),
        '',
        1,
        $days
    ));

    $hours = [];
    for ($h = 0; $h < 24; $h++) {
        $hours[$h] = sprintf('%02d:00', $h);
    }
    $settings->add(new admin_setting_configselect(
        'local_zsk_local_newsletter/digest_hour',
        get_string('digest_hour', 'local_zsk_local_newsletter'),
        '',
        8,
        $hours
    ));

    $settings->add(new admin_setting_configtext(
        'local_zsk_local_newsletter/digest_subject',
        get_string('digest_subject', 'local_zsk_local_newsletter'),
        get_string('digest_subject_desc', 'local_zsk_local_newsletter'),
        get_string('digest_subject_default', 'local_zsk_local_newsletter'),
        PARAM_TEXT
    ));

    $settings->add(new admin_setting_configtext(
        'local_zsk_local_newsletter/digest_headline',
        get_string('digest_headline', 'local_zsk_local_newsletter'),
        get_string('digest_headline_desc', 'local_zsk_local_newsletter'),
        get_string('digest_heading', 'local_zsk_local_newsletter'),
        PARAM_TEXT
    ));

    $settings->add(new admin_setting_configtextarea(
        'local_zsk_local_newsletter/digest_intro',
        get_string('digest_intro', 'local_zsk_local_newsletter'),
        get_string('digest_intro_desc', 'local_zsk_local_newsletter'),
        get_string('digest_intro_html', 'local_zsk_local_newsletter'),
        PARAM_RAW,
        5,
        60
    ));

    $footeroptions = [0 => get_string('footer_none', 'local_zsk_local_newsletter')];
    if ($DB->get_manager()->table_exists('local_zsk_local_newsletter_footer')) {
        foreach ($DB->get_records('local_zsk_local_newsletter_footer', null, 'name ASC') as $footer) {
            $footeroptions[$footer->id] = $footer->name;
        }
    }
    $settings->add(new admin_setting_configselect(
        'local_zsk_local_newsletter/digest_footerid',
        get_string('digest_footer', 'local_zsk_local_newsletter'),
        '',
        0,
        $footeroptions
    ));

    $settings->add(new admin_setting_configtextarea(
        'local_zsk_local_newsletter/digest_include',
        get_string('filter_include', 'local_zsk_local_newsletter'),
        get_string('digest_filter_desc', 'local_zsk_local_newsletter'),
        '',
        PARAM_RAW,
        5,
        60
    ));

    $settings->add(new admin_setting_configtextarea(
        'local_zsk_local_newsletter/digest_exclude',
        get_string('filter_exclude', 'local_zsk_local_newsletter'),
        get_string('digest_filter_desc', 'local_zsk_local_newsletter'),
        '',
        PARAM_RAW,
        5,
        60
    ));

    admin_nav::add_page($ADMIN, new admin_externalpage(
        'local_zsk_local_newsletter_index',
        get_string('menu_overview', 'local_zsk_local_newsletter'),
        new moodle_url('/local/zsk_local_newsletter/index.php'),
        'local/zsk_local_newsletter:view'
    ));
    admin_nav::add_page($ADMIN, new admin_externalpage(
        'local_zsk_local_newsletter_compose',
        get_string('menu_compose', 'local_zsk_local_newsletter'),
        new moodle_url('/local/zsk_local_newsletter/compose.php'),
        'local/zsk_local_newsletter:send'
    ));
    admin_nav::add_page($ADMIN, new admin_externalpage(
        'local_zsk_local_newsletter_design',
        get_string('menu_design', 'local_zsk_local_newsletter'),
        new moodle_url('/local/zsk_local_newsletter/design.php'),
        'local/zsk_local_newsletter:manage'
    ));
    admin_nav::add_page($ADMIN, new admin_externalpage(
        'local_zsk_local_newsletter_design_digest',
        get_string('menu_design_digest', 'local_zsk_local_newsletter'),
        new moodle_url('/local/zsk_local_newsletter/design_digest.php'),
        'local/zsk_local_newsletter:manage'
    ));
    admin_nav::add_page($ADMIN, new admin_externalpage(
        'local_zsk_local_newsletter_digest_test',
        get_string('digest_test_title', 'local_zsk_local_newsletter'),
        new moodle_url('/local/zsk_local_newsletter/digest_test.php'),
        'local/zsk_local_newsletter:send'
    ));
    admin_nav::add_page($ADMIN, new admin_externalpage(
        'local_zsk_local_newsletter_footers',
        get_string('menu_footers', 'local_zsk_local_newsletter'),
        new moodle_url('/local/zsk_local_newsletter/footers.php'),
        'local/zsk_local_newsletter:send'
    ));
    admin_nav::add_page($ADMIN, new admin_externalpage(
        'local_zsk_local_newsletter_manageaccess',
        get_string('manageaccess', 'local_zsk_local_newsletter'),
        new moodle_url('/local/zsk_local_newsletter/manageaccess.php'),
        'local/zsk_local_newsletter:manage'
    ));
    admin_nav::add_page($ADMIN, new admin_externalpage(
        'local_zsk_local_newsletter_manage_recipients',
        get_string('manage_recipients', 'local_zsk_local_newsletter'),
        new moodle_url('/local/zsk_local_newsletter/manage_recipients.php'),
        'local/zsk_local_newsletter:manage'
    ));
    admin_nav::add_page($ADMIN, $settings);
}
