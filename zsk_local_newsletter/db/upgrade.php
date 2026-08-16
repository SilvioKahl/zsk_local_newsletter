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
 * Upgrade steps for local_zsk_local_newsletter.
 *
 * @package    local_zsk_local_newsletter
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Copy data from legacy local_newsletter tables and config if present.
 *
 * @return void
 */
function local_zsk_local_newsletter_migrate_legacy_plugin_data(): void {
    global $DB;

    $dbman = $DB->get_manager();
    $pairs = [
        'local_newsletter_footer' => 'local_zsk_local_newsletter_footer',
        'local_newsletter_optout' => 'local_zsk_local_newsletter_optout',
        'local_newsletter_sendlog' => 'local_zsk_local_newsletter_sendlog',
        'local_newsletter_allow_nav' => 'local_zsk_local_newsletter_allow_nav',
        'local_newsletter_allow_send' => 'local_zsk_local_newsletter_allow_send',
        'local_newsletter_digest_state' => 'local_zsk_local_newsletter_digest_state',
    ];

    foreach ($pairs as $legacytable => $newtable) {
        if (!$dbman->table_exists($legacytable) || !$dbman->table_exists($newtable)) {
            continue;
        }
        foreach ($DB->get_records($legacytable) as $record) {
            if ($DB->record_exists($newtable, ['id' => $record->id])) {
                continue;
            }
            $DB->insert_record($newtable, $record);
        }
    }

    $configkeys = [
        'shownavigation',
        'accessmode_nav',
        'accessmode_send',
        'digest_enabled',
        'digest_day',
        'digest_hour',
        'digest_subject',
        'digest_footerid',
        'digest_include',
        'digest_exclude',
    ];

    foreach ($configkeys as $key) {
        $value = get_config('local_newsletter', $key);
        if ($value !== false && $value !== null && get_config('local_zsk_local_newsletter', $key) === false) {
            set_config($key, $value, 'local_zsk_local_newsletter');
        }
    }
}

/**
 * @param int $oldversion
 * @return bool
 */
function xmldb_local_zsk_local_newsletter_upgrade($oldversion) {
    if ($oldversion < 2025060600) {
        local_zsk_local_newsletter_migrate_legacy_plugin_data();
        upgrade_plugin_savepoint(true, 2025060600, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025060603) {
        upgrade_plugin_savepoint(true, 2025060603, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025060604) {
        upgrade_plugin_savepoint(true, 2025060604, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025060605) {
        upgrade_plugin_savepoint(true, 2025060605, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025060606) {
        upgrade_plugin_savepoint(true, 2025060606, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025060611) {
        require_once(__DIR__ . '/../lib.php');
        local_zsk_local_newsletter_seed_config_defaults();
        upgrade_plugin_savepoint(true, 2025060611, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025060612) {
        require_once(__DIR__ . '/../lib.php');
        local_zsk_local_newsletter_seed_config_defaults();
        upgrade_plugin_savepoint(true, 2025060612, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025060613) {
        upgrade_plugin_savepoint(true, 2025060613, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025070901) {
        upgrade_plugin_savepoint(true, 2025070901, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025070902) {
        upgrade_plugin_savepoint(true, 2025070902, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025070903) {
        global $DB;
        $dbman = $DB->get_manager();

        $table = new xmldb_table('local_zsk_local_newsletter_optin');
        if (!$dbman->table_exists($table)) {
            $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
            $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
            $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
            $table->add_field('source', XMLDB_TYPE_CHAR, '40', null, XMLDB_NOTNULL, null, 'other');

            $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
            $table->add_key('userid', XMLDB_KEY_UNIQUE, ['userid']);
            $table->add_key('userid_fk', XMLDB_KEY_FOREIGN, ['userid'], 'user', ['id']);

            $dbman->create_table($table);
        }

        upgrade_plugin_savepoint(true, 2025070903, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025070904) {
        // Consent popup "Later" snoozes until next login (session flag).
        upgrade_plugin_savepoint(true, 2025070904, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025070905) {
        global $DB;
        $dbman = $DB->get_manager();

        $table = new xmldb_table('local_zsk_local_newsletter_blocked');
        if (!$dbman->table_exists($table)) {
            $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
            $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
            $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
            $table->add_field('usermodified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');

            $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
            $table->add_key('userid', XMLDB_KEY_UNIQUE, ['userid']);
            $table->add_key('userid_fk', XMLDB_KEY_FOREIGN, ['userid'], 'user', ['id']);

            $dbman->create_table($table);
        }

        upgrade_plugin_savepoint(true, 2025070905, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025070906) {
        // Design mask (config) + compose image file areas via pluginfile.
        upgrade_plugin_savepoint(true, 2025070906, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025070907) {
        // Fix FILE_INTERNAL/FILE_EXTERNAL constants under namespace.
        upgrade_plugin_savepoint(true, 2025070907, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025070908) {
        // Drop FILE_* constants from editor options (defined in repository/lib.php).
        upgrade_plugin_savepoint(true, 2025070908, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025070909) {
        // Fix unsubscribe token PARAM (keep dot) + robust design placeholders.
        upgrade_plugin_savepoint(true, 2025070909, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025070910) {
        // Switch unsubscribe tokens to Moodle user keys; persist HMAC secret for legacy mails.
        if (get_config('local_zsk_local_newsletter', 'unsubsecret') === false) {
            global $CFG;
            set_config(
                'unsubsecret',
                (string) ($CFG->siteidentifier ?? '') . '_local_zsk_local_newsletter',
                'local_zsk_local_newsletter'
            );
        }
        upgrade_plugin_savepoint(true, 2025070910, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025070911) {
        // HMAC tokens with hyphen + Brevo tracking headers on send.
        if (get_config('local_zsk_local_newsletter', 'unsubsecret') === false) {
            global $CFG;
            set_config(
                'unsubsecret',
                (string) ($CFG->siteidentifier ?? '') . '_local_zsk_local_newsletter',
                'local_zsk_local_newsletter'
            );
        }
        upgrade_plugin_savepoint(true, 2025070911, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025070912) {
        // Fix body image URLs: convert draftfile.php → public pluginfile for e-mail clients.
        upgrade_plugin_savepoint(true, 2025070912, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025070913) {
        // Stronger body-image persistence + token pluginfile URLs + pluginfile filename fallback.
        upgrade_plugin_savepoint(true, 2025070913, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025070914) {
        // Drag-and-drop design builder (design_blocks JSON → HTML mask).
        upgrade_plugin_savepoint(true, 2025070914, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025070915) {
        global $DB;
        $dbman = $DB->get_manager();

        $table = new xmldb_table('local_zsk_local_newsletter_theme');
        if (!$dbman->table_exists($table)) {
            $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
            $table->add_field('name', XMLDB_TYPE_CHAR, '255', null, XMLDB_NOTNULL, null, null);
            $table->add_field('html', XMLDB_TYPE_TEXT, null, null, XMLDB_NOTNULL, null, null);
            $table->add_field('blocks', XMLDB_TYPE_TEXT, null, null, null, null, null);
            $table->add_field('logourl', XMLDB_TYPE_CHAR, '500', null, null, null, null);
            $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
            $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');

            $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);

            $dbman->create_table($table);
        }

        // Prefer __DIR__ (no global $CFG needed) during upgrade bootstrap.
        require_once(__DIR__ . '/../classes/local/theme_repository.php');
        \local_zsk_local_newsletter\local\theme_repository::ensure_ready();

        if (get_config('local_zsk_local_newsletter', 'image_embed_mode') === false) {
            set_config('image_embed_mode', 'cid', 'local_zsk_local_newsletter');
        }

        upgrade_plugin_savepoint(true, 2025070915, 'local', 'zsk_local_newsletter');
    }

    return true;
}
