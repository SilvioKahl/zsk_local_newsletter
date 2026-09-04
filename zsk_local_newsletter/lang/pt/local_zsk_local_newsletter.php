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

$string['pluginname'] = 'Boletim ZSK';
$string['admin_category'] = 'Boletim ZSK';
$string['zsk_local_newsletter:view'] = 'Ver área do boletim informativo';
$string['zsk_local_newsletter:send'] = 'Redija e envie boletins informativos';
$string['zsk_local_newsletter:manage'] = 'Gerenciar o acesso e as configurações do boletim informativo';
$string['shownavigation'] = 'Mostrar entrada de navegação';
$string['shownavigation_desc'] = 'Mostra um link na barra de navegação superior para usuários autorizados (como Estatísticas e Relatórios).';
$string['accessmode_nav'] = 'Navegação: controle de acesso';
$string['accessmode_nav_desc'] = 'Quem pode ver a entrada do menu e a visão geral.';
$string['accessmode_send'] = 'Envio: controle de acesso';
$string['accessmode_send_desc'] = 'Quem pode redigir e enviar newsletters.';
$string['accessmode_allowlist'] = 'Somente usuários permitidos (recomendado)';
$string['accessmode_capability'] = 'Usuários e funções permitidos com capacidade';
$string['manageaccess'] = 'Gerenciar o acesso ao boletim informativo';
$string['manageaccess_intro'] = 'Defina separadamente quem vê a entrada do menu e quem pode enviar newsletters. Os administradores do site sempre têm ambos.';
$string['manageaccess_saved'] = 'As listas de acesso foram salvas.';
$string['manageaccess_tables_missing'] = 'Faltam tabelas de banco de dados para gerenciamento de acesso. Execute a atualização do plugin.';
$string['manageaccess_run_upgrade'] = 'Vá para atualização do plugin';
$string['manageaccess_nav_heading'] = 'Navegação visível';
$string['manageaccess_nav_desc'] = 'Esses usuários veem a entrada “Newsletter” na navegação superior e podem abrir a visão geral/ajuda.';
$string['manageaccess_send_heading'] = 'Enviar boletins informativos';
$string['manageaccess_send_desc'] = 'Esses usuários podem redigir boletins informativos, gerenciar rodapés e enviar correspondências.';
$string['allownavusers'] = 'Usuários autorizados (navegação)';
$string['allownavusers_help'] = 'Acesso à entrada do menu e visão geral. Os administradores do site estão sempre autorizados.';
$string['allowsendusers'] = 'Usuários autorizados (envio)';
$string['allowsendusers_help'] = 'Permissão para redigir e enviar newsletters. Os administradores do site estão sempre autorizados.';
$string['nopermissionview'] = 'Você não tem permissão para visualizar a área do boletim informativo.';
$string['nopermissionsend'] = 'Você não tem permissão para enviar newsletters.';
$string['nopermissionmanage'] = 'Você não tem permissão para gerenciar o acesso ao boletim informativo.';
$string['menu_overview'] = 'Visão geral';
$string['settings_access_heading'] = 'Navegação e acesso';
$string['settings_access_intro'] = 'Controla a entrada de navegação superior e as regras de acesso. Consulte Gerenciar o acesso ao boletim informativo para obter detalhes.';
$string['index_intro'] = 'Boletins informativos manuais e resumo semanal de “Novo conteúdo” para todos os usuários do sistema (opt-in required).';
$string['menu_compose'] = 'Escrever boletim informativo';
$string['menu_footers'] = 'Gerenciar rodapés de e-mail';
$string['menu_settings'] = 'Configurações (resumo)';
$string['menu_help'] = 'Guia do administrador';

$string['help_link_installation'] = 'Instalação e configurações';
$string['help_link_user'] = 'Guia para destinatários';
$string['help_link_admin'] = 'Guia do administrador';
$string['help_title'] = 'Boletim informativo – ajuda do administrador';
$string['help_title_installation'] = 'Boletim informativo – instalação e configurações';
$string['help_title_user'] = 'Boletim informativo – guia para destinatários';
$string['help_notfound'] = 'Não foi possível carregar a documentação.';
$string['back'] = 'Voltar';
$string['compose_title'] = 'Escrever boletim informativo';
$string['compose_subject'] = 'Assunto';
$string['compose_body'] = 'Mensagem';
$string['compose_footer'] = 'Inserir rodapé';
$string['compose_preview_count'] = 'Contar destinatários';
$string['compose_test_send'] = 'Envie teste para mim';
$string['compose_test_subject_prefix'] = '[Teste]';
$string['compose_test_sent'] = 'O e-mail de teste foi enviado para {$a}.';
$string['compose_test_failed'] = 'Não foi possível enviar o e-mail de teste. Verifique as configurações de SMTP.';
$string['compose_send'] = 'Enviar boletim informativo';
$string['compose_recipient_count'] = '{$a} recipients will receive this message (after filters, opt-in and opt-out).';
$string['compose_no_recipients'] = 'Nenhum destinatário corresponde aos filtros selecionados.';
$string['compose_queued'] = 'O envio para destinatários {$a} foi colocado na fila.';
$string['filter_heading'] = 'Filtros de destinatário (e-mail)';
$string['filter_help'] = 'Um padrão por linha. Incluir: OR (pelo menos uma correspondência). Exclua primeiro e depois inclua. Incluir vazio = todos (após excluir).';
$string['filter_include'] = 'Incluir (o e-mail contém…)';
$string['filter_exclude'] = 'Excluir (o e-mail contém…)';
$string['footers_title'] = 'Rodapés de e-mail';
$string['footer_list'] = 'Rodapés existentes';
$string['footer_add'] = 'Adicionar/editar rodapé';
$string['footer_name'] = 'Nome';
$string['footer_body'] = 'Rodapé (HTML)';
$string['footer_body_plain'] = 'Rodapé (texto simples, opcional)';
$string['footer_placeholders'] = 'Espaços reservados: {sitename}, {siteurl}';
$string['footer_image_hint'] = 'Imagens coladas não são suportadas. Incorpore logotipos via HTML com um URL de imagem pública (por exemplo, &lt;img src="https://…"&gt;).';
$string['footer_none'] = '— Sem rodapé —';
$string['footer_none_defined'] = 'Nenhum rodapé definido ainda.';
$string['footer_created'] = 'Rodapé salvo.';
$string['footer_updated'] = 'Rodapé atualizado.';
$string['footer_deleted'] = 'Rodapé excluído.';
$string['footer_delete_confirm'] = 'Excluir este rodapé?';
$string['optout_title'] = 'Cancelar assinatura do boletim informativo';
$string['optout_link'] = 'Cancelar assinatura do boletim informativo';
$string['optout_html'] = 'Do you no longer wish to receive information by e-mail? {$a}';
$string['optout_plain'] = 'Do you no longer wish to receive information by e-mail? {$a}';
$string['optout_followup'] = 'You can unsubscribe at any time with effect for the future.';
$string['optout_notice_html'] = 'You can unsubscribe at any time with effect for the future.<br />If you have any questions, please contact {$a}.';
$string['optout_notice_plain'] = 'You can unsubscribe at any time with effect for the future.
If you have any questions, please contact {$a}.';
$string['optout_success'] = 'Sua inscrição foi cancelada.';
$string['optout_already'] = 'Você já cancelou a inscrição.';
$string['optout_invalid'] = 'Link de cancelamento de inscrição inválido.';
$string['email_delivery_heading'] = 'Entrega de e-mail';
$string['email_delivery_intro'] = 'Chave mestre para todos os e-mails enviados deste plugin (boletim informativo manual, e-mail de teste e resumo semanal). Desative em sistemas de teste com dados de usuário espelhados.';
$string['email_delivery_enabled'] = 'Habilitar entrega de e-mail';
$string['email_delivery_enabled_desc'] = 'Quando desativado, nenhum e-mail de boletim informativo é enviado – inclusive via cron. Compor e digerir permanecem utilizáveis ​​caso contrário.';
$string['email_delivery_disabled'] = 'A entrega de e-mail está desabilitada nas configurações do plugin.';
$string['digest_settings_heading'] = 'Resumo semanal de “Novo conteúdo”';
$string['digest_settings_intro'] = 'Envia automaticamente uma visão geral de novos cursos, fóruns e postagens em fóruns (visíveis em todo o site).';
$string['digest_enabled'] = 'Ativar resumo semanal automático';
$string['digest_enabled_desc'] = 'O cron do servidor deve estar em execução. A tarefa agendada é executada de hora em hora; o email é enviado somente no dia da semana configurado na hora configurada (fuso horário do servidor) quando existe novo conteúdo.';
$string['digest_status_heading'] = 'Status do resumo';
$string['digest_status_desc'] = 'Última execução de resumo (carimbo de data e hora usado para encontrar novo conteúdo desde então): {$a}. No registro de tarefas, “bem-sucedido” significa apenas que a tarefa foi concluída sem erros – e não que os e-mails foram enviados. Consulte a saída do cron (mtrace) para obter detalhes.';
$string['digest_last_run_never'] = 'nunca';
$string['digest_day'] = 'Dia da semana';
$string['digest_hour'] = 'Tempo';
$string['mail_sender_fallback'] = 'Plataforma de aprendizagem Moodle';
$string['digest_subject'] = 'Modelo de assunto';
$string['digest_subject_desc'] = 'Default: “New content on {sitename}”. {sitename} is the website display name (setting above). You can override this freely.';
$string['digest_footer'] = 'Rodapé para resumo';
$string['digest_filter_desc'] = 'Opcional – mesma lógica do boletim informativo manual.';
$string['digest_heading'] = 'Novo conteúdo';
$string['digest_intro_html'] = '<p>Aqui estão os novos itens da semana passada:</p>';
$string['digest_intro_plain'] = 'Aqui estão as novidades da semana passada:';
$string['digest_new_courses'] = 'Novos cursos';
$string['digest_new_forums'] = 'Novos fóruns';
$string['digest_new_posts'] = 'Novas postagens no fórum';
$string['digest_type_course'] = 'Course';
$string['digest_type_forum'] = 'Forum';
$string['digest_type_forum_post'] = 'Forum post';
$string['digest_type_event'] = 'Event';
$string['task_weekly_digest'] = 'Boletim informativo: resumo semanal';
$string['task_send_batch'] = 'Newsletter: enviar lote';
$string['digest_subject_default'] = 'Novo conteúdo em {sitename}';
$string['digest_diag_email_disabled'] = 'A entrega de e-mail está desabilitada nas configurações do plugin (email_delivery_enabled).';
$string['digest_diag_digest_disabled'] = 'O resumo semanal está desabilitado nas configurações (digest_enabled).';
$string['digest_diag_timezone'] = 'Fuso horário: {$a}';
$string['digest_diag_now'] = 'Agora: dia={$a->wday}, hora={$a->hour} | Configurado: dia={$a->configuredwday}, hora={$a->configuredhour}';
$string['digest_diag_wrong_schedule'] = 'Não é o slot de envio configurado (a tarefa é executada de hora em hora, envia apenas no slot configurado).';
$string['digest_diag_schedule_tip'] = 'Dica: defina digest_hour como a hora atual ou use a CLI com --force.';
$string['digest_diag_noemailever'] = 'CFG->noemailever está habilitado – o Moodle não enviará nenhum e-mail.';
$string['digest_diag_last_run'] = 'Última execução de resumo (desde): {$a}';
$string['digest_diag_new_courses'] = 'Novos cursos: {$a}';
$string['digest_diag_new_forums'] = 'Novos fóruns: {$a}';
$string['digest_diag_new_posts'] = 'Novas postagens no fórum: {$a}';
$string['digest_diag_new_termine'] = 'Novos eventos (ZSK Termine, Pro): {$a->count}{$a->suffix}';
$string['digest_diag_termine_nopro'] = '[Licença Pro ou plugin ausente]';
$string['digest_diag_no_content'] = 'Nenhum conteúdo novo desde a última execução – nenhum envio.';
$string['digest_diag_lastrun_updated'] = 'lastrun foi atualizado (igual à tarefa normal).';
$string['digest_diag_include_filter'] = 'Incluir filtro ativo: {$a}';
$string['digest_diag_exclude_filter'] = 'Excluir filtro ativo: {$a}';
$string['digest_diag_recipients'] = 'Destinatários após filtro: {$a}';
$string['digest_diag_no_recipients'] = 'No recipients (filter, missing opt-in or opt-out).';
$string['digest_diag_dryrun'] = 'Teste: o envio aconteceria agora.';
$string['digest_diag_queued'] = 'Na fila: destinatários {$a->count} (id do sendlog {$a->logid}).';
$string['digest_diag_run_cron'] = 'Em seguida, execute php admin/cli/cron.php (send_batch).';
$string['digest_cli_help_heading'] = 'Diagnóstico resumido para local_zsk_local_newsletter';
$string['digest_cli_usage'] = 'php local/zsk_local_newsletter/cli/digest_debug.php Diagnosticar (sem envio)';
$string['digest_cli_usage_force'] = 'php local/zsk_local_newsletter/cli/digest_debug.php --force Diagnosticar, ignorar intervalo de tempo';
$string['digest_cli_usage_send'] = 'php local/zsk_local_newsletter/cli/digest_debug.php --send Resumo da fila';
$string['digest_cli_usage_send_force'] = 'php local/zsk_local_newsletter/cli/digest_debug.php --force --send';
$string['digest_cli_run_cron_after'] = 'Então: php admin/cli/cron.php';
$string['digest_cli_heading'] = 'Diagnóstico de resumo do boletim informativo';
$string['digest_cli_result'] = 'Resultado: motivo={$a->reason}, sucesso={$a->success}';
$string['digest_cli_running_cron'] = 'Executando cron.php…';
$string['privacy:metadata'] = 'O plug-in de boletim informativo armazena registros de cancelamento de boletim informativo, listas de permissões de acesso e registros de envio que podem conter dados pessoais.';
$string['privacy:metadata:userid'] = 'O ID do usuário.';
$string['privacy:metadata:timecreated'] = 'A hora em que o registro foi criado.';
$string['privacy:metadata:optout'] = 'Usuários que cancelaram a assinatura de boletins informativos.';
$string['privacy:metadata:allownav'] = 'Os usuários têm permissão para ver a entrada de navegação do boletim informativo.';
$string['privacy:metadata:allowsend'] = 'Os usuários têm permissão para redigir e enviar newsletters.';
$string['privacy:metadata:sendlog'] = 'Entradas de registro para envios de boletins informativos iniciados por administradores.';
$string['privacy:metadata:senderid'] = 'O usuário que colocou o envio do boletim informativo na fila.';
$string['privacy:metadata:subject'] = 'A linha de assunto do boletim informativo enviado.';
$string['privacy:metadata:sendtype'] = 'Se o envio foi manual ou um resumo.';
$string['privacy:metadata:recipientcount'] = 'O número de destinatários no lote de envio.';
$string['privacy:metadata:timesent'] = 'A hora em que o envio foi colocado na fila.';
$string['privacy:export:navigationallowlist'] = 'Listado na lista de permissões de navegação do boletim informativo.';
$string['privacy:export:sendallowlist'] = 'Listado na lista de permissões de envio do boletim informativo.';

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
