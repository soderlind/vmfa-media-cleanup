=== Virtual Media Folders — Media Cleanup ===
Contributors: PerS
Tags: media, cleanup, unused, duplicates, virtual-media-folders
Requires at least: 7.0
Tested up to: 7.2
Requires PHP: 8.3
Stable tag: 1.4.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Find and manage unused, duplicate, and oversized media in your WordPress library. Add-on for Virtual Media Folders.

== Description ==

Media Cleanup is an add-on for [Virtual Media Folders](https://wordpress.org/plugins/virtual-media-folders/). It scans your media library and gives you tools to deal with:

* **Unused media** — attachments not referenced in any post content, featured image, widget, or site option.
* **Duplicates** — files with identical content (SHA-256 hashes), regardless of filename.
* **Oversized files** — media exceeding configurable size thresholds per type (images, video, audio, documents).

**Nothing is deleted automatically.** Every action requires explicit user confirmation.

= What you can do =

* **Archive** items to a virtual folder (file stays on disk, just categorised).
* **Trash** items (reversible — restore from the Trash tab).
* **Flag** items for later review.
* **Set primary** in a duplicate group and trash the copies in one click.

= How it works =

* Deep content scanning — Gutenberg blocks, classic editor, page builder meta (Elementor, Beaver Builder, Fusion Builder), featured images, widgets, and site options.
* Background scanning via Action Scheduler for large libraries.
* React-based admin dashboard with seven tabs: Scan, Unused, Duplicates, Oversized, Flagged, Trash, Settings.
* Full WP-CLI support for scripted workflows.
* Hooks and filters for developers — see [Developer Guide](https://github.com/soderlind/vmfa-media-cleanup/blob/main/docs/DEVELOPER.md).
* Translation-ready — ships with Norwegian Bokmål (nb_NO).

== Installation ==

1. Install and activate [Virtual Media Folders](https://wordpress.org/plugins/virtual-media-folders/).
2. Upload or install this plugin and activate it.
3. Go to **Media → Virtual Folders → Media Cleanup**.

== Frequently Asked Questions ==

= Does this delete files automatically? =

No. The plugin only detects issues. All actions (archive, trash, delete, flag) are user-initiated and require confirmation.

= How does archiving work? =

Archiving moves a media item into an "Archive" virtual folder. The actual file stays in its original location on disk — only the taxonomy term changes. The folder name is configurable in Settings.

= Can I restore trashed media? =

Yes. Trashed media appears in the Trash tab and can be restored or permanently deleted.

= What about page builders? =

The reference scanner checks known meta keys for Elementor, Beaver Builder, Fusion Builder, and similar page builders. You can add custom meta keys with the `vmfa_cleanup_reference_meta_keys` filter.

= Does it work with large libraries? =

Yes. Scanning runs in the background via Action Scheduler with configurable batch sizes.

== Screenshots ==

1. Dashboard with scan progress and statistics.
2. Unused media list with bulk actions.
3. Duplicate groups with primary selection.
4. Settings panel with threshold configuration.

== Changelog ==

= 1.4.3 =
* Fixed: `wp vmfa-cleanup` commands no longer fail with a PHP fatal error (ArgumentCountError); the CLI command is now registered as an instance.
* Fixed: `wp vmfa-cleanup list` works as documented.

= 1.4.2 =
* Fixed: Starting or re-running a scan no longer fails with a PHP fatal error (call to the removed Plugin::maybe_load_action_scheduler()).
* Changed: Minimum WordPress version is now 7.0.
* Changed: Updated dependencies, including Action Scheduler 4.

= 1.4.1 =
* Changed: Tested up to WordPress 7.2.

= 1.4.0 =
* Changed: Styles use WordPress Design System tokens, so the UI follows WordPress 7 styling. On WordPress 6.8–6.9 with Virtual Media Folders 2.2.0+, the classic admin palette is used.
* Changed: Built-in token fallbacks keep the add-on looking right with older Virtual Media Folders versions.
* Changed: Accent colors follow the admin color scheme.
* Removed: Separate WordPress 7 override stylesheet.

= 1.3.2 =
* Fixed: Prevent a fatal error when the "Virtual Media Folders" parent plugin is missing or older than 2.0.0; show an admin notice instead.
* Changed: Tested up to WordPress 7.1.

= 1.3.1 =
* Fixed: Action Scheduler now bundles into `vendor/woocommerce/action-scheduler/` instead of being relocated by `composer/installers`, restoring the release build and runtime loader.
* Security: Resolved the majority of Dependabot alerts by updating build/test dependencies (`@wordpress/scripts` 31 → 32, `@wordpress/components` → 36). Remaining alerts are dev-only transitive dependencies.
* Changed: Added grouped `.github/dependabot.yml` config to consolidate future dependency update PRs.

= 1.3.0 =
* Changed: Refactored Plugin class to extend VMF core `AbstractPlugin` base class
* Changed: Extracted settings tab into new `Admin\SettingsTab` extending `AbstractSettingsTab`
* Changed: Replaced inline Action Scheduler loading with `ActionSchedulerLoader`
* Changed: Removed duplicated singleton boilerplate, textdomain loading, and WP 7 compat CSS

= 1.2.0 =
* Added: WP 7.0+ design-token style overrides for scan, results, duplicate, and settings panels

= 1.1.3 =
* Security: Updated npm dependencies.

= 1.1.2 =
* Changed: Tested up to WordPress 7.0

= 1.1.1 =
* Fixed: Added Node.js build step to GitHub Actions release workflows (zip was missing JS/CSS assets)
* Fixed: Added build/index.js verification check to release workflows

= 1.1.0 =
* Changed: Replaced inline plugin updater with shared `class-github-updater.php`

= 1.0.0 =
* Bump to stable 1.0.0 release.

= 0.5.1 =
* Fixed: Removed stray character from main plugin file.
* Fixed: Added `defined( 'ABSPATH' ) || exit` guards to all PHP source files.
* Added: `uninstall.php` for clean plugin removal (drops custom tables and deletes options).

= 0.5.0 =
* Changed: Integrated as subtab within parent plugin's settings page
* Changed: Dashboard tabs (Scan, Duplicates, etc.) now appear under Media Cleanup subtab
* Fixed: Version constant mismatch (was 0.3.0, now matches header 0.5.0)

= 0.4.0 =
* Added: StatsCard component showing Total Media, Unused, Duplicates, and Oversized counts at dashboard top.
* Changed: Tabs now appear above the stats card (consistent with AI Organizer).
* Removed: Inline stats from dashboard header (replaced by StatsCard).

= 0.3.0 =
* Added: Settings tab — oversized thresholds, scan depth, batch size, auto-scan, archive folder name.
* Added: "Start Scan" button on empty result tabs.
* Added: Full i18n pipeline and Norwegian Bokmål (nb_NO) translation.
* Fixed: Settings panel error when fetch fails.
* Fixed: SelectControl uppercase label — replaced with native select elements.
* Fixed: Settings UI spacing and section styling.

= 0.2.0 =
* Added: Reference count display on duplicate group members.
* Added: Warning confirmation when trashing in-use duplicate media.
* Fixed: PHP 8.x error in ReferenceIndex::get_total_posts().
* Fixed: Scan status mismatch preventing UI completion.
* Fixed: Results/duplicates response parsing from REST API.
* Fixed: Dashboard stats key mismatch with backend response.

= 0.1.0 =
* Initial release.
* Unused, duplicate, and oversized media detection.
* Archive, trash, and flag actions.
* Action Scheduler background scanning.
* WP-CLI commands and REST API.
* React admin dashboard.
