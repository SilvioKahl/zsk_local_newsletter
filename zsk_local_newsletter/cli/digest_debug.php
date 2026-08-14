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
 * CLI script for local_zsk_local_newsletter.
 *
 * @package    local_zsk_local_newsletter
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
define('CLI_SCRIPT', true);

require(__DIR__ . '/../../../config.php');
require_once($CFG->libdir . '/clilib.php');
require_once($CFG->dirroot . '/local/zsk_local_newsletter/lib.php');

[$options, $unrecognized] = cli_get_params([
    'help' => false,
    'force' => false,
    'send' => false,
], [
    'h' => 'help',
    'f' => 'force',
    's' => 'send',
]);

if ($options['help'] || !empty($unrecognized)) {
    echo get_string('digest_cli_help_heading', 'local_zsk_local_newsletter') . "\n\n";
    echo get_string('digest_cli_usage', 'local_zsk_local_newsletter') . "\n";
    echo get_string('digest_cli_usage_force', 'local_zsk_local_newsletter') . "\n";
    echo get_string('digest_cli_usage_send', 'local_zsk_local_newsletter') . "\n";
    echo get_string('digest_cli_usage_send_force', 'local_zsk_local_newsletter') . "\n\n";
    echo get_string('digest_cli_run_cron_after', 'local_zsk_local_newsletter') . "\n";
    exit(empty($unrecognized) ? 0 : 2);
}

$dryrun = !$options['send'];
$report = \local_zsk_local_newsletter\digest_runner::run((bool) $options['force'], $dryrun);

cli_heading(get_string('digest_cli_heading', 'local_zsk_local_newsletter'));
foreach ($report->diagnostics as $line) {
    echo $line . "\n";
}
echo "\n" . get_string('digest_cli_result', 'local_zsk_local_newsletter', (object) [
    'reason' => $report->reason,
    'success' => $report->success ? 'yes' : 'no',
]) . "\n";

if ($options['send'] && $report->success && $report->reason === 'queued') {
    echo "\n" . get_string('digest_cli_running_cron', 'local_zsk_local_newsletter') . "\n";
    passthru('php ' . escapeshellarg($CFG->dirroot . '/admin/cli/cron.php'));
}

exit($report->success || $dryrun ? 0 : 1);
