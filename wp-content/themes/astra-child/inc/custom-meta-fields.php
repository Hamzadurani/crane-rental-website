<?php
/**
 * Custom Meta Fields for Custom Post Types
 * 
 * @package Astra Child
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add meta boxes for Fleet post type
 */
function crane_rental_add_fleet_meta_boxes() {
	add_meta_box(
		'fleet_details',
		__( 'Fleet Details', 'astra-child' ),
		'crane_rental_fleet_meta_box_callback',
		'fleet',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'crane_rental_add_fleet_meta_boxes' );

/**
 * Fleet meta box callback
 */
function crane_rental_fleet_meta_box_callback( $post ) {
	wp_nonce_field( 'crane_rental_fleet_meta_box', 'crane_rental_fleet_meta_box_nonce' );
	
	$capacity = get_post_meta( $post->ID, '_fleet_capacity', true );
	$capacity_unit = get_post_meta( $post->ID, '_fleet_capacity_unit', true );
	$max_boom_length = get_post_meta( $post->ID, '_fleet_max_boom_length', true );
	$max_height = get_post_meta( $post->ID, '_fleet_max_height', true );
	$weight = get_post_meta( $post->ID, '_fleet_weight', true );
	$year = get_post_meta( $post->ID, '_fleet_year', true );
	$manufacturer = get_post_meta( $post->ID, '_fleet_manufacturer', true );
	$model = get_post_meta( $post->ID, '_fleet_model', true );
	$availability = get_post_meta( $post->ID, '_fleet_availability', true );
	$daily_rate = get_post_meta( $post->ID, '_fleet_daily_rate', true );
	$monthly_rate = get_post_meta( $post->ID, '_fleet_monthly_rate', true );
	$contract_rate = get_post_meta( $post->ID, '_fleet_contract_rate', true );
	$specifications = get_post_meta( $post->ID, '_fleet_specifications', true );
	$features = get_post_meta( $post->ID, '_fleet_features', true );
	$gallery = get_post_meta( $post->ID, '_fleet_gallery', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="fleet_capacity"><?php _e( 'Capacity (Tons)', 'astra-child' ); ?></label></th>
			<td><input type="number" id="fleet_capacity" name="fleet_capacity" value="<?php echo esc_attr( $capacity ); ?>" step="0.01" /></td>
		</tr>
		<tr>
			<th><label for="fleet_capacity_unit"><?php _e( 'Capacity Unit', 'astra-child' ); ?></label></th>
			<td>
				<select id="fleet_capacity_unit" name="fleet_capacity_unit">
					<option value="tons" <?php selected( $capacity_unit, 'tons' ); ?>>Tons</option>
					<option value="kg" <?php selected( $capacity_unit, 'kg' ); ?>>Kilograms</option>
				</select>
			</td>
		</tr>
		<tr>
			<th><label for="fleet_max_boom_length"><?php _e( 'Max Boom Length (meters)', 'astra-child' ); ?></label></th>
			<td><input type="number" id="fleet_max_boom_length" name="fleet_max_boom_length" value="<?php echo esc_attr( $max_boom_length ); ?>" step="0.01" /></td>
		</tr>
		<tr>
			<th><label for="fleet_max_height"><?php _e( 'Max Height (meters)', 'astra-child' ); ?></label></th>
			<td><input type="number" id="fleet_max_height" name="fleet_max_height" value="<?php echo esc_attr( $max_height ); ?>" step="0.01" /></td>
		</tr>
		<tr>
			<th><label for="fleet_weight"><?php _e( 'Weight (tons)', 'astra-child' ); ?></label></th>
			<td><input type="number" id="fleet_weight" name="fleet_weight" value="<?php echo esc_attr( $weight ); ?>" step="0.01" /></td>
		</tr>
		<tr>
			<th><label for="fleet_year"><?php _e( 'Year', 'astra-child' ); ?></label></th>
			<td><input type="number" id="fleet_year" name="fleet_year" value="<?php echo esc_attr( $year ); ?>" min="1900" max="<?php echo date( 'Y' ); ?>" /></td>
		</tr>
		<tr>
			<th><label for="fleet_manufacturer"><?php _e( 'Manufacturer', 'astra-child' ); ?></label></th>
			<td><input type="text" id="fleet_manufacturer" name="fleet_manufacturer" value="<?php echo esc_attr( $manufacturer ); ?>" /></td>
		</tr>
		<tr>
			<th><label for="fleet_model"><?php _e( 'Model', 'astra-child' ); ?></label></th>
			<td><input type="text" id="fleet_model" name="fleet_model" value="<?php echo esc_attr( $model ); ?>" /></td>
		</tr>
		<tr>
			<th><label for="fleet_availability"><?php _e( 'Availability', 'astra-child' ); ?></label></th>
			<td>
				<select id="fleet_availability" name="fleet_availability">
					<option value="available" <?php selected( $availability, 'available' ); ?>>Available</option>
					<option value="rented" <?php selected( $availability, 'rented' ); ?>>Rented</option>
					<option value="maintenance" <?php selected( $availability, 'maintenance' ); ?>>Under Maintenance</option>
				</select>
			</td>
		</tr>
		<tr>
			<th><label for="fleet_daily_rate"><?php _e( 'Daily Rate (AED)', 'astra-child' ); ?></label></th>
			<td><input type="number" id="fleet_daily_rate" name="fleet_daily_rate" value="<?php echo esc_attr( $daily_rate ); ?>" step="0.01" /></td>
		</tr>
		<tr>
			<th><label for="fleet_monthly_rate"><?php _e( 'Monthly Rate (AED)', 'astra-child' ); ?></label></th>
			<td><input type="number" id="fleet_monthly_rate" name="fleet_monthly_rate" value="<?php echo esc_attr( $monthly_rate ); ?>" step="0.01" /></td>
		</tr>
		<tr>
			<th><label for="fleet_contract_rate"><?php _e( 'Contract Rate (AED)', 'astra-child' ); ?></label></th>
			<td><input type="number" id="fleet_contract_rate" name="fleet_contract_rate" value="<?php echo esc_attr( $contract_rate ); ?>" step="0.01" /></td>
		</tr>
		<tr>
			<th><label for="fleet_specifications"><?php _e( 'Technical Specifications', 'astra-child' ); ?></label></th>
			<td>
				<textarea id="fleet_specifications" name="fleet_specifications" rows="5" style="width:100%;"><?php echo esc_textarea( $specifications ); ?></textarea>
				<p class="description"><?php _e( 'Additional technical specifications (one per line)', 'astra-child' ); ?></p>
			</td>
		</tr>
		<tr>
			<th><label for="fleet_features"><?php _e( 'Key Features', 'astra-child' ); ?></label></th>
			<td>
				<textarea id="fleet_features" name="fleet_features" rows="5" style="width:100%;"><?php echo esc_textarea( $features ); ?></textarea>
				<p class="description"><?php _e( 'Key features and benefits (one per line)', 'astra-child' ); ?></p>
			</td>
		</tr>
	</table>
	<?php
}

/**
 * Save fleet meta box data
 */
function crane_rental_save_fleet_meta_box( $post_id ) {
	if ( ! isset( $_POST['crane_rental_fleet_meta_box_nonce'] ) ) {
		return;
	}

	if ( ! wp_verify_nonce( $_POST['crane_rental_fleet_meta_box_nonce'], 'crane_rental_fleet_meta_box' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$fields = array(
		'fleet_capacity',
		'fleet_capacity_unit',
		'fleet_max_boom_length',
		'fleet_max_height',
		'fleet_weight',
		'fleet_year',
		'fleet_manufacturer',
		'fleet_model',
		'fleet_availability',
		'fleet_daily_rate',
		'fleet_monthly_rate',
		'fleet_contract_rate',
		'fleet_specifications',
		'fleet_features',
	);

	foreach ( $fields as $field ) {
		if ( isset( $_POST[ $field ] ) ) {
			// Use sanitize_textarea_field for multi-line fields
			if ( in_array( $field, array( 'fleet_specifications', 'fleet_features' ) ) ) {
				update_post_meta( $post_id, '_' . $field, sanitize_textarea_field( $_POST[ $field ] ) );
			} else {
				update_post_meta( $post_id, '_' . $field, sanitize_text_field( $_POST[ $field ] ) );
			}
		}
	}
}
add_action( 'save_post_fleet', 'crane_rental_save_fleet_meta_box' );

/**
 * Add meta boxes for Service post type
 */
function crane_rental_add_service_meta_boxes() {
	add_meta_box(
		'service_details',
		__( 'Service Details', 'astra-child' ),
		'crane_rental_service_meta_box_callback',
		'service',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'crane_rental_add_service_meta_boxes' );

/**
 * Service meta box callback
 */
function crane_rental_service_meta_box_callback( $post ) {
	wp_nonce_field( 'crane_rental_service_meta_box', 'crane_rental_service_meta_box_nonce' );
	
	$service_type = get_post_meta( $post->ID, '_service_type', true );
	$duration = get_post_meta( $post->ID, '_service_duration', true );
	$pricing = get_post_meta( $post->ID, '_service_pricing', true );
	$benefits = get_post_meta( $post->ID, '_service_benefits', true );
	$requirements = get_post_meta( $post->ID, '_service_requirements', true );
	$icon = get_post_meta( $post->ID, '_service_icon', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="service_type"><?php _e( 'Service Type', 'astra-child' ); ?></label></th>
			<td>
				<select id="service_type" name="service_type">
					<option value="daily" <?php selected( $service_type, 'daily' ); ?>>Daily Rental</option>
					<option value="monthly" <?php selected( $service_type, 'monthly' ); ?>>Monthly Rental</option>
					<option value="contract" <?php selected( $service_type, 'contract' ); ?>>Contract Basis</option>
					<option value="project" <?php selected( $service_type, 'project' ); ?>>Project Basis</option>
				</select>
			</td>
		</tr>
		<tr>
			<th><label for="service_duration"><?php _e( 'Typical Duration', 'astra-child' ); ?></label></th>
			<td><input type="text" id="service_duration" name="service_duration" value="<?php echo esc_attr( $duration ); ?>" placeholder="e.g., 1-30 days" /></td>
		</tr>
		<tr>
			<th><label for="service_pricing"><?php _e( 'Pricing Information', 'astra-child' ); ?></label></th>
			<td>
				<textarea id="service_pricing" name="service_pricing" rows="3" style="width:100%;"><?php echo esc_textarea( $pricing ); ?></textarea>
			</td>
		</tr>
		<tr>
			<th><label for="service_benefits"><?php _e( 'Key Benefits', 'astra-child' ); ?></label></th>
			<td>
				<textarea id="service_benefits" name="service_benefits" rows="5" style="width:100%;"><?php echo esc_textarea( $benefits ); ?></textarea>
				<p class="description"><?php _e( 'List key benefits (one per line)', 'astra-child' ); ?></p>
			</td>
		</tr>
		<tr>
			<th><label for="service_requirements"><?php _e( 'Requirements', 'astra-child' ); ?></label></th>
			<td>
				<textarea id="service_requirements" name="service_requirements" rows="5" style="width:100%;"><?php echo esc_textarea( $requirements ); ?></textarea>
				<p class="description"><?php _e( 'List requirements (one per line)', 'astra-child' ); ?></p>
			</td>
		</tr>
		<tr>
			<th><label for="service_icon"><?php _e( 'Icon Class', 'astra-child' ); ?></label></th>
			<td>
				<input type="text" id="service_icon" name="service_icon" value="<?php echo esc_attr( $icon ); ?>" placeholder="e.g., dashicons-admin-tools" />
				<p class="description"><?php _e( 'WordPress Dashicon class or Font Awesome class', 'astra-child' ); ?></p>
			</td>
		</tr>
	</table>
	<?php
}

/**
 * Save service meta box data
 */
function crane_rental_save_service_meta_box( $post_id ) {
	if ( ! isset( $_POST['crane_rental_service_meta_box_nonce'] ) ) {
		return;
	}

	if ( ! wp_verify_nonce( $_POST['crane_rental_service_meta_box_nonce'], 'crane_rental_service_meta_box' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$fields = array(
		'service_type',
		'service_duration',
		'service_pricing',
		'service_benefits',
		'service_requirements',
		'service_icon',
	);

	foreach ( $fields as $field ) {
		if ( isset( $_POST[ $field ] ) ) {
			// Use sanitize_textarea_field for multi-line fields
			if ( in_array( $field, array( 'service_pricing', 'service_benefits', 'service_requirements' ) ) ) {
				update_post_meta( $post_id, '_' . $field, sanitize_textarea_field( $_POST[ $field ] ) );
			} else {
				update_post_meta( $post_id, '_' . $field, sanitize_text_field( $_POST[ $field ] ) );
			}
		}
	}
}
add_action( 'save_post_service', 'crane_rental_save_service_meta_box' );

/**
 * Add meta boxes for Service Area post type
 */
function crane_rental_add_service_area_meta_boxes() {
	add_meta_box(
		'service_area_details',
		__( 'Service Area Details', 'astra-child' ),
		'crane_rental_service_area_meta_box_callback',
		'service_area',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'crane_rental_add_service_area_meta_boxes' );

/**
 * Service Area meta box callback
 */
function crane_rental_service_area_meta_box_callback( $post ) {
	wp_nonce_field( 'crane_rental_service_area_meta_box', 'crane_rental_service_area_meta_box_nonce' );
	
	$location = get_post_meta( $post->ID, '_service_area_location', true );
	$coordinates = get_post_meta( $post->ID, '_service_area_coordinates', true );
	$coverage_radius = get_post_meta( $post->ID, '_service_area_coverage_radius', true );
	$response_time = get_post_meta( $post->ID, '_service_area_response_time', true );
	$contact_number = get_post_meta( $post->ID, '_service_area_contact_number', true );
	$email = get_post_meta( $post->ID, '_service_area_email', true );
	$working_hours = get_post_meta( $post->ID, '_service_area_working_hours', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="service_area_location"><?php _e( 'Location/Address', 'astra-child' ); ?></label></th>
			<td><input type="text" id="service_area_location" name="service_area_location" value="<?php echo esc_attr( $location ); ?>" style="width:100%;" /></td>
		</tr>
		<tr>
			<th><label for="service_area_coordinates"><?php _e( 'Coordinates (Lat, Long)', 'astra-child' ); ?></label></th>
			<td><input type="text" id="service_area_coordinates" name="service_area_coordinates" value="<?php echo esc_attr( $coordinates ); ?>" placeholder="e.g., 25.2048, 55.2708" /></td>
		</tr>
		<tr>
			<th><label for="service_area_coverage_radius"><?php _e( 'Coverage Radius (km)', 'astra-child' ); ?></label></th>
			<td><input type="number" id="service_area_coverage_radius" name="service_area_coverage_radius" value="<?php echo esc_attr( $coverage_radius ); ?>" step="0.1" /></td>
		</tr>
		<tr>
			<th><label for="service_area_response_time"><?php _e( 'Response Time', 'astra-child' ); ?></label></th>
			<td><input type="text" id="service_area_response_time" name="service_area_response_time" value="<?php echo esc_attr( $response_time ); ?>" placeholder="e.g., 2-4 hours" /></td>
		</tr>
		<tr>
			<th><label for="service_area_contact_number"><?php _e( 'Contact Number', 'astra-child' ); ?></label></th>
			<td><input type="tel" id="service_area_contact_number" name="service_area_contact_number" value="<?php echo esc_attr( $contact_number ); ?>" /></td>
		</tr>
		<tr>
			<th><label for="service_area_email"><?php _e( 'Email', 'astra-child' ); ?></label></th>
			<td><input type="email" id="service_area_email" name="service_area_email" value="<?php echo esc_attr( $email ); ?>" /></td>
		</tr>
		<tr>
			<th><label for="service_area_working_hours"><?php _e( 'Working Hours', 'astra-child' ); ?></label></th>
			<td>
				<textarea id="service_area_working_hours" name="service_area_working_hours" rows="3" style="width:100%;"><?php echo esc_textarea( $working_hours ); ?></textarea>
				<p class="description"><?php _e( 'e.g., Monday-Friday: 8:00 AM - 6:00 PM', 'astra-child' ); ?></p>
			</td>
		</tr>
	</table>
	<?php
}

/**
 * Save service area meta box data
 */
function crane_rental_save_service_area_meta_box( $post_id ) {
	if ( ! isset( $_POST['crane_rental_service_area_meta_box_nonce'] ) ) {
		return;
	}

	if ( ! wp_verify_nonce( $_POST['crane_rental_service_area_meta_box_nonce'], 'crane_rental_service_area_meta_box' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$fields = array(
		'service_area_location',
		'service_area_coordinates',
		'service_area_coverage_radius',
		'service_area_response_time',
		'service_area_contact_number',
		'service_area_email',
		'service_area_working_hours',
	);

	foreach ( $fields as $field ) {
		if ( isset( $_POST[ $field ] ) ) {
			// Use sanitize_textarea_field for multi-line fields
			if ( $field === 'service_area_working_hours' ) {
				update_post_meta( $post_id, '_' . $field, sanitize_textarea_field( $_POST[ $field ] ) );
			} else {
				update_post_meta( $post_id, '_' . $field, sanitize_text_field( $_POST[ $field ] ) );
			}
		}
	}
}
add_action( 'save_post_service_area', 'crane_rental_save_service_area_meta_box' );

/**
 * Add meta boxes for Testimonial post type
 */
function crane_rental_add_testimonial_meta_boxes() {
	add_meta_box(
		'testimonial_details',
		__( 'Testimonial Details', 'astra-child' ),
		'crane_rental_testimonial_meta_box_callback',
		'testimonial',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'crane_rental_add_testimonial_meta_boxes' );

/**
 * Testimonial meta box callback
 */
function crane_rental_testimonial_meta_box_callback( $post ) {
	wp_nonce_field( 'crane_rental_testimonial_meta_box', 'crane_rental_testimonial_meta_box_nonce' );
	
	$customer_name = get_post_meta( $post->ID, '_testimonial_customer_name', true );
	$customer_position = get_post_meta( $post->ID, '_testimonial_customer_position', true );
	$customer_company = get_post_meta( $post->ID, '_testimonial_customer_company', true );
	$rating = get_post_meta( $post->ID, '_testimonial_rating', true );
	$project_type = get_post_meta( $post->ID, '_testimonial_project_type', true );
	$service_used = get_post_meta( $post->ID, '_testimonial_service_used', true );
	$date = get_post_meta( $post->ID, '_testimonial_date', true );
	$verified = get_post_meta( $post->ID, '_testimonial_verified', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="testimonial_customer_name"><?php _e( 'Customer Name', 'astra-child' ); ?></label></th>
			<td><input type="text" id="testimonial_customer_name" name="testimonial_customer_name" value="<?php echo esc_attr( $customer_name ); ?>" /></td>
		</tr>
		<tr>
			<th><label for="testimonial_customer_position"><?php _e( 'Position/Title', 'astra-child' ); ?></label></th>
			<td><input type="text" id="testimonial_customer_position" name="testimonial_customer_position" value="<?php echo esc_attr( $customer_position ); ?>" /></td>
		</tr>
		<tr>
			<th><label for="testimonial_customer_company"><?php _e( 'Company Name', 'astra-child' ); ?></label></th>
			<td><input type="text" id="testimonial_customer_company" name="testimonial_customer_company" value="<?php echo esc_attr( $customer_company ); ?>" /></td>
		</tr>
		<tr>
			<th><label for="testimonial_rating"><?php _e( 'Rating (1-5)', 'astra-child' ); ?></label></th>
			<td>
				<select id="testimonial_rating" name="testimonial_rating">
					<option value=""><?php _e( 'Select Rating', 'astra-child' ); ?></option>
					<option value="5" <?php selected( $rating, '5' ); ?>>5 - Excellent</option>
					<option value="4" <?php selected( $rating, '4' ); ?>>4 - Very Good</option>
					<option value="3" <?php selected( $rating, '3' ); ?>>3 - Good</option>
					<option value="2" <?php selected( $rating, '2' ); ?>>2 - Fair</option>
					<option value="1" <?php selected( $rating, '1' ); ?>>1 - Poor</option>
				</select>
			</td>
		</tr>
		<tr>
			<th><label for="testimonial_project_type"><?php _e( 'Project Type', 'astra-child' ); ?></label></th>
			<td><input type="text" id="testimonial_project_type" name="testimonial_project_type" value="<?php echo esc_attr( $project_type ); ?>" placeholder="e.g., Construction, Industrial" /></td>
		</tr>
		<tr>
			<th><label for="testimonial_service_used"><?php _e( 'Service Used', 'astra-child' ); ?></label></th>
			<td><input type="text" id="testimonial_service_used" name="testimonial_service_used" value="<?php echo esc_attr( $service_used ); ?>" placeholder="e.g., 100-ton Crane Rental" /></td>
		</tr>
		<tr>
			<th><label for="testimonial_date"><?php _e( 'Testimonial Date', 'astra-child' ); ?></label></th>
			<td><input type="date" id="testimonial_date" name="testimonial_date" value="<?php echo esc_attr( $date ); ?>" /></td>
		</tr>
		<tr>
			<th><label for="testimonial_verified"><?php _e( 'Verified Testimonial', 'astra-child' ); ?></label></th>
			<td>
				<input type="checkbox" id="testimonial_verified" name="testimonial_verified" value="1" <?php checked( $verified, '1' ); ?> />
				<label for="testimonial_verified"><?php _e( 'Mark as verified', 'astra-child' ); ?></label>
			</td>
		</tr>
	</table>
	<?php
}

/**
 * Save testimonial meta box data
 */
function crane_rental_save_testimonial_meta_box( $post_id ) {
	if ( ! isset( $_POST['crane_rental_testimonial_meta_box_nonce'] ) ) {
		return;
	}

	if ( ! wp_verify_nonce( $_POST['crane_rental_testimonial_meta_box_nonce'], 'crane_rental_testimonial_meta_box' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$fields = array(
		'testimonial_customer_name',
		'testimonial_customer_position',
		'testimonial_customer_company',
		'testimonial_rating',
		'testimonial_project_type',
		'testimonial_service_used',
		'testimonial_date',
	);

	foreach ( $fields as $field ) {
		if ( isset( $_POST[ $field ] ) ) {
			update_post_meta( $post_id, '_' . $field, sanitize_text_field( $_POST[ $field ] ) );
		}
	}

	// Handle checkbox
	$verified = isset( $_POST['testimonial_verified'] ) ? '1' : '0';
	update_post_meta( $post_id, '_testimonial_verified', $verified );
}
add_action( 'save_post_testimonial', 'crane_rental_save_testimonial_meta_box' );

