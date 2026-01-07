<?php
/**
 * Services Post Type Class
 *
 * Registers the custom 'Service' post type
 */

class Services_Post_Type {

	/**
	 * Register custom post type
	 */
	public static function register_custom_post_type() {
		$labels = array(
			'name'                  => _x( 'Services', 'Post type general name', 'services-manager' ),
			'singular_name'         => _x( 'Service', 'Post type singular name', 'services-manager' ),
			'menu_name'             => _x( 'Services', 'Admin Menu text', 'services-manager' ),
			'name_admin_bar'        => _x( 'Service', 'Add New on Toolbar', 'services-manager' ),
			'add_new'               => __( 'Add New', 'services-manager' ),
			'add_new_item'          => __( 'Add New Service', 'services-manager' ),
			'new_item'              => __( 'New Service', 'services-manager' ),
			'edit_item'             => __( 'Edit Service', 'services-manager' ),
			'view_item'             => __( 'View Service', 'services-manager' ),
			'all_items'             => __( 'All Services', 'services-manager' ),
			'search_items'          => __( 'Search Services', 'services-manager' ),
			'parent_item_label'     => __( 'Parent Service:', 'services-manager' ),
			'not_found'             => __( 'No services found.', 'services-manager' ),
			'not_found_in_trash'    => __( 'No services found in Trash.', 'services-manager' ),
			'featured_image'        => _x( 'Service Image', 'Overrides the "Featured Image" label', 'services-manager' ),
			'set_featured_image'    => _x( 'Set service image', 'Overrides the "Set featured image" label', 'services-manager' ),
			'remove_featured_image' => _x( 'Remove service image', 'Overrides the "Remove featured image" label', 'services-manager' ),
			'use_featured_image'    => _x( 'Use as service image', 'Overrides the "Use as featured image" label', 'services-manager' ),
		);

		$args = array(
			'labels'             => $labels,
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_rest'       => true,
			'query_var'          => true,
			'rewrite'            => array( 'slug' => 'service' ),
			'capability_type'    => 'post',
			'has_archive'        => true,
			'hierarchical'       => false,
			'menu_icon'          => null, // Will be set dynamically by Services_Admin
			'supports'           => array( 'title', 'editor', 'author', 'thumbnail', 'revisions', 'custom-fields' ),
			'taxonomies'         => array( 'category', 'post_tag' ), // Use standard WordPress categories
		);

		register_post_type( 'service', $args );
	}

	/**
	 * Plugin activation
	 */
	public static function on_activate() {
		// Register post type on activation
		self::register_custom_post_type();
		// Flush rewrite rules
		flush_rewrite_rules();
	}

	/**
	 * Plugin deactivation
	 */
	public static function on_deactivate() {
		// Flush rewrite rules
		flush_rewrite_rules();
	}
}
