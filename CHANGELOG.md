# Changelog

All notable user-facing changes are documented here. For WordPress.org users,
the same changelog lives in `readme.txt` and renders on the plugin's directory
page. This file follows the format described at https://keepachangelog.com.

## [Unreleased]

Nothing yet. See `ROADMAP.md` for what's planned.

## [1.2.30]

### Fixed
- Menu and admin bar names in the Visibility settings included WordPress's
  notification counts and the screen-reader text nested inside them, so items
  listed as "Comments 00 Comments in moderation" and "Yoast SEO 11
  notification". Both lists flattened the raw title with
  `wp_strip_all_tags()`, which pulls the count badge into the name; the old
  `\s*\d+\s*$` cleanup only caught trailing digits, and the digits are in the
  middle. Count and screen-reader spans are now stripped before flattening,
  by the new `Core\Labels::clean()` shared by both lists.

### Changed
- Plugin directory screenshots retaken on a clean WordPress 7.2 install at a
  viewport narrow enough to stay readable once WordPress.org scales them to
  the listing width.

## [1.2.29]

### Fixed
- Setting a replacement admin bar logo now removes the WordPress logo on its
  own. "Replace Logo" and "Remove the WordPress logo from the admin bar" were
  independent checkboxes, so an agency user who uploaded a logo but missed the
  second one shipped a client site with both logos side by side — not what a
  field labelled "Replace Logo" promises. The new `uswl_hide_wp_logo` filter
  restores the old behaviour for anyone who wants both.

### Added
- Preview Session length is configurable in General settings, 1 to 120
  minutes, where it was previously fixed at 10. The `uswl_preview_duration`
  filter overrides it. Messages that quoted "10 minutes" now quote the
  configured value.

### Changed
- `ROADMAP.md` is excluded from the shipped plugin zip. It was added after
  `.distignore` was written, so every release since 1.2.27 has bundled it into
  the download.

- Tested up to WordPress 7.2 "Vince". Plugin Check errors once the field
  trails the current release, so a WordPress major turns CI red until it is
  bumped.
- Extended the phpcs:ignore on the settings-import read in `AjaxController`
  to cover `ValidatedSanitizedInput.InputNotSanitized`. The value is
  sanitized by `sanitize_settings()` after `json_decode()`, which phpcs
  cannot follow, so it was reported as a warning on every scan.

### Notes
- Documented the WordPress.org release cooldown and automated security review
  in `CLAUDE.md`. A release is held up to 24 hours before reaching the update
  API, so a release that looks stuck for a few hours is expected.

## [1.2.28]

### Added
- Plugin directory assets: six screenshots covering General, Login, Admin,
  Dashboard, Visibility and Tools, plus the banner (772×250 and 1544×500) and
  icon (128×128 and 256×256). They live in `.wordpress-org/`, which the deploy
  workflow mirrors into the SVN `assets/` directory on every release, so they
  survive future deploys instead of being removed. Excluded from the shipped
  plugin zip via `.distignore`.

### Fixed
- `templates/admin/section-visibility.php` declared `$plugins` without the
  `uswl_` prefix that every other template variable carries. Release 1.2.3
  claimed to have prefixed all of them and missed this one; Plugin Check flags
  unprefixed globals in templates.

### Changed
- Refreshed the stale header comment in `deploy-to-wporg.yml`, which still
  described the workflow as dormant and asked for per-repo SVN secrets.
- Removed `Tested up to` from the plugin PHP header. Plugin Check now requires
  it in `readme.txt` only, so that the two cannot drift apart.

### Notes
- Verified against WordPress 7.1.4. `Tested up to` stays at `7.1` — the field
  takes a `major.minor` value, and 7.1.4 is on a branch already recorded.
- Confirmed `AdminNotices` carries no placeholder Pro upgrade URL; its only
  outbound link is the WordPress.org reviews page.

## [1.2.27]

### Fixed
- The plugin's own admin menu can no longer be hidden at all. It was
  previously protected only while preview mode was active, so hiding
  "White Label" through the normal Visibility settings removed the only
  discoverable route back into the settings screen.
- `MenuVisibility::get_max_hidden()` defaulted the
  `uswl_visibility_max_hidden_menus` filter to `5` while
  `AdminAssets::get_max_limit()` defaulted the same filter to `-1`. The method
  is unused by the settings UI, so there was no user-facing effect.

### Changed
- Verified against WordPress 7.1.3. The `Tested up to` field records `7.1`,
  since WordPress.org accepts only `major.minor` there.

## [1.2.26]

### Added
- "Hide the site icon" option in Admin Bar settings, which removes the core
  site icon shown beside the site name.
- `uswl_admin_bar_logo_position` filter (`left` or `right`).
- No-JavaScript fallback link for leaving preview mode.

### Fixed
- Custom admin bar logo rendered at full size for White Label Administrators,
  because the sizing CSS was skipped for exactly those users.
- Custom admin bar logo appeared at the far right of the left-hand items
  instead of in first position.
- "Enter Preview Mode" and "Exit Preview Mode" failed silently instead of
  reporting the error.
- Preview mode reload was blocked by the unsaved-changes warning that the
  colour pickers trigger on page load.
- "Exit Preview Mode" had no JavaScript attached outside the plugin's own
  settings screen.
- Asset cache-busting version was pinned to an old value, so stale CSS and JS
  were served after updates.

## [1.2.7]

### Fixed
- Moved inline script to an enqueued JS file.
- Added sanitization for imported settings.
- Escaped all CSS colour values before output.

## [1.2.6]

### Removed
- Custom CSS field, for WordPress.org compliance.

## [1.2.0]

### Added
- Rename sidebar menus.
- Remove dashboard widgets, core and third-party.
- Custom dashboard widget with a WYSIWYG editor.
- Hide themes from Appearance → Themes.
- Hide all admin notifications for non-White-Label users.
- Admin colour scheme: menu, submenu, notification, link and button colours.
- Hide the WordPress version from the admin footer.
- Custom admin bar logo link, or no link.
- Login page colour scheme and element hiding.
- Login logo size controls.

### Changed
- All features are free with no limits.

### Removed
- Pro upsells and feature limitations.

## [1.0.0]

- Initial release.
