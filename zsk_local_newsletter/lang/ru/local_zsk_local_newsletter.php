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

$string['pluginname'] = 'Информационный бюллетень ЗСК';
$string['admin_category'] = 'Информационный бюллетень ЗСК';
$string['zsk_local_newsletter:view'] = 'Посмотреть раздел новостной рассылки';
$string['zsk_local_newsletter:send'] = 'Составляйте и отправляйте информационные бюллетени';
$string['zsk_local_newsletter:manage'] = 'Управление доступом к новостной рассылке и настройками';
$string['shownavigation'] = 'Показать навигационную запись';
$string['shownavigation_desc'] = 'Показывает ссылку в верхней панели навигации для авторизованных пользователей (например, «Статистика и отчеты»).';
$string['accessmode_nav'] = 'Навигация: контроль доступа';
$string['accessmode_nav_desc'] = 'Кто может видеть запись и обзор меню.';
$string['accessmode_send'] = 'Отправка: контроль доступа';
$string['accessmode_send_desc'] = 'Кто может составлять и отправлять информационные бюллетени.';
$string['accessmode_allowlist'] = 'Только пользователи из белого списка (рекомендуется)';
$string['accessmode_capability'] = 'Пользователи из белого списка и роли с возможностью';
$string['manageaccess'] = 'Управление доступом к новостной рассылке';
$string['manageaccess_intro'] = 'Установите отдельно, кто видит пункт меню и кто может отправлять информационные бюллетени. У администраторов сайта всегда есть и то, и другое.';
$string['manageaccess_saved'] = 'Списки доступа сохранены.';
$string['manageaccess_tables_missing'] = 'Таблицы базы данных для управления доступом отсутствуют. Пожалуйста, запустите обновление плагина.';
$string['manageaccess_run_upgrade'] = 'Перейти к обновлению плагина';
$string['manageaccess_nav_heading'] = 'Навигация видна';
$string['manageaccess_nav_desc'] = 'Эти пользователи видят запись «Информационный бюллетень» в верхней части навигации и могут открыть обзор/справку.';
$string['manageaccess_send_heading'] = 'Отправлять информационные бюллетени';
$string['manageaccess_send_desc'] = 'Эти пользователи могут составлять информационные бюллетени, управлять нижними колонтитулами и отправлять рассылки.';
$string['allownavusers'] = 'Авторизованные пользователи (навигация)';
$string['allownavusers_help'] = 'Доступ к входу в меню и обзору. Администраторы сайта всегда авторизованы.';
$string['allowsendusers'] = 'Авторизованные пользователи (отправка)';
$string['allowsendusers_help'] = 'Разрешение на составление и отправку информационных бюллетеней. Администраторы сайта всегда авторизованы.';
$string['nopermissionview'] = 'У вас нет разрешения на просмотр области информационного бюллетеня.';
$string['nopermissionsend'] = 'У вас нет разрешения на отправку информационных бюллетеней.';
$string['nopermissionmanage'] = 'У вас нет разрешения на управление доступом к новостной рассылке.';
$string['menu_overview'] = 'Обзор';
$string['settings_access_heading'] = 'Навигация и доступ';
$string['settings_access_intro'] = 'Управляет верхним входом навигации и правилами доступа. Подробности см. в разделе «Управление доступом к новостной рассылке».';
$string['index_intro'] = 'Ручная рассылка и еженедельный дайджест «Новый контент» для всех пользователей системы (opt-in required).';
$string['menu_compose'] = 'Написать информационный бюллетень';
$string['menu_footers'] = 'Управление нижними колонтитулами электронной почты';
$string['menu_settings'] = 'Настройки (дайджест)';
$string['menu_help'] = 'Руководство администратора';

$string['help_link_installation'] = 'Установка и настройки';
$string['help_link_user'] = 'Руководство для получателей';
$string['help_link_admin'] = 'Руководство администратора';
$string['help_title'] = 'Информационный бюллетень – помощь администратора';
$string['help_title_installation'] = 'Информационный бюллетень – установка и настройки';
$string['help_title_user'] = 'Информационный бюллетень – руководство для получателей';
$string['help_notfound'] = 'Не удалось загрузить документацию.';
$string['back'] = 'Назад';
$string['compose_title'] = 'Написать информационный бюллетень';
$string['compose_subject'] = 'Предмет';
$string['compose_body'] = 'Сообщение';
$string['compose_footer'] = 'Вставить нижний колонтитул';
$string['compose_preview_count'] = 'Подсчитайте получателей';
$string['compose_test_send'] = 'Отправьте мне тест';
$string['compose_test_subject_prefix'] = '[Тест]';
$string['compose_test_sent'] = 'Тестовое письмо было отправлено на адрес {$a}.';
$string['compose_test_failed'] = 'Не удалось отправить тестовое письмо. Проверьте настройки SMTP.';
$string['compose_send'] = 'Отправить информационный бюллетень';
$string['compose_recipient_count'] = '{$a} recipients will receive this message (after filters, opt-in and opt-out).';
$string['compose_no_recipients'] = 'Ни один получатель не соответствует выбранным фильтрам.';
$string['compose_queued'] = 'Отправка получателям {$a} поставлена ​​в очередь.';
$string['filter_heading'] = 'Фильтры получателей (электронная почта)';
$string['filter_help'] = 'Один шаблон в строке. Включить: ИЛИ (хотя бы одно совпадение). Сначала исключим, потом включим. Пустое включение = все (после исключения).';
$string['filter_include'] = 'Включить (электронное письмо содержит …)';
$string['filter_exclude'] = 'Исключить (электронное письмо содержит …)';
$string['footers_title'] = 'Нижние колонтитулы электронной почты';
$string['footer_list'] = 'Существующие нижние колонтитулы';
$string['footer_add'] = 'Добавить/изменить нижний колонтитул';
$string['footer_name'] = 'Имя';
$string['footer_body'] = 'Нижний колонтитул (HTML)';
$string['footer_body_plain'] = 'Нижний колонтитул (обычный текст, необязательно)';
$string['footer_placeholders'] = 'Заполнители: {sitename}, {siteurl}';
$string['footer_image_hint'] = 'Вставленные изображения не поддерживаются. Встраивайте логотипы через HTML с общедоступным URL-адресом изображения (например, &lt;img src="https://…"&gt;).';
$string['footer_none'] = '— Нет нижнего колонтитула —';
$string['footer_none_defined'] = 'Нижние колонтитулы еще не определены.';
$string['footer_created'] = 'Футер сохранен.';
$string['footer_updated'] = 'Футер обновлен.';
$string['footer_deleted'] = 'Нижний колонтитул удален.';
$string['footer_delete_confirm'] = 'Удалить этот нижний колонтитул?';
$string['optout_title'] = 'Отписаться от новостной рассылки';
$string['optout_link'] = 'Отписаться от новостной рассылки';
$string['optout_html'] = 'Do you no longer wish to receive information by e-mail? {$a}';
$string['optout_plain'] = 'Do you no longer wish to receive information by e-mail? {$a}';
$string['optout_followup'] = 'You can unsubscribe at any time with effect for the future.';
$string['optout_notice_html'] = 'You can unsubscribe at any time with effect for the future.<br />If you have any questions, please contact {$a}.';
$string['optout_notice_plain'] = 'You can unsubscribe at any time with effect for the future.
If you have any questions, please contact {$a}.';
$string['optout_success'] = 'Вы отписались.';
$string['optout_already'] = 'Вы уже отписались.';
$string['optout_invalid'] = 'Неверная ссылка для отказа от подписки.';
$string['email_delivery_heading'] = 'Доставка по электронной почте';
$string['email_delivery_intro'] = 'Главный переключатель для всех исходящих электронных писем из этого плагина (ручная рассылка, тестовая почта и еженедельный дайджест). Отключите в тестовых системах с зеркалированными пользовательскими данными.';
$string['email_delivery_enabled'] = 'Включить доставку электронной почты';
$string['email_delivery_enabled_desc'] = 'Если этот параметр отключен, электронные письма с информационными бюллетенями не отправляются, в том числе через cron. В противном случае Compose и Digest остаются пригодными для использования.';
$string['email_delivery_disabled'] = 'Доставка по электронной почте отключена в настройках плагина.';
$string['digest_settings_heading'] = 'Еженедельный дайджест «Новый контент»';
$string['digest_settings_intro'] = 'Автоматически отправляет обзор новых курсов, форумов и сообщений на форумах (видимых для всего сайта).';
$string['digest_enabled'] = 'Включить автоматический еженедельный дайджест';
$string['digest_enabled_desc'] = 'Сервер cron должен быть запущен. Запланированная задача выполняется каждый час; почта отправляется только в настроенный день недели в настроенный час (часовой пояс сервера), когда существует новый контент.';
$string['digest_status_heading'] = 'Статус дайджеста';
$string['digest_status_desc'] = 'Последний запуск дайджеста (с тех пор временная метка используется для поиска нового контента): {$a}. В журнале задач «успешно» означает только то, что задача завершилась без ошибок, а не то, что электронные письма были отправлены. Подробности смотрите в выводе cron (mtrace).';
$string['digest_last_run_never'] = 'никогда';
$string['digest_day'] = 'Будний день';
$string['digest_hour'] = 'Время';
$string['mail_sender_fallback'] = 'Платформа обучения Moodle';
$string['digest_subject'] = 'Шаблон темы';
$string['digest_subject_desc'] = 'Default: “New content on {sitename}”. {sitename} is the website display name (setting above). You can override this freely.';
$string['digest_footer'] = 'Нижний колонтитул дайджеста';
$string['digest_filter_desc'] = 'Необязательно – та же логика, что и в рассылке вручную.';
$string['digest_heading'] = 'Новый контент';
$string['digest_intro_html'] = '<p>Вот новинки за прошедшую неделю:</p>';
$string['digest_intro_plain'] = 'Вот новинки прошедшей недели:';
$string['digest_new_courses'] = 'Новые курсы';
$string['digest_new_forums'] = 'Новые форумы';
$string['digest_new_posts'] = 'Новые сообщения на форуме';
$string['digest_type_course'] = 'Course';
$string['digest_type_forum'] = 'Forum';
$string['digest_type_forum_post'] = 'Forum post';
$string['digest_type_event'] = 'Event';
$string['task_weekly_digest'] = 'Информационный бюллетень: еженедельный дайджест';
$string['task_send_batch'] = 'Информационный бюллетень: отправить пакет';
$string['digest_subject_default'] = 'Новый контент на {sitename}';
$string['digest_diag_email_disabled'] = 'Доставка электронной почты отключена в настройках плагина (email_delivery_enabled).';
$string['digest_diag_digest_disabled'] = 'Еженедельный дайджест отключен в настройках (digest_enabled).';
$string['digest_diag_timezone'] = 'Часовой пояс: {$a}';
$string['digest_diag_now'] = 'Сейчас: wday={$a->wday}, час={$a->hour} | Настроено: wday={$a->configuredwday}, час={$a->configuredhour}';
$string['digest_diag_wrong_schedule'] = 'Не настроенный слот отправки (задача выполняется каждый час, отправляет только в настроенный слот).';
$string['digest_diag_schedule_tip'] = 'Совет: установите дайджест_час на текущий час или используйте CLI с --force.';
$string['digest_diag_noemailever'] = 'CFG->noemailever включен – Moodle не будет отправлять электронные письма.';
$string['digest_diag_last_run'] = 'Последний запуск дайджеста (с): {$a}';
$string['digest_diag_new_courses'] = 'Новые курсы: {$a}';
$string['digest_diag_new_forums'] = 'Новые форумы: {$a}';
$string['digest_diag_new_posts'] = 'Новые сообщения на форуме: {$a}';
$string['digest_diag_new_termine'] = 'Новые события (ЗСК Терминал, Про): {$a->count}{$a->suffix}';
$string['digest_diag_termine_nopro'] = '[Pro-лицензия или плагин отсутствуют]';
$string['digest_diag_no_content'] = 'Нет нового контента с момента последнего запуска – нет отправки.';
$string['digest_diag_lastrun_updated'] = 'Lastrun обновился (так же, как и в обычном задании).';
$string['digest_diag_include_filter'] = 'Включить активный фильтр: {$a}';
$string['digest_diag_exclude_filter'] = 'Исключить активный фильтр: {$a}';
$string['digest_diag_recipients'] = 'Получатели после фильтра: {$a}';
$string['digest_diag_no_recipients'] = 'No recipients (filter, missing opt-in or opt-out).';
$string['digest_diag_dryrun'] = 'Пробный запуск: отправка произойдет сейчас.';
$string['digest_diag_queued'] = 'В очереди: получатели {$a->count} (идентификатор журнала отправки {$a->logid}).';
$string['digest_diag_run_cron'] = 'Затем запустите php admin/cli/cron.php (send_batch).';
$string['digest_cli_help_heading'] = 'Дайджест диагностики для local_zsk_local_newsletter';
$string['digest_cli_usage'] = 'php local/zsk_local_newsletter/cli/digest_debug.php Диагностика (без отправки)';
$string['digest_cli_usage_force'] = 'php local/zsk_local_newsletter/cli/digest_debug.php --force Диагностика, игнорировать временной интервал';
$string['digest_cli_usage_send'] = 'php local/zsk_local_newsletter/cli/digest_debug.php --отправить дайджест очереди';
$string['digest_cli_usage_send_force'] = 'php local/zsk_local_newsletter/cli/digest_debug.php --force --send';
$string['digest_cli_run_cron_after'] = 'Затем: php admin/cli/cron.php';
$string['digest_cli_heading'] = 'Диагностика дайджеста рассылки';
$string['digest_cli_result'] = 'Результат: причина={$a->reason}, успех={$a->success}.';
$string['digest_cli_running_cron'] = 'Запуск cron.php…';
$string['privacy:metadata'] = 'Плагин информационного бюллетеня хранит записи об отказе от рассылки новостей, списки разрешенного доступа и журналы отправки, которые могут содержать личные данные.';
$string['privacy:metadata:userid'] = 'Идентификатор пользователя.';
$string['privacy:metadata:timecreated'] = 'Время создания записи.';
$string['privacy:metadata:optout'] = 'Пользователи, отписавшиеся от информационных бюллетеней.';
$string['privacy:metadata:allownav'] = 'Пользователям разрешено просматривать навигационную запись информационного бюллетеня.';
$string['privacy:metadata:allowsend'] = 'Пользователям разрешено составлять и отправлять информационные бюллетени.';
$string['privacy:metadata:sendlog'] = 'Записи в журнале рассылки информационных бюллетеней, инициированные администраторами.';
$string['privacy:metadata:senderid'] = 'Пользователь, поставивший в очередь отправку информационного бюллетеня.';
$string['privacy:metadata:subject'] = 'Тема отправляемого информационного бюллетеня.';
$string['privacy:metadata:sendtype'] = 'Была ли отправка вручную или дайджестом.';
$string['privacy:metadata:recipientcount'] = 'Количество получателей в пакете отправки.';
$string['privacy:metadata:timesent'] = 'Время, когда отправка была поставлена ​​в очередь.';
$string['privacy:export:navigationallowlist'] = 'Внесен в белый список навигации по информационному бюллетеню.';
$string['privacy:export:sendallowlist'] = 'Внесен в список разрешенных рассылок информационного бюллетеня.';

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
