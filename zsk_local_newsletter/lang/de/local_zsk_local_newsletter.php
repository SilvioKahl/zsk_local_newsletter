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
$string['zsk_local_newsletter:view'] = 'Newsletter-Bereich anzeigen';
$string['zsk_local_newsletter:send'] = 'Newsletter verfassen und versenden';
$string['zsk_local_newsletter:manage'] = 'Newsletter-Zugriff und Einstellungen verwalten';

$string['shownavigation'] = 'Eintrag in der Navigation anzeigen';
$string['shownavigation_desc'] = 'Zeigt berechtigten Nutzern einen Link in der oberen Navigationsleiste (wie Statistik & Auswertungen).';
$string['accessmode_nav'] = 'Navigation: Zugriffssteuerung';
$string['accessmode_nav_desc'] = 'Wer den Menüeintrag und die Übersicht sehen darf.';
$string['accessmode_send'] = 'Versand: Zugriffssteuerung';
$string['accessmode_send_desc'] = 'Wer Newsletter verfassen und versenden darf.';
$string['accessmode_allowlist'] = 'Nur freigeschaltete Benutzer (empfohlen)';
$string['accessmode_capability'] = 'Freigeschaltete Benutzer und Rollen mit Berechtigung';

$string['manageaccess'] = 'Newsletter-Zugriff verwalten';
$string['manageaccess_intro'] = 'Legen Sie getrennt fest, wer den Menüeintrag sieht und wer Newsletter versenden darf. Site-Administratoren haben immer beides.';
$string['manageaccess_saved'] = 'Zugriffslisten wurden gespeichert.';
$string['manageaccess_tables_missing'] = 'Die Datenbanktabellen für die Zugriffsverwaltung fehlen. Bitte führen Sie das Plugin-Upgrade aus.';
$string['manageaccess_run_upgrade'] = 'Zur Plugin-Aktualisierung';
$string['manageaccess_nav_heading'] = 'Navigation sichtbar';
$string['manageaccess_nav_desc'] = 'Diese Benutzer sehen den Eintrag „Newsletter“ oben in der Navigationsleiste und dürfen Übersicht/Hilfe öffnen.';
$string['manageaccess_send_heading'] = 'Newsletter versenden';
$string['manageaccess_send_desc'] = 'Diese Benutzer dürfen Newsletter verfassen, Footer pflegen und versenden.';
$string['allownavusers'] = 'Berechtigte Benutzer (Navigation)';
$string['allownavusers_help'] = 'Freigabe für Menüeintrag und Übersicht. Site-Administratoren sind immer berechtigt.';
$string['allowsendusers'] = 'Berechtigte Benutzer (Versand)';
$string['allowsendusers_help'] = 'Freigabe zum Verfassen und Versenden von Newslettern. Site-Administratoren sind immer berechtigt.';

$string['manage_recipients'] = 'Empfänger Newsletter verwalten';
$string['manage_recipients_intro'] = 'Der Newsletter-Versand erfordert eine ausdrückliche Zustimmung (Opt-In). Administratoren können Benutzer zusätzlich sperren, sodass sie keine Newsletter erhalten und das Einwilligungs-Popup nicht mehr sehen. Diese Liste zeigt auch, warum das Popup ggf. nicht erscheint (bereits Opt-In, Opt-Out oder gesperrt).';
$string['manage_recipients_tables_missing'] = 'Die Datenbanktabellen für die Empfängerverwaltung fehlen. Bitte führen Sie das Plugin-Upgrade aus.';
$string['manage_recipients_status_filter'] = 'Status';
$string['manage_recipients_filter_all'] = 'Alle';
$string['manage_recipients_filter_submit'] = 'Filtern';
$string['manage_recipients_search_placeholder'] = 'Name oder E-Mail eingeben…';
$string['manage_recipients_count'] = '{$a} Benutzer';
$string['manage_recipients_empty'] = 'Keine Benutzer für die aktuellen Filter.';
$string['manage_recipients_col_optin'] = 'Opt-In';
$string['manage_recipients_col_optout'] = 'Opt-Out';
$string['manage_recipients_col_block'] = 'Admin-Sperre';
$string['manage_recipients_col_actions'] = 'Weitere Aktionen';
$string['manage_recipients_dash'] = '–';
$string['manage_recipients_block'] = 'Sperren';
$string['manage_recipients_unblock'] = 'Entsperren';
$string['manage_recipients_force_optin'] = 'Opt-In setzen';
$string['manage_recipients_force_optout'] = 'Opt-Out setzen';
$string['manage_recipients_blocked'] = 'Benutzer wurde für Newsletter gesperrt.';
$string['manage_recipients_unblocked'] = 'Admin-Sperre wurde aufgehoben.';
$string['manage_recipients_force_optin_done'] = 'Benutzer wurde auf Opt-In gesetzt.';
$string['manage_recipients_force_optout_done'] = 'Benutzer wurde auf Opt-Out gesetzt.';
$string['status_optedin'] = 'Opt-In';
$string['status_optedout'] = 'Opt-Out';
$string['status_pending'] = 'Offen';
$string['status_blocked'] = 'Gesperrt';

$string['nopermissionview'] = 'Sie haben keine Berechtigung, den Newsletter-Bereich anzuzeigen.';
$string['nopermissionsend'] = 'Sie haben keine Berechtigung, Newsletter zu versenden.';
$string['nopermissionmanage'] = 'Sie haben keine Berechtigung, den Newsletter-Zugriff zu verwalten.';

$string['menu_overview'] = 'Übersicht';
$string['settings_access_heading'] = 'Navigation und Zugriff';
$string['settings_access_intro'] = 'Steuert den Menüeintrag in der oberen Leiste und die Zugriffsregeln. Details unter Newsletter-Zugriff verwalten.';

$string['index_intro'] = 'Manuelle Newsletter und wöchentlicher Digest „Neue Inhalte“ für Nutzer mit Opt-In (Opt-Out jederzeit möglich).';
$string['menu_compose'] = 'Newsletter verfassen';
$string['menu_design'] = 'Design-Maske';
$string['menu_footers'] = 'E-Mail-Footer verwalten';
$string['menu_settings'] = 'Einstellungen (Digest)';
$string['menu_help'] = 'Administrator-Anleitung';
$string['help_title'] = 'Newsletter – Hilfe für Administratoren';
$string['help_title_installation'] = 'Newsletter – Installation und Einstellungen';
$string['help_title_user'] = 'Newsletter – Anleitung für Empfänger';
$string['help_link_admin'] = 'Administrator-Anleitung';
$string['help_link_installation'] = 'Installation und Einstellungen';
$string['help_link_user'] = 'Anleitung für Empfänger';
$string['help_notfound'] = 'Die Dokumentation konnte nicht geladen werden.';
$string['back'] = 'Zurück';

$string['compose_title'] = 'Newsletter verfassen';
$string['compose_intro'] = 'Betreff, Überschrift und Inhalt werden in die gewählte Design-Vorlage eingefügt. HTML ist optional; Bilder können im Editor hochgeladen werden.';
$string['compose_theme'] = 'Design-Theme';
$string['compose_theme_help'] = 'Welche Design-Maske für diesen Versand verwendet wird. Standard ist das aktive Theme.';
$string['compose_subject'] = 'Betreff';
$string['compose_headline'] = 'Überschrift';
$string['compose_headline_help'] = 'Wird an der Stelle {headline} in der Design-Maske eingefügt.';
$string['compose_body'] = 'Inhalt';
$string['compose_body_help'] = 'Einfacher Text reicht. Formatierung und Bild-Upload sind optional. Der Inhalt ersetzt {body} in der Design-Maske. Bilder werden je nach Einstellung als CID eingebettet oder als öffentliche pluginfile-URLs versendet.';
$string['compose_footer'] = 'Footer einfügen';
$string['compose_preview'] = 'Vorschau';
$string['compose_preview_heading'] = 'E-Mail-Vorschau (mit Design-Maske)';
$string['compose_preview_count'] = 'Empfänger zählen';
$string['compose_test_send'] = 'Test an mich senden';
$string['compose_test_subject_prefix'] = '[Test] ';
$string['compose_test_sent'] = 'Test-E-Mail wurde an {$a} gesendet.';
$string['compose_test_failed'] = 'Test-E-Mail konnte nicht gesendet werden. Bitte SMTP-Einstellungen prüfen.';
$string['compose_send'] = 'Newsletter versenden';
$string['compose_recipient_count'] = '{$a} Empfänger erhalten diese Nachricht (nach Filter, Opt-In und Opt-Out).';
$string['compose_no_recipients'] = 'Keine Empfänger für die gewählten Filter.';
$string['compose_queued'] = 'Versand an {$a} Empfänger wurde in die Warteschlange gestellt.';

$string['design_title'] = 'Design-Maske';
$string['design_edit'] = 'HTML manuell bearbeiten';
$string['design_intro'] = 'Mehrere Themes mit Drag&Drop-Baukasten. Beim Verfassen werden {headline} und {body} ersetzt. Ein Theme ist als Standard aktiv.';
$string['design_placeholders'] = 'Platzhalter: {headline}, {body}, {sitename}, {siteurl}, {logo} (fertiges img-Tag), {logourl} (nur URL)';
$string['design_html'] = 'HTML-Vorlage';
$string['design_logourl'] = 'Logo-URL (optional)';
$string['design_logourl_help'] = 'Öffentliche https-URL. Hat Vorrang vor einem hochgeladenen Logo.';
$string['design_logo'] = 'Logo hochladen (optional)';
$string['design_logo_help'] = 'Wird als {logo}/{logourl} bereitgestellt, falls keine manuelle Logo-URL gesetzt ist. Öffentlich über pluginfile erreichbar.';
$string['design_reset_default'] = 'Standardvorlage laden';
$string['design_reset_done'] = 'Standardvorlage wurde geladen und gespeichert.';
$string['design_saved'] = 'Design-Maske wurde gespeichert.';
$string['design_missing_body'] = 'Hinweis: In der Vorlage fehlt der Platzhalter {body}. Der Newsletter-Inhalt wird dann unten angehängt – bitte {body} an der gewünschten Stelle einfügen.';
$string['design_missing_headline'] = 'Hinweis: In der Vorlage fehlt der Platzhalter {headline}. Die Überschrift wird dann oben eingefügt – bitte {headline} an der gewünschten Stelle einfügen.';
$string['design_preview'] = 'Live-Vorschau';
$string['design_preview_headline'] = 'Beispiel-Überschrift';
$string['design_preview_body'] = '<p>Dies ist ein Beispieltext für den Newsletter-Inhalt.</p>';
$string['design_builder_title'] = 'Drag&Drop-Designbaukasten';
$string['design_builder_canvas'] = 'Blöcke (ziehen zum Sortieren)';
$string['design_builder_settings'] = 'Layout';
$string['design_builder_inspector'] = 'Block bearbeiten';
$string['design_toggle_html'] = 'HTML-Quelltext ein-/ausblenden';
$string['design_block_logo'] = 'Logo';
$string['design_block_headline'] = 'Überschrift';
$string['design_block_body'] = 'Inhalt';
$string['design_block_text'] = 'Text';
$string['design_block_image'] = 'Bild';
$string['design_block_button'] = 'Button';
$string['design_block_spacer'] = 'Abstand';
$string['design_block_divider'] = 'Trennlinie';
$string['design_block_siteinfo'] = 'Seiteninfo';
$string['design_block_image_empty'] = 'Keine URL';
$string['design_drag_hint'] = 'Ziehen zum Verschieben';
$string['design_select_block'] = 'Einen Block auswählen, um ihn zu bearbeiten.';
$string['design_field_align'] = 'Ausrichtung';
$string['design_field_padding'] = 'Innenabstand (CSS)';
$string['design_field_color'] = 'Textfarbe';
$string['design_field_size'] = 'Schriftgröße (px)';
$string['design_field_html'] = 'HTML';
$string['design_field_url'] = 'URL';
$string['design_field_alt'] = 'Alternativtext';
$string['design_field_imgwidth'] = 'Bildbreite (px)';
$string['design_field_label'] = 'Beschriftung';
$string['design_field_bg'] = 'Hintergrund';
$string['design_field_height'] = 'Höhe (px)';
$string['design_field_bordertop'] = 'Oberer Rand (CSS)';
$string['design_field_outerbg'] = 'Seitenhintergrund';
$string['design_field_contentbg'] = 'Inhalts-Hintergrund';
$string['design_field_width'] = 'Inhaltsbreite (px)';
$string['design_field_font'] = 'Schriftart';
$string['design_help_logo_block'] = 'Nutzt das Logo aus den Feldern unten ({logo}).';
$string['design_align_left'] = 'Links';
$string['design_align_center'] = 'Zentriert';
$string['design_align_right'] = 'Rechts';
$string['design_legacy_html_notice'] = 'Es liegt bereits eine manuelle HTML-Vorlage vor. Die Live-Vorschau zeigt weiterhin diese Vorlage. Sobald Sie den Baukasten ändern und speichern, wird die HTML-Vorlage daraus neu erzeugt.';
$string['theme_list'] = 'Themes';
$string['theme_name'] = 'Theme-Name';
$string['theme_default_name'] = 'Standard';
$string['theme_untitled'] = 'Neues Theme';
$string['theme_create'] = 'Neues Theme';
$string['theme_duplicate'] = 'Theme duplizieren';
$string['theme_activate'] = 'Als Standard aktivieren';
$string['theme_is_active'] = 'Aktiv';
$string['theme_delete'] = 'Theme löschen';
$string['theme_delete_confirm'] = 'Dieses Theme wirklich löschen?';
$string['theme_created'] = 'Theme wurde angelegt.';
$string['theme_duplicated'] = 'Theme wurde dupliziert.';
$string['theme_deleted'] = 'Theme wurde gelöscht.';
$string['theme_activated'] = 'Theme wurde als Standard aktiviert.';
$string['theme_cannot_delete_last'] = 'Das letzte Theme kann nicht gelöscht werden.';
$string['invalidtheme'] = 'Ungültiges Theme.';
$string['image_embed_mode'] = 'Bildversand in E-Mails';
$string['image_embed_mode_desc'] = 'CID bettet Logo- und Inhaltsbilder direkt in die Mail ein (kein Abruf von der Moodle-URL nötig). URL belässt öffentliche pluginfile-Links.';
$string['image_embed_mode_cid'] = 'CID-Einbettung (empfohlen)';
$string['image_embed_mode_url'] = 'Öffentliche pluginfile-URLs';
$string['privacy:metadata:messagefiles'] = 'Bilder aus Newsletter-Inhalten und optional dem Design-Logo (systemweit, für den E-Mail-Abruf öffentlich).';

$string['filter_heading'] = 'Empfänger-Filter (E-Mail)';
$string['filter_help'] = 'Ein Muster pro Zeile. Einschluss: OR (mindestens ein Treffer). Ausschluss zuerst, dann Einschluss. Leerer Einschluss = alle (nach Ausschluss).';
$string['filter_include'] = 'Einschließen (E-Mail enthält …)';
$string['filter_exclude'] = 'Ausschließen (E-Mail enthält …)';

$string['footers_title'] = 'E-Mail-Footer';
$string['footer_list'] = 'Vorhandene Footer';
$string['footer_add'] = 'Footer anlegen / bearbeiten';
$string['footer_name'] = 'Name';
$string['footer_body'] = 'Footer (HTML)';
$string['footer_body_plain'] = 'Footer (Klartext, optional)';
$string['footer_placeholders'] = 'Platzhalter: {sitename}, {siteurl}';
$string['footer_image_hint'] = 'Bilder per Copy&Paste werden nicht unterstützt. Logos bitte per HTML mit öffentlicher Bild-URL einbinden (z. B. &lt;img src="https://…"&gt;).';
$string['footer_none'] = '— Kein Footer —';
$string['footer_none_defined'] = 'Noch keine Footer definiert.';
$string['footer_created'] = 'Footer wurde gespeichert.';
$string['footer_updated'] = 'Footer wurde aktualisiert.';
$string['footer_deleted'] = 'Footer wurde gelöscht.';
$string['footer_delete_confirm'] = 'Diesen Footer wirklich löschen?';

$string['optin_required'] = 'Der Newsletter-Versand erfordert eine ausdrückliche Zustimmung (Opt-In).';
$string['optout_title'] = 'Newsletter abbestellen';
$string['optout_link'] = 'Newsletter abbestellen';
$string['optout_html'] = 'Sie möchten keine Newsletter mehr erhalten? {$a}';
$string['optout_plain'] = 'Newsletter abbestellen: {$a}';
$string['optout_success'] = 'Sie wurden vom Newsletter-Versand abgemeldet.';
$string['optout_already'] = 'Sie sind bereits abgemeldet.';
$string['optout_invalid'] = 'Der Abmelde-Link ist ungültig.';
$string['optout_missing_token'] = 'In der URL fehlt der Abmelde-Token. Oft entfernt E-Mail-Klick-Tracking (z. B. Brevo/sendibt2) den Token – bitte den Klartext-Link aus der E-Mail kopieren oder Tracking für Transaktionsmails deaktivieren.';

$string['subscribe_title'] = 'Newsletter-Anmeldung';
$string['subscribe_intro'] = 'Legen Sie fest, ob Sie Newsletter und Digests dieser Plattform per E-Mail erhalten möchten.';
$string['subscribe_status_optedin'] = 'Sie sind angemeldet (Opt-In).';
$string['subscribe_status_optedout'] = 'Sie sind abgemeldet (Opt-Out).';
$string['subscribe_status_none'] = 'Sie haben noch nicht entschieden. Ohne Opt-In erhalten Sie keine Newsletter.';
$string['subscribe_optin_button'] = 'Anmelden / Opt-In';
$string['subscribe_optout_button'] = 'Abmelden / Opt-Out';
$string['subscribe_optin_success'] = 'Sie haben dem Newsletter-Versand zugestimmt.';
$string['subscribe_optout_success'] = 'Sie wurden vom Newsletter-Versand abgemeldet.';

$string['consent_popup_title'] = 'Newsletter-Einwilligung';
$string['consent_popup_body'] = 'Möchten Sie Newsletter und Digests dieser Lernplattform per E-Mail erhalten?';
$string['consent_popup_accept'] = 'Ja, anmelden';
$string['consent_popup_later'] = 'Später';
$string['consent_popup_decline'] = 'Nein danke';
$string['consent_popup_optin_done'] = 'Vielen Dank – Sie sind für Newsletter angemeldet.';
$string['consent_popup_optout_done'] = 'Sie erhalten keine Newsletter.';
$string['consent_popup_dismissed'] = 'Sie können später entscheiden. Die Abfrage erscheint wieder bei Ihrer nächsten Anmeldung.';

$string['email_delivery_heading'] = 'E-Mail-Versand';
$string['email_delivery_intro'] = 'Master-Schalter für alle ausgehenden E-Mails dieses Plugins (manueller Newsletter, Testmail und wöchentlicher Digest). Auf Testsystemen mit gespiegelten Nutzerdaten deaktivieren.';
$string['email_delivery_enabled'] = 'E-Mail-Versand aktivieren';
$string['email_delivery_enabled_desc'] = 'Wenn deaktiviert, werden keine Newsletter-E-Mails versendet – auch nicht über Cron. Compose und Digest bleiben sonst nutzbar.';
$string['email_delivery_disabled'] = 'E-Mail-Versand ist in den Plugin-Einstellungen deaktiviert.';

$string['digest_settings_heading'] = 'Wöchentlicher Digest „Neue Inhalte“';
$string['digest_settings_intro'] = 'Versendet automatisch eine Übersicht neuer Kurse, Foren und Forenbeiträge (site-weit sichtbar).';
$string['digest_enabled'] = 'Automatischen Wochen-Digest aktivieren';
$string['digest_enabled_desc'] = 'Cron muss auf dem Server laufen. Der geplante Task läuft stündlich; versendet wird nur am eingestellten Wochentag zur eingestellten Uhrzeit (Server-Zeitzone), wenn neue Inhalte vorhanden sind.';
$string['digest_status_heading'] = 'Digest-Status';
$string['digest_status_desc'] = 'Letzter Digest-Lauf (Zeitstempel für „seit wann“ neue Inhalte gesucht werden): {$a}. Im Task-Log bedeutet „erfolgreich“ nur, dass der Task ohne Fehler beendet wurde – nicht zwingend, dass E-Mails versendet wurden. Details stehen in der Cron-Ausgabe (mtrace).';
$string['digest_last_run_never'] = 'noch nie';
$string['digest_day'] = 'Wochentag';
$string['digest_hour'] = 'Uhrzeit';
$string['mail_sender_fallback'] = 'Lernplattform Moodle';
$string['digest_subject'] = 'Betreff-Vorlage';
$string['digest_subject_desc'] = 'Platzhalter: {sitename}, {siteurl}';
$string['digest_footer'] = 'Footer für Digest';
$string['digest_filter_desc'] = 'Optional – gleiche Logik wie beim manuellen Newsletter.';
$string['digest_heading'] = 'Neue Inhalte';
$string['digest_intro_html'] = '<p>Hier finden Sie die neuen Inhalte der letzten Woche:</p>';
$string['digest_intro_plain'] = 'Hier finden Sie die neuen Inhalte der letzten Woche:';
$string['digest_new_courses'] = 'Neue Kurse';
$string['digest_new_forums'] = 'Neue Foren';
$string['digest_new_posts'] = 'Neue Forenbeiträge';
$string['task_weekly_digest'] = 'Newsletter: Wöchentlicher Digest';
$string['task_send_batch'] = 'Newsletter: Send batch';

$string['digest_subject_default'] = 'Neue Inhalte auf {sitename}';

$string['digest_diag_email_disabled'] = 'E-Mail-Versand ist in den Plugin-Einstellungen deaktiviert (email_delivery_enabled).';
$string['digest_diag_digest_disabled'] = 'Digest ist in den Einstellungen deaktiviert (digest_enabled).';
$string['digest_diag_timezone'] = 'Zeitzone: {$a}';
$string['digest_diag_now'] = 'Jetzt: wday={$a->wday}, hour={$a->hour} | Konfiguriert: wday={$a->configuredwday}, hour={$a->configuredhour}';
$string['digest_diag_wrong_schedule'] = 'Nicht der konfigurierte Versandzeitpunkt (Task läuft stündlich, versendet nur im Slot).';
$string['digest_diag_schedule_tip'] = 'Tipp: digest_hour auf aktuelle Stunde setzen oder CLI mit --force.';
$string['digest_diag_noemailever'] = 'CFG->noemailever ist aktiv – Moodle versendet keine E-Mails.';
$string['digest_diag_last_run'] = 'Letzter Digest-Lauf (since): {$a}';
$string['digest_diag_new_courses'] = 'Neue Kurse: {$a}';
$string['digest_diag_new_forums'] = 'Neue Foren: {$a}';
$string['digest_diag_new_posts'] = 'Neue Forenbeiträge: {$a}';
$string['digest_diag_new_termine'] = 'Neue Termine (ZSK Termine, Pro): {$a->count}{$a->suffix}';
$string['digest_diag_termine_nopro'] = ' [Pro-Lizenz oder Plugin fehlt]';
$string['digest_diag_no_content'] = 'Kein neuer Inhalt seit dem letzten Lauf – kein Versand.';
$string['digest_diag_lastrun_updated'] = 'lastrun wurde aktualisiert (wie im normalen Task).';
$string['digest_diag_include_filter'] = 'Einschluss-Filter aktiv: {$a}';
$string['digest_diag_exclude_filter'] = 'Ausschluss-Filter aktiv: {$a}';
$string['digest_diag_recipients'] = 'Empfänger nach Filter: {$a}';
$string['digest_diag_no_recipients'] = 'Keine Empfänger (Filter, fehlendes Opt-In oder Opt-Out).';
$string['digest_diag_dryrun'] = 'Dry-run: Versand würde jetzt stattfinden.';
$string['digest_diag_queued'] = 'In Warteschlange: {$a->count} Empfänger (sendlog id {$a->logid}).';
$string['digest_diag_run_cron'] = 'Danach php admin/cli/cron.php ausführen (send_batch).';

$string['digest_cli_help_heading'] = 'Digest-Diagnose für local_zsk_local_newsletter';
$string['digest_cli_usage'] = '  php local/zsk_local_newsletter/cli/digest_debug.php           Diagnose (kein Versand)';
$string['digest_cli_usage_force'] = '  php local/zsk_local_newsletter/cli/digest_debug.php --force  Diagnose + Zeitfenster ignorieren';
$string['digest_cli_usage_send'] = '  php local/zsk_local_newsletter/cli/digest_debug.php --send   Digest in Warteschlange stellen';
$string['digest_cli_usage_send_force'] = '  php local/zsk_local_newsletter/cli/digest_debug.php --force --send';
$string['digest_cli_run_cron_after'] = 'Danach: php admin/cli/cron.php';
$string['digest_cli_heading'] = 'Newsletter-Digest Diagnose';
$string['digest_cli_result'] = 'Ergebnis: reason={$a->reason}, success={$a->success}';
$string['digest_cli_running_cron'] = 'Führe cron.php aus …';

$string['privacy:metadata'] = 'Das Newsletter-Plugin speichert Opt-In- und Opt-Out-Einträge, Admin-Sperren, Zugriffs-Allowlists und Versandprotokolle mit personenbezogenen Daten.';
$string['privacy:metadata:userid'] = 'Die Benutzer-ID.';
$string['privacy:metadata:timecreated'] = 'Zeitpunkt der Erstellung des Eintrags.';
$string['privacy:metadata:source'] = 'Wie das Opt-In erfasst wurde (Popup, Anmeldeseite, Admin oder sonstiges).';
$string['privacy:metadata:optin'] = 'Benutzer, die dem Newsletter-Versand zugestimmt haben.';
$string['privacy:metadata:optout'] = 'Benutzer, die Newsletter abbestellt haben.';
$string['privacy:metadata:blocked'] = 'Benutzer, die von einem Administrator für Newsletter gesperrt wurden.';
$string['privacy:metadata:usermodified'] = 'Administrator, der den Eintrag zuletzt geändert hat.';
$string['privacy:metadata:allownav'] = 'Benutzer mit Berechtigung für den Newsletter-Menüeintrag.';
$string['privacy:metadata:allowsend'] = 'Benutzer mit Berechtigung zum Versenden von Newslettern.';
$string['privacy:metadata:sendlog'] = 'Protokoll der von Administratoren ausgelösten Newsletter-Versände.';
$string['privacy:metadata:senderid'] = 'Benutzer, der den Versand ausgelöst hat.';
$string['privacy:metadata:subject'] = 'Betreffzeile des versendeten Newsletters.';
$string['privacy:metadata:sendtype'] = 'Art des Versands (manuell oder Digest).';
$string['privacy:metadata:recipientcount'] = 'Anzahl der Empfänger im Versandbatch.';
$string['privacy:metadata:timesent'] = 'Zeitpunkt der Einreihung in die Warteschlange.';
$string['privacy:export:navigationallowlist'] = 'Eingetragen auf der Allowlist für die Newsletter-Navigation.';
$string['privacy:export:sendallowlist'] = 'Eingetragen auf der Allowlist für Newsletter-Versand.';
