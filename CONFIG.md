# Services Manager Plugin - Configuration

This file documents the plugin structure and configuration options.

## Plugin Structure

```
services-plugin/
├── services-plugin.php              # Main plugin file
├── README.md                        # Plugin overview
├── SETUP.md                         # Installation & setup guide
├── EXAMPLES.php                     # Code examples
├── includes/
│   ├── class-services-post-type.php   # Post type registration
│   ├── class-services-meta-boxes.php  # Meta boxes and fields
│   └── class-services-admin.php       # Admin panel customization
├── assets/
│   └── css/
│       └── admin-style.css          # Admin panel styling
└── templates/
    ├── single-service.php           # Single service template
    └── archive-service.php          # Services listing template
```

## Plugin Features

### 1. Custom Post Type: Service
- Slug: `service`
- Labels: Service (singular), Services (plural)
- Supports: title, editor, author, thumbnail, revisions
- Show in REST API: Yes
- Has Archive: Yes

### 2. Custom Taxonomy: Service Category
- Slug: `service_category`
- Hierarchical: Yes
- Show in REST API: Yes

### 3. Custom Meta Fields

#### Service Details Meta Box
| Field | Meta Key | Type | Required |
|-------|----------|------|----------|
| Service Description | `_service_description` | Textarea | No |
| Additional Info | `_service_info` | Textarea | No |

#### Pricing Information Meta Box
| Field | Meta Key | Type | Required |
|-------|----------|------|----------|
| Price | `_service_price` | Number | No |
| Is Discounted | `_service_is_discounted` | Boolean | No |
| Discounted Price | `_service_discounted_price` | Number | No |

### 4. Admin Menu Icon
- Icon Type: Dashicon (briefcase)
- Position: Determined by WordPress
- Shows count of published services

## Hooks and Filters

### Action Hooks

- `init` - Fired when registering post type
- `add_meta_boxes` - Fired when adding meta boxes
- `save_post_service` - Fired when saving a service
- `admin_menu` - Fired to customize admin menu
- `admin_enqueue_scripts` - Fired to enqueue admin styles

### Filter Hooks

- `wp_kses_post` - Used to sanitize HTML in descriptions
- `sanitize_textarea_field` - Used to sanitize textarea inputs
- `sanitize_text_field` - Used to sanitize text inputs

## Configuration Constants

The main plugin file defines these constants:

```php
SERVICES_PLUGIN_DIR     // Plugin directory path
SERVICES_PLUGIN_URL     // Plugin URL
SERVICES_PLUGIN_BASENAME // Plugin basename
```

These can be used in custom code:

```php
require_once SERVICES_PLUGIN_DIR . 'includes/custom-file.php';
$image_url = SERVICES_PLUGIN_URL . 'assets/images/icon.png';
```

## Capabilities

The plugin uses standard WordPress post capabilities:

- `edit_posts` - Edit services
- `edit_other_posts` - Edit other users' services
- `edit_published_posts` - Edit published services
- `delete_posts` - Delete services
- `read` - View services

These are typically granted to:
- Administrators (all capabilities)
- Editors (all capabilities)
- Authors (edit own services)
- Contributors (edit own draft services)

## Database

### Custom Post Type Table
Services are stored in `wp_posts` with:
- `post_type = 'service'`

### Custom Meta Table
Service metadata is stored in `wp_postmeta` with keys:
- `_service_description`
- `_service_info`
- `_service_price`
- `_service_is_discounted`
- `_service_discounted_price`

### Custom Taxonomy Table
Service categories are stored in:
- `wp_terms`
- `wp_term_taxonomy`
- `wp_term_relationships`

## REST API Endpoints

All endpoints require proper authentication for POST/PUT/DELETE operations.

### Services
```
GET    /wp-json/wp/v2/services
GET    /wp-json/wp/v2/services/{id}
POST   /wp-json/wp/v2/services
PUT    /wp-json/wp/v2/services/{id}
DELETE /wp-json/wp/v2/services/{id}
```

### Service Categories
```
GET    /wp-json/wp/v2/service_categories
GET    /wp-json/wp/v2/service_categories/{id}
POST   /wp-json/wp/v2/service_categories
PUT    /wp-json/wp/v2/service_categories/{id}
DELETE /wp-json/wp/v2/service_categories/{id}
```

## Customization

### Adding Custom Meta Fields

1. Create a new method in `class-services-meta-boxes.php`:

```php
public static function add_custom_field_box() {
    add_meta_box(
        'custom_field_id',
        'Custom Field',
        array( self::class, 'render_custom_field_box' ),
        'service',
        'normal',
        'high'
    );
}

public static function render_custom_field_box( $post ) {
    $value = get_post_meta( $post->ID, '_custom_field', true );
    ?>
    <input type="text" name="custom_field" value="<?php echo esc_attr( $value ); ?>" />
    <?php
}
```

2. Add the action in `services-plugin.php`:

```php
add_action( 'add_meta_boxes', array( 'Services_Meta_Boxes', 'add_custom_field_box' ) );
```

### Changing the Admin Icon

Edit `class-services-admin.php` and change the icon class:

```php
// Use a different dashicon
$menu[ $key ][4] = 'menu-top toplevel_page_edit-service dashicons-before dashicons-wrench';
```

Available dashicons: https://developer.wordpress.org/resource/dashicons/

### Using a Custom Icon Image

```php
$menu[ $key ][6] = 'dashicons-briefcase'; // Replace with image URL
$menu[ $key ][6] = SERVICES_PLUGIN_URL . 'assets/images/icon.png';
```

## Performance Considerations

- Meta queries are efficient with proper indexing
- The plugin uses transients for caching when needed
- Featured images use WordPress's built-in optimization
- REST API queries are paginated by default

## Security

- All inputs are sanitized using:
  - `sanitize_textarea_field()`
  - `sanitize_text_field()`
- All outputs are escaped using:
  - `esc_html()`
  - `esc_attr()`
  - `wp_kses_post()`
- Nonces protect AJAX and form submissions
- User capabilities are checked before operations

## Backward Compatibility

- Plugin follows WordPress coding standards
- Compatible with WordPress 5.0+
- Compatible with PHP 7.2+
- No hard dependencies on other plugins

## Extending the Plugin

### Creating a Child Plugin

Create a new file extending functionality:

```php
<?php
/*
Plugin Name: Services Manager Extensions
Description: Extends Services Manager with additional features
Requires Plugins: services-manager
*/

add_filter( 'manage_service_posts_columns', 'custom_service_columns' );

function custom_service_columns( $columns ) {
    $columns['custom_col'] = 'Custom';
    return $columns;
}
```

### Creating Custom Shortcodes

See EXAMPLES.php for detailed shortcode implementations.

## Troubleshooting Configuration

### Post type not showing?
- Check `show_ui` is `true`
- Verify user capabilities
- Check `show_in_menu` is `true`

### Meta fields not saving?
- Verify nonce is present
- Check user permissions
- Ensure field names match POST data

### Templates not loading?
- Verify template file location
- Check file naming: `single-service.php` or `archive-service.php`
- Clear WordPress cache if using a cache plugin

## Version History

- **1.0.0** (2025-01-02)
  - Initial release
  - Service post type with custom fields
  - Pricing and discount management
  - Service categories taxonomy
  - Admin menu customization
  - Template examples included
