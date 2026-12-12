<?php
/**
 * Plugin Name: WP Dark Mode
 * Plugin URI: https://github.com/mattmiklic/wp-dark-mode
 * Description: Match the WordPress admin and editor interface to your system's color scheme.
 * Version: 0.3.0
 * Update URI: false
 * Requires at least: 7.2
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 * Text Domain: wp-dark-mode
 */

defined( 'ABSPATH' ) || exit;

/**
 * The palette affects the whole document, including nested theme providers.
 * Only apply it by default to known WordPress screens with built-in content.
 */
function wp_dark_mode_is_core_screen( WP_Screen $screen ) {
	if ( isset( $GLOBALS['plugin_page'] ) ) {
		return false;
	}

	// Plugins can use the core list and edit screens for their own content.
	if ( $screen->post_type && empty( get_post_type_object( $screen->post_type )->_builtin ) ) {
		return false;
	}
	if ( $screen->taxonomy && empty( get_taxonomy( $screen->taxonomy )->_builtin ) ) {
		return false;
	}

	$core_screens = array(
		'dashboard', 'edit', 'post', 'revision', 'edit-tags', 'term',
		'upload', 'media', 'media-upload', 'edit-comments', 'comment',
		'link-manager', 'link', 'themes', 'theme-install', 'theme-editor',
		'site-editor', 'font-library', 'nav-menus', 'widgets',
		'plugins', 'plugin-install', 'plugin-editor', 'update', 'update-core',
		'users', 'user', 'user-edit', 'profile', 'my-sites',
		'tools', 'import', 'export', 'site-health', 'site-health-info',
		'export-personal-data', 'erase-personal-data', 'privacy-policy-guide',
		'options', 'options-general', 'options-writing', 'options-reading',
		'options-discussion', 'options-media', 'options-permalink', 'options-privacy',
		'options-connectors', 'about', 'contribute', 'credits', 'freedoms', 'privacy',
	);

	return in_array( $screen->base, $core_screens, true );
}

// Load the same tokens on PHP and React screens. Keep all plugin styles in
// the admin document so the theme still controls the editor's content iframe.
add_action(
	'admin_enqueue_scripts',
	static function ( $hook_suffix ) {
		$screen = get_current_screen();
		if ( ! $screen ) {
			return;
		}

		/**
		 * Filters whether the current screen supports system dark mode.
		 *
		 * @param bool      $enabled     Whether to load all four stylesheets.
		 * @param WP_Screen $screen      Current admin screen.
		 * @param string    $hook_suffix Current admin page hook.
		 */
		if ( ! apply_filters( 'wp_dark_mode_enabled', wp_dark_mode_is_core_screen( $screen ), $screen, $hook_suffix ) ) {
			return;
		}

		foreach ( array( 'palette', 'admin', 'editor', 'media' ) as $sheet ) {
			$dependency = 'palette' === $sheet ? 'wp-theme' : 'wp-dark-mode-palette';
			$file       = $sheet . '.css';
			wp_enqueue_style(
				'wp-dark-mode-' . $sheet,
				plugins_url( $file, __FILE__ ),
				array( $dependency ),
				filemtime( __DIR__ . '/' . $file )
			);
		}
	},
	100
);
