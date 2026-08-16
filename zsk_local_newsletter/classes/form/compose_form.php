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
 * Compose newsletter form.
 *
 * @package    local_zsk_local_newsletter
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
namespace local_zsk_local_newsletter\form;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/formslib.php');

/**
 * Compose and send newsletter form (simple fields + design mask).
 */
class compose_form extends \moodleform {

    /**
     * @return void
     */
    protected function definition() {
        $mform = $this->_form;
        $footers = $this->_customdata['footers'] ?? [];

        $mform->addElement('static', 'compose_intro', '', get_string('compose_intro', 'local_zsk_local_newsletter'));

        $themes = $this->_customdata['themes'] ?? [];
        if (!empty($themes)) {
            $mform->addElement('select', 'themeid', get_string('compose_theme', 'local_zsk_local_newsletter'), $themes);
            $mform->addHelpButton('themeid', 'compose_theme', 'local_zsk_local_newsletter');
            if (!empty($this->_customdata['defaultthemeid'])) {
                $mform->setDefault('themeid', (int) $this->_customdata['defaultthemeid']);
            }
        }

        $mform->addElement('text', 'subject', get_string('compose_subject', 'local_zsk_local_newsletter'), ['size' => 80]);
        $mform->setType('subject', PARAM_TEXT);
        $mform->addRule('subject', get_string('required'), 'required', null, 'client');

        $mform->addElement('text', 'headline', get_string('compose_headline', 'local_zsk_local_newsletter'), ['size' => 80]);
        $mform->setType('headline', PARAM_TEXT);
        $mform->addRule('headline', get_string('required'), 'required', null, 'client');
        $mform->addHelpButton('headline', 'compose_headline', 'local_zsk_local_newsletter');

        $mform->addElement(
            'editor',
            'body',
            get_string('compose_body', 'local_zsk_local_newsletter'),
            null,
            $this->_customdata['editoroptions'] ?? []
        );
        $mform->setType('body', PARAM_RAW);
        $mform->addRule('body', get_string('required'), 'required', null, 'client');
        $mform->addHelpButton('body', 'compose_body', 'local_zsk_local_newsletter');

        $footeroptions = [0 => get_string('footer_none', 'local_zsk_local_newsletter')];
        foreach ($footers as $id => $name) {
            $footeroptions[$id] = $name;
        }
        $mform->addElement('select', 'footerid', get_string('compose_footer', 'local_zsk_local_newsletter'), $footeroptions);

        $mform->addElement('header', 'filterheader', get_string('filter_heading', 'local_zsk_local_newsletter'));
        $mform->addElement('static', 'filterhelp', '', get_string('filter_help', 'local_zsk_local_newsletter'));

        $mform->addElement('textarea', 'includepatterns', get_string('filter_include', 'local_zsk_local_newsletter'), [
            'rows' => 5,
            'cols' => 60,
        ]);
        $mform->setType('includepatterns', PARAM_RAW);

        $mform->addElement('textarea', 'excludepatterns', get_string('filter_exclude', 'local_zsk_local_newsletter'), [
            'rows' => 5,
            'cols' => 60,
        ]);
        $mform->setType('excludepatterns', PARAM_RAW);

        $buttonarray = [];
        $buttonarray[] = $mform->createElement('submit', 'previewbutton', get_string('compose_preview', 'local_zsk_local_newsletter'));
        $buttonarray[] = $mform->createElement('submit', 'testbutton', get_string('compose_test_send', 'local_zsk_local_newsletter'));
        $buttonarray[] = $mform->createElement('submit', 'sendbutton', get_string('compose_send', 'local_zsk_local_newsletter'));
        $mform->addGroup($buttonarray, 'actions', '', ' ', false);
    }
}
