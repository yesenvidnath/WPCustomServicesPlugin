# Installation & Setup Guide

## Prerequisites

- WordPress 5.0 or later
- PHP 7.2 or later
- Administrator access to your WordPress site

## Installation Steps

### 1. Upload Plugin Files

1. Download the `services-plugin` folder
2. Upload it to `/wp-content/plugins/` directory via FTP or File Manager
3. Or, compress as `services-plugin.zip` and upload via WordPress Admin Panel:
   - Go to **Plugins** > **Upload Plugin**
   - Select the ZIP file and click **Install Now**

### 2. Activate the Plugin

1. Go to **Plugins** in your WordPress dashboard
2. Find **Services Manager** in the plugin list
3. Click **Activate**

You'll see a new **Services** menu item appear in the WordPress admin sidebar with a briefcase icon.

---

## Quick Start

### Adding Your First Service

1. Click **Services** in the WordPress admin menu
2. Click **Add New**
3. Fill in the following:
   - **Service Title**: Enter a name for your service (e.g., "Web Design")
   - **Featured Image**: Click "Set featured image" to upload/select a service image
   - **Description**: Add the main service content using the editor

4. Scroll down to find two additional meta boxes:

   **Service Details:**
   - Service Description: Extended description
   - Additional Info: Any extra details about the service

   **Pricing Information:**
   - Price ($): Enter the base price (e.g., 500.00)
   - Discount Checkbox: Check if offering a discount
   - Discounted Price ($): Enter the sale price if discounted

5. Click **Publish**

---

## Custom Fields Reference

Each service stores the following custom data:

| Field | Meta Key | Type | Example |
|-------|----------|------|---------|
| Featured Image | Built-in | Image | service-image.jpg |
| Title | Built-in | Text | "Web Design Service" |
| Description | Built-in | Text | Main editor content |
| Service Description | `_service_description` | Textarea | "We create beautiful websites..." |
| Additional Info | `_service_info` | Textarea | "Includes hosting setup..." |
| Price | `_service_price` | Number | 500.00 |
| Is Discounted | `_service_is_discounted` | Boolean | 1 or 0 |
| Discounted Price | `_service_discounted_price` | Number | 399.00 |

---

## Frontend Display

### Using Template Files (Recommended)

Copy the template files from the plugin to your theme:

1. **For single service page:**
   - Copy `templates/single-service.php` from the plugin
   - Paste it into your theme root directory as `single-service.php`

2. **For services listing:**
   - Copy `templates/archive-service.php` from the plugin
   - Paste it into your theme root directory as `archive-service.php`

These templates will automatically display all service information with proper formatting.

### Without Template Files

If you don't use the template files, services will use your theme's default post templates. You can add custom styling as needed.

### Accessing Services

- **Single Service**: `yoursite.com/service/service-name/`
- **All Services**: `yoursite.com/service/`
- **By Category**: `yoursite.com/service-category/category-name/`

---

## Organizing Services with Categories

1. Go to **Services** > **Service Categories**
2. Click **Add New Category**
3. Enter a category name (e.g., "Web Development")
4. Click **Add New Service Category**
5. Edit any service and assign it to a category in the right sidebar

---

## Displaying Services on Your Homepage

### Using a Shortcode (Custom)

You can create a custom shortcode in your theme's `functions.php`:

```php
function display_services_shortcode( $atts ) {
	$args = array(
		'post_type'      => 'service',
		'posts_per_page' => -1,
	);
	
	$services = new WP_Query( $args );
	
	if ( $services->have_posts() ) {
		echo '<div class="services-list">';
		
		while ( $services->have_posts() ) {
			$services->the_post();
			echo '<div class="service-item">';
			echo '<h3>' . get_the_title() . '</h3>';
			
			$price = get_post_meta( get_the_ID(), '_service_price', true );
			if ( $price ) {
				echo '<p>$' . number_format( (float) $price, 2 ) . '</p>';
			}
			
			echo '<a href="' . get_the_permalink() . '">View Details</a>';
			echo '</div>';
		}
		
		echo '</div>';
		wp_reset_postdata();
	}
	
	return ob_get_clean();
}

add_shortcode( 'services', 'display_services_shortcode' );
```

Then use `[services]` in any page or post.

### Using WP_Query in Templates

```php
<?php
$args = array(
	'post_type'      => 'service',
	'posts_per_page' => 6,
	'orderby'        => 'date',
	'order'          => 'DESC',
);

$services = new WP_Query( $args );

if ( $services->have_posts() ) :
	while ( $services->have_posts() ) : $services->the_post();
		// Display service
	endwhile;
	wp_reset_postdata();
endif;
?>
```

---

## Admin Panel Features

### Services List View

- View all services in a table
- Quick edit individual services
- Bulk edit multiple services
- Filter by category
- Search services by title
- Sort by date, title, or status

### Adding Services

- Full WordPress editor for service content
- Featured image support
- Category assignment
- Custom pricing fields
- Discount tracking
- Revision history

---

## Retrieving Service Data in Code

### Get All Service Meta

```php
$service_id = get_the_ID();

$title = get_the_title( $service_id );
$description = get_post_meta( $service_id, '_service_description', true );
$info = get_post_meta( $service_id, '_service_info', true );
$price = get_post_meta( $service_id, '_service_price', true );
$is_discounted = get_post_meta( $service_id, '_service_is_discounted', true );
$discounted_price = get_post_meta( $service_id, '_service_discounted_price', true );
```

### Query Services by Category

```php
$args = array(
	'post_type'  => 'service',
	'tax_query'  => array(
		array(
			'taxonomy' => 'service_category',
			'field'    => 'slug',
			'terms'    => 'web-design',
		),
	),
);

$services = new WP_Query( $args );
```

### Get Discounted Services

```php
$all_services = new WP_Query( array(
	'post_type'      => 'service',
	'posts_per_page' => -1,
	'meta_query'     => array(
		array(
			'key'   => '_service_is_discounted',
			'value' => 1,
		),
	),
) );
```

---

## Troubleshooting

### Services not appearing on frontend?
- Make sure the plugin is activated
- Check if post type is set to "Show in REST" (should be by default)
- Flush permalinks: Go to Settings > Permalinks and click Save

### Featured images not showing?
- Ensure your theme supports post thumbnails
- Add this to your theme's `functions.php` if needed:
  ```php
  add_theme_support( 'post-thumbnails' );
  ```

### Custom fields not saving?
- Check user permissions (editor role or above)
- Ensure JavaScript is enabled in your browser
- Clear browser cache and try again

---

## Security Notes

- All form inputs are sanitized and validated
- Nonces protect against CSRF attacks
- User permissions are checked on save
- Escaping used for output

---

## Support & Documentation

For additional help, refer to:
- [WordPress Custom Post Types](https://developer.wordpress.org/plugins/post-types/)
- [WordPress Meta Boxes](https://developer.wordpress.org/plugins/metadata/custom-meta-boxes/)
- [WP_Query Documentation](https://developer.wordpress.org/reference/classes/wp_query/)

---

## Version History

### v1.0.0
- Initial release
- Custom Service post type
- Pricing and discount management
- Service categories
- Featured image support
- Admin menu icon
