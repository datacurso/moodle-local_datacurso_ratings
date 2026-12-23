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
 * Integration tests for the AI analysis external functions.
 *
 * @package    local_datacurso_ratings
 * @category   test
 * @copyright  2025 Industria Elearning
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_datacurso_ratings;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once(__DIR__ . '/external_testcase.php');
require_once(__DIR__ . '/fixtures/provider_dependency_trait.php');

if (!class_exists('aiprovider_datacurso\httpclient\ai_services_api')) {
    require_once(__DIR__ . '/fixtures/ai_services_api_stub.php');
}

use aiprovider_datacurso\httpclient\ai_services_api;
use local_datacurso_ratings\fixtures\provider_dependency_trait;

// The testable subclasses must live in this file so the static mock client can
// be injected into each external function under test.
// phpcs:disable PSR1.Classes.ClassDeclaration.MultipleClasses

// Testable subclasses — override get_ai_client() to inject a PHPUnit mock.

/**
 * Testable subclass of get_ai_analysis_comments.
 */
class testable_get_ai_analysis_comments extends \local_datacurso_ratings\external\get_ai_analysis_comments {
    /** @var ai_services_api|null Mock client injected by tests. */
    public static $mockclient = null;

    /**
     * Return the mock client instead of instantiating a real one.
     * @return ai_services_api
     */
    protected static function get_ai_client(): ai_services_api {
        return static::$mockclient;
    }
}

/**
 * Testable subclass of get_ai_analysis_course.
 */
class testable_get_ai_analysis_course extends \local_datacurso_ratings\external\get_ai_analysis_course {
    /** @var ai_services_api|null Mock client injected by tests. */
    public static $mockclient = null;

    /**
     * Return the mock client instead of instantiating a real one.
     * @return ai_services_api
     */
    protected static function get_ai_client(): ai_services_api {
        return static::$mockclient;
    }
}

/**
 * Testable subclass of get_ai_analysis_global.
 */
class testable_get_ai_analysis_global extends \local_datacurso_ratings\external\get_ai_analysis_global {
    /** @var ai_services_api|null Mock client injected by tests. */
    public static $mockclient = null;

    /**
     * Return the mock client instead of instantiating a real one.
     * @return ai_services_api
     */
    protected static function get_ai_client(): ai_services_api {
        return static::$mockclient;
    }
}

// Test class.

/**
 * Integration tests for MDL-INT-008, MDL-INT-009 and MDL-INT-010.
 *
 * @covers \local_datacurso_ratings\external\get_ai_analysis_comments
 * @covers \local_datacurso_ratings\external\get_ai_analysis_course
 * @covers \local_datacurso_ratings\external\get_ai_analysis_global
 */
final class ai_analysis_test extends \externallib_advanced_testcase {
    use provider_dependency_trait;

    /**
     * Skip every test of this class when the Datacurso AI provider is not installed.
     */
    protected function setUp(): void {
        parent::setUp();
        $this->require_provider();
    }

    /**
     * Reset all static mock clients after each test to avoid cross-test pollution.
     */
    protected function tearDown(): void {
        testable_get_ai_analysis_comments::$mockclient = null;
        testable_get_ai_analysis_course::$mockclient = null;
        testable_get_ai_analysis_global::$mockclient = null;
        parent::tearDown();
    }

    // MDL-INT-008 — AI analysis of activity comments.

    /**
     * Verify that the AI analysis returns non-empty text when an activity has ratings.
     *
     * Spec: MDL-INT-008 step 1.
     */
    public function test_comments_analysis_returns_text_for_activity_with_ratings(): void {
        global $DB;
        $this->resetAfterTest(true);

        // Create course, module and user with the required capabilities.
        $course  = $this->getDataGenerator()->create_course();
        $page    = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $context = \context_module::instance($page->cmid);

        $user = $this->getDataGenerator()->create_user();
        $this->getDataGenerator()->enrol_user($user->id, $course->id, 'student');
        $this->setUser($user);
        $roleid = $this->assignUserCapability('local/datacurso_ratings:viewcoursereport', $context->id);
        $this->assignUserCapability('local/datacurso_ratings:generateanalysisactivity', $context->id, $roleid);

        // Insert a rating record.
        $rater = $this->getDataGenerator()->create_user();
        $DB->insert_record('local_datacurso_ratings', [
            'userid'      => $rater->id,
            'cmid'        => $page->cmid,
            'courseid'    => $course->id,
            'categoryid'  => 0,
            'rating'      => 1,
            'feedback'    => 'Great activity',
            'timecreated' => time(),
            'timemodified' => time(),
        ]);

        // Mock the AI client to return a reply array.
        $mock = $this->createMock(ai_services_api::class);
        $mock->method('request')->willReturn(['reply' => 'AI analysis text for activity']);
        testable_get_ai_analysis_comments::$mockclient = $mock;

        $result = testable_get_ai_analysis_comments::execute($page->cmid);

        $this->assertNotEmpty($result['ai_analysis_comment'], 'Expected non-empty AI analysis text.');
    }

    /**
     * Verify that the approval percentage is calculated correctly and forwarded
     * to the AI service as part of the request payload.
     *
     * Spec: MDL-INT-008 step 2.
     */
    public function test_comments_analysis_sends_correct_approval_percent(): void {
        global $DB;
        $this->resetAfterTest(true);

        $course  = $this->getDataGenerator()->create_course();
        $page    = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $context = \context_module::instance($page->cmid);

        $user = $this->getDataGenerator()->create_user();
        $this->getDataGenerator()->enrol_user($user->id, $course->id, 'student');
        $this->setUser($user);
        $roleid = $this->assignUserCapability('local/datacurso_ratings:viewcoursereport', $context->id);
        $this->assignUserCapability('local/datacurso_ratings:generateanalysisactivity', $context->id, $roleid);

        // Insert 3 likes and 1 dislike → 75 % approval. Each needs a unique userid.
        foreach ([1, 1, 1, 0] as $rating) {
            $rater = $this->getDataGenerator()->create_user();
            $DB->insert_record('local_datacurso_ratings', [
                'userid'       => $rater->id,
                'cmid'         => $page->cmid,
                'courseid'     => $course->id,
                'categoryid'   => 0,
                'rating'       => $rating,
                'feedback'     => 'feedback ' . $rater->id,
                'timecreated'  => time(),
                'timemodified' => time(),
            ]);
        }

        // Capture what the AI client receives and verify approvalpercent.
        $mock = $this->createMock(ai_services_api::class);
        $mock->expects($this->once())
            ->method('request')
            ->with(
                $this->equalTo('POST'),
                $this->anything(),
                $this->callback(function ($body) {
                    return isset($body['approvalpercent']) && $body['approvalpercent'] === 75;
                })
            )
            ->willReturn(['reply' => 'analysis']);
        testable_get_ai_analysis_comments::$mockclient = $mock;

        testable_get_ai_analysis_comments::execute($page->cmid);
    }

    /**
     * The comments analysis must not send the author: no user id, name, email or username travels with a
     * comment, the body carries only the documented keys, and every comment only a vote and a text.
     *
     * Answers MindFree LOCAL_DATACURSO_RATINGS-PRIV-001: the service cannot link a comment to a person.
     */
    public function test_comments_analysis_payload_does_not_carry_the_author(): void {
        global $DB;
        $this->resetAfterTest(true);

        $course  = $this->getDataGenerator()->create_course();
        $page    = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $context = \context_module::instance($page->cmid);
        $user = $this->getDataGenerator()->create_user();
        $this->getDataGenerator()->enrol_user($user->id, $course->id, 'student');
        $this->setUser($user);
        $roleid = $this->assignUserCapability('local/datacurso_ratings:viewcoursereport', $context->id);
        $this->assignUserCapability('local/datacurso_ratings:generateanalysisactivity', $context->id, $roleid);

        $rater = $this->getDataGenerator()->create_user([
            'firstname' => 'Zuleima', 'lastname' => 'Quintanilla',
            'email' => 'zuleima.q@example.org', 'username' => 'zquintanilla', 'idnumber' => 'ID-778899',
        ]);
        $DB->insert_record('local_datacurso_ratings', [
            'userid' => $rater->id, 'cmid' => $page->cmid, 'courseid' => $course->id, 'categoryid' => 0,
            'rating' => 1, 'feedback' => 'Clear explanations', 'timecreated' => time(), 'timemodified' => time(),
        ]);

        $capturedbody = null;
        $mock = $this->createMock(ai_services_api::class);
        $mock->method('request')->willReturnCallback(function ($method, $path, $body) use (&$capturedbody) {
            $capturedbody = $body;
            return ['reply' => 'analysis'];
        });
        testable_get_ai_analysis_comments::$mockclient = $mock;

        testable_get_ai_analysis_comments::execute($page->cmid);

        $this->assertEqualsCanonicalizing(
            ['course', 'activity', 'activity_type', 'approvalpercent', 'comments'],
            array_keys($capturedbody)
        );
        $this->assertCount(1, $capturedbody['comments']);
        $this->assertEqualsCanonicalizing(['rating', 'feedback'], array_keys($capturedbody['comments'][0]));
        $this->assertSame('Clear explanations', $capturedbody['comments'][0]['feedback']);

        $json = json_encode($capturedbody);
        foreach (['Zuleima', 'Quintanilla', 'zuleima.q@example.org', 'zquintanilla', 'ID-778899', 'userid'] as $secret) {
            $this->assertStringNotContainsString($secret, $json);
        }
        $this->assertStringNotContainsString('"' . $rater->id . '"', $json);
    }

    /**
     * A name or email written inside the comment is replaced before the text is sent, while the stored
     * comment is untouched.
     */
    public function test_comments_analysis_masks_the_author_inside_the_text(): void {
        global $DB;
        $this->resetAfterTest(true);

        $course  = $this->getDataGenerator()->create_course();
        $page    = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $context = \context_module::instance($page->cmid);
        $user = $this->getDataGenerator()->create_user();
        $this->getDataGenerator()->enrol_user($user->id, $course->id, 'student');
        $this->setUser($user);
        $roleid = $this->assignUserCapability('local/datacurso_ratings:viewcoursereport', $context->id);
        $this->assignUserCapability('local/datacurso_ratings:generateanalysisactivity', $context->id, $roleid);

        $rater = $this->getDataGenerator()->create_user([
            'firstname' => 'María', 'lastname' => 'Gómez', 'email' => 'maria.gomez@example.org',
        ]);
        $original = 'Soy María Gómez de 9B, escribime a maria.gomez@example.org o a otro@example.com';
        $DB->insert_record('local_datacurso_ratings', [
            'userid' => $rater->id, 'cmid' => $page->cmid, 'courseid' => $course->id, 'categoryid' => 0,
            'rating' => 0, 'feedback' => $original, 'timecreated' => time(), 'timemodified' => time(),
        ]);

        $capturedbody = null;
        $mock = $this->createMock(ai_services_api::class);
        $mock->method('request')->willReturnCallback(function ($method, $path, $body) use (&$capturedbody) {
            $capturedbody = $body;
            return ['reply' => 'analysis'];
        });
        testable_get_ai_analysis_comments::$mockclient = $mock;

        testable_get_ai_analysis_comments::execute($page->cmid);

        $this->assertSame(
            'Soy [STUDENT_NAME] de 9B, escribime a [STUDENT_EMAIL] o a [EMAIL]',
            $capturedbody['comments'][0]['feedback']
        );
        $this->assertSame($original, $DB->get_field('local_datacurso_ratings', 'feedback', ['userid' => $rater->id]));
    }

    /**
     * The name of a classmate, or of a teacher, written in a comment never leaves the site.
     */
    public function test_comments_analysis_masks_other_people_of_the_course(): void {
        global $DB;
        $this->resetAfterTest(true);

        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $page = $generator->create_module('page', ['course' => $course->id]);
        $generator->create_and_enrol($course, 'student', ['firstname' => 'Thiago', 'lastname' => 'Zuluaga']);
        $rater = $generator->create_and_enrol($course, 'student', ['firstname' => 'María', 'lastname' => 'Gómez']);
        // Someone who rated and is no longer enrolled.
        $former = $generator->create_user(['firstname' => 'Renata', 'lastname' => 'Copete']);
        $this->setAdminUser();
        foreach ([$rater->id => 'Thiago Zuluaga y Renata me ayudaron', $former->id => 'Bien'] as $userid => $feedback) {
            $DB->insert_record('local_datacurso_ratings', [
                'userid' => $userid, 'cmid' => $page->cmid, 'courseid' => $course->id, 'categoryid' => 0,
                'rating' => 1, 'feedback' => $feedback, 'timecreated' => time(), 'timemodified' => time(),
            ]);
        }

        $capturedbody = null;
        $mock = $this->createMock(ai_services_api::class);
        $mock->method('request')->willReturnCallback(function ($method, $path, $body) use (&$capturedbody) {
            $capturedbody = $body;
            return ['reply' => 'analysis'];
        });
        testable_get_ai_analysis_comments::$mockclient = $mock;

        testable_get_ai_analysis_comments::execute($page->cmid);

        $this->assertEqualsCanonicalizing(
            ['[NAME] y [NAME] me ayudaron', 'Bien'],
            array_column($capturedbody['comments'], 'feedback')
        );
    }

    /**
     * The course analysis names the activities, not their internal number.
     */
    public function test_course_analysis_sends_the_names_of_the_activities(): void {
        $this->resetAfterTest(true);
        $course = $this->getDataGenerator()->create_course();
        $page = $this->getDataGenerator()->create_module('page', ['course' => $course->id, 'name' => 'Photosynthesis']);
        $this->setAdminUser();
        $this->insert_rating($page->cmid, $course->id, 1);

        $capturedbody = null;
        $mock = $this->createMock(ai_services_api::class);
        $mock->method('request')->willReturnCallback(function ($method, $path, $body) use (&$capturedbody) {
            $capturedbody = $body;
            return ['reply' => 'analysis'];
        });
        testable_get_ai_analysis_course::$mockclient = $mock;

        testable_get_ai_analysis_course::execute($course->id);

        $this->assertSame(['Photosynthesis'], array_column($capturedbody['activities'], 'name'));
    }

    /**
     * Verify that a non-integer approval ratio is rounded to a whole number,
     * because the AI service rejects decimal percentages with HTTP 422.
     *
     * Spec: MDL-INT-008 step 2.
     */
    public function test_comments_analysis_sends_whole_number_approval_percent(): void {
        global $DB;
        $this->resetAfterTest(true);

        $course  = $this->getDataGenerator()->create_course();
        $page    = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $context = \context_module::instance($page->cmid);

        $user = $this->getDataGenerator()->create_user();
        $this->getDataGenerator()->enrol_user($user->id, $course->id, 'student');
        $this->setUser($user);
        $roleid = $this->assignUserCapability('local/datacurso_ratings:viewcoursereport', $context->id);
        $this->assignUserCapability('local/datacurso_ratings:generateanalysisactivity', $context->id, $roleid);

        // Insert 2 likes and 1 dislike → 66.67 % approval.
        foreach ([1, 1, 0] as $rating) {
            $this->insert_rating($page->cmid, $course->id, $rating);
        }

        $capturedbody = null;
        $mock = $this->createMock(ai_services_api::class);
        $mock->expects($this->once())
            ->method('request')
            ->with(
                $this->anything(),
                $this->anything(),
                $this->callback(function ($body) use (&$capturedbody) {
                    $capturedbody = $body;
                    return true;
                })
            )
            ->willReturn(['reply' => 'analysis']);
        testable_get_ai_analysis_comments::$mockclient = $mock;

        testable_get_ai_analysis_comments::execute($page->cmid);

        $this->assertSame(67, $capturedbody['approvalpercent']);
    }

    /**
     * Verify that a null response from the AI service (the only reachable non-array
     * branch, since ai_services_api::request() returns ?array) is handled gracefully
     * and produces an empty string rather than an error.
     *
     * Spec: MDL-INT-008 step 3.
     */
    public function test_comments_analysis_handles_null_ai_response(): void {
        global $DB;
        $this->resetAfterTest(true);

        $course  = $this->getDataGenerator()->create_course();
        $page    = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $context = \context_module::instance($page->cmid);

        $user = $this->getDataGenerator()->create_user();
        $this->getDataGenerator()->enrol_user($user->id, $course->id, 'student');
        $this->setUser($user);
        $roleid = $this->assignUserCapability('local/datacurso_ratings:viewcoursereport', $context->id);
        $this->assignUserCapability('local/datacurso_ratings:generateanalysisactivity', $context->id, $roleid);

        $rater = $this->getDataGenerator()->create_user();
        $DB->insert_record('local_datacurso_ratings', [
            'userid'       => $rater->id,
            'cmid'         => $page->cmid,
            'courseid'     => $course->id,
            'categoryid'   => 0,
            'rating'       => 1,
            'feedback'     => 'Good',
            'timecreated'  => time(),
            'timemodified' => time(),
        ]);

        // AI service returns null (e.g. network or parsing failure handled upstream).
        $mock = $this->createMock(ai_services_api::class);
        $mock->method('request')->willReturn(null);
        testable_get_ai_analysis_comments::$mockclient = $mock;

        $result = testable_get_ai_analysis_comments::execute($page->cmid);

        $this->assertSame(
            '',
            $result['ai_analysis_comment'],
            'Null AI response must produce an empty string, not an error.'
        );
    }

    // MDL-INT-009 — AI analysis of course metrics.

    /**
     * Verify that the course AI analysis returns non-empty text when the course
     * has at least one activity with ratings.
     *
     * Spec: MDL-INT-009 step 1.
     */
    public function test_course_analysis_returns_text_for_course_with_rated_activities(): void {
        global $DB;
        $this->resetAfterTest(true);

        $course  = $this->getDataGenerator()->create_course();
        $page    = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $context = \context_course::instance($course->id);

        $user = $this->getDataGenerator()->create_user();
        $this->getDataGenerator()->enrol_user($user->id, $course->id, 'student');
        $this->setUser($user);
        $roleid = $this->assignUserCapability('local/datacurso_ratings:viewcoursereport', $context->id);
        $this->assignUserCapability('local/datacurso_ratings:generateanalysiscourse', $context->id, $roleid);

        $rater = $this->getDataGenerator()->create_user();
        $DB->insert_record('local_datacurso_ratings', [
            'userid'       => $rater->id,
            'cmid'         => $page->cmid,
            'courseid'     => $course->id,
            'categoryid'   => 0,
            'rating'       => 1,
            'feedback'     => '',
            'timecreated'  => time(),
            'timemodified' => time(),
        ]);

        $mock = $this->createMock(ai_services_api::class);
        $mock->method('request')->willReturn(['reply' => 'Course AI analysis text']);
        testable_get_ai_analysis_course::$mockclient = $mock;

        $result = testable_get_ai_analysis_course::execute($course->id);

        $this->assertNotEmpty($result['ai_analysis_course'], 'Expected non-empty AI analysis text for course.');
    }

    /**
     * Verify that activities without ratings are excluded from the payload sent
     * to the AI service, and that rated_activities count is accurate.
     *
     * Spec: MDL-INT-009 step 2.
     */
    public function test_course_analysis_excludes_unrated_activities_from_payload(): void {
        global $DB;
        $this->resetAfterTest(true);

        $course  = $this->getDataGenerator()->create_course();
        // Create two activities — only one will have a rating.
        $rated   = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $unrated = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $context = \context_course::instance($course->id);

        $user = $this->getDataGenerator()->create_user();
        $this->getDataGenerator()->enrol_user($user->id, $course->id, 'student');
        $this->setUser($user);
        $roleid = $this->assignUserCapability('local/datacurso_ratings:viewcoursereport', $context->id);
        $this->assignUserCapability('local/datacurso_ratings:generateanalysiscourse', $context->id, $roleid);

        // Only the first activity gets a rating.
        $rater = $this->getDataGenerator()->create_user();
        $DB->insert_record('local_datacurso_ratings', [
            'userid'       => $rater->id,
            'cmid'         => $rated->cmid,
            'courseid'     => $course->id,
            'categoryid'   => 0,
            'rating'       => 1,
            'feedback'     => '',
            'timecreated'  => time(),
            'timemodified' => time(),
        ]);

        $capturedbody = null;
        $mock = $this->createMock(ai_services_api::class);
        $mock->expects($this->once())
            ->method('request')
            ->with(
                $this->anything(),
                $this->anything(),
                $this->callback(function ($body) use (&$capturedbody) {
                    $capturedbody = $body;
                    return true;
                })
            )
            ->willReturn(['reply' => 'analysis']);
        testable_get_ai_analysis_course::$mockclient = $mock;

        testable_get_ai_analysis_course::execute($course->id);

        $this->assertNotNull($capturedbody, 'Expected AI client to be called.');
        $this->assertSame(
            1,
            $capturedbody['rated_activities'],
            'Only the one rated activity should be counted in rated_activities.'
        );
        $this->assertCount(
            1,
            $capturedbody['activities'],
            'Unrated activity must be excluded from the activities array sent to the AI.'
        );
    }

    /**
     * Verify that the course and per-activity approval percentages are sent as
     * whole numbers, because the AI service rejects decimals with HTTP 422.
     *
     * Spec: MDL-INT-009 step 2.
     */
    public function test_course_analysis_sends_whole_number_approval_percents(): void {
        $this->resetAfterTest(true);

        $course  = $this->getDataGenerator()->create_course();
        $page    = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $context = \context_course::instance($course->id);

        $user = $this->getDataGenerator()->create_user();
        $this->getDataGenerator()->enrol_user($user->id, $course->id, 'student');
        $this->setUser($user);
        $roleid = $this->assignUserCapability('local/datacurso_ratings:viewcoursereport', $context->id);
        $this->assignUserCapability('local/datacurso_ratings:generateanalysiscourse', $context->id, $roleid);

        // Insert 2 likes and 1 dislike → 66.67 % approval for the activity and the course.
        foreach ([1, 1, 0] as $rating) {
            $this->insert_rating($page->cmid, $course->id, $rating);
        }

        $capturedbody = null;
        $mock = $this->createMock(ai_services_api::class);
        $mock->expects($this->once())
            ->method('request')
            ->with(
                $this->anything(),
                $this->anything(),
                $this->callback(function ($body) use (&$capturedbody) {
                    $capturedbody = $body;
                    return true;
                })
            )
            ->willReturn(['reply' => 'analysis']);
        testable_get_ai_analysis_course::$mockclient = $mock;

        testable_get_ai_analysis_course::execute($course->id);

        $this->assertSame(67, $capturedbody['approvalpercent']);
        $this->assertSame(67, $capturedbody['activities'][0]['approvalpercent']);
    }

    /**
     * Insert one rating from a new user.
     *
     * @param int $cmid Course module id.
     * @param int $courseid Course id.
     * @param int $rating 1 for like, 0 for dislike.
     */
    private function insert_rating(int $cmid, int $courseid, int $rating): void {
        global $DB;
        $rater = $this->getDataGenerator()->create_user();
        $DB->insert_record('local_datacurso_ratings', [
            'userid'       => $rater->id,
            'cmid'         => $cmid,
            'courseid'     => $courseid,
            'categoryid'   => 0,
            'rating'       => $rating,
            'feedback'     => 'feedback ' . $rater->id,
            'timecreated'  => time(),
            'timemodified' => time(),
        ]);
    }

    // MDL-INT-010 — Global platform AI analysis.

    /**
     * Verify that the global AI analysis returns text when rating data exists
     * in the platform.
     *
     * Spec: MDL-INT-010 step 1.
     */
    public function test_global_analysis_returns_text_when_data_exists(): void {
        global $DB;
        $this->resetAfterTest(true);

        $course = $this->getDataGenerator()->create_course();
        $page   = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $user   = $this->getDataGenerator()->create_user();

        $DB->insert_record('local_datacurso_ratings', [
            'userid'       => $user->id,
            'cmid'         => $page->cmid,
            'courseid'     => $course->id,
            'categoryid'   => 0,
            'rating'       => 1,
            'feedback'     => '',
            'timecreated'  => time(),
            'timemodified' => time(),
        ]);

        // Grant moodle/site:config so validate_context passes.
        $syscontext = \context_system::instance();
        $this->setAdminUser();

        $mock = $this->createMock(ai_services_api::class);
        $mock->method('request')->willReturn(['reply' => 'Global AI analysis text']);
        testable_get_ai_analysis_global::$mockclient = $mock;

        $result = testable_get_ai_analysis_global::execute();

        $this->assertNotEmpty($result['analysis'], 'Expected non-empty global AI analysis text.');
    }

    /**
     * Verify that the global AI analysis does not produce a division-by-zero error
     * when there are no ratings in the platform.
     *
     * Spec: MDL-INT-010 step 2.
     */
    public function test_global_analysis_handles_zero_ratings_without_division_by_zero(): void {
        global $DB;
        $this->resetAfterTest(true);

        // Ensure the ratings table is empty for a clean slate.
        $DB->delete_records('local_datacurso_ratings');

        $this->setAdminUser();

        $capturedbody = null;
        $mock = $this->createMock(ai_services_api::class);
        $mock->expects($this->once())
            ->method('request')
            ->with(
                $this->anything(),
                $this->anything(),
                $this->callback(function ($body) use (&$capturedbody) {
                    $capturedbody = $body;
                    return true;
                })
            )
            ->willReturn(['reply' => '']);
        testable_get_ai_analysis_global::$mockclient = $mock;

        // Must not throw any exception.
        $result = testable_get_ai_analysis_global::execute();

        $this->assertNotNull($capturedbody, 'Expected AI client to be called.');
        $this->assertSame(
            0,
            $capturedbody['approvalpercent'],
            'approvalpercent must be 0 when there are no ratings, not a division-by-zero error.'
        );
        $this->assertSame(
            0,
            $capturedbody['like'],
            'like count must be 0 when there are no ratings.'
        );
        $this->assertSame(
            0,
            $capturedbody['dislike'],
            'dislike count must be 0 when there are no ratings.'
        );
    }

    // Refusals of the services: the request limit is counted by the services, in one quota shared by the three analyses.

    /**
     * Every analysis lets the refusal of the service reach the page with its own error code and message, so the page shows
     * the provider message (the retry time, or "wait for your request in progress") and never a generic error.
     *
     * @dataProvider refusals_provider
     * @param string $refusalclass Refusal class of the provider, in its local namespace.
     * @param string $errorcode Error code the page receives.
     * @param string|null $messagestring String of the provider the page shows; null for the message of the refusal itself.
     */
    public function test_each_analysis_shows_the_refusal_of_the_service(
        string $refusalclass,
        string $errorcode,
        ?string $messagestring
    ): void {
        $this->require_request_limit();
        $class = '\\aiprovider_datacurso\\local\\' . $refusalclass;
        $refusal = new $class(time() + 1800);
        $expectedmessage = $messagestring === null
            ? $refusal->getMessage()
            : get_string($messagestring, 'aiprovider_datacurso');
        $this->resetAfterTest(true);
        $course = $this->getDataGenerator()->create_course();
        $page = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $this->setAdminUser();

        $mock = $this->createMock(ai_services_api::class);
        $mock->method('request')->willThrowException($refusal);
        testable_get_ai_analysis_comments::$mockclient = $mock;
        testable_get_ai_analysis_course::$mockclient = $mock;
        testable_get_ai_analysis_global::$mockclient = $mock;

        $calls = [
            'global' => static fn() => testable_get_ai_analysis_global::execute(),
            'comments' => static fn() => testable_get_ai_analysis_comments::execute($page->cmid),
            'course' => static fn() => testable_get_ai_analysis_course::execute($course->id),
        ];
        foreach ($calls as $label => $call) {
            try {
                $call();
                $this->fail("The {$label} analysis must be refused.");
            } catch (\moodle_exception $e) {
                $this->assertSame($errorcode, $e->errorcode, $label);
                $this->assertSame($expectedmessage, $e->getMessage(), $label);
            }
        }
    }

    /**
     * Refusals of the request limit of the services, named by class so the provider can be absent when this runs.
     *
     * @return array
     */
    public static function refusals_provider(): array {
        return [
            'limit reached' => ['request_limit_exceeded', 'error_ratelimit_exceeded', null],
            'request in progress' => ['request_in_progress', 'error_request_in_progress', 'error_request_in_progress'],
        ];
    }

    /**
     * A 429 that the provider raises as a plain HTTP error reaches the page as the limit; any other status is unchanged.
     *
     * @dataProvider plain_http_errors_provider
     * @param int $status HTTP status of the answer.
     * @param string $errorcode Error code the page receives.
     */
    public function test_each_analysis_explains_a_plain_429(int $status, string $errorcode): void {
        $this->require_provider();
        $this->resetAfterTest(true);
        $course = $this->getDataGenerator()->create_course();
        $page = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $this->setAdminUser();

        $mock = $this->createMock(ai_services_api::class);
        $mock->method('request')->willThrowException(new \moodle_exception('httperror', 'aiprovider_datacurso', '', $status));
        testable_get_ai_analysis_comments::$mockclient = $mock;
        testable_get_ai_analysis_course::$mockclient = $mock;
        testable_get_ai_analysis_global::$mockclient = $mock;

        $calls = [
            'global' => static fn() => testable_get_ai_analysis_global::execute(),
            'comments' => static fn() => testable_get_ai_analysis_comments::execute($page->cmid),
            'course' => static fn() => testable_get_ai_analysis_course::execute($course->id),
        ];
        foreach ($calls as $label => $call) {
            try {
                $call();
                $this->fail("The {$label} analysis must be refused.");
            } catch (\moodle_exception $e) {
                $this->assertSame($errorcode, $e->errorcode, $label);
            }
        }
    }

    /**
     * HTTP statuses the provider raises as a plain error.
     *
     * @return array
     */
    public static function plain_http_errors_provider(): array {
        return [
            'request limit' => [429, 'error_ai_request_limit'],
            'failure of the service' => [500, 'httperror'],
        ];
    }
}
