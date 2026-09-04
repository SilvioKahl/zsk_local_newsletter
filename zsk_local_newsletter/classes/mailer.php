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
 * Newsletter mailer.
 *
 * @package    local_zsk_local_newsletter
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
namespace local_zsk_local_newsletter;

defined('MOODLE_INTERNAL') || die();

use local_zsk_local_newsletter\local\cid_embed;

/**
 * Send a single newsletter message to one user.
 */
class mailer {

    /**
     * @param \stdClass $user Recipient.
     * @param string $subject
     * @param string $bodyhtml Base HTML (footer already appended per user for opt-out).
     * @param string $bodyplain
     * @return bool
     */
    public static function send_to_user(\stdClass $user, string $subject, string $bodyhtml, string $bodyplain): bool {
        global $CFG;

        require_once($CFG->dirroot . '/local/zsk_local_newsletter/lib.php');

        if (!local_zsk_local_newsletter_email_delivery_enabled() || !empty($CFG->noemailever)) {
            return false;
        }

        $userid = (int) $user->id;
        $html = $bodyhtml . local_zsk_local_newsletter_optout_html($userid);
        $plain = $bodyplain . "\n\n" . local_zsk_local_newsletter_optout_plain($userid);

        [$html, $embeds] = cid_embed::prepare($html);

        $touser = clone $user;
        $unsuburl = local_zsk_local_newsletter_unsubscribe_url($userid)->out(false);
        $headers = array_values(array_filter([
            'List-Unsubscribe: <' . $unsuburl . '>',
            'List-Unsubscribe-Post: List-Unsubscribe=One-Click',
            'X-Mailin-Track: false',
            'X-Mailin-Track-Clicks: false',
            'X-Mailin-Track-Opens: false',
        ]));
        $touser->customheaders = $headers;

        if (!empty($embeds)) {
            return self::send_with_cid($touser, self::get_from_user(), $subject, $plain, $html, $embeds, $headers);
        }

        return (bool) email_to_user($touser, self::get_from_user(), $subject, $plain, $html);
    }

    /**
     * Send via PHPMailer with inline CID images.
     *
     * @param \stdClass $touser
     * @param \stdClass $from
     * @param string $subject
     * @param string $plain
     * @param string $html
     * @param array $embeds
     * @param string[] $headers
     * @return bool
     */
    protected static function send_with_cid(
        \stdClass $touser,
        \stdClass $from,
        string $subject,
        string $plain,
        string $html,
        array $embeds,
        array $headers
    ): bool {
        global $CFG;

        if (empty($touser->email) || over_bounce_threshold($touser)) {
            return false;
        }

        $mail = get_mailer();

        try {
            $mail->Sender = !empty($CFG->bouncehandler) ? $CFG->bouncehandler : $CFG->noreplyaddress;
            $mail->From = $CFG->noreplyaddress;
            $mail->FromName = fullname($from);
            $mail->addAddress($touser->email, fullname($touser));
            $mail->Subject = substr($subject, 0, 900);
            $mail->isHTML(true);
            $mail->Body = $html;
            $mail->AltBody = $plain;

            foreach ($headers as $header) {
                if (strpos($header, ':') === false) {
                    continue;
                }
                [$hname, $hvalue] = explode(':', $header, 2);
                $mail->addCustomHeader(trim($hname), trim($hvalue));
            }

            foreach ($embeds as $embed) {
                $mail->addStringEmbeddedImage(
                    $embed['content'],
                    $embed['cid'],
                    $embed['filename'],
                    'base64',
                    $embed['mimetype']
                );
            }

            $result = $mail->send();
            if (!$result) {
                debugging('Newsletter CID mail failed: ' . $mail->ErrorInfo, DEBUG_NORMAL);
            }
            return (bool) $result;
        } catch (\Throwable $e) {
            debugging('Newsletter CID mail exception: ' . $e->getMessage(), DEBUG_NORMAL);
            return false;
        }
    }

    /**
     * From user labelled with the configured website display name (consent_website_name).
     *
     * @return \stdClass
     */
    public static function get_from_user(): \stdClass {
        $from = \core_user::get_noreply_user();
        $from->firstname = self::get_sender_display_name();
        $from->lastname = '';
        return $from;
    }

    /**
     * Prefer plugin setting consent_website_name, then Moodle site fullname.
     *
     * @return string
     */
    public static function get_sender_display_name(): string {
        global $SITE;

        $configured = trim((string) get_config('local_zsk_local_newsletter', 'consent_website_name'));
        if ($configured !== '') {
            $name = format_string($configured, true, ['context' => \context_system::instance()]);
            if ($name !== '') {
                return $name;
            }
        }

        if (!empty($SITE->fullname)) {
            $name = format_string($SITE->fullname, true, ['context' => \context_system::instance()]);
            if ($name !== '') {
                return $name;
            }
        }

        return get_string('mail_sender_fallback', 'local_zsk_local_newsletter');
    }

    /**
     * Build message bodies with optional footer.
     *
     * @param string $bodyhtml
     * @param string $bodyplain
     * @param int $footerid
     * @return array{0: string, 1: string}
     */
    public static function append_footer(string $bodyhtml, string $bodyplain, int $footerid): array {
        $footer = local_zsk_local_newsletter_get_footer($footerid);
        if (!$footer) {
            return [$bodyhtml, $bodyplain];
        }

        $footerhtml = local_zsk_local_newsletter_replace_placeholders($footer->bodyhtml);
        $footerplain = local_zsk_local_newsletter_replace_placeholders($footer->bodyplain ?? strip_tags($footerhtml));

        $html = $bodyhtml . '<hr />' . $footerhtml;
        $plain = $bodyplain . "\n\n---\n" . $footerplain;

        return [$html, $plain];
    }
}
