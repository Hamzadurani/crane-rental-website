<?php
/**
 * Sample Data for Crane Rental Website
 * 
 * This file contains sample data for Fleet, Services, and Testimonials
 * Run this function once to populate your site with sample content
 * 
 * @package Astra Child
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add sample data to the website
 * 
 * To use: Add this to your functions.php temporarily or run via WP-CLI
 * Or create an admin page to trigger this function
 */
function crane_rental_add_sample_data() {
	// Check if user has permission
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	// Add Fleet Items
	crane_rental_add_sample_fleet();
	
	// Add Services
	crane_rental_add_sample_services();
	
	// Add Testimonials
	crane_rental_add_sample_testimonials();
}

/**
 * Add sample fleet items
 */
function crane_rental_add_sample_fleet() {
	$fleet_items = array(
		array(
			'title' => '20 Ton Mobile Crane',
			'excerpt' => 'Versatile 20-ton mobile crane perfect for small to medium construction projects. Ideal for material handling and light lifting operations.',
			'content' => '<p>Our 20-ton mobile crane is a versatile and reliable solution for various construction and industrial applications. This compact yet powerful crane is perfect for projects that require precision and maneuverability in tight spaces.</p>
			
			<h3>Key Features:</h3>
			<ul>
				<li>Compact design for easy transportation</li>
				<li>Excellent maneuverability in confined spaces</li>
				<li>Quick setup and operation</li>
				<li>Fuel-efficient engine</li>
				<li>Advanced safety features</li>
			</ul>
			
			<h3>Applications:</h3>
			<ul>
				<li>Residential construction</li>
				<li>Small commercial projects</li>
				<li>Material handling</li>
				<li>Equipment installation</li>
				<li>Maintenance work</li>
			</ul>',
			'capacity' => '20',
			'capacity_unit' => 'tons',
			'max_boom_length' => '25',
			'max_height' => '30',
			'weight' => '18',
			'year' => '2022',
			'manufacturer' => 'Liebherr',
			'model' => 'LTM 1020-2.1',
			'availability' => 'available',
			'daily_rate' => '2500',
			'monthly_rate' => '65000',
			'contract_rate' => '60000',
			'specifications' => "Maximum lifting capacity: 20 tons\nBoom length: 25 meters\nMaximum height: 30 meters\nEngine: Diesel, 4-cylinder\nTransmission: Automatic\nWeight: 18 tons",
			'features' => "4-section telescopic boom\n360° continuous rotation\nOutrigger stabilization system\nAdvanced load moment indicator\nClimate-controlled cabin\nLED work lights"
		),
		array(
			'title' => '25 Ton Mobile Crane',
			'excerpt' => 'Powerful 25-ton mobile crane designed for medium-scale construction projects. Features excellent reach and lifting capacity.',
			'content' => '<p>The 25-ton mobile crane is one of our most popular models, offering the perfect balance between power and versatility. This crane is ideal for a wide range of construction and industrial applications.</p>
			
			<h3>Key Features:</h3>
			<ul>
				<li>Enhanced lifting capacity for medium projects</li>
				<li>Extended boom reach</li>
				<li>Stable and reliable operation</li>
				<li>Comfortable operator cabin</li>
				<li>Low maintenance requirements</li>
			</ul>
			
			<h3>Applications:</h3>
			<ul>
				<li>Commercial construction</li>
				<li>Infrastructure projects</li>
				<li>Industrial installations</li>
				<li>Steel structure erection</li>
				<li>Concrete placement</li>
			</ul>',
			'capacity' => '25',
			'capacity_unit' => 'tons',
			'max_boom_length' => '32',
			'max_height' => '38',
			'weight' => '22',
			'year' => '2023',
			'manufacturer' => 'Grove',
			'model' => 'RT540E',
			'availability' => 'available',
			'daily_rate' => '3200',
			'monthly_rate' => '85000',
			'contract_rate' => '78000',
			'specifications' => "Maximum lifting capacity: 25 tons\nBoom length: 32 meters\nMaximum height: 38 meters\nEngine: Diesel, 6-cylinder\nTransmission: Automatic\nWeight: 22 tons",
			'features' => "5-section telescopic boom\nFull power boom extension\n360° continuous rotation\nWide outrigger spread\nLoad moment indicator\nPremium operator cabin"
		),
		array(
			'title' => '50 Ton Mobile Crane',
			'excerpt' => 'Heavy-duty 50-ton mobile crane for large-scale construction and industrial projects. Exceptional lifting capacity and reach.',
			'content' => '<p>Our 50-ton mobile crane is a heavy-duty workhorse designed for demanding construction and industrial applications. With exceptional lifting capacity and extended reach, this crane handles the most challenging projects with ease.</p>
			
			<h3>Key Features:</h3>
			<ul>
				<li>High lifting capacity for heavy loads</li>
				<li>Extended boom reach for tall structures</li>
				<li>Advanced hydraulic system</li>
				<li>Superior stability and control</li>
				<li>Professional-grade performance</li>
			</ul>
			
			<h3>Applications:</h3>
			<ul>
				<li>Large-scale construction projects</li>
				<li>Industrial plant construction</li>
				<li>Bridge and infrastructure work</li>
				<li>Heavy equipment installation</li>
				<li>Oil and gas projects</li>
			</ul>',
			'capacity' => '50',
			'capacity_unit' => 'tons',
			'max_boom_length' => '45',
			'max_height' => '52',
			'weight' => '38',
			'year' => '2023',
			'manufacturer' => 'Tadano',
			'model' => 'ATF 50G-3',
			'availability' => 'available',
			'daily_rate' => '5500',
			'monthly_rate' => '150000',
			'contract_rate' => '140000',
			'specifications' => "Maximum lifting capacity: 50 tons\nBoom length: 45 meters\nMaximum height: 52 meters\nEngine: Diesel, V8\nTransmission: Automatic\nWeight: 38 tons",
			'features' => "6-section telescopic boom\nJib extension available\n360° continuous rotation\nWide outrigger configuration\nAdvanced load monitoring system\nLuxury operator cabin with air conditioning"
		),
	);

	foreach ( $fleet_items as $item ) {
		// Check if post already exists
		$existing = get_page_by_title( $item['title'], OBJECT, 'fleet' );
		if ( $existing ) {
			continue; // Skip if already exists
		}

		$post_data = array(
			'post_title'    => $item['title'],
			'post_content'  => $item['content'],
			'post_excerpt'  => $item['excerpt'],
			'post_status'   => 'publish',
			'post_type'     => 'fleet',
			'post_author'   => 1,
		);

		$post_id = wp_insert_post( $post_data );

		if ( $post_id ) {
			// Add meta fields
			update_post_meta( $post_id, '_fleet_capacity', $item['capacity'] );
			update_post_meta( $post_id, '_fleet_capacity_unit', $item['capacity_unit'] );
			update_post_meta( $post_id, '_fleet_max_boom_length', $item['max_boom_length'] );
			update_post_meta( $post_id, '_fleet_max_height', $item['max_height'] );
			update_post_meta( $post_id, '_fleet_weight', $item['weight'] );
			update_post_meta( $post_id, '_fleet_year', $item['year'] );
			update_post_meta( $post_id, '_fleet_manufacturer', $item['manufacturer'] );
			update_post_meta( $post_id, '_fleet_model', $item['model'] );
			update_post_meta( $post_id, '_fleet_availability', $item['availability'] );
			update_post_meta( $post_id, '_fleet_daily_rate', $item['daily_rate'] );
			update_post_meta( $post_id, '_fleet_monthly_rate', $item['monthly_rate'] );
			update_post_meta( $post_id, '_fleet_contract_rate', $item['contract_rate'] );
			update_post_meta( $post_id, '_fleet_specifications', $item['specifications'] );
			update_post_meta( $post_id, '_fleet_features', $item['features'] );
		}
	}
}

/**
 * Add sample services
 */
function crane_rental_add_sample_services() {
	$services = array(
		array(
			'title' => 'Construction Crane Rental',
			'excerpt' => 'Professional crane rental services for construction projects of all sizes. From residential to commercial and industrial construction.',
			'content' => '<p>We provide comprehensive crane rental services for the construction industry. Our experienced team and diverse fleet ensure your construction project runs smoothly and efficiently.</p>
			
			<h3>What We Offer:</h3>
			<ul>
				<li>Residential construction crane services</li>
				<li>Commercial building projects</li>
				<li>Industrial construction support</li>
				<li>Infrastructure development</li>
				<li>Steel structure erection</li>
			</ul>
			
			<h3>Why Choose Us:</h3>
			<ul>
				<li>Wide range of crane sizes (20-500 tons)</li>
				<li>Experienced operators and riggers</li>
				<li>Flexible rental terms</li>
				<li>24/7 support and emergency services</li>
				<li>Competitive pricing</li>
			</ul>',
			'service_type' => 'project',
			'duration' => 'Project-based',
			'pricing' => 'Competitive rates based on project scope and duration. Contact us for a customized quote.',
			'benefits' => "Wide range of crane sizes\nExperienced operators\nFlexible scheduling\nSafety certified equipment\nProject management support",
			'requirements' => "Site access requirements\nSafety documentation\nProject timeline\nLoad specifications\nSite conditions assessment"
		),
		array(
			'title' => 'Industrial Crane Services',
			'excerpt' => 'Specialized crane services for industrial applications including manufacturing, power plants, refineries, and heavy industry.',
			'content' => '<p>Our industrial crane services are designed to meet the demanding requirements of heavy industry. We provide specialized equipment and expertise for complex industrial projects.</p>
			
			<h3>Industrial Applications:</h3>
			<ul>
				<li>Manufacturing plant construction</li>
				<li>Power plant installation</li>
				<li>Refinery projects</li>
				<li>Petrochemical facilities</li>
				<li>Heavy equipment installation</li>
			</ul>
			
			<h3>Specialized Services:</h3>
			<ul>
				<li>Heavy lift operations</li>
				<li>Precision placement</li>
				<li>Confined space lifting</li>
				<li>Hazardous area operations</li>
				<li>Turnkey project management</li>
			</ul>',
			'service_type' => 'contract',
			'duration' => 'Contract-based (3-12 months)',
			'pricing' => 'Long-term contract rates available. Customized pricing for extended projects.',
			'benefits' => "Heavy-duty equipment (up to 500 tons)\nSpecialized industrial expertise\nSafety compliance certified\n24/7 operational support\nDedicated project managers",
			'requirements' => "Industrial safety certifications\nSite-specific risk assessment\nEnvironmental compliance\nEquipment specifications\nLong-term commitment"
		),
		array(
			'title' => 'Oil & Gas Crane Rental',
			'excerpt' => 'Specialized crane rental services for oil and gas industry projects including drilling operations, pipeline installation, and facility construction.',
			'content' => '<p>We provide specialized crane rental services for the oil and gas industry, with equipment and expertise designed for the unique challenges of this sector.</p>
			
			<h3>Oil & Gas Applications:</h3>
			<ul>
				<li>Drilling rig installation</li>
				<li>Pipeline construction</li>
				<li>Refinery projects</li>
				<li>Offshore support</li>
				<li>Facility maintenance</li>
			</ul>
			
			<h3>Specialized Equipment:</h3>
			<ul>
				<li>Explosion-proof cranes</li>
				<li>Heavy-duty mobile cranes</li>
				<li>Off-road capable units</li>
				<li>Remote operation systems</li>
				<li>Hazardous area certified</li>
			</ul>',
			'service_type' => 'contract',
			'duration' => 'Contract-based',
			'pricing' => 'Specialized rates for oil & gas projects. Contact for detailed pricing.',
			'benefits' => "Industry-specific expertise\nHazardous area certified equipment\n24/7 availability\nEmergency response capability\nCompliance with industry standards",
			'requirements' => "HSE certifications\nExplosion-proof requirements\nSite access permits\nEnvironmental clearances\nSafety protocols"
		),
		array(
			'title' => 'Infrastructure Development',
			'excerpt' => 'Crane rental services for infrastructure projects including bridges, highways, airports, ports, and public works.',
			'content' => '<p>We support infrastructure development projects across the UAE with our comprehensive crane rental services. From bridges to airports, we have the equipment and expertise.</p>
			
			<h3>Infrastructure Projects:</h3>
			<ul>
				<li>Bridge construction</li>
				<li>Highway development</li>
				<li>Airport expansion</li>
				<li>Port construction</li>
				<li>Public works projects</li>
			</ul>
			
			<h3>Our Capabilities:</h3>
			<ul>
				<li>Large-scale project support</li>
				<li>Multiple crane coordination</li>
				<li>Extended reach operations</li>
				<li>Heavy lift capabilities</li>
				<li>Project timeline management</li>
			</ul>',
			'service_type' => 'project',
			'duration' => 'Project-based (6-24 months)',
			'pricing' => 'Competitive rates for long-term infrastructure projects.',
			'benefits' => "Large fleet availability\nMultiple crane coordination\nExtended project support\nGovernment project experience\nComprehensive project management",
			'requirements' => "Project specifications\nTimeline requirements\nSite access and permits\nLoad and reach requirements\nSafety and compliance"
		),
		array(
			'title' => 'Daily Crane Rental',
			'excerpt' => 'Flexible daily crane rental for short-term projects, maintenance work, and emergency situations. Quick availability and competitive rates.',
			'content' => '<p>Need a crane for just a day or a few days? Our daily rental service offers maximum flexibility for short-term projects, maintenance work, or emergency situations.</p>
			
			<h3>Ideal For:</h3>
			<ul>
				<li>Short-term projects</li>
				<li>Maintenance and repairs</li>
				<li>Equipment installation</li>
				<li>Emergency situations</li>
				<li>One-time lifts</li>
			</ul>
			
			<h3>Benefits:</h3>
			<ul>
				<li>Quick availability</li>
				<li>No long-term commitment</li>
				<li>Flexible scheduling</li>
				<li>Competitive daily rates</li>
				<li>Same-day service available</li>
			</ul>',
			'service_type' => 'daily',
			'duration' => '1-7 days',
			'pricing' => 'Daily rates starting from AED 2,500. Minimum 1 day rental.',
			'benefits' => "Quick availability\nNo long-term commitment\nFlexible scheduling\nCompetitive rates\nSame-day service available",
			'requirements' => "24-hour advance booking\nSite access information\nLoad specifications\nDuration requirements"
		),
		array(
			'title' => 'Monthly Crane Rental',
			'excerpt' => 'Cost-effective monthly crane rental for extended projects. Ideal for construction sites, industrial projects, and long-term operations.',
			'content' => '<p>Our monthly rental service provides cost-effective solutions for extended projects. Perfect for construction sites, industrial operations, and any project requiring a crane for an extended period.</p>
			
			<h3>Perfect For:</h3>
			<ul>
				<li>Construction projects</li>
				<li>Industrial operations</li>
				<li>Manufacturing facilities</li>
				<li>Extended maintenance</li>
				<li>Ongoing operations</li>
			</ul>
			
			<h3>Advantages:</h3>
			<ul>
				<li>Significant cost savings</li>
				<li>Dedicated equipment</li>
				<li>Priority support</li>
				<li>Flexible terms</li>
				<li>Maintenance included</li>
			</ul>',
			'service_type' => 'monthly',
			'duration' => '1-12 months',
			'pricing' => 'Monthly rates with significant discounts. Contact for customized pricing.',
			'benefits' => "Cost-effective rates\nDedicated equipment\nPriority maintenance support\nFlexible payment terms\nExtended warranty",
			'requirements' => "Minimum 1 month commitment\nProject details\nSite requirements\nMaintenance access"
		),
		array(
			'title' => 'Trailer Rental Services',
			'excerpt' => 'Heavy-duty trailer rental for equipment transportation, material hauling, and logistics support. Various sizes and configurations available.',
			'content' => '<p>In addition to cranes, we provide comprehensive trailer rental services for equipment transportation, material hauling, and logistics support across the UAE.</p>
			
			<h3>Trailer Types:</h3>
			<ul>
				<li>Flatbed trailers</li>
				<li>Lowboy trailers</li>
				<li>Step-deck trailers</li>
				<li>Extendable trailers</li>
				<li>Specialized equipment trailers</li>
			</ul>
			
			<h3>Applications:</h3>
			<ul>
				<li>Equipment transportation</li>
				<li>Material hauling</li>
				<li>Construction logistics</li>
				<li>Industrial transport</li>
				<li>Heavy machinery moving</li>
			</ul>',
			'service_type' => 'daily',
			'duration' => 'Daily, weekly, or monthly',
			'pricing' => 'Competitive trailer rental rates. Contact for specific requirements.',
			'benefits' => "Various trailer sizes\nWell-maintained fleet\nExperienced drivers\nFlexible rental terms\nLogistics support",
			'requirements' => "Load specifications\nTransport route details\nDelivery timeline\nSpecial requirements"
		),
	);

	foreach ( $services as $service ) {
		// Check if post already exists
		$existing = get_page_by_title( $service['title'], OBJECT, 'service' );
		if ( $existing ) {
			continue; // Skip if already exists
		}

		$post_data = array(
			'post_title'    => $service['title'],
			'post_content'  => $service['content'],
			'post_excerpt'  => $service['excerpt'],
			'post_status'   => 'publish',
			'post_type'     => 'service',
			'post_author'   => 1,
		);

		$post_id = wp_insert_post( $post_data );

		if ( $post_id ) {
			// Add meta fields
			update_post_meta( $post_id, '_service_type', $service['service_type'] );
			update_post_meta( $post_id, '_service_duration', $service['duration'] );
			update_post_meta( $post_id, '_service_pricing', $service['pricing'] );
			update_post_meta( $post_id, '_service_benefits', $service['benefits'] );
			update_post_meta( $post_id, '_service_requirements', $service['requirements'] );
		}
	}
}

/**
 * Add sample testimonials
 */
function crane_rental_add_sample_testimonials() {
	$testimonials = array(
		array(
			'title' => 'Ahmed Al Mansoori',
			'excerpt' => 'Excellent service and professional team. The 50-ton crane handled our project perfectly.',
			'content' => 'We hired a 50-ton crane for our industrial construction project in Dubai. The team was extremely professional, punctual, and safety-conscious. The crane operator was highly skilled and the equipment was in excellent condition. The project was completed on time and within budget. Highly recommend their services!',
			'customer_name' => 'Ahmed Al Mansoori',
			'customer_position' => 'Project Manager',
			'customer_company' => 'Al Mansoori Construction LLC',
			'rating' => '5',
			'project_type' => 'Industrial Construction',
			'service_used' => '50-ton Crane Rental - 6 months',
			'date' => '2024-01-15',
			'verified' => '1'
		),
		array(
			'title' => 'Sarah Johnson',
			'excerpt' => 'Reliable crane rental service. The 25-ton crane was perfect for our commercial project.',
			'content' => 'We needed a crane for our commercial building project in Abu Dhabi. The 25-ton crane rental service exceeded our expectations. The team was responsive, the equipment was well-maintained, and the operators were professional. They worked around our schedule and ensured minimal disruption to our project timeline. Great value for money!',
			'customer_name' => 'Sarah Johnson',
			'customer_position' => 'Site Manager',
			'customer_company' => 'Dubai Commercial Developers',
			'rating' => '5',
			'project_type' => 'Commercial Construction',
			'service_used' => '25-ton Crane Rental - 3 months',
			'date' => '2024-02-20',
			'verified' => '1'
		),
		array(
			'title' => 'Mohammed Hassan',
			'excerpt' => 'Outstanding service for our infrastructure project. Professional and efficient.',
			'content' => 'Our infrastructure project required multiple cranes over an 18-month period. The crane rental company provided excellent service throughout. They coordinated multiple units, maintained strict safety standards, and always had equipment available when needed. Their project management team was exceptional. Highly professional and reliable.',
			'customer_name' => 'Mohammed Hassan',
			'customer_position' => 'Senior Engineer',
			'customer_company' => 'UAE Infrastructure Group',
			'rating' => '5',
			'project_type' => 'Infrastructure Development',
			'service_used' => 'Multiple Cranes - 18 months contract',
			'date' => '2024-03-10',
			'verified' => '1'
		),
		array(
			'title' => 'David Thompson',
			'excerpt' => 'Quick response and excellent daily rental service. Perfect for our emergency repair work.',
			'content' => 'We had an emergency situation that required immediate crane service. They responded quickly and had a 20-ton crane on site within hours. The operator was skilled, the equipment was in perfect condition, and the pricing was fair. They saved us significant downtime. Excellent emergency response service!',
			'customer_name' => 'David Thompson',
			'customer_position' => 'Operations Manager',
			'customer_company' => 'Gulf Industrial Services',
			'rating' => '5',
			'project_type' => 'Emergency Repair',
			'service_used' => '20-ton Crane - Daily Rental',
			'date' => '2024-04-05',
			'verified' => '1'
		),
		array(
			'title' => 'Fatima Al Zaabi',
			'excerpt' => 'Professional team and well-maintained equipment. Great experience overall.',
			'content' => 'We used their crane rental services for our oil & gas project. The team understood the specific requirements of our industry and provided equipment that met all safety and compliance standards. The operators were experienced with industrial projects and the service was consistently reliable throughout our 12-month contract.',
			'customer_name' => 'Fatima Al Zaabi',
			'customer_position' => 'Project Director',
			'customer_company' => 'Arabian Energy Solutions',
			'rating' => '5',
			'project_type' => 'Oil & Gas',
			'service_used' => 'Heavy-duty Cranes - 12 months',
			'date' => '2024-05-12',
			'verified' => '1'
		),
		array(
			'title' => 'James Wilson',
			'excerpt' => 'Cost-effective monthly rental. The crane performed flawlessly throughout our project.',
			'content' => 'We opted for their monthly rental service for our construction project. The pricing was competitive, and having a dedicated crane on site for the duration of our project was extremely convenient. The equipment was well-maintained, and we experienced zero downtime. The support team was always available when needed. Highly satisfied!',
			'customer_name' => 'James Wilson',
			'customer_position' => 'Construction Manager',
			'customer_company' => 'Middle East Builders',
			'rating' => '5',
			'project_type' => 'Residential Construction',
			'service_used' => '25-ton Crane - Monthly Rental',
			'date' => '2024-06-18',
			'verified' => '1'
		),
	);

	foreach ( $testimonials as $testimonial ) {
		// Check if post already exists
		$existing = get_page_by_title( $testimonial['title'], OBJECT, 'testimonial' );
		if ( $existing ) {
			continue; // Skip if already exists
		}

		$post_data = array(
			'post_title'    => $testimonial['title'],
			'post_content'  => $testimonial['content'],
			'post_excerpt'  => $testimonial['excerpt'],
			'post_status'   => 'publish',
			'post_type'     => 'testimonial',
			'post_author'   => 1,
		);

		$post_id = wp_insert_post( $post_data );

		if ( $post_id ) {
			// Add meta fields
			update_post_meta( $post_id, '_testimonial_customer_name', $testimonial['customer_name'] );
			update_post_meta( $post_id, '_testimonial_customer_position', $testimonial['customer_position'] );
			update_post_meta( $post_id, '_testimonial_customer_company', $testimonial['customer_company'] );
			update_post_meta( $post_id, '_testimonial_rating', $testimonial['rating'] );
			update_post_meta( $post_id, '_testimonial_project_type', $testimonial['project_type'] );
			update_post_meta( $post_id, '_testimonial_service_used', $testimonial['service_used'] );
			update_post_meta( $post_id, '_testimonial_date', $testimonial['date'] );
			update_post_meta( $post_id, '_testimonial_verified', $testimonial['verified'] );
		}
	}
}

