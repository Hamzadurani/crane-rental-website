<?php
/**
 * Admin Page for Sample Data
 * 
 * @package Astra Child
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add admin menu for sample data
 */
function crane_rental_add_admin_menu() {
	add_submenu_page(
		'tools.php',
		__( 'Add Sample Data', 'astra-child' ),
		__( 'Crane Sample Data', 'astra-child' ),
		'manage_options',
		'crane-rental-sample-data',
		'crane_rental_sample_data_page'
	);
}
add_action( 'admin_menu', 'crane_rental_add_admin_menu' );

/**
 * Admin page callback
 */
function crane_rental_sample_data_page() {
	if ( isset( $_POST['add_sample_data'] ) && check_admin_referer( 'crane_rental_sample_data' ) ) {
		require_once get_stylesheet_directory() . '/inc/sample-data.php';
		
		crane_rental_add_sample_fleet();
		crane_rental_add_sample_services();
		crane_rental_add_sample_testimonials();
		
		echo '<div class="notice notice-success"><p>' . __( 'Sample data added successfully!', 'astra-child' ) . '</p></div>';
	}
	
	if ( isset( $_POST['flush_rewrite_rules'] ) && check_admin_referer( 'crane_rental_flush_rules' ) ) {
		flush_rewrite_rules( true );
		echo '<div class="notice notice-success"><p>' . __( 'Rewrite rules flushed successfully!', 'astra-child' ) . '</p></div>';
	}
	
	if ( isset( $_POST['fix_url_spaces'] ) && check_admin_referer( 'crane_rental_fix_urls' ) ) {
		require_once get_stylesheet_directory() . '/inc/url-sanitization.php';
		
		// Fix site URLs
		crane_rental_sanitize_site_url();
		
		// Fix existing slugs
		delete_option( 'crane_rental_slugs_fixed' );
		$updated_count = crane_rental_fix_existing_slugs();
		
		// Flush rewrite rules
		flush_rewrite_rules( true );
		
		$message = sprintf(
			__( 'URL spaces fixed successfully! %d posts/pages updated. All URLs have been sanitized.', 'astra-child' ),
			$updated_count
		);
		echo '<div class="notice notice-success"><p>' . esc_html( $message ) . '</p></div>';
	}
	?>
	<div class="wrap">
		<h1><?php _e( 'Crane Rental Website Tools', 'astra-child' ); ?></h1>
		
		<div class="card" style="max-width: 800px; margin-top: 20px;">
			<h2><?php _e( 'Fix URL Spaces', 'astra-child' ); ?></h2>
			<p><?php _e( 'If your site URLs contain spaces (showing as %20), click the button below to automatically fix all URLs by replacing spaces with hyphens. This will:', 'astra-child' ); ?></p>
			<ul style="margin-left: 20px;">
				<li><?php _e( 'Update site URL settings', 'astra-child' ); ?></li>
				<li><?php _e( 'Fix all post and page slugs', 'astra-child' ); ?></li>
				<li><?php _e( 'Flush rewrite rules', 'astra-child' ); ?></li>
			</ul>
			<form method="post" action="" style="margin-top: 15px;">
				<?php wp_nonce_field( 'crane_rental_fix_urls' ); ?>
				<p>
					<input type="submit" name="fix_url_spaces" class="button button-primary" value="<?php _e( 'Fix URL Spaces', 'astra-child' ); ?>" />
				</p>
			</form>
		</div>
		
		<div class="card" style="max-width: 800px; margin-top: 20px;">
			<h2><?php _e( 'Flush Rewrite Rules', 'astra-child' ); ?></h2>
			<p><?php _e( 'If you\'re experiencing 404 errors or permalink issues, click the button below to flush rewrite rules. This should be done after activating the theme or if custom post types are not showing up correctly.', 'astra-child' ); ?></p>
			<form method="post" action="" style="margin-top: 15px;">
				<?php wp_nonce_field( 'crane_rental_flush_rules' ); ?>
				<p>
					<input type="submit" name="flush_rewrite_rules" class="button button-primary" value="<?php _e( 'Flush Rewrite Rules', 'astra-child' ); ?>" />
				</p>
			</form>
		</div>
		
		<div class="card" style="max-width: 800px; margin-top: 20px;">
			<h2><?php _e( 'Add Sample Data', 'astra-child' ); ?></h2>
			<p><?php _e( 'This will add sample content to your website:', 'astra-child' ); ?></p>
			<ul>
				<li><strong><?php _e( 'Fleet Items:', 'astra-child' ); ?></strong> 20-ton, 25-ton, and 50-ton cranes</li>
				<li><strong><?php _e( 'Services:', 'astra-child' ); ?></strong> Construction, Industrial, Oil & Gas, Infrastructure, Daily/Monthly Rental, and Trailer services</li>
				<li><strong><?php _e( 'Testimonials:', 'astra-child' ); ?></strong> 6 customer testimonials</li>
			</ul>
			<p><em><?php _e( 'Note: This will only add items that don\'t already exist (based on title).', 'astra-child' ); ?></em></p>
			
			<form method="post" action="" style="margin-top: 15px;">
				<?php wp_nonce_field( 'crane_rental_sample_data' ); ?>
				<p>
					<input type="submit" name="add_sample_data" class="button button-primary" value="<?php _e( 'Add Sample Data', 'astra-child' ); ?>" />
				</p>
			</form>
		</div>
	</div>
	<?php
}

