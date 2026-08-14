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
 * Weekly digest scheduled task.
 *
 * @package    local_zsk_local_newsletter
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
namespace local_zsk_local_newsletter\task;

defined('MOODLE_INTERNAL') || die();

/**
 * Scheduled task: weekly "Neue Inhalte" newsletter.
 */
class weekly_digest extends \core\task\scheduled_task {

    /**
     * @return string
     */
    public function get_name(): string {
        return get_string('task_weekly_digest', 'local_zsk_local_newsletter');
    }

    /**
     * @return void
     */
    public function execute(): void {
        $report = \local_zsk_local_newsletter\digest_runner::run(false, false);
        foreach ($report->diagnostics as $line) {
            mtrace('local_zsk_local_newsletter weekly_digest: ' . $line);
        }
        if ($report->reason !== 'queued' && $report->reason !== 'no_content') {
            mtrace('local_zsk_local_newsletter weekly_digest: stopped (reason=' . $report->reason . ').');
        }
    }
}
