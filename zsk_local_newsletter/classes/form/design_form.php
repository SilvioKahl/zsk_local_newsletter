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
 * Design mask edit form (builder + advanced HTML + theme meta).
 *
 * @package    local_zsk_local_newsletter
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
namespace local_zsk_local_newsletter\form;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/formslib.php');

/**
 * Edit a newsletter design theme.
 */
class design_form extends \moodleform {

    /**
     * @return void
     */
    protected function definition() {
        $mform = $this->_form;

        $mform->addElement('hidden', 'themeid', 0);
        $mform->setType('themeid', PARAM_INT);

        $introkey = $this->_customdata['introkey'] ?? 'design_intro';
        $mform->addElement('static', 'designintro', '', get_string($introkey, 'local_zsk_local_newsletter'));
        $mform->addElement('static', 'placeholders', '', get_string('design_placeholders', 'local_zsk_local_newsletter'));

        $mform->addElement('text', 'theme_name', get_string('theme_name', 'local_zsk_local_newsletter'), ['size' => 40]);
        $mform->setType('theme_name', PARAM_TEXT);
        $mform->addRule('theme_name', get_string('required'), 'required', null, 'client');

        $mform->addElement('textarea', 'design_blocks', get_string('design_blocks_field', 'local_zsk_local_newsletter'), [
            'rows' => 2,
            'cols' => 80,
            'class' => 'local-zsk-nl-design-blocks-json',
            'id' => 'id_design_blocks',
        ]);
        $mform->setType('design_blocks', PARAM_RAW);

        $mform->addElement('textarea', 'design_html', get_string('design_html', 'local_zsk_local_newsletter'), [
            'rows' => 18,
            'cols' => 80,
            'style' => 'font-family:monospace;width:100%;',
            'id' => 'id_design_html',
        ]);
        $mform->setType('design_html', PARAM_RAW);

        $mform->addElement('text', 'design_logourl', get_string('design_logourl', 'local_zsk_local_newsletter'), [
            'size' => 80,
        ]);
        $mform->setType('design_logourl', PARAM_RAW_TRIMMED);
        $mform->addHelpButton('design_logourl', 'design_logourl', 'local_zsk_local_newsletter');

        $mform->addElement(
            'filemanager',
            'design_logo',
            get_string('design_logo', 'local_zsk_local_newsletter'),
            null,
            $this->_customdata['filemanageroptions'] ?? []
        );
        $mform->addHelpButton('design_logo', 'design_logo', 'local_zsk_local_newsletter');

        $buttonarray = [];
        $buttonarray[] = $mform->createElement('submit', 'submitbutton', get_string('savechanges'));
        $buttonarray[] = $mform->createElement('submit', 'resetdefault', get_string('design_reset_default', 'local_zsk_local_newsletter'));
        $buttonarray[] = $mform->createElement('cancel');
        $mform->addGroup($buttonarray, 'buttonar', '', [' '], false);
    }
}
