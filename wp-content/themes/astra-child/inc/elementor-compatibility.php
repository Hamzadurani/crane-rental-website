<?php
/**
 * Elementor Compatibility for Custom Post Types
 * 
 * @package Astra Child
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enable Elementor support for custom post types
 */
function crane_rental_add_elementor_support() {
	// Check if Elementor is installed and activated
	if ( ! did_action( 'elementor/loaded' ) ) {
		return;
	}

	// Add support for Elementor on custom post types
	$post_types = array( 'fleet', 'service', 'service_area', 'testimonial' );
	
	foreach ( $post_types as $post_type ) {
		add_post_type_support( $post_type, 'elementor' );
	}
}
add_action( 'init', 'crane_rental_add_elementor_support' );

/**
 * Register Elementor locations for custom post types
 */
function crane_rental_register_elementor_locations( $elementor_theme_manager ) {
	// Check if Elementor is installed and activated
	if ( ! did_action( 'elementor/loaded' ) ) {
		return;
	}

	$elementor_theme_manager->register_all_core_location();
}
add_action( 'elementor/theme/register_locations', 'crane_rental_register_elementor_locations' );

/**
 * Add custom post types to Elementor query
 */
function crane_rental_add_post_types_to_elementor( $post_types ) {
	$post_types['fleet'] = __( 'Fleet', 'astra-child' );
	$post_types['service'] = __( 'Service', 'astra-child' );
	$post_types['service_area'] = __( 'Service Area', 'astra-child' );
	$post_types['testimonial'] = __( 'Testimonial', 'astra-child' );
	
	return $post_types;
}
add_filter( 'elementor/utils/get_public_post_types', 'crane_rental_add_post_types_to_elementor' );

/**
 * Add custom fields to Elementor dynamic tags
 */
function crane_rental_register_elementor_dynamic_tags( $dynamic_tags_manager ) {
	// Check if Elementor Pro is installed
	if ( ! defined( 'ELEMENTOR_PRO_VERSION' ) ) {
		return;
	}

	// Register custom meta fields as dynamic tags
	require_once get_stylesheet_directory() . '/inc/elementor-dynamic-tags.php';
}
add_action( 'elementor/dynamic_tags/register_tags', 'crane_rental_register_elementor_dynamic_tags' );

/**
 * Add custom post type templates for Elementor
 */
function crane_rental_add_elementor_templates() {
	// Check if Elementor is installed and activated
	if ( ! did_action( 'elementor/loaded' ) ) {
		return;
	}

	// These templates can be created in Elementor Theme Builder
	// This function ensures custom post types are available for template assignment
}
add_action( 'init', 'crane_rental_add_elementor_templates' );

/**
 * Add custom post type archive support for Elementor
 */
function crane_rental_add_elementor_archive_support() {
	// Check if Elementor is installed and activated
	if ( ! did_action( 'elementor/loaded' ) ) {
		return;
	}

	// Enable archive support for custom post types in Elementor
	$post_types = array( 'fleet', 'service', 'service_area', 'testimonial' );
	
	foreach ( $post_types as $post_type ) {
		$post_type_object = get_post_type_object( $post_type );
		if ( $post_type_object ) {
			$post_type_object->has_archive = true;
		}
	}
}
add_action( 'init', 'crane_rental_add_elementor_archive_support', 20 );

/**
 * Helper function to get custom post meta for Elementor
 */
function crane_rental_get_post_meta( $post_id, $meta_key, $single = true ) {
	return get_post_meta( $post_id, '_' . $meta_key, $single );
}

/**
 * Add custom post type widgets for Elementor (if needed)
 */
function crane_rental_register_elementor_widgets( $widgets_manager ) {
	// Check if Elementor is installed and activated
	if ( ! did_action( 'elementor/loaded' ) ) {
		return;
	}

	// You can register custom widgets here if needed
	// For now, we'll use Elementor's built-in Post widget with custom post types
}
add_action( 'elementor/widgets/register', 'crane_rental_register_elementor_widgets' );

