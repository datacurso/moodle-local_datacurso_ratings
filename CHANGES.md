# Changelog

All notable changes to this plugin will be documented in this file.

## [1.1.5] - 2026-12-23

**Compatibility note:** This version is compatible only with **Moodle 4.5**.

Request limit v2, privacy fixes and clearer messages when the AI usage limit is reached. The AI provider now words the refusals in plain language and tells the moment to try again as "today at 9:03 PM", "tomorrow at 8:00 AM" or "on Monday 21 December at 8:00 AM", in the time zone and language of the user, without the year.

### Fixed

- LOCAL_DATACURSO_RATINGS-PRIV-001: the privacy declaration tells apart what the services keep and how each part is erased. The usage limit counters and the technical records of the requests are erased and exported by the AI provider (1.10.3 or later) through the Privacy API. The consumption is recorded under the pseudonym in the credit ledger of the Datacurso shop while the license exists; erasing and exporting it is not automatic by default and is requested from Datacurso support. Updated in every language (`privacy_provider_test::test_external_location_declares_what_the_service_keeps`)
- The names of other people of the course (enrolled, or who rated the activity) written in a comment are replaced by `[NAME]` before the comments are sent to the AI service; until now only the author's data and the email addresses were hidden. The notice to students and the privacy declaration say what is recognised, in the seven language packs (`tests/comment_masker_test.php`, `tests/ai_analysis_test.php`)
- The course analysis sends the name of each activity, as the privacy declaration says, instead of its type and internal number

### Changed

- The AI analysis buttons show the message of the provider when the user already has a request in progress (`error_request_in_progress`), as they do for the request limit. The limit is counted by the Datacurso services, not by Moodle, and the test of the three buttons now checks the refusals of the services (`tests/ai_analysis_test.php`)
- AI request limit: the three AI analysis buttons (activity comments, course and global) share one request quota per user, which the Datacurso AI Provider enforces and which is on by default with a documented value of 10 requests per user per hour. An unconfigured site is not refused: the default applies and an administrator can change it or turn it off. A short note under each button says that the buttons share one quota, translated in the seven language packs, and the README documents the default. New tests check that, over the limit, each of the three functions fails with the provider message and its retry time without contacting the AI service
- LOCAL_DATACURSO_RATINGS-PRIV-001: the privacy declaration says what the Datacurso AI service keeps of the comments. The rating routes of the service analyse each request in memory and store no comment, so there is no remote copy to erase; the service only records the consumption of each request under the pseudonym of the user who asks for the analysis; the entry about the credit ledger, under Fixed, says how each record is erased. The pseudonym is the same for every request of that user on purpose, because the usage limit is counted per person. New field `service_retention` of the external location, in the seven language packs (`tests/privacy_provider_test.php`, `test_external_location_declares_what_the_service_keeps`)
- Privacy declaration completed: vote, totals, site code, site address, language and the pseudonymous requester code sent with the AI analyses, and a statement that comments travel without their author (LOCAL_DATACURSO_RATINGS-PRIV-001; test: `tests/privacy_provider_test.php`, `test_get_metadata_declares_table_and_external_ai_location`).
- The AI analysis of comments replaces the author's name, email address, username and ID number, and any other email address, written inside a comment before it is sent. The rating form now tells students this. (LOCAL_DATACURSO_RATINGS-PRIV-001; tests: `tests/comment_masker_test.php`, `test_identity_of_the_author_is_replaced` and `test_other_email_addresses_are_hidden`).
- The scheduled recommendations task no longer writes a recommendations entry per user (nothing read it); it only refreshes the shared course dataset and removes entries left by earlier versions.

## [1.1.3] - 2026-11-11

**Compatibility note:** This version is compatible only with **Moodle 4.5**.

### Changed
- `$plugin->supported` narrowed to `[405, 405]`: this branch (`MOODLE_405_STABLE`) serves Moodle 4.5 only and requires `aiprovider_datacurso` 2026110400 from the provider's Moodle 4.5 line. Moodle 5.0 to 5.3 are served by `MOODLE_503_STABLE` and Moodle Workplace 4.5 by `WORKPLACE_405_STABLE`
- CI runs on Jenkins only, against Moodle 4.5 (mariadb and pgsql)

### Removed
- GitHub Actions workflows: plugin CI (`plugin-ci.yml`) and the moodle.org release workflow (`moodle-release.yml`)

## [1.1.2] - 2026-11-06

**Compatibility note:** This version is compatible from **Moodle 4.5** to **Moodle 5.3**.

### Changed
- The plugin follows its state in the Datacurso AI provider (Site administration > AI > Datacurso plugins list). While it is disabled, the report pages and their web services show the provider message, the rating widget and the course settings section are not shown, ratings are rejected, the recommendations task skips its run and logs `task_skipped_plugindisabled`, and the course and admin report links are hidden. The AI analysis buttons of the reports show the provider message as a Moodle notification.
- The "Enable plugin in courses" setting moved to the Datacurso AI provider, which keeps its value. The plugin's own `enabled` setting is removed on upgrade (2026110500). The strings `enableplugin`, `enableplugin_desc` and `enableforcourse_desc` are removed, and `enableforcourse_help` no longer mentions a global switch.
- Requires `aiprovider_datacurso` 2026110400.

## [1.1.1] - 2026-11-04

**Compatibility note:** This version is compatible from **Moodle 4.5** to **Moodle 5.3**.

### Changed
- `$plugin->supported` extended to `[405, 503]` for the Moodle 5.2 and 5.3 release lines. CI tests Moodle 4.5, 5.0, 5.1, 5.2 and 5.3

### Fixed
- The comments and course AI analyses send the approval percentages as whole numbers, so the Datacurso AI service no longer rejects them with HTTP 422 when the ratio is not a whole number (#15)
- The title of the comments modal on the course ratings report shows the activity name again (#17)
- The footer of the comments modal shows the current page number instead of an empty value (#18)
- The Previous, Next and page number links of the comments modal work when there are more than 20 comments, and a page change no longer triggers duplicate web service calls (#19)

## [1.1.0]

### Security
- Privacy API provider rewritten to use the module context, with userlist support and the Datacurso AI service declared as an external location.
- Event observers delete ratings when a course or course module is deleted.
- New `local/datacurso_ratings:rate` capability; `save_rating` now rejects guests, disabled courses and unsupported module types server side, and cleans feedback as `PARAM_TEXT`.
- Capability context levels corrected and two unused capabilities removed.
- AI analysis error message is escaped in the template instead of being rendered as raw HTML.
- CSV exports neutralise formula injection (`=`, `+`, `-`, `@`, tab, carriage return) via a shared `csv_utils` AMD helper.
- `get_activity_comments` clamps `perpage` to an allowed page size and `page` to a non-negative value (no division by zero on `perpage=0`).
- Inline `onclick` handlers removed from the report templates in favour of `data-action` listeners.
- `maxcommentlength` is bounded to 1..2000 (falls back to 200) through `local_datacurso_ratings_get_max_comment_length()`.

### Fixed
- Predefined feedback phrases are no longer double-escaped, so phrases containing `&` or `"` match the stored phrase and are exempt from the free-text limit.
- Stray backtick removed from the AI analysis response template.

### Changed
- `update_recommendations_cache` streams user ids with a recordset and computes the global like ratio once per run; `service::get_recommendations_for_user()` accepts an optional precomputed ratio.
- Version bumped to 2026092401.

## [1.0.7]

### Added
- Feedback length validation distinguishes free-text comments from predefined phrases: the `maxcommentlength` limit truncates free text only, while admin phrases are stored in full.

### Changed
- Release metadata updates.

## [1.0.6]

### Added
- CSV export internationalization: localized filenames and headers across 7 languages (DE, EN, ES, FR, ID, PT-BR, RU).
- Configurable comment character limit via admin setting `maxcommentlength` (default: 200) with server-side truncation and frontend `maxlength` enforcement.
- Backup and restore support for plugin data.
- Course rating localization strings across all supported languages.
- Comment toggle ("Hide Comments") localization across all supported languages.
- Comprehensive PHPUnit test suite: access control, AI analysis, backup/restore, courselib, feedback service, helpers, hook callbacks, language, navigation, privacy provider, recommendations, save rating, update recommendations cache.
- Behat feature tests for AI button access control and widget visibility across activity types.
- AI services API stub for isolated PHPUnit testing.
- Feedback text length validation with corresponding tests.

### Changed
- Migrated external classes from legacy `require_once(externallib.php)` to `core_external\*` namespace.
- Added `get_ai_client()` factory method to AI analysis classes for testability.
- Updated plugin CI workflow with Behat step and faildump upload.

### Fixed
- Enrollment and unique constraint issues in tests.
- Mustache lint errors with example contexts in templates.
- PHPCS formatting in `save_rating`.
- Removed chat and survey Behat scenarios (modules removed in Moodle 5.0+).

## [1.0.5]

### Improved
- Filters and pagination in the general evaluation report for better data loading.
- CSV export of the general and course-level reports.
- AI analytics generation permissions now correctly apply to the teacher role view.
- UI bug fixes.

### Changed
- Added `$plugin->supported` to `version.php` to declare compatible Moodle versions.
- Version update to 1.0.5.
