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
$string['zsk_local_newsletter:view'] = 'Voir la zone newsletter';
$string['zsk_local_newsletter:send'] = 'Rédiger et envoyer des newsletters';
$string['zsk_local_newsletter:manage'] = 'Gérer l\'accès et les paramètres de la newsletter';
$string['shownavigation'] = 'Afficher l\'entrée de navigation';
$string['shownavigation_desc'] = 'Affiche un lien dans la barre de navigation supérieure pour les utilisateurs autorisés (comme Statistiques et rapports).';
$string['accessmode_nav'] = 'Navigation : contrôle d\'accès';
$string['accessmode_nav_desc'] = 'Qui peut voir l’entrée du menu et l’aperçu.';
$string['accessmode_send'] = 'Envoi : contrôle d\'accès';
$string['accessmode_send_desc'] = 'Qui peut rédiger et envoyer des newsletters.';
$string['accessmode_allowlist'] = 'Utilisateurs autorisés uniquement (recommandé)';
$string['accessmode_capability'] = 'Utilisateurs et rôles autorisés sur liste autorisée';
$string['manageaccess'] = 'Gérer l\'accès à la newsletter';
$string['manageaccess_intro'] = 'Définissez séparément qui voit l\'entrée de menu et qui peut envoyer des newsletters. Les administrateurs de sites ont toujours les deux.';
$string['manageaccess_saved'] = 'Les listes d\'accès ont été enregistrées.';
$string['manageaccess_tables_missing'] = 'Les tables de base de données pour la gestion des accès sont manquantes. Veuillez exécuter la mise à niveau du plugin.';
$string['manageaccess_run_upgrade'] = 'Aller à la mise à niveau du plugin';
$string['manageaccess_nav_heading'] = 'Navigation visible';
$string['manageaccess_nav_desc'] = 'Ces utilisateurs voient l\'entrée « Newsletter » dans la navigation supérieure et peuvent ouvrir l\'aperçu/l\'aide.';
$string['manageaccess_send_heading'] = 'Envoyer des newsletters';
$string['manageaccess_send_desc'] = 'Ces utilisateurs peuvent rédiger des newsletters, gérer des pieds de page et envoyer des mailings.';
$string['allownavusers'] = 'Utilisateurs autorisés (navigation)';
$string['allownavusers_help'] = 'Accès à l\'entrée du menu et à l\'aperçu. Les administrateurs du site sont toujours autorisés.';
$string['allowsendusers'] = 'Utilisateurs autorisés (envoi)';
$string['allowsendusers_help'] = 'Autorisation de rédiger et d\'envoyer des newsletters. Les administrateurs du site sont toujours autorisés.';
$string['nopermissionview'] = 'Vous n\'êtes pas autorisé à consulter la zone newsletter.';
$string['nopermissionsend'] = 'Vous n\'êtes pas autorisé à envoyer des newsletters.';
$string['nopermissionmanage'] = 'Vous n\'êtes pas autorisé à gérer l\'accès à la newsletter.';
$string['menu_overview'] = 'Aperçu';
$string['settings_access_heading'] = 'Navigation et accès';
$string['settings_access_intro'] = 'Contrôle l’entrée de navigation supérieure et les règles d’accès. Voir Gérer l\'accès à la newsletter pour plus de détails.';
$string['index_intro'] = 'Newsletters manuelles et résumé hebdomadaire « Nouveau contenu » pour tous les utilisateurs du système (opt-in required).';
$string['menu_compose'] = 'Rédiger une newsletter';
$string['menu_footers'] = 'Gérer les pieds de page des e-mails';
$string['menu_settings'] = 'Paramètres (résumé)';
$string['menu_help'] = 'Guide de l\'administrateur';

$string['help_link_installation'] = 'Installation et paramètres';
$string['help_link_user'] = 'Guide des destinataires';
$string['help_link_admin'] = 'Guide administrateur';
$string['help_title'] = 'Newsletter – aide administrateur';
$string['help_title_installation'] = 'Newsletter – installation et paramètres';
$string['help_title_user'] = 'Newsletter – guide des destinataires';
$string['help_notfound'] = 'La documentation n\'a pas pu être chargée.';
$string['back'] = 'Dos';
$string['compose_title'] = 'Rédiger une newsletter';
$string['compose_subject'] = 'Sujet';
$string['compose_body'] = 'Message';
$string['compose_footer'] = 'Insérer un pied de page';
$string['compose_preview_count'] = 'Compter les destinataires';
$string['compose_test_send'] = 'Envoyez-moi le test';
$string['compose_test_subject_prefix'] = '[Test]';
$string['compose_test_sent'] = 'L\'e-mail de test a été envoyé à {$a}.';
$string['compose_test_failed'] = 'L\'e-mail de test n\'a pas pu être envoyé. Vérifiez les paramètres SMTP.';
$string['compose_send'] = 'Envoyer la newsletter';
$string['compose_recipient_count'] = '{$a} recipients will receive this message (after filters, opt-in and opt-out).';
$string['compose_no_recipients'] = 'Aucun destinataire ne correspond aux filtres sélectionnés.';
$string['compose_queued'] = 'L\'envoi aux destinataires {$a} a été mis en file d\'attente.';
$string['filter_heading'] = 'Filtres de destinataires (e-mail)';
$string['filter_help'] = 'Un motif par ligne. Inclure : OU (au moins une correspondance). Excluez d’abord, puis incluez. Inclure vide = tout (après exclure).';
$string['filter_include'] = 'Inclure (l\'e-mail contient …)';
$string['filter_exclude'] = 'Exclure (l\'e-mail contient …)';
$string['footers_title'] = 'Pieds de page des e-mails';
$string['footer_list'] = 'Pieds de page existants';
$string['footer_add'] = 'Ajouter/modifier un pied de page';
$string['footer_name'] = 'Nom';
$string['footer_body'] = 'Pied de page (HTML)';
$string['footer_body_plain'] = 'Pied de page (texte brut, facultatif)';
$string['footer_placeholders'] = 'Espaces réservés : {sitename}, {siteurl}';
$string['footer_image_hint'] = 'Les images collées ne sont pas prises en charge. Intégrez des logos via HTML avec une URL d\'image publique (par exemple &lt;img src="https://…"&gt;).';
$string['footer_none'] = '— Pas de pied de page —';
$string['footer_none_defined'] = 'Aucun pied de page défini pour l\'instant.';
$string['footer_created'] = 'Pied de page enregistré.';
$string['footer_updated'] = 'Pied de page mis à jour.';
$string['footer_deleted'] = 'Pied de page supprimé.';
$string['footer_delete_confirm'] = 'Supprimer ce pied de page ?';
$string['optout_title'] = 'Se désabonner de la newsletter';
$string['optout_link'] = 'Se désabonner de la newsletter';
$string['optout_html'] = 'Do you no longer wish to receive information by e-mail? {$a}';
$string['optout_plain'] = 'Do you no longer wish to receive information by e-mail? {$a}';
$string['optout_followup'] = 'You can unsubscribe at any time with effect for the future.';
$string['optout_notice_html'] = 'You can unsubscribe at any time with effect for the future.<br />If you have any questions, please contact {$a}.';
$string['optout_notice_plain'] = 'You can unsubscribe at any time with effect for the future.
If you have any questions, please contact {$a}.';
$string['optout_success'] = 'Vous avez été désabonné.';
$string['optout_already'] = 'Vous êtes déjà désabonné.';
$string['optout_invalid'] = 'Lien de désabonnement invalide.';
$string['email_delivery_heading'] = 'Envoi par e-mail';
$string['email_delivery_intro'] = 'Commutateur principal pour tous les e-mails sortants de ce plugin (newsletter manuelle, courrier test et résumé hebdomadaire). Désactivez-le sur les systèmes de test avec des données utilisateur en miroir.';
$string['email_delivery_enabled'] = 'Activer la livraison des e-mails';
$string['email_delivery_enabled_desc'] = 'Lorsqu\'il est désactivé, aucun e-mail de newsletter n\'est envoyé, y compris via cron. Composer et digérer restent utilisables autrement.';
$string['email_delivery_disabled'] = 'La livraison des e-mails est désactivée dans les paramètres du plugin.';
$string['digest_settings_heading'] = 'Résumé hebdomadaire « Nouveau contenu »';
$string['digest_settings_intro'] = 'Envoie automatiquement un aperçu des nouveaux cours, forums et messages de forum (visible sur tout le site).';
$string['digest_enabled'] = 'Activer le résumé hebdomadaire automatique';
$string['digest_enabled_desc'] = 'Le cron du serveur doit être en cours d\'exécution. La tâche planifiée s\'exécute toutes les heures ; le courrier est envoyé uniquement le jour de la semaine configuré à l\'heure configurée (fuseau horaire du serveur) lorsqu\'un nouveau contenu existe.';
$string['digest_status_heading'] = 'Statut du résumé';
$string['digest_status_desc'] = 'Dernière exécution du résumé (horodatage utilisé pour rechercher du nouveau contenu depuis) : {$a}. Dans le journal des tâches, « réussi » signifie uniquement que la tâche s\'est terminée sans erreur – et non que des e-mails ont été envoyés. Voir la sortie cron (mtrace) pour plus de détails.';
$string['digest_last_run_never'] = 'jamais';
$string['digest_day'] = 'Jour de la semaine';
$string['digest_hour'] = 'Temps';
$string['mail_sender_fallback'] = 'Plateforme d\'apprentissage Moodle';
$string['digest_subject'] = 'Modèle de sujet';
$string['digest_subject_desc'] = 'Default: “New content on {sitename}”. {sitename} is the website display name (setting above). You can override this freely.';
$string['digest_footer'] = 'Pied de page du résumé';
$string['digest_filter_desc'] = 'Facultatif – même logique que la newsletter manuelle.';
$string['digest_heading'] = 'Nouveau contenu';
$string['digest_intro_html'] = '<p>Voici les nouveautés de la semaine dernière :</p>';
$string['digest_intro_plain'] = 'Voici les nouveautés de la semaine dernière :';
$string['digest_new_courses'] = 'Nouveaux cours';
$string['digest_new_forums'] = 'Nouveaux forums';
$string['digest_new_posts'] = 'Nouveaux messages sur le forum';
$string['digest_type_course'] = 'Course';
$string['digest_type_forum'] = 'Forum';
$string['digest_type_forum_post'] = 'Forum post';
$string['digest_type_event'] = 'Event';
$string['task_weekly_digest'] = 'Newsletter : résumé hebdomadaire';
$string['task_send_batch'] = 'Newsletter : envoyer un lot';
$string['digest_subject_default'] = 'Nouveau contenu sur {sitename}';
$string['digest_diag_email_disabled'] = 'La livraison des e-mails est désactivée dans les paramètres du plugin (email_delivery_enabled).';
$string['digest_diag_digest_disabled'] = 'Le résumé hebdomadaire est désactivé dans les paramètres (digest_enabled).';
$string['digest_diag_timezone'] = 'Fuseau horaire : {$a}';
$string['digest_diag_now'] = 'Maintenant : wday={$a->wday}, hour={$a->hour} | Configuré : wday={$a->configuredwday}, hour={$a->configuredhour}';
$string['digest_diag_wrong_schedule'] = 'Pas l\'emplacement d\'envoi configuré (la tâche s\'exécute toutes les heures, envoie uniquement dans l\'emplacement configuré).';
$string['digest_diag_schedule_tip'] = 'Astuce : définissez digest_hour sur l\'heure actuelle ou utilisez la CLI avec --force.';
$string['digest_diag_noemailever'] = 'CFG->noemailever est activé – Moodle n\'enverra aucun e-mail.';
$string['digest_diag_last_run'] = 'Dernière exécution du résumé (depuis) : {$a}';
$string['digest_diag_new_courses'] = 'Nouveaux cours : {$a}';
$string['digest_diag_new_forums'] = 'Nouveaux forums : {$a}';
$string['digest_diag_new_posts'] = 'Nouveaux messages sur le forum : {$a}';
$string['digest_diag_new_termine'] = 'Nouveaux événements (ZSK Termine, Pro) : {$a->count}{$a->suffix}';
$string['digest_diag_termine_nopro'] = '[Licence Pro ou plugin manquant]';
$string['digest_diag_no_content'] = 'Aucun nouveau contenu depuis la dernière exécution – aucun envoi.';
$string['digest_diag_lastrun_updated'] = 'lastrun a été mis à jour (comme dans la tâche normale).';
$string['digest_diag_include_filter'] = 'Inclure le filtre actif : {$a}';
$string['digest_diag_exclude_filter'] = 'Exclure le filtre actif : {$a}';
$string['digest_diag_recipients'] = 'Destinataires après filtre : {$a}';
$string['digest_diag_no_recipients'] = 'No recipients (filter, missing opt-in or opt-out).';
$string['digest_diag_dryrun'] = 'Essai à sec : l\'envoi aurait lieu maintenant.';
$string['digest_diag_queued'] = 'En file d\'attente : destinataires {$a->count} (identifiant du journal d\'envoi {$a->logid}).';
$string['digest_diag_run_cron'] = 'Ensuite, exécutez php admin/cli/cron.php (send_batch).';
$string['digest_cli_help_heading'] = 'Diagnostics Digest pour local_zsk_local_newsletter';
$string['digest_cli_usage'] = 'php local/zsk_local_newsletter/cli/digest_debug.php Diagnostiquer (pas d\'envoi)';
$string['digest_cli_usage_force'] = 'php local/zsk_local_newsletter/cli/digest_debug.php --force Diagnostiquer, ignorer le créneau horaire';
$string['digest_cli_usage_send'] = 'php local/zsk_local_newsletter/cli/digest_debug.php --send Résumé de la file d\'attente';
$string['digest_cli_usage_send_force'] = 'php local/zsk_local_newsletter/cli/digest_debug.php --force --send';
$string['digest_cli_run_cron_after'] = 'Ensuite : php admin/cli/cron.php';
$string['digest_cli_heading'] = 'Diagnostics du résumé de la newsletter';
$string['digest_cli_result'] = 'Résultat : raison={$a->reason}, succès={$a->success}';
$string['digest_cli_running_cron'] = 'Exécution de cron.php…';
$string['privacy:metadata'] = 'Le plugin de newsletter stocke les enregistrements de désinscription de la newsletter, accède aux listes autorisées et envoie des journaux pouvant contenir des données personnelles.';
$string['privacy:metadata:userid'] = 'L\'identifiant de l\'utilisateur.';
$string['privacy:metadata:timecreated'] = 'Heure à laquelle l\'enregistrement a été créé.';
$string['privacy:metadata:optout'] = 'Utilisateurs qui se sont désabonnés des newsletters.';
$string['privacy:metadata:allownav'] = 'Les utilisateurs sont autorisés à voir l\'entrée de navigation de la newsletter.';
$string['privacy:metadata:allowsend'] = 'Les utilisateurs sont autorisés à rédiger et envoyer des newsletters.';
$string['privacy:metadata:sendlog'] = 'Entrées de journal pour les envois de newsletter initiés par les administrateurs.';
$string['privacy:metadata:senderid'] = 'L\'utilisateur qui a mis en file d\'attente l\'envoi de la newsletter.';
$string['privacy:metadata:subject'] = 'La ligne d\'objet de la newsletter envoyée.';
$string['privacy:metadata:sendtype'] = 'Si l\'envoi était manuel ou un résumé.';
$string['privacy:metadata:recipientcount'] = 'Le nombre de destinataires dans le lot d\'envoi.';
$string['privacy:metadata:timesent'] = 'Heure à laquelle l\'envoi a été mis en file d\'attente.';
$string['privacy:export:navigationallowlist'] = 'Répertorié sur la liste autorisée de navigation dans la newsletter.';
$string['privacy:export:sendallowlist'] = 'Répertorié sur la liste d\'autorisation d\'envoi de la newsletter.';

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
