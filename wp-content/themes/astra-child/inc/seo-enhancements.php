<?php
/**
 * SEO Enhancements for Custom Post Types
 * 
 * @package Astra Child
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add structured data (Schema.org) for Fleet items
 */
function crane_rental_add_fleet_schema( $post_id ) {
	if ( get_post_type( $post_id ) !== 'fleet' ) {
		return;
	}

	$capacity = get_post_meta( $post_id, '_fleet_capacity', true );
	$manufacturer = get_post_meta( $post_id, '_fleet_manufacturer', true );
	$model = get_post_meta( $post_id, '_fleet_model', true );
	$year = get_post_meta( $post_id, '_fleet_year', true );
	$image = get_the_post_thumbnail_url( $post_id, 'full' );
	$description = get_the_excerpt( $post_id ) ?: wp_trim_words( get_the_content( $post_id ), 30 );

	$schema = array(
		'@context' => 'https://schema.org',
		'@type' => 'Product',
		'name' => get_the_title( $post_id ),
		'description' => $description,
		'image' => $image,
		'sku' => 'FLEET-' . $post_id,
		'brand' => array(
			'@type' => 'Brand',
			'name' => $manufacturer ?: 'Crane Rental',
		),
		'offers' => array(
			'@type' => 'AggregateOffer',
			'offerCount' => '1',
			'lowPrice' => get_post_meta( $post_id, '_fleet_daily_rate', true ),
			'priceCurrency' => 'AED',
		),
	);

	if ( $capacity ) {
		$schema['additionalProperty'] = array(
			array(
				'@type' => 'PropertyValue',
				'name' => 'Capacity',
				'value' => $capacity . ' tons',
			),
		);
	}

	return $schema;
}

/**
 * Add structured data (Schema.org) for Services
 */
function crane_rental_add_service_schema( $post_id ) {
	if ( get_post_type( $post_id ) !== 'service' ) {
		return;
	}

	$image = get_the_post_thumbnail_url( $post_id, 'full' );
	$description = get_the_excerpt( $post_id ) ?: wp_trim_words( get_the_content( $post_id ), 30 );

	$schema = array(
		'@context' => 'https://schema.org',
		'@type' => 'Service',
		'name' => get_the_title( $post_id ),
		'description' => $description,
		'image' => $image,
		'provider' => array(
			'@type' => 'LocalBusiness',
			'name' => get_bloginfo( 'name' ),
		),
		'areaServed' => array(
			'@type' => 'Country',
			'name' => 'United Arab Emirates',
		),
	);

	return $schema;
}

/**
 * Add structured data (Schema.org) for Service Areas
 */
function crane_rental_add_service_area_schema( $post_id ) {
	if ( get_post_type( $post_id ) !== 'service_area' ) {
		return;
	}

	$location = get_post_meta( $post_id, '_service_area_location', true );
	$coordinates = get_post_meta( $post_id, '_service_area_coordinates', true );
	$contact_number = get_post_meta( $post_id, '_service_area_contact_number', true );
	$email = get_post_meta( $post_id, '_service_area_email', true );
	$working_hours = get_post_meta( $post_id, '_service_area_working_hours', true );

	$schema = array(
		'@context' => 'https://schema.org',
		'@type' => 'LocalBusiness',
		'name' => get_the_title( $post_id ),
		'description' => get_the_excerpt( $post_id ) ?: wp_trim_words( get_the_content( $post_id ), 30 ),
		'address' => array(
			'@type' => 'PostalAddress',
			'addressLocality' => $location,
			'addressCountry' => 'AE',
		),
	);

	if ( $coordinates ) {
		$coords = explode( ',', $coordinates );
		if ( count( $coords ) === 2 ) {
			$schema['geo'] = array(
				'@type' => 'GeoCoordinates',
				'latitude' => trim( $coords[0] ),
				'longitude' => trim( $coords[1] ),
			);
		}
	}

	if ( $contact_number ) {
		$schema['telephone'] = $contact_number;
	}

	if ( $email ) {
		$schema['email'] = $email;
	}

	if ( $working_hours ) {
		$schema['openingHoursSpecification'] = array(
			'@type' => 'OpeningHoursSpecification',
			'description' => $working_hours,
		);
	}

	return $schema;
}

/**
 * Add structured data (Schema.org) for Testimonials
 */
function crane_rental_add_testimonial_schema( $post_id ) {
	if ( get_post_type( $post_id ) !== 'testimonial' ) {
		return;
	}

	$customer_name = get_post_meta( $post_id, '_testimonial_customer_name', true );
	$customer_company = get_post_meta( $post_id, '_testimonial_customer_company', true );
	$rating = get_post_meta( $post_id, '_testimonial_rating', true );
	$image = get_the_post_thumbnail_url( $post_id, 'full' );

	$schema = array(
		'@context' => 'https://schema.org',
		'@type' => 'Review',
		'itemReviewed' => array(
			'@type' => 'Service',
			'name' => get_bloginfo( 'name' ) . ' - Crane Rental Services',
		),
		'reviewBody' => get_the_content( $post_id ),
		'author' => array(
			'@type' => 'Person',
			'name' => $customer_name ?: 'Customer',
		),
	);

	if ( $image ) {
		$schema['author']['image'] = $image;
	}

	if ( $rating ) {
		$schema['reviewRating'] = array(
			'@type' => 'Rating',
			'ratingValue' => $rating,
			'bestRating' => '5',
			'worstRating' => '1',
		);
	}

	if ( $customer_company ) {
		$schema['author']['worksFor'] = array(
			'@type' => 'Organization',
			'name' => $customer_company,
		);
	}

	return $schema;
}

/**
 * Output structured data in JSON-LD format
 */
function crane_rental_output_structured_data() {
	if ( ! is_singular( array( 'fleet', 'service', 'service_area', 'testimonial' ) ) ) {
		return;
	}

	global $post;
	$schema = null;

	switch ( get_post_type( $post->ID ) ) {
		case 'fleet':
			$schema = crane_rental_add_fleet_schema( $post->ID );
			break;
		case 'service':
			$schema = crane_rental_add_service_schema( $post->ID );
			break;
		case 'service_area':
			$schema = crane_rental_add_service_area_schema( $post->ID );
			break;
		case 'testimonial':
			$schema = crane_rental_add_testimonial_schema( $post->ID );
			break;
	}

	if ( $schema ) {
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ) . '</script>' . "\n";
	}
}
add_action( 'wp_head', 'crane_rental_output_structured_data' );

/**
 * Add custom meta tags for SEO
 */
function crane_rental_add_seo_meta_tags() {
	if ( ! is_singular( array( 'fleet', 'service', 'service_area', 'testimonial' ) ) ) {
		return;
	}

	global $post;
	$description = get_the_excerpt( $post->ID ) ?: wp_trim_words( get_the_content( $post->ID ), 30 );
	$image = get_the_post_thumbnail_url( $post->ID, 'large' );

	if ( $description ) {
		echo '<meta name="description" content="' . esc_attr( $description ) . '" />' . "\n";
	}

	if ( $image ) {
		echo '<meta property="og:image" content="' . esc_url( $image ) . '" />' . "\n";
		echo '<meta name="twitter:image" content="' . esc_url( $image ) . '" />' . "\n";
	}

	// Add Open Graph tags
	echo '<meta property="og:type" content="article" />' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( get_the_title( $post->ID ) ) . '" />' . "\n";
	if ( $description ) {
		echo '<meta property="og:description" content="' . esc_attr( $description ) . '" />' . "\n";
	}
	echo '<meta property="og:url" content="' . esc_url( get_permalink( $post->ID ) ) . '" />' . "\n";

	// Add Twitter Card tags
	echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( get_the_title( $post->ID ) ) . '" />' . "\n";
	if ( $description ) {
		echo '<meta name="twitter:description" content="' . esc_attr( $description ) . '" />' . "\n";
	}
}
add_action( 'wp_head', 'crane_rental_add_seo_meta_tags' );

/**
 * Add custom title tags for better SEO
 */
function crane_rental_custom_title( $title ) {
	if ( is_singular( array( 'fleet', 'service', 'service_area', 'testimonial' ) ) ) {
		global $post;
		$post_type_label = get_post_type_object( get_post_type( $post->ID ) )->labels->singular_name;
		$title = get_the_title( $post->ID ) . ' | ' . $post_type_label . ' | ' . get_bloginfo( 'name' );
	}
	return $title;
}
add_filter( 'wp_title', 'crane_rental_custom_title' );
add_filter( 'document_title_parts', function( $title ) {
	if ( is_singular( array( 'fleet', 'service', 'service_area', 'testimonial' ) ) ) {
		global $post;
		$post_type_label = get_post_type_object( get_post_type( $post->ID ) )->labels->singular_name;
		$title['title'] = get_the_title( $post->ID );
		$title['site'] = get_bloginfo( 'name' );
	}
	return $title;
} );

/**
 * Add breadcrumb schema
 */
function crane_rental_add_breadcrumb_schema() {
	if ( ! is_singular( array( 'fleet', 'service', 'service_area', 'testimonial' ) ) ) {
		return;
	}

	global $post;
	$post_type = get_post_type( $post->ID );
	$post_type_object = get_post_type_object( $post_type );

	$schema = array(
		'@context' => 'https://schema.org',
		'@type' => 'BreadcrumbList',
		'itemListElement' => array(
			array(
				'@type' => 'ListItem',
				'position' => 1,
				'name' => 'Home',
				'item' => home_url(),
			),
			array(
				'@type' => 'ListItem',
				'position' => 2,
				'name' => $post_type_object->labels->name,
				'item' => get_post_type_archive_link( $post_type ),
			),
			array(
				'@type' => 'ListItem',
				'position' => 3,
				'name' => get_the_title( $post->ID ),
				'item' => get_permalink( $post->ID ),
			),
		),
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ) . '</script>' . "\n";
}
add_action( 'wp_head', 'crane_rental_add_breadcrumb_schema' );

/**
 * Add canonical URL
 */
function crane_rental_add_canonical_url() {
	if ( is_singular( array( 'fleet', 'service', 'service_area', 'testimonial' ) ) ) {
		global $post;
		echo '<link rel="canonical" href="' . esc_url( get_permalink( $post->ID ) ) . '" />' . "\n";
	}
}
add_action( 'wp_head', 'crane_rental_add_canonical_url' );

