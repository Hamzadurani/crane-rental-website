<?php
/**
 * URL Sanitization - Handle Spaces in URLs
 * 
 * @package Astra Child
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sanitize permalink slugs - replace spaces with hyphens
 */
function crane_rental_sanitize_permalink( $slug, $post ) {
	if ( empty( $slug ) ) {
		return $slug;
	}
	
	// Replace spaces with hyphens
	$slug = str_replace( ' ', '-', $slug );
	$slug = str_replace( '%20', '-', $slug );
	
	// Remove multiple hyphens
	$slug = preg_replace( '/-+/', '-', $slug );
	
	// Remove hyphens from start and end
	$slug = trim( $slug, '-' );
	
	return $slug;
}
add_filter( 'sanitize_title', 'crane_rental_sanitize_permalink', 10, 2 );

/**
 * Sanitize post type permalinks
 */
function crane_rental_sanitize_post_type_permalink( $post_link, $post ) {
	if ( in_array( $post->post_type, array( 'fleet', 'service', 'service_area', 'testimonial' ) ) ) {
		// Ensure the post name doesn't have spaces
		$post_name = $post->post_name;
		$post_name = str_replace( ' ', '-', $post_name );
		$post_name = str_replace( '%20', '-', $post_name );
		$post_name = preg_replace( '/-+/', '-', $post_name );
		$post_name = trim( $post_name, '-' );
		
		// Rebuild the permalink
		$post_type_obj = get_post_type_object( $post->post_type );
		$rewrite = $post_type_obj->rewrite;
		$slug = $rewrite['slug'];
		
		$post_link = home_url( '/' . $slug . '/' . $post_name . '/' );
	}
	
	return $post_link;
}
add_filter( 'post_type_link', 'crane_rental_sanitize_post_type_permalink', 10, 2 );

/**
 * Handle URL requests with spaces - redirect to sanitized URLs
 */
function crane_rental_handle_url_spaces() {
	if ( is_admin() ) {
		return;
	}
	
	$request_uri = isset( $_SERVER['REQUEST_URI'] ) ? $_SERVER['REQUEST_URI'] : '';
	
	// Check if URL contains %20 or spaces
	if ( strpos( $request_uri, '%20' ) !== false || ( strpos( $request_uri, ' ' ) !== false && ! is_404() ) ) {
		// Replace %20 and spaces with hyphens
		$sanitized_uri = str_replace( '%20', '-', $request_uri );
		$sanitized_uri = str_replace( ' ', '-', $sanitized_uri );
		
		// Remove multiple hyphens
		$sanitized_uri = preg_replace( '/-+/', '-', $sanitized_uri );
		
		// Remove trailing slashes for comparison
		$request_uri_clean = rtrim( $request_uri, '/' );
		$sanitized_uri_clean = rtrim( $sanitized_uri, '/' );
		
		// Only redirect if the URI actually changed
		if ( $sanitized_uri_clean !== $request_uri_clean ) {
			$sanitized_url = home_url( $sanitized_uri );
			wp_safe_redirect( $sanitized_url, 301 );
			exit;
		}
	}
}
add_action( 'template_redirect', 'crane_rental_handle_url_spaces', 1 );

/**
 * Sanitize site URL on init
 */
function crane_rental_sanitize_site_url() {
	$site_url = get_option( 'siteurl' );
	$home_url = get_option( 'home' );
	
	// Check if URLs contain spaces
	if ( strpos( $site_url, '%20' ) !== false || strpos( $site_url, ' ' ) !== false ) {
		$sanitized_site_url = str_replace( '%20', '-', $site_url );
		$sanitized_site_url = str_replace( ' ', '-', $sanitized_site_url );
		$sanitized_site_url = preg_replace( '/-+/', '-', $sanitized_site_url );
		
		// Update if different
		if ( $sanitized_site_url !== $site_url ) {
			update_option( 'siteurl', $sanitized_site_url );
		}
	}
	
	if ( strpos( $home_url, '%20' ) !== false || strpos( $home_url, ' ' ) !== false ) {
		$sanitized_home_url = str_replace( '%20', '-', $home_url );
		$sanitized_home_url = str_replace( ' ', '-', $sanitized_home_url );
		$sanitized_home_url = preg_replace( '/-+/', '-', $sanitized_home_url );
		
		// Update if different
		if ( $sanitized_home_url !== $home_url ) {
			update_option( 'home', $sanitized_home_url );
		}
	}
}
add_action( 'init', 'crane_rental_sanitize_site_url', 1 );

/**
 * Fix existing post slugs that have spaces
 */
function crane_rental_fix_existing_slugs() {
	global $wpdb;
	
	// Only run once per session unless forced
	if ( get_option( 'crane_rental_slugs_fixed' ) && ! isset( $_POST['fix_url_spaces'] ) ) {
		return;
	}
	
	// Get all posts with spaces in their slugs
	$posts = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT ID, post_name, post_type 
			FROM {$wpdb->posts} 
			WHERE (post_name LIKE %s OR post_name LIKE %s)
			AND post_status = 'publish'
			AND post_type IN ('post', 'page', 'fleet', 'service', 'service_area', 'testimonial')",
			'% %',
			'%\%20%'
		)
	);
	
	$updated = 0;
	foreach ( $posts as $post ) {
		$new_slug = str_replace( ' ', '-', $post->post_name );
		$new_slug = str_replace( '%20', '-', $new_slug );
		$new_slug = preg_replace( '/-+/', '-', $new_slug );
		$new_slug = trim( $new_slug, '-' );
		
		// Make sure slug is unique
		$new_slug = wp_unique_post_slug( $new_slug, $post->ID, 'publish', $post->post_type, 0 );
		
		if ( $new_slug !== $post->post_name && ! empty( $new_slug ) ) {
			$result = $wpdb->update(
				$wpdb->posts,
				array( 'post_name' => $new_slug ),
				array( 'ID' => $post->ID ),
				array( '%s' ),
				array( '%d' )
			);
			
			if ( $result !== false ) {
				$updated++;
			}
		}
	}
	
	// Mark as done
	update_option( 'crane_rental_slugs_fixed', true );
	
	return $updated;
}
add_action( 'admin_init', 'crane_rental_fix_existing_slugs' );

/**
 * Sanitize taxonomy term slugs
 */
function crane_rental_sanitize_term_slug( $slug, $term ) {
	if ( empty( $slug ) ) {
		return $slug;
	}
	
	// Replace spaces with hyphens
	$slug = str_replace( ' ', '-', $slug );
	$slug = str_replace( '%20', '-', $slug );
	
	// Remove multiple hyphens
	$slug = preg_replace( '/-+/', '-', $slug );
	
	// Remove hyphens from start and end
	$slug = trim( $slug, '-' );
	
	return $slug;
}
add_filter( 'sanitize_term_slug', 'crane_rental_sanitize_term_slug', 10, 2 );

/**
 * Add rewrite rules to handle spaces in URLs
 */
function crane_rental_add_space_rewrite_rules() {
	// Add rewrite rules for common patterns with spaces
	add_rewrite_rule(
		'^([^/]+)/([^/]+)/?$',
		'index.php?post_type=$matches[1]&name=$matches[2]',
		'top'
	);
}
add_action( 'init', 'crane_rental_add_space_rewrite_rules' );

