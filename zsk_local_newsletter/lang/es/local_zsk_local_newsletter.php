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

$string['pluginname'] = 'Boletín ZSK';
$string['admin_category'] = 'Boletín ZSK';
$string['zsk_local_newsletter:view'] = 'Ver área de newsletter';
$string['zsk_local_newsletter:send'] = 'Redactar y enviar boletines';
$string['zsk_local_newsletter:manage'] = 'Administrar el acceso y la configuración del boletín';
$string['shownavigation'] = 'Mostrar entrada de navegación';
$string['shownavigation_desc'] = 'Muestra un enlace en la barra de navegación superior para usuarios autorizados (como Estadísticas e informes).';
$string['accessmode_nav'] = 'Navegación: control de acceso';
$string['accessmode_nav_desc'] = 'Quién puede ver la entrada del menú y la descripción general.';
$string['accessmode_send'] = 'Envío: control de acceso';
$string['accessmode_send_desc'] = 'Quién podrá redactar y enviar newsletters.';
$string['accessmode_allowlist'] = 'Solo usuarios incluidos en la lista permitida (recomendado)';
$string['accessmode_capability'] = 'Usuarios y roles permitidos con capacidad';
$string['manageaccess'] = 'Administrar el acceso al boletín';
$string['manageaccess_intro'] = 'Establezca por separado quién ve la entrada del menú y quién puede enviar boletines. Los administradores del sitio siempre tienen ambos.';
$string['manageaccess_saved'] = 'Se han guardado las listas de acceso.';
$string['manageaccess_tables_missing'] = 'Faltan tablas de base de datos para la gestión de acceso. Ejecute la actualización del complemento.';
$string['manageaccess_run_upgrade'] = 'Ir a la actualización del complemento';
$string['manageaccess_nav_heading'] = 'Navegación visible';
$string['manageaccess_nav_desc'] = 'Estos usuarios ven la entrada "Boletín" en la navegación superior y pueden abrir descripción general/ayuda.';
$string['manageaccess_send_heading'] = 'Enviar boletines';
$string['manageaccess_send_desc'] = 'Estos usuarios pueden redactar boletines, administrar pies de página y enviar correos.';
$string['allownavusers'] = 'Usuarios autorizados (navegación)';
$string['allownavusers_help'] = 'Acceso a la entrada del menú y a la descripción general. Los administradores del sitio siempre están autorizados.';
$string['allowsendusers'] = 'Usuarios autorizados (enviando)';
$string['allowsendusers_help'] = 'Permiso para redactar y enviar boletines. Los administradores del sitio siempre están autorizados.';
$string['nopermissionview'] = 'No tiene permiso para ver el área del boletín.';
$string['nopermissionsend'] = 'No tiene permiso para enviar boletines.';
$string['nopermissionmanage'] = 'No tiene permiso para gestionar el acceso al boletín.';
$string['menu_overview'] = 'Descripción general';
$string['settings_access_heading'] = 'Navegación y acceso';
$string['settings_access_intro'] = 'Controla la entrada de navegación superior y las reglas de acceso. Consulte Administrar el acceso al boletín para obtener más detalles.';
$string['index_intro'] = 'Boletines informativos manuales y resumen semanal de “Contenido nuevo” para todos los usuarios del sistema (opt-in required).';
$string['menu_compose'] = 'Redactar boletín';
$string['menu_footers'] = 'Administrar pies de página de correo electrónico';
$string['menu_settings'] = 'Configuración (resumen)';
$string['menu_help'] = 'guía del administrador';

$string['help_link_installation'] = 'Instalación y configuración';
$string['help_link_user'] = 'Guía para destinatarios';
$string['help_link_admin'] = 'Guía del administrador';
$string['help_title'] = 'Boletín – ayuda para administradores';
$string['help_title_installation'] = 'Boletín – instalación y configuración';
$string['help_title_user'] = 'Boletín – guía para destinatarios';
$string['help_notfound'] = 'No se pudo cargar la documentación.';
$string['back'] = 'Atrás';
$string['compose_title'] = 'Redactar boletín';
$string['compose_subject'] = 'Sujeto';
$string['compose_body'] = 'Mensaje';
$string['compose_footer'] = 'Insertar pie de página';
$string['compose_preview_count'] = 'Contar destinatarios';
$string['compose_test_send'] = 'Envíame la prueba';
$string['compose_test_subject_prefix'] = '[Prueba]';
$string['compose_test_sent'] = 'El correo electrónico de prueba se envió a {$a}.';
$string['compose_test_failed'] = 'No se pudo enviar el correo electrónico de prueba. Verifique la configuración de SMTP.';
$string['compose_send'] = 'Enviar newsletter';
$string['compose_recipient_count'] = '{$a} recipients will receive this message (after filters, opt-in and opt-out).';
$string['compose_no_recipients'] = 'Ningún destinatario coincide con los filtros seleccionados.';
$string['compose_queued'] = 'El envío a destinatarios {$a} se ha puesto en cola.';
$string['filter_heading'] = 'Filtros de destinatarios (correo electrónico)';
$string['filter_help'] = 'Un patrón por línea. Incluir: O (al menos una coincidencia). Excluir primero y luego incluir. Incluye vacío = todo (después de excluir).';
$string['filter_include'] = 'Incluir (el correo electrónico contiene...)';
$string['filter_exclude'] = 'Excluir (el correo electrónico contiene...)';
$string['footers_title'] = 'Pies de página de correo electrónico';
$string['footer_list'] = 'Pies de página existentes';
$string['footer_add'] = 'Agregar/editar pie de página';
$string['footer_name'] = 'Nombre';
$string['footer_body'] = 'Pie de página (HTML)';
$string['footer_body_plain'] = 'Pie de página (texto sin formato, opcional)';
$string['footer_placeholders'] = 'Marcadores de posición: {nombre del sitio}, {siteurl}';
$string['footer_image_hint'] = 'No se admiten imágenes pegadas. Incruste logotipos a través de HTML con una URL de imagen pública (por ejemplo, &lt;img src="https://…"&gt;).';
$string['footer_none'] = '— Sin pie de página —';
$string['footer_none_defined'] = 'Aún no se han definido pies de página.';
$string['footer_created'] = 'Pie de página guardado.';
$string['footer_updated'] = 'Pie de página actualizado.';
$string['footer_deleted'] = 'Pie de página eliminado.';
$string['footer_delete_confirm'] = '¿Eliminar este pie de página?';
$string['optout_title'] = 'Darse de baja del boletín';
$string['optout_link'] = 'Darse de baja del boletín';
$string['optout_html'] = 'Do you no longer wish to receive information by e-mail? {$a}';
$string['optout_plain'] = 'Do you no longer wish to receive information by e-mail? {$a}';
$string['optout_followup'] = 'You can unsubscribe at any time with effect for the future.';
$string['optout_notice_html'] = 'You can unsubscribe at any time with effect for the future.<br />If you have any questions, please contact {$a}.';
$string['optout_notice_plain'] = 'You can unsubscribe at any time with effect for the future.
If you have any questions, please contact {$a}.';
$string['optout_success'] = 'Se te ha dado de baja.';
$string['optout_already'] = 'Ya estás dado de baja.';
$string['optout_invalid'] = 'Enlace para darse de baja no válido.';
$string['email_delivery_heading'] = 'Entrega de correo electrónico';
$string['email_delivery_intro'] = 'Cambio maestro para todos los correos electrónicos salientes de este complemento (boletín informativo manual, correo de prueba y resumen semanal). Deshabilite en sistemas de prueba con datos de usuario reflejados.';
$string['email_delivery_enabled'] = 'Habilitar la entrega de correo electrónico';
$string['email_delivery_enabled_desc'] = 'Cuando está deshabilitado, no se envían correos electrónicos con boletines informativos, ni siquiera a través de cron. De lo contrario, redactar y digerir siguen siendo utilizables.';
$string['email_delivery_disabled'] = 'La entrega de correo electrónico está deshabilitada en la configuración del complemento.';
$string['digest_settings_heading'] = 'Resumen semanal de "nuevo contenido"';
$string['digest_settings_intro'] = 'Envía automáticamente una descripción general de nuevos cursos, foros y publicaciones en foros (visibles en todo el sitio).';
$string['digest_enabled'] = 'Habilitar resumen semanal automático';
$string['digest_enabled_desc'] = 'El cron del servidor debe estar ejecutándose. La tarea programada se ejecuta cada hora; El correo se envía solo el día de la semana configurado a la hora configurada (zona horaria del servidor) cuando existe contenido nuevo.';
$string['digest_status_heading'] = 'Estado de resumen';
$string['digest_status_desc'] = 'Última ejecución del resumen (marca de tiempo utilizada para buscar contenido nuevo desde): {$a}. En el registro de tareas, "exitosa" sólo significa que la tarea finalizó sin errores, no que se enviaron correos electrónicos. Consulte la salida cron (mtrace) para obtener más detalles.';
$string['digest_last_run_never'] = 'nunca';
$string['digest_day'] = 'Día laborable';
$string['digest_hour'] = 'Tiempo';
$string['mail_sender_fallback'] = 'Plataforma de aprendizaje Moodle';
$string['digest_subject'] = 'plantilla de asunto';
$string['digest_subject_desc'] = 'Default: “New content on {sitename}”. {sitename} is the website display name (setting above). You can override this freely.';
$string['digest_footer'] = 'Pie de página para resumen';
$string['digest_filter_desc'] = 'Opcional: la misma lógica que el boletín manual.';
$string['digest_heading'] = 'Nuevo contenido';
$string['digest_intro_html'] = '<p>Aquí están los nuevos elementos de la semana pasada:</p>';
$string['digest_intro_plain'] = 'Aquí están los nuevos artículos de la semana pasada:';
$string['digest_new_courses'] = 'Nuevos cursos';
$string['digest_new_forums'] = 'Nuevos foros';
$string['digest_new_posts'] = 'Nuevas publicaciones en el foro';
$string['digest_type_course'] = 'Course';
$string['digest_type_forum'] = 'Forum';
$string['digest_type_forum_post'] = 'Forum post';
$string['digest_type_event'] = 'Event';
$string['task_weekly_digest'] = 'Boletín: resumen semanal';
$string['task_send_batch'] = 'Boletín: enviar lote';
$string['digest_subject_default'] = 'Nuevo contenido en {sitename}';
$string['digest_diag_email_disabled'] = 'La entrega de correo electrónico está deshabilitada en la configuración del complemento (email_delivery_enabled).';
$string['digest_diag_digest_disabled'] = 'El resumen semanal está deshabilitado en la configuración (digest_enabled).';
$string['digest_diag_timezone'] = 'Zona horaria: {$a}';
$string['digest_diag_now'] = 'Ahora: día={$a->wday}, hora={$a->hour} | Configurado: wday={$a->configuredwday}, hora={$a->configuredhour}';
$string['digest_diag_wrong_schedule'] = 'No es la ranura de envío configurada (la tarea se ejecuta cada hora, se envía solo en la ranura configurada).';
$string['digest_diag_schedule_tip'] = 'Consejo: configure digest_hour en la hora actual o use la CLI con --force.';
$string['digest_diag_noemailever'] = 'CFG->noemailever está habilitado: Moodle no enviará ningún correo electrónico.';
$string['digest_diag_last_run'] = 'Última ejecución de resumen (desde): {$a}';
$string['digest_diag_new_courses'] = 'Nuevos cursos: {$a}';
$string['digest_diag_new_forums'] = 'Nuevos foros: {$a}';
$string['digest_diag_new_posts'] = 'Nuevas publicaciones en el foro: {$a}';
$string['digest_diag_new_termine'] = 'Nuevos eventos (ZSK Termine, Pro): {$a->count}{$a->suffix}';
$string['digest_diag_termine_nopro'] = '[Falta la licencia Pro o el complemento]';
$string['digest_diag_no_content'] = 'No hay contenido nuevo desde la última ejecución, no se envía.';
$string['digest_diag_lastrun_updated'] = 'lastrun se actualizó (igual que en la tarea normal).';
$string['digest_diag_include_filter'] = 'Incluir filtro activo: {$a}';
$string['digest_diag_exclude_filter'] = 'Excluir filtro activo: {$a}';
$string['digest_diag_recipients'] = 'Destinatarios después del filtro: {$a}';
$string['digest_diag_no_recipients'] = 'No recipients (filter, missing opt-in or opt-out).';
$string['digest_diag_dryrun'] = 'Ejecución en seco: el envío se realizaría ahora.';
$string['digest_diag_queued'] = 'En cola: {$a->count} destinatarios (ID de registro de envío {$a->logid}).';
$string['digest_diag_run_cron'] = 'Luego ejecute php admin/cli/cron.php (send_batch).';
$string['digest_cli_help_heading'] = 'Diagnóstico resumido para local_zsk_local_newsletter';
$string['digest_cli_usage'] = 'php local/zsk_local_newsletter/cli/digest_debug.php Diagnóstico (sin envío)';
$string['digest_cli_usage_force'] = 'php local/zsk_local_newsletter/cli/digest_debug.php --force Diagnosticar, ignorar franja horaria';
$string['digest_cli_usage_send'] = 'php local/zsk_local_newsletter/cli/digest_debug.php --enviar resumen de cola';
$string['digest_cli_usage_send_force'] = 'php local/zsk_local_newsletter/cli/digest_debug.php --force --send';
$string['digest_cli_run_cron_after'] = 'Luego: php admin/cli/cron.php';
$string['digest_cli_heading'] = 'Diagnóstico de resumen del boletín';
$string['digest_cli_result'] = 'Resultado: motivo={$a->reason}, éxito={$a->success}';
$string['digest_cli_running_cron'] = 'Ejecutando cron.php…';
$string['privacy:metadata'] = 'El complemento del boletín almacena registros de exclusión voluntaria del boletín, listas de acceso permitido y registros de envío que pueden contener datos personales.';
$string['privacy:metadata:userid'] = 'La identificación del usuario.';
$string['privacy:metadata:timecreated'] = 'La hora en que se creó el registro.';
$string['privacy:metadata:optout'] = 'Usuarios que se dieron de baja de las newsletters.';
$string['privacy:metadata:allownav'] = 'Usuarios autorizados a ver la entrada de navegación del boletín.';
$string['privacy:metadata:allowsend'] = 'Usuarios autorizados a redactar y enviar boletines.';
$string['privacy:metadata:sendlog'] = 'Entradas de registro para envíos de boletines iniciados por los administradores.';
$string['privacy:metadata:senderid'] = 'El usuario que puso en cola el envío del boletín.';
$string['privacy:metadata:subject'] = 'La línea de asunto del boletín enviado.';
$string['privacy:metadata:sendtype'] = 'Si el envío fue manual o un resumen.';
$string['privacy:metadata:recipientcount'] = 'El número de destinatarios en el lote de envío.';
$string['privacy:metadata:timesent'] = 'La hora a la que el envío estuvo en cola.';
$string['privacy:export:navigationallowlist'] = 'Incluido en la lista de navegación permitida del boletín.';
$string['privacy:export:sendallowlist'] = 'Incluido en la lista de permitidos para enviar el boletín.';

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
