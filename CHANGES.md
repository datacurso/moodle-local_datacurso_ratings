# Changelog

All notable changes to this plugin will be documented in this file.

## [1.1.5-wp] - 2026-12-23

**Compatibility note:** This version is compatible only with **Moodle Workplace 4.5**.

Brings release 1.1.5 of the Moodle 4.5 branch to Moodle Workplace and keeps the analyses, the recommendations and the switch of each tenant. The changes are listed under 1.1.5 below; what differs on Workplace is listed here.

### Changed

- Requires `aiprovider_datacurso` 2026121802 (1.10.3-wp), the first Workplace release that signs the requests, words the refusals of the request limit and erases what the services keep
- The AI analysis buttons tell a request over the limit in the words of the provider, with the time to try again. An answer the provider does not recognise is still told with a message of this plugin (`error_ai_request_limit`, in every language) instead of "HTTP error 429" (`tests/ai_analysis_test.php`)
- The scheduled recommendations task runs whatever the state of the plugin in each tenant: it no longer computes anything for the users, it only drops cached data (`tests/plugin_disabled_test.php`)

### Removed

- The string `task_skipped_tenantdisabled`, which nothing uses any more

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

## [1.1.3-wp] - 2026-11-11

**Compatibility note:** This version is compatible only with **Moodle Workplace 4.5**.

### Changed
- CI runs on Jenkins only, against Moodle 4.5 (`moodleBranch: 'MOODLE_405_STABLE'`), matching `$plugin->supported = [405, 405]`

### Removed
- GitHub Actions plugin CI workflow (`plugin-ci.yml`), which also ran Moodle 5.0 and 5.1, not supported by this branch

## [1.1.2-wp] - 2026-11-09

**Compatibility note:** This version is compatible only with **Moodle Workplace 4.5**.

### Changed
- The plugin follows its state in the Datacurso AI provider (Site administration > AI > Datacurso plugins list), which switches it on or off per tenant. The plugin no longer has an "Enabled" switch of its own: the site setting `enabled` and the tenant settings page (`admin/setting_tenant.php`) are removed. While the plugin is disabled for a tenant, its users get the provider message on the report pages and their web services, do not see the rating widget or the course settings section, cannot rate, and do not see the course and admin report links; the AI analysis buttons of the reports show the provider message as a Moodle notification. The recommendations task skips the users of every tenant that has the plugin disabled and logs `task_skipped_tenantdisabled` for each of them.
- Upgrade (2026110902): the old switch values are copied into the provider before they are deleted. The value each tenant had saved becomes the provider value of that tenant, and the site value becomes the provider site default, so tenants that never saved their own keep following it. A value the provider already has for a tenant (or for the site) is never overwritten, except that a disabled old site value always wins over the provider site value: that value may only have been seeded (enabled) by the provider's own upgrade, so the plugin no longer turns back on after an administrator had switched it off (RATINGS-MIG-001).
- The strings `enableplugin`, `enableplugin_desc`, `enableforcourse_desc` and `task_skipped_plugindisabled` are removed, `task_skipped_tenantdisabled` is added, and `enableforcourse_help` no longer mentions a global switch.
- Requires `aiprovider_datacurso` 2026110901.

## [1.1.1-wp] - 2026-11-04

**Compatibility note:** This version is compatible only with **Moodle Workplace 4.5**.

### Fixed
- The comments and course AI analyses send the approval percentages as whole numbers, so the Datacurso AI service no longer rejects them with HTTP 422 when the ratio is not a whole number (#15)
- The title of the comments modal on the course ratings report shows the activity name again (#17)
- The footer of the comments modal shows the current page number instead of an empty value (#18)
- The Previous, Next and page number links of the comments modal work when there are more than 20 comments, and a page change no longer triggers duplicate web service calls (#19)

## [1.1.0-wp] - 2026-10-07

**Compatibility note:** This version is compatible only with **Moodle Workplace 4.5**.

Brings `main` (1.0.5 to 1.1.0, entries below) into the Workplace branch, which was at 1.0.4-wp, and keeps ratings, feedback phrases and course settings per tenant.

### Fixed
- **Ratings and feedback phrases can be saved after an upgrade**: 1.0.4-wp declared `tenant_id` on the ratings and on the feedback phrases as a required column without a default, so a site upgraded to a release that does not set it failed with `Field 'tenant_id' doesn't have a default value` on every new rating and phrase. A new upgrade step gives the column a default of 0, adds it on sites that ran the plugin without Workplace, moves the course settings to one row per course and tenant, and assigns the ratings saved without a tenant to the tenant of the person who rated.
- **Course recommendations stay within the courses a user may see**: the recommendations picked from the 300 most recent visible courses of the whole site, so on Workplace a user was recommended courses of other tenants, with their names, although Workplace hides those course lists from them. Each candidate is now checked with `core_course_category::can_view_course_info()` for the user, and the fallback like ratio is computed per tenant.
- **The plugin runs without `tool_tenant`**: every tenant lookup goes through `local\tenancy`, which falls back to a single implicit tenant (0) and the site settings, instead of calling `\tool_tenant\tenancy` directly, which failed on the CI site.

### Changed
- **Ratings switched on per tenant, with a site default**: the tenant settings page decides for its tenant; a tenant that never saved it follows the "Enable plugin in courses" setting of the site, which is back on a site settings page together with the comment limit from `main`.
- **Shared phrases and course settings**: phrases and course settings saved under tenant 0 (those of a site that ran the plugin without tenancy) apply to every tenant that has not set its own.
- **The global report and the global AI analysis** count the ratings of the tenant of the administrator only.
- **Backup and restore** carry the tenant of the course settings, and restored ratings take the tenant of the user they belong to.
- **Declared support** is `[405, 405]` and Jenkins runs Moodle 4.5 only.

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
