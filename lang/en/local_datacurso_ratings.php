<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Plugin strings are defined here.
 *
 * @package     local_datacurso_ratings
 * @category    string
 * @copyright   Josue <josue@datacurso.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['actions'] = 'Actions';
$string['activities'] = 'Activities';
$string['activity'] = 'Activity';
$string['activityratingsreport'] = 'Activity/Resource Ratings Report';
$string['addfeedback'] = 'New predefined feedback or response';
$string['aianalysisquotanote'] = 'The AI analysis buttons for an activity, a course and the whole site share one request quota per user: each click uses one request. When the quota runs out, the message shows the time you can try again.';
$string['allcategories'] = 'All categories';
$string['allcourses'] = 'All Courses';
$string['analysisresult'] = 'AI analysis result';
$string['approval'] = 'Approval';
$string['avglength'] = 'Average Length';
$string['cachedef_recommendations'] = 'Cached course recommendation data';
$string['cancel'] = 'Cancel';
$string['clear'] = 'Clear';
$string['comment'] = 'Comment';
$string['commentlabel'] = 'Do you have any additional comments?';
$string['commentplaceholder'] = 'Write your comment here... (optional)';
$string['comments'] = 'Comments';
$string['course'] = 'Course';
$string['csvfilename'] = 'ratings_report';
$string['csvfilenamecourse'] = 'course_report';
$string['currentstats'] = 'Current Statistics';
$string['datacurso_ratings:generateanalysisactivity'] = 'Generate AI analysis activity';
$string['datacurso_ratings:generateanalysiscourse'] = 'Generate AI analysis course';
$string['datacurso_ratings:rate'] = 'Rate activities';
$string['datacurso_ratings:viewcoursereport'] = 'View activity ratings reports';
$string['date'] = 'Date';
$string['detailedreport'] = 'Detailed Report';
$string['dislike'] = 'Dislike';
$string['dislikeactivitie'] = 'I dislike activity';
$string['dislikes'] = 'Dislikes';
$string['enableforcourse'] = 'Enable ratings for this course';
$string['enableforcourse_help'] = 'Allow students to rate activities in this course.';
$string['error_ai_request_limit'] = 'You have reached the limit of AI requests, or another request of yours is still running. Please try again later.';
$string['errorrating'] = 'Error, you cannot rate now. Please try again later.';
$string['existingfeedback'] = 'Existing feedback';
$string['exportcsv'] = 'Export CSV';
$string['feedbackdeleted'] = 'Phrase deleted successfully';
$string['feedbacklabel'] = 'Send us your comment (optional)';
$string['feedbackplaceholder'] = 'Describe your experience...';
$string['feedbackprivacynotice'] = 'Your name is not sent with your comment, and the names of people in the course and the email addresses written in it are hidden before an AI analyses it. A name written only in lowercase, or of someone outside the course, may not be recognised. Please do not include personal data.';
$string['feedbackresponses'] = 'Feedback Responses';
$string['feedbacksaved'] = 'Feedback saved successfully';
$string['filterplaceholder'] = 'Filter by course, activity or comment...';
$string['frequentwords'] = 'Frequent Words';
$string['generalsettings'] = 'General Settings';
$string['generatecommentai'] = 'Generate AI analysis comments';
$string['generatecommentaicourse'] = 'Generate AI analysis course';
$string['generatecommentaierror'] = 'Dont generate AI.... ';
$string['generatecommentaiglobal'] = 'Generate AI analysis global';
$string['generatecommentaiprocess'] = 'Generate AI analysis.... ';
$string['getstarted'] = 'Get Started';
$string['getstarteddescription'] = 'Once students start rating activities and resources, their feedback will appear here in comprehensive reports.';
$string['globalreportsummary'] = 'Global Report Summary';
$string['globalsatisfaction'] = 'Global Satisfaction';
$string['gotopage'] = 'Go to page:';
$string['hidecomments'] = 'Hide Comments';
$string['like'] = 'Like';
$string['likeactivitie'] = 'I Like activity';
$string['likecomment'] = 'Comment (optional)';
$string['likes'] = 'Likes';
$string['loading'] = 'Loading...';
$string['managefeedback'] = 'Manage predefined responses';
$string['managefeedbackdislike'] = 'Predefined responses dislike 👎';
$string['managefeedbacklike'] = 'Predefined responses like 👍';
$string['maxcommentlength'] = 'Maximum character limit for student comments';
$string['maxcommentlength_desc'] = 'Maximum number of characters allowed in the free-text comment field of the rating widget. Default: 200.';
$string['negativecomments'] = 'Negative Comments';
$string['next'] = 'Next';
$string['nocomments'] = 'No comments';
$string['nocommentsfound'] = 'No comments found';
$string['nodata'] = 'No data available in the report.';
$string['nodataavailable'] = 'No data available';
$string['nodatadescription'] = 'No ratings have been submitted for activities in this course yet.';
$string['nofeedback'] = 'No feedback has been added yet';
$string['noglobaldataavailable'] = 'No Global Data Available';
$string['noglobaldatadescription'] = 'No ratings have been submitted for any activities across all courses yet.';
$string['noratings'] = 'No ratings';
$string['nostatsavailable'] = 'No statistics available yet. Ratings will appear here once students start rating activities.';
$string['of'] = 'of';
$string['pages'] = 'pages';
$string['pluginname'] = 'Ranking Activities AI';
$string['positivecomments'] = 'Positive Comments';
$string['previous'] = 'Previous';
$string['print'] = 'Print';
$string['privacy:metadata:datacurso_ai'] = 'Rating comments are sent to the Datacurso AI service, without their author or user ID, to generate an analysis of the comments. The names of people in the course and the email addresses written inside a comment are replaced before it is sent; a single name in lowercase, or of someone outside the course, may not be recognised. The service cannot link a comment to a student.';
$string['privacy:metadata:datacurso_ai:activity'] = 'The name of the rated activity.';
$string['privacy:metadata:datacurso_ai:activity_type'] = 'The type of the rated activity module.';
$string['privacy:metadata:datacurso_ai:approvalpercent'] = 'The percentage of positive ratings of the activity.';
$string['privacy:metadata:datacurso_ai:course'] = 'The full name of the course the rated activity belongs to.';
$string['privacy:metadata:datacurso_ai:feedback'] = 'The free-text comment written by the student with the rating, without its author. The names of people in the course and the email addresses inside it are replaced before sending.';
$string['privacy:metadata:datacurso_ai:lang'] = 'The language of the user who requests the analysis. Added by the Datacurso AI provider to every request.';
$string['privacy:metadata:datacurso_ai:rating'] = 'The vote (like or dislike) of each comment, sent without its author.';
$string['privacy:metadata:datacurso_ai:service_retention'] = 'The Datacurso AI service processes each request in memory and does not store the comments, so there is nothing of them to erase there. The services keep the usage limit counters and the technical records of each request under the pseudonym of the user who makes it; the Datacurso AI provider (version 2.5.1 or later) erases and exports them through the Privacy API. A limit counter still open is kept until its window ends, unless the account is deleted. The consumption of each request is recorded, under the same pseudonym, in the credit ledger of the Datacurso shop for billing, and is kept while the license exists. Erasing and exporting that ledger is not automatic by default: it is requested from Datacurso support, quoting the pseudonym. The pseudonym is the same for every request of a user on this site on purpose, because the usage limit is counted per person.';
$string['privacy:metadata:datacurso_ai:site_id'] = 'The code of this site. Added by the Datacurso AI provider to every request.';
$string['privacy:metadata:datacurso_ai:site_url'] = 'The web address of this site. Added by the Datacurso AI provider to every request.';
$string['privacy:metadata:datacurso_ai:totals'] = 'The totals of likes, dislikes and approval percentages per activity (course analysis) or for the whole site (global analysis), with the course and activity names.';
$string['privacy:metadata:datacurso_ai:userid'] = 'The pseudonymous code of the user who requests the AI analysis (never the author of a comment). Added by the Datacurso AI provider.';
$string['privacy:metadata:local_datacurso_ratings'] = 'Stores user ratings and comments on course modules.';
$string['privacy:metadata:local_datacurso_ratings:categoryid'] = 'The category related to the rating.';
$string['privacy:metadata:local_datacurso_ratings:cmid'] = 'The course module related to the rating.';
$string['privacy:metadata:local_datacurso_ratings:courseid'] = 'The course related to the rating.';
$string['privacy:metadata:local_datacurso_ratings:feedback'] = 'Optional textual feedback provided with the rating.';
$string['privacy:metadata:local_datacurso_ratings:rating'] = 'The numeric rating value provided by the user.';
$string['privacy:metadata:local_datacurso_ratings:timecreated'] = 'The time when the rating was created.';
$string['privacy:metadata:local_datacurso_ratings:timemodified'] = 'The time when the rating was last modified.';
$string['privacy:metadata:local_datacurso_ratings:userid'] = 'The ID of the user who submitted the rating.';
$string['privacy:subcontext:ratings'] = 'Ratings';
$string['rateactivity'] = 'Rate this activity';
$string['ratedactivities'] = 'Rated Activities';
$string['ratedthanks'] = 'Thanks for your rating!';
$string['rating'] = 'Rating';
$string['ratingsaved'] = 'Rating saved successfully!';
$string['ratingsdisabled'] = 'Ratings are disabled for this activity.';
$string['ratingsreport'] = 'General Rating Report';
$string['ratingsreporttitle'] = 'Ratings Report';
$string['records'] = 'records';
$string['refresh'] = 'Refresh';
$string['reports'] = 'Reports & Statistics';
$string['reports_desc'] = 'View rating statistics and reports';
$string['reportsummary'] = 'Report Summary';
$string['satisfaction'] = 'Satisfaction Rate';
$string['savefeedback'] = 'Save feedback';
$string['searchactivities'] = 'Search activities...';
$string['searchcategories'] = 'Search categories';
$string['searchcourses'] = 'Search courses';
$string['searchincomments'] = 'Search in comments';
$string['send'] = 'Send';
$string['settingstitle'] = 'General Settings';
$string['showcourses'] = 'Show courses:';
$string['showing'] = 'Showing page';
$string['studentfeedback'] = 'Student Feedback';
$string['task_skipped_plugindisabled'] = 'The plugin is disabled in the Datacurso AI provider; the task is skipped.';
$string['task_updaterecommendationscache'] = 'Update courses recommendations cache';
$string['total'] = 'total';
$string['totalactivities'] = 'Total Activities';
$string['totalcomments'] = 'Total Comments';
$string['totalcourses'] = 'Total courses';
$string['totalratings'] = 'Total Ratings';
$string['type'] = 'Type';
$string['unsupportedmodule'] = 'This activity type does not support ratings.';
$string['viewactivity'] = 'View Activity';
$string['viewcomments'] = 'View Comments';
