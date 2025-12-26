# Crane Rental Website

WordPress website for crane rental services in UAE.

## Technology Stack

- **WordPress**: Latest version
- **Theme**: Astra (Parent) + Astra Child (Custom)
- **Page Builder**: Elementor
- **PHP Version**: 8.2+

## Custom Features

### Custom Post Types
1. **Fleet** - Crane fleet inventory management
2. **Services** - Rental services (daily, monthly, contract, project basis)
3. **Service Areas** - Service coverage areas
4. **Testimonials** - Customer reviews and testimonials

### Custom Meta Fields
- Fleet: Capacity, specifications, pricing, availability
- Services: Service type, duration, pricing, benefits
- Service Areas: Location, coordinates, contact information
- Testimonials: Customer details, ratings, verification

### SEO Features
- Schema.org structured data (JSON-LD)
- Open Graph and Twitter Card meta tags
- Breadcrumb schema
- Canonical URLs
- Optimized title tags

### Elementor Compatibility
- All custom post types work with Elementor
- Custom meta fields accessible in Elementor
- Archive pages customizable

## Installation

1. Clone the repository
2. Copy `wp-config-sample.php` to `wp-config.php`
3. Update database credentials in `wp-config.php`
4. Import database if needed
5. Activate the **Astra Child** theme
6. Go to **Tools > Crane Sample Data** to add sample content
7. Go to **Settings > Permalinks** and click "Save Changes"
8. Run **Tools > Crane Sample Data > Fix URL Spaces** if needed

## Development

### File Structure
```
wp-content/
├── themes/
│   └── astra-child/          # Custom child theme
│       ├── inc/
│       │   ├── custom-post-types.php
│       │   ├── custom-meta-fields.php
│       │   ├── elementor-compatibility.php
│       │   ├── seo-enhancements.php
│       │   ├── url-sanitization.php
│       │   ├── sample-data.php
│       │   └── admin-page.php
│       ├── style.css
│       └── functions.php
└── plugins/
```

### Custom Post Types
- **Fleet**: `/fleet/`
- **Services**: `/services/`
- **Service Areas**: `/service-areas/`
- **Testimonials**: `/testimonials/`

## Configuration

### Database Setup
Update `wp-config.php` with your database credentials:
```php
define( 'DB_NAME', 'your_database_name' );
define( 'DB_USER', 'your_database_user' );
define( 'DB_PASSWORD', 'your_database_password' );
```

### URL Configuration
If your site URL contains spaces, use the admin tool:
- Go to **Tools > Crane Sample Data**
- Click **"Fix URL Spaces"**
- This will sanitize all URLs automatically

## Admin Tools

Access via **Tools > Crane Sample Data**:
1. **Fix URL Spaces** - Sanitize all URLs (remove spaces)
2. **Flush Rewrite Rules** - Refresh permalink rules
3. **Add Sample Data** - Add sample fleet items, services, and testimonials

## Notes

- `wp-config.php` is excluded from Git (contains sensitive data)
- Uploads directory is excluded (user-generated content)
- Always backup before making changes
- Test changes in a staging environment first

## Support

For issues or questions, refer to:
- WordPress Codex: https://codex.wordpress.org/
- Astra Theme Documentation: https://wpastra.com/docs/
- Elementor Documentation: https://elementor.com/help/

## License

This project is proprietary. All rights reserved.
