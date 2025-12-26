# Astra Child Theme - Crane Rental Website

This is a child theme for the Astra WordPress theme, specifically designed for a crane rental business in the UAE.

## Features

### Custom Post Types

1. **Fleet** - Manage your crane fleet inventory
   - Capacity (25-500 tons)
   - Technical specifications
   - Availability status
   - Pricing (daily, monthly, contract rates)
   - Manufacturer and model information

2. **Services** - Showcase your rental services
   - Service types (daily, monthly, contract, project basis)
   - Service benefits and requirements
   - Pricing information

3. **Service Areas** - Display coverage areas
   - Location and coordinates
   - Coverage radius
   - Contact information
   - Working hours

4. **Testimonials** - Customer reviews and testimonials
   - Customer information
   - Ratings (1-5 stars)
   - Project details
   - Verification status

### SEO Features

- Structured data (Schema.org) for all post types
- Open Graph and Twitter Card meta tags
- Breadcrumb schema
- Canonical URLs
- Optimized title tags

### Elementor Compatibility

- All custom post types are compatible with Elementor
- Can be used in Elementor Post widgets
- Archive pages can be customized with Elementor
- Custom meta fields accessible in Elementor

## Installation

1. Upload the `astra-child` folder to `/wp-content/themes/`
2. Activate the child theme through the 'Themes' menu in WordPress
3. Go to Settings > Permalinks and click "Save Changes" to flush rewrite rules

## Usage

### Adding Fleet Items

1. Go to **Fleet** > **Add New**
2. Enter the crane name as the title
3. Add a featured image
4. Fill in the Fleet Details meta box:
   - Capacity (in tons)
   - Technical specifications
   - Pricing information
   - Availability status
5. Add a detailed description in the content area
6. Publish

### Adding Services

1. Go to **Services** > **Add New**
2. Enter the service name as the title
3. Add a featured image
4. Fill in the Service Details meta box
5. Add description and benefits
6. Publish

### Adding Service Areas

1. Go to **Service Areas** > **Add New**
2. Enter the area name as the title
3. Add location details and coordinates
4. Add contact information
5. Publish

### Adding Testimonials

1. Go to **Testimonials** > **Add New**
2. Enter customer name as the title
3. Add customer photo as featured image
4. Fill in testimonial details
5. Add the testimonial text in the content area
6. Set rating and verification status
7. Publish

### Using with Elementor

1. Create a new page with Elementor
2. Use the **Posts** widget
3. Select your custom post type (Fleet, Service, etc.)
4. Customize the layout and design
5. Use dynamic content to display meta fields

## Customization

### Styling

Add your custom CSS to `style.css` in the child theme directory.

### Templates

Customize templates by copying them from the parent theme or creating new ones:
- `single-fleet.php` - Single fleet item template
- `archive-fleet.php` - Fleet archive template
- Similar templates can be created for other post types

## Requirements

- WordPress 5.3 or higher
- Astra theme (parent theme)
- PHP 5.3 or higher
- Elementor (optional, for page building)

## Support

For issues or questions, please contact your developer or refer to WordPress and Astra documentation.

## License

GPL v2 or later

