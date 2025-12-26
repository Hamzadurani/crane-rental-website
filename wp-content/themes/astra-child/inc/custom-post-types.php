<?php
/**
 * Custom Post Types for Crane Rental Website
 * 
 * @package Astra Child
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Fleet Custom Post Type
 */
function crane_rental_register_fleet_post_type() {
	$labels = array(
		'name'                  => _x( 'Fleet', 'Post Type General Name', 'astra-child' ),
		'singular_name'         => _x( 'Fleet Item', 'Post Type Singular Name', 'astra-child' ),
		'menu_name'             => __( 'Fleet', 'astra-child' ),
		'name_admin_bar'        => __( 'Fleet Item', 'astra-child' ),
		'archives'              => __( 'Fleet Archives', 'astra-child' ),
		'attributes'            => __( 'Fleet Attributes', 'astra-child' ),
		'parent_item_colon'     => __( 'Parent Fleet Item:', 'astra-child' ),
		'all_items'             => __( 'All Fleet Items', 'astra-child' ),
		'add_new_item'          => __( 'Add New Fleet Item', 'astra-child' ),
		'add_new'               => __( 'Add New', 'astra-child' ),
		'new_item'              => __( 'New Fleet Item', 'astra-child' ),
		'edit_item'             => __( 'Edit Fleet Item', 'astra-child' ),
		'update_item'           => __( 'Update Fleet Item', 'astra-child' ),
		'view_item'             => __( 'View Fleet Item', 'astra-child' ),
		'view_items'            => __( 'View Fleet Items', 'astra-child' ),
		'search_items'          => __( 'Search Fleet Item', 'astra-child' ),
		'not_found'             => __( 'Not found', 'astra-child' ),
		'not_found_in_trash'    => __( 'Not found in Trash', 'astra-child' ),
		'featured_image'        => __( 'Fleet Image', 'astra-child' ),
		'set_featured_image'    => __( 'Set fleet image', 'astra-child' ),
		'remove_featured_image' => __( 'Remove fleet image', 'astra-child' ),
		'use_featured_image'    => __( 'Use as fleet image', 'astra-child' ),
		'insert_into_item'      => __( 'Insert into fleet item', 'astra-child' ),
		'uploaded_to_this_item' => __( 'Uploaded to this fleet item', 'astra-child' ),
		'items_list'            => __( 'Fleet items list', 'astra-child' ),
		'items_list_navigation' => __( 'Fleet items list navigation', 'astra-child' ),
		'filter_items_list'     => __( 'Filter fleet items list', 'astra-child' ),
	);

	$args = array(
		'label'                 => __( 'Fleet Item', 'astra-child' ),
		'description'           => __( 'Crane fleet inventory', 'astra-child' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields', 'revisions', 'page-attributes' ),
		'taxonomies'            => array( 'fleet_category', 'fleet_tag' ),
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 5,
		'menu_icon'             => 'dashicons-admin-generic',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => true,
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'post',
		'show_in_rest'          => true,
		'rest_base'             => 'fleet',
		'rest_controller_class' => 'WP_REST_Posts_Controller',
		'rewrite'               => array( 'slug' => 'fleet', 'with_front' => false ),
	);

	register_post_type( 'fleet', $args );
}
add_action( 'init', 'crane_rental_register_fleet_post_type', 0 );

/**
 * Register Service Custom Post Type
 */
function crane_rental_register_service_post_type() {
	$labels = array(
		'name'                  => _x( 'Services', 'Post Type General Name', 'astra-child' ),
		'singular_name'         => _x( 'Service', 'Post Type Singular Name', 'astra-child' ),
		'menu_name'             => __( 'Services', 'astra-child' ),
		'name_admin_bar'        => __( 'Service', 'astra-child' ),
		'archives'              => __( 'Service Archives', 'astra-child' ),
		'attributes'            => __( 'Service Attributes', 'astra-child' ),
		'parent_item_colon'     => __( 'Parent Service:', 'astra-child' ),
		'all_items'             => __( 'All Services', 'astra-child' ),
		'add_new_item'          => __( 'Add New Service', 'astra-child' ),
		'add_new'               => __( 'Add New', 'astra-child' ),
		'new_item'              => __( 'New Service', 'astra-child' ),
		'edit_item'             => __( 'Edit Service', 'astra-child' ),
		'update_item'           => __( 'Update Service', 'astra-child' ),
		'view_item'             => __( 'View Service', 'astra-child' ),
		'view_items'            => __( 'View Services', 'astra-child' ),
		'search_items'          => __( 'Search Service', 'astra-child' ),
		'not_found'             => __( 'Not found', 'astra-child' ),
		'not_found_in_trash'    => __( 'Not found in Trash', 'astra-child' ),
		'featured_image'        => __( 'Service Image', 'astra-child' ),
		'set_featured_image'    => __( 'Set service image', 'astra-child' ),
		'remove_featured_image' => __( 'Remove service image', 'astra-child' ),
		'use_featured_image'    => __( 'Use as service image', 'astra-child' ),
		'insert_into_item'      => __( 'Insert into service', 'astra-child' ),
		'uploaded_to_this_item' => __( 'Uploaded to this service', 'astra-child' ),
		'items_list'            => __( 'Services list', 'astra-child' ),
		'items_list_navigation' => __( 'Services list navigation', 'astra-child' ),
		'filter_items_list'     => __( 'Filter services list', 'astra-child' ),
	);

	$args = array(
		'label'                 => __( 'Service', 'astra-child' ),
		'description'           => __( 'Crane rental services', 'astra-child' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields', 'revisions', 'page-attributes' ),
		'taxonomies'            => array( 'service_category', 'service_tag' ),
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 6,
		'menu_icon'             => 'dashicons-admin-tools',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => true,
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'post',
		'show_in_rest'          => true,
		'rest_base'             => 'services',
		'rest_controller_class' => 'WP_REST_Posts_Controller',
		'rewrite'               => array( 'slug' => 'services', 'with_front' => false ),
	);

	register_post_type( 'service', $args );
}
add_action( 'init', 'crane_rental_register_service_post_type', 0 );

/**
 * Register Service Area Custom Post Type
 */
function crane_rental_register_service_area_post_type() {
	$labels = array(
		'name'                  => _x( 'Service Areas', 'Post Type General Name', 'astra-child' ),
		'singular_name'         => _x( 'Service Area', 'Post Type Singular Name', 'astra-child' ),
		'menu_name'             => __( 'Service Areas', 'astra-child' ),
		'name_admin_bar'        => __( 'Service Area', 'astra-child' ),
		'archives'              => __( 'Service Area Archives', 'astra-child' ),
		'attributes'            => __( 'Service Area Attributes', 'astra-child' ),
		'parent_item_colon'     => __( 'Parent Service Area:', 'astra-child' ),
		'all_items'             => __( 'All Service Areas', 'astra-child' ),
		'add_new_item'          => __( 'Add New Service Area', 'astra-child' ),
		'add_new'               => __( 'Add New', 'astra-child' ),
		'new_item'              => __( 'New Service Area', 'astra-child' ),
		'edit_item'             => __( 'Edit Service Area', 'astra-child' ),
		'update_item'           => __( 'Update Service Area', 'astra-child' ),
		'view_item'             => __( 'View Service Area', 'astra-child' ),
		'view_items'            => __( 'View Service Areas', 'astra-child' ),
		'search_items'          => __( 'Search Service Area', 'astra-child' ),
		'not_found'             => __( 'Not found', 'astra-child' ),
		'not_found_in_trash'    => __( 'Not found in Trash', 'astra-child' ),
		'featured_image'        => __( 'Service Area Image', 'astra-child' ),
		'set_featured_image'    => __( 'Set service area image', 'astra-child' ),
		'remove_featured_image' => __( 'Remove service area image', 'astra-child' ),
		'use_featured_image'    => __( 'Use as service area image', 'astra-child' ),
		'insert_into_item'      => __( 'Insert into service area', 'astra-child' ),
		'uploaded_to_this_item' => __( 'Uploaded to this service area', 'astra-child' ),
		'items_list'            => __( 'Service areas list', 'astra-child' ),
		'items_list_navigation' => __( 'Service areas list navigation', 'astra-child' ),
		'filter_items_list'     => __( 'Filter service areas list', 'astra-child' ),
	);

	$args = array(
		'label'                 => __( 'Service Area', 'astra-child' ),
		'description'           => __( 'Service coverage areas', 'astra-child' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields', 'revisions', 'page-attributes' ),
		'taxonomies'            => array( 'service_area_category' ),
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 7,
		'menu_icon'             => 'dashicons-location',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => true,
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'post',
		'show_in_rest'          => true,
		'rest_base'             => 'service-areas',
		'rest_controller_class' => 'WP_REST_Posts_Controller',
		'rewrite'               => array( 'slug' => 'service-areas', 'with_front' => false ),
	);

	register_post_type( 'service_area', $args );
}
add_action( 'init', 'crane_rental_register_service_area_post_type', 0 );

/**
 * Register Customer Testimonials Custom Post Type
 */
function crane_rental_register_testimonial_post_type() {
	$labels = array(
		'name'                  => _x( 'Testimonials', 'Post Type General Name', 'astra-child' ),
		'singular_name'         => _x( 'Testimonial', 'Post Type Singular Name', 'astra-child' ),
		'menu_name'             => __( 'Testimonials', 'astra-child' ),
		'name_admin_bar'        => __( 'Testimonial', 'astra-child' ),
		'archives'              => __( 'Testimonial Archives', 'astra-child' ),
		'attributes'            => __( 'Testimonial Attributes', 'astra-child' ),
		'parent_item_colon'     => __( 'Parent Testimonial:', 'astra-child' ),
		'all_items'             => __( 'All Testimonials', 'astra-child' ),
		'add_new_item'          => __( 'Add New Testimonial', 'astra-child' ),
		'add_new'               => __( 'Add New', 'astra-child' ),
		'new_item'              => __( 'New Testimonial', 'astra-child' ),
		'edit_item'             => __( 'Edit Testimonial', 'astra-child' ),
		'update_item'           => __( 'Update Testimonial', 'astra-child' ),
		'view_item'             => __( 'View Testimonial', 'astra-child' ),
		'view_items'            => __( 'View Testimonials', 'astra-child' ),
		'search_items'          => __( 'Search Testimonial', 'astra-child' ),
		'not_found'             => __( 'Not found', 'astra-child' ),
		'not_found_in_trash'    => __( 'Not found in Trash', 'astra-child' ),
		'featured_image'        => __( 'Customer Photo', 'astra-child' ),
		'set_featured_image'    => __( 'Set customer photo', 'astra-child' ),
		'remove_featured_image' => __( 'Remove customer photo', 'astra-child' ),
		'use_featured_image'    => __( 'Use as customer photo', 'astra-child' ),
		'insert_into_item'      => __( 'Insert into testimonial', 'astra-child' ),
		'uploaded_to_this_item' => __( 'Uploaded to this testimonial', 'astra-child' ),
		'items_list'            => __( 'Testimonials list', 'astra-child' ),
		'items_list_navigation' => __( 'Testimonials list navigation', 'astra-child' ),
		'filter_items_list'     => __( 'Filter testimonials list', 'astra-child' ),
	);

	$args = array(
		'label'                 => __( 'Testimonial', 'astra-child' ),
		'description'           => __( 'Customer testimonials and reviews', 'astra-child' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields', 'revisions' ),
		'taxonomies'            => array( 'testimonial_category' ),
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 8,
		'menu_icon'             => 'dashicons-format-quote',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => true,
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'post',
		'show_in_rest'          => true,
		'rest_base'             => 'testimonials',
		'rest_controller_class' => 'WP_REST_Posts_Controller',
		'rewrite'               => array( 'slug' => 'testimonials', 'with_front' => false ),
	);

	register_post_type( 'testimonial', $args );
}
add_action( 'init', 'crane_rental_register_testimonial_post_type', 0 );

/**
 * Register Taxonomies for Custom Post Types
 */
function crane_rental_register_taxonomies() {
	// Fleet Categories
	register_taxonomy( 'fleet_category', array( 'fleet' ), array(
		'labels'                     => array(
			'name'                       => _x( 'Fleet Categories', 'Taxonomy General Name', 'astra-child' ),
			'singular_name'              => _x( 'Fleet Category', 'Taxonomy Singular Name', 'astra-child' ),
			'menu_name'                  => __( 'Categories', 'astra-child' ),
		),
		'hierarchical'               => true,
		'public'                     => true,
		'show_ui'                    => true,
		'show_admin_column'          => true,
		'show_in_nav_menus'          => true,
		'show_tag_cloud'             => true,
		'show_in_rest'               => true,
		'rewrite'                    => array( 'slug' => 'fleet-category' ),
	) );

	// Fleet Tags
	register_taxonomy( 'fleet_tag', array( 'fleet' ), array(
		'labels'                     => array(
			'name'                       => _x( 'Fleet Tags', 'Taxonomy General Name', 'astra-child' ),
			'singular_name'              => _x( 'Fleet Tag', 'Taxonomy Singular Name', 'astra-child' ),
			'menu_name'                  => __( 'Tags', 'astra-child' ),
		),
		'hierarchical'               => false,
		'public'                     => true,
		'show_ui'                    => true,
		'show_admin_column'          => true,
		'show_in_nav_menus'          => true,
		'show_tag_cloud'             => true,
		'show_in_rest'               => true,
		'rewrite'                    => array( 'slug' => 'fleet-tag' ),
	) );

	// Service Categories
	register_taxonomy( 'service_category', array( 'service' ), array(
		'labels'                     => array(
			'name'                       => _x( 'Service Categories', 'Taxonomy General Name', 'astra-child' ),
			'singular_name'              => _x( 'Service Category', 'Taxonomy Singular Name', 'astra-child' ),
			'menu_name'                  => __( 'Categories', 'astra-child' ),
		),
		'hierarchical'               => true,
		'public'                     => true,
		'show_ui'                    => true,
		'show_admin_column'          => true,
		'show_in_nav_menus'          => true,
		'show_tag_cloud'             => true,
		'show_in_rest'               => true,
		'rewrite'                    => array( 'slug' => 'service-category' ),
	) );

	// Service Tags
	register_taxonomy( 'service_tag', array( 'service' ), array(
		'labels'                     => array(
			'name'                       => _x( 'Service Tags', 'Taxonomy General Name', 'astra-child' ),
			'singular_name'              => _x( 'Service Tag', 'Taxonomy Singular Name', 'astra-child' ),
			'menu_name'                  => __( 'Tags', 'astra-child' ),
		),
		'hierarchical'               => false,
		'public'                     => true,
		'show_ui'                    => true,
		'show_admin_column'          => true,
		'show_in_nav_menus'          => true,
		'show_tag_cloud'             => true,
		'show_in_rest'               => true,
		'rewrite'                    => array( 'slug' => 'service-tag' ),
	) );

	// Service Area Categories
	register_taxonomy( 'service_area_category', array( 'service_area' ), array(
		'labels'                     => array(
			'name'                       => _x( 'Service Area Categories', 'Taxonomy General Name', 'astra-child' ),
			'singular_name'              => _x( 'Service Area Category', 'Taxonomy Singular Name', 'astra-child' ),
			'menu_name'                  => __( 'Categories', 'astra-child' ),
		),
		'hierarchical'               => true,
		'public'                     => true,
		'show_ui'                    => true,
		'show_admin_column'          => true,
		'show_in_nav_menus'          => true,
		'show_tag_cloud'             => true,
		'show_in_rest'               => true,
		'rewrite'                    => array( 'slug' => 'service-area-category' ),
	) );

	// Testimonial Categories
	register_taxonomy( 'testimonial_category', array( 'testimonial' ), array(
		'labels'                     => array(
			'name'                       => _x( 'Testimonial Categories', 'Taxonomy General Name', 'astra-child' ),
			'singular_name'              => _x( 'Testimonial Category', 'Taxonomy Singular Name', 'astra-child' ),
			'menu_name'                  => __( 'Categories', 'astra-child' ),
		),
		'hierarchical'               => true,
		'public'                     => true,
		'show_ui'                    => true,
		'show_admin_column'          => true,
		'show_in_nav_menus'          => true,
		'show_tag_cloud'             => true,
		'show_in_rest'               => true,
		'rewrite'                    => array( 'slug' => 'testimonial-category' ),
	) );
}
add_action( 'init', 'crane_rental_register_taxonomies', 0 );

/**
 * Flush rewrite rules on theme activation
 */
function crane_rental_flush_rewrite_rules() {
	crane_rental_register_fleet_post_type();
	crane_rental_register_service_post_type();
	crane_rental_register_service_area_post_type();
	crane_rental_register_testimonial_post_type();
	crane_rental_register_taxonomies();
	flush_rewrite_rules( true );
}
add_action( 'after_switch_theme', 'crane_rental_flush_rewrite_rules' );

/**
 * Flush rewrite rules on init if needed (one-time)
 */
function crane_rental_maybe_flush_rewrite_rules() {
	if ( ! get_option( 'crane_rental_rewrite_rules_flushed' ) ) {
		flush_rewrite_rules( true );
		update_option( 'crane_rental_rewrite_rules_flushed', true );
	}
}
add_action( 'init', 'crane_rental_maybe_flush_rewrite_rules', 999 );

