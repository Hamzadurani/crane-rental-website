<?php
/**
 * Astra Child Theme Functions
 * 
 * @package Astra Child
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Enqueue parent and child theme styles
 */
function astra_child_enqueue_styles() {
	wp_enqueue_style( 'astra-parent-style', get_template_directory_uri() . '/style.css', array(), wp_get_theme()->get('Version') );
	wp_enqueue_style( 'astra-child-style', get_stylesheet_directory_uri() . '/style.css', array('astra-parent-style'), wp_get_theme()->get('Version') );
}
add_action( 'wp_enqueue_scripts', 'astra_child_enqueue_styles' );

/**
 * Register Custom Post Types
 */
require_once get_stylesheet_directory() . '/inc/custom-post-types.php';

/**
 * Register Custom Meta Fields
 */
require_once get_stylesheet_directory() . '/inc/custom-meta-fields.php';

/**
 * Elementor Compatibility
 */
require_once get_stylesheet_directory() . '/inc/elementor-compatibility.php';

/**
 * SEO Enhancements
 */
require_once get_stylesheet_directory() . '/inc/seo-enhancements.php';

/**
 * Admin Page for Sample Data
 */
require_once get_stylesheet_directory() . '/inc/admin-page.php';

/**
 * URL Sanitization - Handle Spaces in URLs
 */
require_once get_stylesheet_directory() . '/inc/url-sanitization.php';

