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
 * Tests for the update_recommendations_cache scheduled task.
 *
 * @package    local_datacurso_ratings
 * @category   test
 * @copyright  2025 Industria Elearning
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_datacurso_ratings;

use local_datacurso_ratings\fixtures\provider_dependency_trait;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once(__DIR__ . '/external_testcase.php');
require_once(__DIR__ . '/fixtures/provider_dependency_trait.php');

/**
 * Tests for the scheduled task that rebuilds the recommendations cache (INT-014).
 *
 * @covers \local_datacurso_ratings\task\update_recommendations_cache
 */
final class update_recommendations_cache_test extends \externallib_advanced_testcase {
    use provider_dependency_trait;

    /**
     * Skip every test of this class when the Datacurso AI provider is not installed.
     */
    protected function setUp(): void {
        parent::setUp();
        $this->require_provider();
    }

    /**
     * The task must not write any per-user entry: recommendations are computed on demand for whoever asks.
     *
     * Answers the undeclared per-user cache found in the privacy study.
     */
    public function test_task_writes_no_per_user_entries(): void {
        $this->resetAfterTest(true);

        $user1 = $this->getDataGenerator()->create_user(['deleted' => 0, 'suspended' => 0, 'confirmed' => 1]);
        $user2 = $this->getDataGenerator()->create_user(['deleted' => 0, 'suspended' => 0, 'confirmed' => 1]);
        $cache = \cache::make('local_datacurso_ratings', 'recommendations');
        $cache->purge();

        $this->expectOutputRegex('/Finished updating cache/');
        (new \local_datacurso_ratings\task\update_recommendations_cache())->execute();

        $this->assertFalse($cache->get("user_{$user1->id}"));
        $this->assertFalse($cache->get("user_{$user2->id}"));
        $this->assertFalse($cache->get('user_2'), 'The admin user has no per-user entry either.');
    }

    /**
     * Entries per user written by earlier versions are removed by the next run, and the shared course
     * dataset is refreshed.
     */
    public function test_task_removes_stale_per_user_entries_and_shared_dataset(): void {
        $this->resetAfterTest(true);

        $user = $this->getDataGenerator()->create_user(['deleted' => 0, 'suspended' => 0, 'confirmed' => 1]);
        $cache = \cache::make('local_datacurso_ratings', 'recommendations');
        $cache->set("user_{$user->id}", [['courseid' => 1]]);
        $cache->set('courses_dataset', ['stale']);

        $this->expectOutputRegex('/Finished updating cache/');
        (new \local_datacurso_ratings\task\update_recommendations_cache())->execute();

        $this->assertFalse($cache->get("user_{$user->id}"));
        $this->assertFalse($cache->get('courses_dataset'));
    }

    /**
     * The service still returns recommendations on demand, with at most the requested number, even
     * though nothing was cached for the user.
     */
    public function test_recommendations_are_computed_on_demand(): void {
        global $DB;
        $this->resetAfterTest(true);

        $gen      = $this->getDataGenerator();
        $category = $gen->create_category();
        $user     = $gen->create_user(['deleted' => 0, 'suspended' => 0, 'confirmed' => 1]);

        $ratedcourse = $gen->create_course(['category' => $category->id, 'visible' => 1]);
        for ($i = 0; $i < 5; $i++) {
            $rater = $gen->create_user();
            $page  = $gen->create_module('page', ['course' => $ratedcourse->id]);
            $DB->insert_record('local_datacurso_ratings', (object)[
                'userid'       => $rater->id,
                'cmid'         => $page->cmid,
                'courseid'     => $ratedcourse->id,
                'categoryid'   => $category->id,
                'rating'       => 1,
                'feedback'     => '',
                'timecreated'  => time(),
                'timemodified' => time(),
            ]);
        }
        $gen->create_course(['category' => $category->id, 'visible' => 1]);

        $cache = \cache::make('local_datacurso_ratings', 'recommendations');
        $cache->purge();

        $this->expectOutputRegex('/Finished updating cache/');
        (new \local_datacurso_ratings\task\update_recommendations_cache())->execute();

        $direct = \local_datacurso_ratings\recommendations\service::get_recommendations_for_user($user->id, 50);
        $this->assertNotEmpty($direct);
        $this->assertLessThanOrEqual(50, count($direct));
        $this->assertFalse($cache->get("user_{$user->id}"));
    }
}
