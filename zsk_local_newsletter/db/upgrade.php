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

    if ($oldversion < 2025070916) {
        global $DB;
        $dbman = $DB->get_manager();

        $table = new xmldb_table('local_zsk_local_newsletter_pending');
        if (!$dbman->table_exists($table)) {
            $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
            $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
            $table->add_field('tokenhash', XMLDB_TYPE_CHAR, '64', null, XMLDB_NOTNULL, null, null);
            $table->add_field('source', XMLDB_TYPE_CHAR, '40', null, XMLDB_NOTNULL, null, 'other');
            $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
            $table->add_field('timeexpires', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');

            $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
            $table->add_key('userid', XMLDB_KEY_UNIQUE, ['userid']);
            $table->add_key('userid_fk', XMLDB_KEY_FOREIGN, ['userid'], 'user', ['id']);
            $table->add_index('tokenhash', XMLDB_INDEX_UNIQUE, ['tokenhash']);

            $dbman->create_table($table);
        }

        upgrade_plugin_savepoint(true, 2025070916, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025070917) {
        // Fix design builder save (JSON payload + alignment controls).
        upgrade_plugin_savepoint(true, 2025070917, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025083000) {
        // Consent popup: website name + privacy policy URL settings.
        require_once(__DIR__ . '/../lib.php');
        local_zsk_local_newsletter_seed_config_defaults();
        upgrade_plugin_savepoint(true, 2025083000, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025083001) {
        // Consent popup: replace hard-coded site name with setting placeholder.
        upgrade_plugin_savepoint(true, 2025083001, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025083002) {
        // Consent popup: fix privacy-link rendering crash (popup disappeared).
        upgrade_plugin_savepoint(true, 2025083002, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025083003) {
        // Subscribe page: aligned consent copy + smaller privacy note.
        upgrade_plugin_savepoint(true, 2025083003, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025083004) {
        // Subscribe page: remove help guide link.
        upgrade_plugin_savepoint(true, 2025083004, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025083100) {
        // Subscribe: "Abmelden" when opted in; mail From-name = consent_website_name.
        upgrade_plugin_savepoint(true, 2025083100, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025083101) {
        // Mail footer text + contact e-mail setting.
        require_once(__DIR__ . '/../lib.php');
        local_zsk_local_newsletter_seed_config_defaults();
        upgrade_plugin_savepoint(true, 2025083101, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025083102) {
        // Break upgradesettings redirect loop: ensure consent_contact_email is seeded.
        require_once(__DIR__ . '/../lib.php');
        local_zsk_local_newsletter_seed_config_defaults();
        upgrade_plugin_savepoint(true, 2025083102, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025090300) {
        // Digest subject: {sitename} = website display name; repair truncated defaults.
        require_once(__DIR__ . '/../lib.php');
        local_zsk_local_newsletter_seed_config_defaults();
        local_zsk_local_newsletter_fix_digest_subject_default();
        upgrade_plugin_savepoint(true, 2025090300, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025090400) {
        global $DB;
        $dbman = $DB->get_manager();

        // Persist consent text version + snapshot for legal auditability.
        foreach (['local_zsk_local_newsletter_optin', 'local_zsk_local_newsletter_pending'] as $tablename) {
            $table = new xmldb_table($tablename);
            if (!$dbman->table_exists($table)) {
                continue;
            }

            $field = new xmldb_field('consent_version', XMLDB_TYPE_CHAR, '40', null, XMLDB_NOTNULL, null, '');
            if (!$dbman->field_exists($table, $field)) {
                $dbman->add_field($table, $field);
            }

            $field = new xmldb_field('consent_text', XMLDB_TYPE_TEXT, null, null, null, null, null);
            if (!$dbman->field_exists($table, $field)) {
                $dbman->add_field($table, $field);
            }

            $field = new xmldb_field('consent_lang', XMLDB_TYPE_CHAR, '30', null, XMLDB_NOTNULL, null, '');
            if (!$dbman->field_exists($table, $field)) {
                $dbman->add_field($table, $field);
            }
        }

        require_once(__DIR__ . '/../lib.php');
        local_zsk_local_newsletter_seed_config_defaults();
        upgrade_plugin_savepoint(true, 2025090400, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025090500) {
        global $DB;
        $dbman = $DB->get_manager();

        $table = new xmldb_table('local_zsk_local_newsletter_theme');
        if ($dbman->table_exists($table)) {
            $field = new xmldb_field('purpose', XMLDB_TYPE_CHAR, '20', null, XMLDB_NOTNULL, null, 'newsletter');
            if (!$dbman->field_exists($table, $field)) {
                $dbman->add_field($table, $field);
            }
            $index = new xmldb_index('purpose', XMLDB_INDEX_NOTUNIQUE, ['purpose']);
            if (!$dbman->index_exists($table, $index)) {
                $dbman->add_index($table, $index);
            }
            // Existing themes are newsletter designs.
            $DB->execute("UPDATE {local_zsk_local_newsletter_theme} SET purpose = ? WHERE purpose = '' OR purpose IS NULL",
                ['newsletter']);
        }

        require_once(__DIR__ . '/../classes/local/theme_repository.php');
        \local_zsk_local_newsletter\local\theme_repository::ensure_ready(
            \local_zsk_local_newsletter\local\theme_repository::PURPOSE_NEWSLETTER
        );
        \local_zsk_local_newsletter\local\theme_repository::seed_presets(
            \local_zsk_local_newsletter\local\theme_repository::PURPOSE_NEWSLETTER,
            true
        );
        \local_zsk_local_newsletter\local\theme_repository::ensure_ready(
            \local_zsk_local_newsletter\local\theme_repository::PURPOSE_DIGEST
        );
        \local_zsk_local_newsletter\local\theme_repository::seed_presets(
            \local_zsk_local_newsletter\local\theme_repository::PURPOSE_DIGEST,
            true
        );

        upgrade_plugin_savepoint(true, 2025090500, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025090501) {
        // Digest: configurable headline + intro text.
        require_once(__DIR__ . '/../lib.php');
        local_zsk_local_newsletter_seed_config_defaults();
        upgrade_plugin_savepoint(true, 2025090501, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025090502) {
        // Digest cards: optional image + description; menu rename Design → Templates.
        upgrade_plugin_savepoint(true, 2025090502, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025090503) {
        // Digest: CID-embed course overview / forum images (mail clients cannot fetch pluginfile URLs).
        upgrade_plugin_savepoint(true, 2025090503, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025090504) {
        // Digest test send: latest 5 published items to current user.
        upgrade_plugin_savepoint(true, 2025090504, 'local', 'zsk_local_newsletter');
    }

    if ($oldversion < 2025090505) {
        // Digest test: tolerate older/missing local_zsk_termine constants class.
        upgrade_plugin_savepoint(true, 2025090505, 'local', 'zsk_local_newsletter');
    }

    return true;
}
