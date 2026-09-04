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
 * Navigation and output hook callbacks.
 *
 * @package    local_zsk_local_newsletter
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
namespace local_zsk_local_newsletter;

defined('MOODLE_INTERNAL') || die();

/**
 * Hook callbacks for primary navigation and consent popup.
 */
class hook_callbacks {

    /**
     * Add newsletter link to the primary navigation for authorised users.
     *
     * @param \core\hook\navigation\primary_extend $hook
     */
    public static function extend_primary_navigation(\core\hook\navigation\primary_extend $hook): void {
        if (!local_zsk_local_newsletter_should_show_navigation()) {
            return;
        }

        $primaryview = $hook->get_primaryview();
        if ($primaryview->find('local_zsk_local_newsletter', \navigation_node::TYPE_CUSTOM)) {
            return;
        }

        $primaryview->add(
            get_string('pluginname', 'local_zsk_local_newsletter'),
            new \moodle_url('/local/zsk_local_newsletter/index.php'),
            \navigation_node::TYPE_CUSTOM,
            null,
            'local_zsk_local_newsletter',
            local_zsk_local_newsletter_get_navigation_pix_icon()
        );
    }

    /**
     * Show newsletter consent modal for users who have neither opted in nor out.
     *
     * @param \core\hook\output\before_footer_html_generation $hook
     */
    public static function before_footer_html_generation(\core\hook\output\before_footer_html_generation $hook): void {
        global $CFG, $PAGE, $SCRIPT, $USER;

        require_once($CFG->dirroot . '/local/zsk_local_newsletter/lib.php');

        if (!local_zsk_local_newsletter_should_show_consent_popup((int) $USER->id)) {
            return;
        }

        $script = (string) $SCRIPT;
        if (strpos($script, '/local/zsk_local_newsletter/subscribe.php') !== false
                || strpos($script, '/local/zsk_local_newsletter/consent_action.php') !== false
                || strpos($script, '/local/zsk_local_newsletter/confirm.php') !== false) {
            return;
        }

        $actionurl = (new \moodle_url('/local/zsk_local_newsletter/consent_action.php'))->out(false);
        $sesskey = sesskey();

        try {
            $title = s(get_string('consent_popup_title', 'local_zsk_local_newsletter'));
            $body = local_zsk_local_newsletter_get_consent_popup_body_html();
            $accept = s(get_string('consent_popup_accept', 'local_zsk_local_newsletter'));
            $later = s(get_string('consent_popup_later', 'local_zsk_local_newsletter'));
            $decline = s(get_string('consent_popup_decline', 'local_zsk_local_newsletter'));
        } catch (\Throwable $e) {
            debugging('local_zsk_local_newsletter consent popup failed: ' . $e->getMessage(), DEBUG_DEVELOPER);
            return;
        }

        $html = <<<HTML
<div class="modal fade show local-zsk-local-newsletter-consent-modal" id="local-zsk-local-newsletter-consent-modal"
     tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="local-zsk-local-newsletter-consent-title"
     style="display:none;">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="local-zsk-local-newsletter-consent-title">{$title}</h5>
      </div>
      <div class="modal-body">
        {$body}
      </div>
      <div class="modal-footer flex-wrap">
        <button type="button" class="btn btn-primary" data-consent-action="optin">{$accept}</button>
        <button type="button" class="btn btn-secondary" data-consent-action="dismiss">{$later}</button>
        <button type="button" class="btn btn-outline-secondary" data-consent-action="optout">{$decline}</button>
      </div>
    </div>
  </div>
</div>
<div class="modal-backdrop fade show local-zsk-local-newsletter-consent-backdrop" style="display:none;"></div>
HTML;

        $hook->add_html($html);

        $PAGE->requires->js_call_amd('local_zsk_local_newsletter/consent_popup', 'init', [
            $actionurl,
            $sesskey,
        ]);
    }
}
