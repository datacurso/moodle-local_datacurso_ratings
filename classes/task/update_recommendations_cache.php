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

namespace local_datacurso_ratings\task;

use aiprovider_datacurso\local\plugin_settings;

/**
 * Scheduled task to refresh recommendations cache.
 *
 * @package    local_datacurso_ratings
 * @copyright  2025 Industria Elearning
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class update_recommendations_cache extends \core\task\scheduled_task {
    /**
     * Task name shown in Moodle admin UI.
     *
     * @return string
     */
    public function get_name() {
        return get_string('task_updaterecommendationscache', 'local_datacurso_ratings');
    }

    /**
     * Execute the scheduled task.
     */
    public function execute() {
        // Skip instead of throwing, so the task is not retried while the plugin is disabled.
        if (!plugin_settings::is_enabled('local_datacurso_ratings')) {
            mtrace(get_string('task_skipped_plugindisabled', 'local_datacurso_ratings'));
            return;
        }

        mtrace("Updating recommendations cache...");

        // Recommendations are computed on demand for the user who asks. Nothing is stored per user:
        // this only drops the shared course dataset, and any per-user entry written by earlier versions.
        \cache::make('local_datacurso_ratings', 'recommendations')->purge();

        mtrace("Finished updating cache.");
    }
}
