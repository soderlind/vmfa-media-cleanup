<?php
/**
 * Plugin Name:       Virtual Media Folders - Media Cleanup
 * Plugin URI:        https://github.com/soderlind/vmfa-media-cleanup
 * Description:       Media maintenance add-on for Virtual Media Folders. Detect unused, duplicate, and oversized media — then archive, trash, or flag for review.
 * Version:           1.4.2
 * Requires at least: 7.0
 * Requires PHP:      8.3
 * Requires Plugins:  virtual-media-folders
 * Author:            Per Soderlind
 * Author URI:        https://soderlind.no
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       vmfa-media-cleanup
 * Domain Path:       /languages
 *
 * @package VmfaMediaCleanup
 */

declare(strict_types=1);

namespace VmfaMediaCleanup;

defined( 'ABSPATH' ) || exit;

// Plugin constants.
define( 'VMFA_MEDIA_CLEANUP_VERSION', '1.4.2' );
define( 'VMFA_MEDIA_CLEANUP_FILE', __FILE__ );
define( 'VMFA_MEDIA_CLEANUP_PATH', plugin_dir_path( __FILE__ ) );
define( 'VMFA_MEDIA_CLEANUP_URL', plugin_dir_url( __FILE__ ) );
define( 'VMFA_MEDIA_CLEANUP_BASENAME', plugin_basename( __FILE__ ) );

// Require Composer autoloader.
if ( file_exists( VMFA_MEDIA_CLEANUP_PATH . 'vendor/autoload.php' ) ) {
	require_once VMFA_MEDIA_CLEANUP_PATH . 'vendor/autoload.php';
}

// Initialize Action Scheduler early (must be loaded before plugins_loaded).
use VirtualMediaFolders\Addon\ActionSchedulerLoader;

if ( class_exists( ActionSchedulerLoader::class ) ) {
	ActionSchedulerLoader::maybe_load( VMFA_MEDIA_CLEANUP_PATH );
}

/**
 * Initialize the plugin.
 *
 * @return void
 */
function init(): void {
	// The parent plugin (Virtual Media Folders 2.0.0+) provides the add-on base class.
	if ( ! class_exists( \VirtualMediaFolders\Addon\AbstractPlugin::class ) ) {
		add_action( 'admin_notices', __NAMESPACE__ . '\\missing_parent_notice' );
		return;
	}

	// Update checker via GitHub releases.
	if ( ! class_exists( \Soderlind\WordPress\GitHubUpdater::class ) ) {
		require_once __DIR__ . '/class-github-updater.php';
	}
	\Soderlind\WordPress\GitHubUpdater::init(
		github_url: 'https://github.com/soderlind/vmfa-media-cleanup',
		plugin_file: VMFA_MEDIA_CLEANUP_FILE,
		plugin_slug: 'vmfa-media-cleanup',
		name_regex: '/vmfa-media-cleanup\.zip/',
		branch: 'main',
	);

	// Boot the plugin.
	Plugin::get_instance()->init();
}

add_action( 'plugins_loaded', __NAMESPACE__ . '\\init', 20 );

/**
 * Admin notice shown when the required parent plugin is missing or outdated.
 *
 * @return void
 */
function missing_parent_notice(): void {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	printf(
		'<div class="notice notice-error"><p>%s</p></div>',
		esc_html__(
			'Virtual Media Folders - Media Cleanup requires the "Virtual Media Folders" plugin (version 2.0.0 or later) to be installed and active.',
			'vmfa-media-cleanup'
		)
	);
}

/**
 * Activation hook.
 *
 * @return void
 */
function activate(): void {
	// Set default settings if not exists.
	if ( false === get_option( 'vmfa_media_cleanup_settings' ) ) {
		update_option(
			'vmfa_media_cleanup_settings',
			array(
				'image_size_threshold'    => 2097152,    // 2 MB.
				'video_size_threshold'    => 52428800,   // 50 MB.
				'audio_size_threshold'    => 10485760,   // 10 MB.
				'document_size_threshold' => 10485760,   // 10 MB.
				'hash_algorithm'          => 'sha256',
				'scan_batch_size'         => 200,
				'archive_folder_name'     => 'Archive',
				'extra_meta_keys'         => array(),
			)
		);
	}

	// Initialize scan progress option.
	if ( false === get_option( 'vmfa_cleanup_scan_progress' ) ) {
		update_option(
			'vmfa_cleanup_scan_progress',
			array(
				'status'       => 'idle',
				'phase'        => '',
				'total'        => 0,
				'processed'    => 0,
				'started_at'   => null,
				'completed_at' => null,
			)
		);
	}

	// Create the reference index table.
	Services\ReferenceIndex::create_table();
}

register_activation_hook( __FILE__, __NAMESPACE__ . '\\activate' );

/**
 * Deactivation hook.
 *
 * @return void
 */
function deactivate(): void {
	// Unschedule all pending actions.
	if ( function_exists( 'as_unschedule_all_actions' ) ) {
		as_unschedule_all_actions( 'vmfa_cleanup_build_index_batch' );
		as_unschedule_all_actions( 'vmfa_cleanup_run_detectors' );
		as_unschedule_all_actions( 'vmfa_cleanup_finalize_scan' );
	}

	// Reset scan progress.
	update_option(
		'vmfa_cleanup_scan_progress',
		array(
			'status'       => 'idle',
			'phase'        => '',
			'total'        => 0,
			'processed'    => 0,
			'started_at'   => null,
			'completed_at' => null,
		)
	);
}

register_deactivation_hook( __FILE__, __NAMESPACE__ . '\\deactivate' );
