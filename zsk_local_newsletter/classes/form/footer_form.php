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
 * Footer edit form.
 *
 * @package    local_zsk_local_newsletter
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
namespace local_zsk_local_newsletter\form;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/formslib.php');

/**
 * Footer edit form.
 */
class footer_form extends \moodleform {

    /**
     * @return void
     */
    protected function definition() {
        $mform = $this->_form;

        $mform->addElement('text', 'name', get_string('footer_name', 'local_zsk_local_newsletter'), ['size' => 60]);
        $mform->setType('name', PARAM_TEXT);
        $mform->addRule('name', get_string('required'), 'required', null, 'client');

        $mform->addElement('editor', 'bodyhtml', get_string('footer_body', 'local_zsk_local_newsletter'), null, $this->_customdata['editoroptions'] ?? []);
        $mform->setType('bodyhtml', PARAM_RAW);

        $mform->addElement('textarea', 'bodyplain', get_string('footer_body_plain', 'local_zsk_local_newsletter'), ['rows' => 6, 'cols' => 60]);
        $mform->setType('bodyplain', PARAM_RAW);

        $mform->addElement('static', 'placeholders', '', get_string('footer_placeholders', 'local_zsk_local_newsletter'));
        $mform->addElement('static', 'imagehint', '', get_string('footer_image_hint', 'local_zsk_local_newsletter'));

        $mform->addElement('hidden', 'id');
        $mform->setType('id', PARAM_INT);

        $this->add_action_buttons();
    }
}
