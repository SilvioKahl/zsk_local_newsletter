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
 * Manage access form.
 *
 * @package    local_zsk_local_newsletter
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
namespace local_zsk_local_newsletter\form;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/formslib.php');

/**
 * Manage navigation visibility and send permissions.
 */
class manage_access_form extends \moodleform {

    /**
     * @return void
     */
    protected function definition() {
        $mform = $this->_form;

        $mform->addElement('header', 'navheading', get_string('manageaccess_nav_heading', 'local_zsk_local_newsletter'));
        $mform->addElement('static', 'navdesc', '', get_string('manageaccess_nav_desc', 'local_zsk_local_newsletter'));

        $navoptions = $this->_customdata['navoptions'] ?? [];
        $mform->addElement('autocomplete', 'allownavusers', get_string('allownavusers', 'local_zsk_local_newsletter'), $navoptions, [
            'multiple' => true,
            'ajax' => 'core_user/form_user_selector',
        ]);
        $mform->addHelpButton('allownavusers', 'allownavusers', 'local_zsk_local_newsletter');

        $mform->addElement('header', 'sendheading', get_string('manageaccess_send_heading', 'local_zsk_local_newsletter'));
        $mform->addElement('static', 'senddesc', '', get_string('manageaccess_send_desc', 'local_zsk_local_newsletter'));

        $sendoptions = $this->_customdata['sendoptions'] ?? [];
        $mform->addElement('autocomplete', 'allowsendusers', get_string('allowsendusers', 'local_zsk_local_newsletter'), $sendoptions, [
            'multiple' => true,
            'ajax' => 'core_user/form_user_selector',
        ]);
        $mform->addHelpButton('allowsendusers', 'allowsendusers', 'local_zsk_local_newsletter');

        $this->add_action_buttons(true, get_string('savechanges'));
    }
}
