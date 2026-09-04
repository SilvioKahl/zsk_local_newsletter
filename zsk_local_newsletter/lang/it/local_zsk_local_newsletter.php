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

$string['pluginname'] = 'Newsletter ZSK';
$string['admin_category'] = 'Newsletter ZSK';
$string['zsk_local_newsletter:view'] = 'Visualizza l\'area newsletter';
$string['zsk_local_newsletter:send'] = 'Componi e invia newsletter';
$string['zsk_local_newsletter:manage'] = 'Gestire l\'accesso e le impostazioni della newsletter';
$string['shownavigation'] = 'Mostra la voce di navigazione';
$string['shownavigation_desc'] = 'Mostra un collegamento nella barra di navigazione in alto per gli utenti autorizzati (come Statistiche e rapporti).';
$string['accessmode_nav'] = 'Navigazione: controllo degli accessi';
$string['accessmode_nav_desc'] = 'Chi può vedere la voce del menu e la panoramica.';
$string['accessmode_send'] = 'Invio: controllo accessi';
$string['accessmode_send_desc'] = 'Chi può comporre e inviare newsletter.';
$string['accessmode_allowlist'] = 'Solo utenti autorizzati (consigliato)';
$string['accessmode_capability'] = 'Utenti e ruoli con funzionalità consentiti';
$string['manageaccess'] = 'Gestire l\'accesso alla newsletter';
$string['manageaccess_intro'] = 'Imposta separatamente chi vede la voce del menu e chi può inviare newsletter. Gli amministratori del sito hanno sempre entrambi.';
$string['manageaccess_saved'] = 'Gli elenchi di accesso sono stati salvati.';
$string['manageaccess_tables_missing'] = 'Mancano le tabelle del database per la gestione degli accessi. Esegui l\'aggiornamento del plugin.';
$string['manageaccess_run_upgrade'] = 'Vai all\'aggiornamento del plugin';
$string['manageaccess_nav_heading'] = 'Navigazione visibile';
$string['manageaccess_nav_desc'] = 'Questi utenti vedono la voce "Newsletter" nella navigazione in alto e possono aprire la panoramica/aiuto.';
$string['manageaccess_send_heading'] = 'Invia newsletter';
$string['manageaccess_send_desc'] = 'Questi utenti possono comporre newsletter, gestire piè di pagina e inviare mailing.';
$string['allownavusers'] = 'Utenti autorizzati (navigazione)';
$string['allownavusers_help'] = 'Accesso alla voce del menu e alla panoramica. Gli amministratori del sito sono sempre autorizzati.';
$string['allowsendusers'] = 'Utenti autorizzati (invio)';
$string['allowsendusers_help'] = 'Autorizzazione a comporre e inviare newsletter. Gli amministratori del sito sono sempre autorizzati.';
$string['nopermissionview'] = 'Non hai i permessi per visualizzare l\'area newsletter.';
$string['nopermissionsend'] = 'Non hai il permesso di inviare newsletter.';
$string['nopermissionmanage'] = 'Non hai i permessi per gestire l\'accesso alla newsletter.';
$string['menu_overview'] = 'Panoramica';
$string['settings_access_heading'] = 'Navigazione e accesso';
$string['settings_access_intro'] = 'Controlla la voce di navigazione superiore e le regole di accesso. Vedi Gestire l\'accesso alla newsletter per i dettagli.';
$string['index_intro'] = 'Newsletter manuali e raccolta settimanale di “Nuovi contenuti” per tutti gli utenti del sistema (opt-in required).';
$string['menu_compose'] = 'Componi newsletter';
$string['menu_footers'] = 'Gestisci i piè di pagina delle e-mail';
$string['menu_settings'] = 'Impostazioni (riassunto)';
$string['menu_help'] = 'Guida per l\'amministratore';

$string['help_link_installation'] = 'Installazione e impostazioni';
$string['help_link_user'] = 'Guida per i destinatari';
$string['help_link_admin'] = 'Guida amministratore';
$string['help_title'] = 'Newsletter – aiuto per l\'amministratore';
$string['help_title_installation'] = 'Newsletter – installazione e impostazioni';
$string['help_title_user'] = 'Newsletter – guida per i destinatari';
$string['help_notfound'] = 'Impossibile caricare la documentazione.';
$string['back'] = 'Indietro';
$string['compose_title'] = 'Componi newsletter';
$string['compose_subject'] = 'Soggetto';
$string['compose_body'] = 'Messaggio';
$string['compose_footer'] = 'Inserisci piè di pagina';
$string['compose_preview_count'] = 'Conta i destinatari';
$string['compose_test_send'] = 'Inviami il test';
$string['compose_test_subject_prefix'] = '[Test]';
$string['compose_test_sent'] = 'L\'e-mail di prova è stata inviata a {$a}.';
$string['compose_test_failed'] = 'Impossibile inviare l\'e-mail di prova. Controlla le impostazioni SMTP.';
$string['compose_send'] = 'Invia newsletter';
$string['compose_recipient_count'] = '{$a} recipients will receive this message (after filters, opt-in and opt-out).';
$string['compose_no_recipients'] = 'Nessun destinatario corrisponde ai filtri selezionati.';
$string['compose_queued'] = 'L\'invio ai destinatari {$a} è stato messo in coda.';
$string['filter_heading'] = 'Filtri destinatari (e-mail)';
$string['filter_help'] = 'Un modello per riga. Includere: OR (almeno una corrispondenza). Prima escludi e poi includi. Include vuoto = tutto (dopo l\'esclusione).';
$string['filter_include'] = 'Includi (l\'e-mail contiene...)';
$string['filter_exclude'] = 'Escludi (l\'e-mail contiene...)';
$string['footers_title'] = 'Piè di pagina della posta elettronica';
$string['footer_list'] = 'Piè di pagina esistenti';
$string['footer_add'] = 'Aggiungi/modifica piè di pagina';
$string['footer_name'] = 'Nome';
$string['footer_body'] = 'Piè di pagina (HTML)';
$string['footer_body_plain'] = 'Piè di pagina (testo normale, facoltativo)';
$string['footer_placeholders'] = 'Segnaposto: {sitename}, {siteurl}';
$string['footer_image_hint'] = 'Le immagini incollate non sono supportate. Incorpora loghi tramite HTML con un URL di immagine pubblico (ad esempio &lt;img src="https://…"&gt;).';
$string['footer_none'] = '— Nessun piè di pagina —';
$string['footer_none_defined'] = 'Nessun piè di pagina ancora definito.';
$string['footer_created'] = 'Piè di pagina salvato.';
$string['footer_updated'] = 'Piè di pagina aggiornato.';
$string['footer_deleted'] = 'Piè di pagina eliminato.';
$string['footer_delete_confirm'] = 'Eliminare questo piè di pagina?';
$string['optout_title'] = 'Cancellati dalla newsletter';
$string['optout_link'] = 'Cancellati dalla newsletter';
$string['optout_html'] = 'Do you no longer wish to receive information by e-mail? {$a}';
$string['optout_plain'] = 'Do you no longer wish to receive information by e-mail? {$a}';
$string['optout_followup'] = 'You can unsubscribe at any time with effect for the future.';
$string['optout_notice_html'] = 'You can unsubscribe at any time with effect for the future.<br />If you have any questions, please contact {$a}.';
$string['optout_notice_plain'] = 'You can unsubscribe at any time with effect for the future.
If you have any questions, please contact {$a}.';
$string['optout_success'] = 'La tua iscrizione è stata annullata.';
$string['optout_already'] = 'Hai già annullato l\'iscrizione.';
$string['optout_invalid'] = 'Link per annullare l\'iscrizione non valido.';
$string['email_delivery_heading'] = 'Consegna della posta elettronica';
$string['email_delivery_intro'] = 'Switch principale per tutte le e-mail in uscita da questo plugin (newsletter manuale, mail di prova e digest settimanale). Disabilitare sui sistemi di test con dati utente con mirroring.';
$string['email_delivery_enabled'] = 'Abilita la consegna della posta elettronica';
$string['email_delivery_enabled_desc'] = 'Se disabilitato, non vengono inviate e-mail di newsletter, nemmeno tramite cron. La composizione e la digestione rimangono utilizzabili altrimenti.';
$string['email_delivery_disabled'] = 'La consegna delle email è disabilitata nelle impostazioni del plugin.';
$string['digest_settings_heading'] = 'Raccolta settimanale dei "nuovi contenuti".';
$string['digest_settings_intro'] = 'Invia automaticamente una panoramica dei nuovi corsi, forum e post del forum (visibile in tutto il sito).';
$string['digest_enabled'] = 'Abilita il digest settimanale automatico';
$string['digest_enabled_desc'] = 'Il cron del server deve essere in esecuzione. L\'attività pianificata viene eseguita ogni ora; la posta viene inviata solo nel giorno della settimana configurato all\'ora configurata (fuso orario del server) quando esiste nuovo contenuto.';
$string['digest_status_heading'] = 'Stato del digest';
$string['digest_status_desc'] = 'Ultima esecuzione digest (timestamp utilizzato per trovare nuovi contenuti da allora): {$a}. Nel registro delle attività, "riuscito" significa solo che l\'attività è stata completata senza errori, non che le e-mail sono state inviate. Vedi l\'output cron (mtrace) per i dettagli.';
$string['digest_last_run_never'] = 'Mai';
$string['digest_day'] = 'Giorno feriale';
$string['digest_hour'] = 'Tempo';
$string['mail_sender_fallback'] = 'Piattaforma di apprendimento Moodle';
$string['digest_subject'] = 'Modello oggetto';
$string['digest_subject_desc'] = 'Default: “New content on {sitename}”. {sitename} is the website display name (setting above). You can override this freely.';
$string['digest_footer'] = 'Piè di pagina per il riassunto';
$string['digest_filter_desc'] = 'Facoltativo: stessa logica della newsletter manuale.';
$string['digest_heading'] = 'Nuovi contenuti';
$string['digest_intro_html'] = '<p>Ecco i nuovi articoli della scorsa settimana:</p>';
$string['digest_intro_plain'] = 'Ecco le novità della scorsa settimana:';
$string['digest_new_courses'] = 'Nuovi corsi';
$string['digest_new_forums'] = 'Nuovi forum';
$string['digest_new_posts'] = 'Nuovi post sul forum';
$string['digest_type_course'] = 'Course';
$string['digest_type_forum'] = 'Forum';
$string['digest_type_forum_post'] = 'Forum post';
$string['digest_type_event'] = 'Event';
$string['task_weekly_digest'] = 'Newsletter: sintesi settimanale';
$string['task_send_batch'] = 'Newsletter: inviare batch';
$string['digest_subject_default'] = 'Nuovi contenuti su {sitename}';
$string['digest_diag_email_disabled'] = 'La consegna delle email è disabilitata nelle impostazioni del plugin (email_delivery_enabled).';
$string['digest_diag_digest_disabled'] = 'Il digest settimanale è disabilitato nelle impostazioni (digest_enabled).';
$string['digest_diag_timezone'] = 'Fuso orario: {$a}';
$string['digest_diag_now'] = 'Ora: wday={$a->wday}, ora={$a->hour} | Configurato: wday={$a->configuredwday}, ora={$a->configuredhour}';
$string['digest_diag_wrong_schedule'] = 'Non nello slot di invio configurato (l\'attività viene eseguita ogni ora, invia solo nello slot configurato).';
$string['digest_diag_schedule_tip'] = 'Suggerimento: imposta digest_hour sull\'ora corrente o utilizza la CLI con --force.';
$string['digest_diag_noemailever'] = 'CFG->noemailever è abilitato: Moodle non invierà alcuna e-mail.';
$string['digest_diag_last_run'] = 'Ultima esecuzione digest (da): {$a}';
$string['digest_diag_new_courses'] = 'Nuovi corsi: {$a}';
$string['digest_diag_new_forums'] = 'Nuovi forum: {$a}';
$string['digest_diag_new_posts'] = 'Nuovi post del forum: {$a}';
$string['digest_diag_new_termine'] = 'Nuovi eventi (ZSK Termine, Pro): {$a->count}{$a->suffix}';
$string['digest_diag_termine_nopro'] = '[Licenza Pro o plug-in mancanti]';
$string['digest_diag_no_content'] = 'Nessun nuovo contenuto dall\'ultima esecuzione: nessun invio.';
$string['digest_diag_lastrun_updated'] = 'lastrun è stato aggiornato (come nell\'attività normale).';
$string['digest_diag_include_filter'] = 'Includi filtro attivo: {$a}';
$string['digest_diag_exclude_filter'] = 'Filtro di esclusione attivo: {$a}';
$string['digest_diag_recipients'] = 'Destinatari dopo il filtro: {$a}';
$string['digest_diag_no_recipients'] = 'No recipients (filter, missing opt-in or opt-out).';
$string['digest_diag_dryrun'] = 'Prova di funzionamento: l\'invio avverrebbe ora.';
$string['digest_diag_queued'] = 'In coda: destinatari {$a->count} (ID registro invii {$a->logid}).';
$string['digest_diag_run_cron'] = 'Quindi esegui php admin/cli/cron.php (send_batch).';
$string['digest_cli_help_heading'] = 'Diagnostica digest per local_zsk_local_newsletter';
$string['digest_cli_usage'] = 'php local/zsk_local_newsletter/cli/digest_debug.php Diagnosi (nessun invio)';
$string['digest_cli_usage_force'] = 'php local/zsk_local_newsletter/cli/digest_debug.php --force Diagnose, ignora la fascia oraria';
$string['digest_cli_usage_send'] = 'php local/zsk_local_newsletter/cli/digest_debug.php --send Queue digest';
$string['digest_cli_usage_send_force'] = 'php local/zsk_local_newsletter/cli/digest_debug.php --force --send';
$string['digest_cli_run_cron_after'] = 'Quindi: php admin/cli/cron.php';
$string['digest_cli_heading'] = 'Diagnostica della raccolta di newsletter';
$string['digest_cli_result'] = 'Risultato: motivo={$a->reason}, successo={$a->success}';
$string['digest_cli_running_cron'] = 'Esecuzione di cron.php…';
$string['privacy:metadata'] = 'Il plug-in per newsletter memorizza i record di rinuncia alla newsletter, le liste consentite di accesso e i registri di invio che potrebbero contenere dati personali.';
$string['privacy:metadata:userid'] = 'L\'ID dell\'utente.';
$string['privacy:metadata:timecreated'] = 'L\'ora in cui è stato creato il record.';
$string['privacy:metadata:optout'] = 'Utenti che hanno annullato l\'iscrizione alle newsletter.';
$string['privacy:metadata:allownav'] = 'Utenti abilitati a vedere la voce di navigazione della newsletter.';
$string['privacy:metadata:allowsend'] = 'Utenti autorizzati a comporre e inviare newsletter.';
$string['privacy:metadata:sendlog'] = 'Voci di registro per gli invii di newsletter avviati dagli amministratori.';
$string['privacy:metadata:senderid'] = 'L\'utente che ha messo in coda l\'invio della newsletter.';
$string['privacy:metadata:subject'] = 'L\'oggetto della newsletter inviata.';
$string['privacy:metadata:sendtype'] = 'Se l\'invio è stato manuale o digest.';
$string['privacy:metadata:recipientcount'] = 'Il numero di destinatari nel batch di invio.';
$string['privacy:metadata:timesent'] = 'L\'ora in cui l\'invio è stato messo in coda.';
$string['privacy:export:navigationallowlist'] = 'Inserito nella lista consentita per la navigazione della newsletter.';
$string['privacy:export:sendallowlist'] = 'Elencato nella lista consentita per l\'invio della newsletter.';

$string['optin_required'] = 'Newsletter delivery requires an explicit opt-in.';
$string['subscribe_title'] = 'Newsletter subscription';
$string['subscribe_intro'] = 'Choose whether you want to receive newsletters and digests from this site.';
$string['subscribe_status_optedin'] = 'You are subscribed (opted in).';
$string['subscribe_status_optedout'] = 'You are unsubscribed (opted out).';
$string['subscribe_status_none'] = 'You have not chosen yet. You will not receive newsletters until you opt in.';
$string['subscribe_optin_button'] = 'Opt in / subscribe';
$string['subscribe_optout_button'] = 'Unsubscribe';
$string['subscribe_optin_success'] = 'You have opted in to newsletters.';
$string['subscribe_optout_success'] = 'You have opted out of newsletters.';
$string['consent_settings_heading'] = 'Consent popup';
$string['consent_settings_intro'] = 'The popup uses the website display name and the privacy policy URL. If either is empty, the popup shows a hint with the navigation path to that setting.';
$string['consent_website_name'] = 'Website display name';
$string['consent_website_name_desc'] = 'Used in the popup and subscription page wherever the website name appears, and as the sender display name for newsletters/digests (for example "Sample Learning Platform").';
$string['consent_contact_email'] = 'Contact e-mail';
$string['consent_contact_email_desc'] = 'Inserted in the newsletter/digest footer (“If you have any questions, please contact …”).';
$string['consent_privacy_url'] = 'Privacy policy URL';
$string['consent_privacy_url_desc'] = 'Full URL; the word "privacy policy" in the popup links here.';
$string['consent_text_version'] = 'Consent text version';
$string['consent_text_version_desc'] = 'Version number of the current consent wording (e.g. 1, 1.1, 2025-09-04). Increase it whenever the popup/profile wording changes. On opt-in, the version and the shown text are stored immutably.';
$string['consent_settings_path_sitename'] = 'Site administration → ZSK Newsletter → Website display name';
$string['consent_settings_path_privacy'] = 'Site administration → ZSK Newsletter → Privacy policy URL';

$string['consent_popup_title'] = 'Stay up to date';
$string['consent_popup_lead'] = 'Would you like to be informed by e-mail about new or updated training content on the learning platform and about training events of {$a} and its cooperation partners?';
$string['consent_popup_doi'] = 'Subscription is voluntary. It uses double opt-in: after you click "Yes, keep me informed" you will receive an e-mail with a confirmation link. You are only subscribed after you click that link.';
$string['consent_popup_revoke'] = 'You can use the learning platform of {$a} without the newsletter and withdraw your consent at any time in your profile under "Newsletter preferences" or via the unsubscribe link in every e-mail.';
$string['consent_popup_sitename_missing'] = 'Enter your website display name under {$a}!';
$string['consent_popup_privacy_before'] = 'Find out more in the';
$string['consent_popup_privacy_after'] = '.';
$string['consent_popup_privacy_link'] = 'privacy policy';
$string['consent_popup_privacy_missing'] = 'Enter the link to your privacy policy under {$a}!';
$string['consent_popup_accept'] = 'Yes, keep me informed';
$string['consent_popup_later'] = 'Later';
$string['consent_popup_decline'] = 'No thanks';
$string['consent_popup_optin_done'] = 'Please confirm the subscription via the link in the e-mail.';
$string['consent_popup_optout_done'] = 'You will not receive newsletters.';
$string['consent_popup_dismissed'] = 'You can decide later. You will be asked again at your next login.';

$string['privacy:metadata:source'] = 'How the opt-in was recorded (popup, subscribe page, admin or other).';
$string['privacy:metadata:consent_version'] = 'Version number of the consent text at the time of agreement.';
$string['privacy:metadata:consent_text'] = 'Wording of the consent text at the time of agreement.';
$string['privacy:metadata:consent_lang'] = 'Interface language at the time of agreement.';
$string['privacy:metadata:optin'] = 'Users who opted in to receive newsletters.';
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
$string['manage_recipients_col_consent'] = 'Consent text';
$string['manage_recipients_col_optout'] = 'Opt-out';
$string['manage_recipients_consent_version'] = 'Version {$a}';
$string['manage_recipients_consent_no_version'] = 'No version number';
$string['manage_recipients_consent_lang'] = 'Language {$a}';
$string['manage_recipients_consent_unknown'] = 'No snapshot (legacy opt-in)';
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
$string['privacy:metadata:blocked'] = 'Users blocked from newsletters by an administrator.';
$string['privacy:metadata:usermodified'] = 'The administrator who last changed the record.';

$string['menu_design'] = 'Newsletter templates';
$string['menu_design_digest'] = 'Digest templates';
$string['design_digest_intro'] = 'Themes and a drag-and-drop builder for the automatic weekly digest. Digest content replaces {body}; the digest heading replaces {headline}. One theme is active as the default.';
$string['design_digest_preview_headline'] = 'New content';
$string['design_digest_preview_body'] = '<p>Here is what was new last week:</p><ul><li>Sample course</li><li>Sample forum post</li></ul>';
$string['theme_preset_classic'] = 'Classic';
$string['theme_preset_blue'] = 'Blue compact';
$string['theme_preset_fresh'] = 'Fresh green';
$string['compose_intro'] = 'Subject, headline and body are inserted into the design mask. HTML is optional; images can be uploaded in the editor.';
$string['compose_headline'] = 'Headline';
$string['compose_headline_help'] = 'Inserted at {headline} in the design mask.';
$string['compose_body_help'] = 'Plain text is enough. Formatting and image upload are optional. Content replaces {body} in the design mask. Images are served as public pluginfile URLs in the e-mail (no CID).';
$string['compose_preview'] = 'Preview';
$string['compose_preview_heading'] = 'E-mail preview (with design mask)';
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
$string['design_preview'] = 'Live preview';
$string['design_preview_headline'] = 'Sample headline';
$string['design_preview_body'] = '<p>This is sample newsletter body text.</p>';
$string['privacy:metadata:messagefiles'] = 'Images from newsletter content and optionally the design logo (site-wide, public for e-mail clients).';
