<?php
/**
 * Services Admin Class
 *
 * Handles admin menu icon and styling
 */

class Services_Admin {

	/**
	 * Add admin menu icon
	 */
	public static function add_admin_icon() {
		// Get the menu item for services and add a custom icon
		global $menu;

		foreach ( $menu as $key => $item ) {
			if ( 'edit.php?post_type=service' === $item[2] ) {
				// Use a built-in dashicon
				$menu[ $key ][4] = 'menu-top toplevel_page_edit-service dashicons-before dashicons-briefcase';
				break;
			}
		}
	}

	/**
	 * Enqueue admin styles
	 *
	 * @param string $hook Current admin page
	 */
	public static function enqueue_admin_styles( $hook ) {
		// Only enqueue on service pages
		if ( strpos( $hook, 'service' ) === false ) {
			return;
		}

		wp_enqueue_style(
			'services-admin-style',
			SERVICES_PLUGIN_URL . 'assets/css/admin-style.css',
			array(),
			'1.0.0'
		);
	}
}
