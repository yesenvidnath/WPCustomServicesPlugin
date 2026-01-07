# Services Manager Plugin - Quick Reference Card

## 🚀 Installation (30 seconds)

1. Upload `WPCustomPostPlugin` to `/wp-content/plugins/`
2. Go to **Plugins** in WordPress
3. Find **Services Manager**
4. Click **Activate**
5. Done! You'll see a new "Services" menu

## 📝 Add a Service (1 minute)

1. **Services** → **Add New**
2. **Title**: Enter service name
3. **Content**: Add description
4. **Featured Image**: Click "Set featured image"
5. Scroll down to meta boxes:
   - **Service Description**: Extended description
   - **Additional Info**: Extra details
   - **Price**: Enter amount
   - **Discounted**: Check if on sale
   - **Discounted Price**: Sale amount (if checked)
6. **Publish**

## 💰 Custom Fields Quick Reference

```php
// Get service data
$service_id = get_the_ID();

$price = get_post_meta( $service_id, '_service_price', true );
$description = get_post_meta( $service_id, '_service_description', true );
$info = get_post_meta( $service_id, '_service_info', true );
$is_discounted = get_post_meta( $service_id, '_service_is_discounted', true );
$discounted_price = get_post_meta( $service_id, '_service_discounted_price', true );
```

## 📱 Frontend URLs

- Single: `yoursite.com/service/service-name/`
- Archive: `yoursite.com/service/`
- Category: `yoursite.com/service-category/category-name/`

## 🎨 Common Shortcodes

```
[services_grid count="6"]                    # Display grid of services
[discounted_services]                         # Show only discounted
[services_category category="web-design"]   # By category
```

See [EXAMPLES.php](EXAMPLES.php) for more shortcodes

## 🔍 Query Services

```php
// Get all services
$services = new WP_Query( array(
    'post_type'      => 'service',
    'posts_per_page' => -1,
) );

// Get discounted only
$services = new WP_Query( array(
    'post_type'  => 'service',
    'meta_query' => array(
        array( 'key' => '_service_is_discounted', 'value' => 1 )
    ),
) );

// Get by category
$services = new WP_Query( array(
    'post_type'  => 'service',
    'tax_query'  => array(
        array(
            'taxonomy' => 'service_category',
            'field'    => 'slug',
            'terms'    => 'web-design'
        ),
    ),
) );

// Display loop
while ( $services->have_posts() ) : $services->the_post();
    echo get_the_title();
endwhile;
wp_reset_postdata();
```

## 📁 File Map

| File | Purpose |
|------|---------|
| `services-plugin.php` | Main plugin file |
| `includes/class-services-post-type.php` | Post type setup |
| `includes/class-services-meta-boxes.php` | Custom fields |
| `includes/class-services-admin.php` | Admin menu |
| `assets/css/admin-style.css` | Admin styling |
| `assets/css/frontend-styles.css` | Frontend styling |
| `templates/single-service.php` | Single page template |
| `templates/archive-service.php` | List template |

## 🛠️ Common Tasks

### Display Price with Discount
```php
$price = get_post_meta( $id, '_service_price', true );
$is_discounted = get_post_meta( $id, '_service_is_discounted', true );
$discounted_price = get_post_meta( $id, '_service_discounted_price', true );

if ( $is_discounted && $discounted_price ) {
    echo '$' . number_format( $discounted_price, 2 );
} else {
    echo '$' . number_format( $price, 2 );
}
```

### Calculate Discount Percent
```php
$price = get_post_meta( $id, '_service_price', true );
$discounted = get_post_meta( $id, '_service_discounted_price', true );
$percent = round( ( ( $price - $discounted ) / $price ) * 100 );
echo "Save " . $percent . "%";
```

### Get All Services with Meta
```php
$query = new WP_Query( array(
    'post_type'      => 'service',
    'posts_per_page' => -1,
) );

while ( $query->have_posts() ) : $query->the_post();
    $data = array(
        'title'   => get_the_title(),
        'price'   => get_post_meta( get_the_ID(), '_service_price', true ),
        'image'   => get_the_post_thumbnail_url(),
        'category' => wp_get_post_terms( get_the_ID(), 'service_category' ),
    );
endwhile;
wp_reset_postdata();
```

## 📋 Meta Field Keys

| Field | Key | Type |
|-------|-----|------|
| Description | `_service_description` | Textarea |
| Info | `_service_info` | Textarea |
| Price | `_service_price` | Number |
| Is Discounted | `_service_is_discounted` | Boolean (0/1) |
| Discounted Price | `_service_discounted_price` | Number |

## 🔌 Hooks

### Action Hooks
```php
// Fired when post type registers
do_action( 'init' );

// Fired when adding meta boxes
do_action( 'add_meta_boxes' );

// Fired when saving service
do_action( 'save_post_service' );

// Fired when admin menu renders
do_action( 'admin_menu' );
```

## 🎯 Template Usage

### In Theme
Copy templates to theme root:
- `single-service.php` - Single service display
- `archive-service.php` - Services listing

### Custom Template Query
```php
<?php
if ( have_posts() ) :
    while ( have_posts() ) : the_post();
        $price = get_post_meta( get_the_ID(), '_service_price', true );
        ?>
        <h2><?php the_title(); ?></h2>
        <img src="<?php echo get_the_post_thumbnail_url(); ?>" />
        <p>$<?php echo number_format( (float) $price, 2 ); ?></p>
        <?php
    endwhile;
endif;
?>
```

## 🐛 Troubleshooting

| Issue | Solution |
|-------|----------|
| Services menu missing | Activate plugin, clear cache |
| Featured image won't show | Add `add_theme_support('post-thumbnails');` to theme |
| Meta fields not saving | Check user permissions (editor+) |
| Template not loading | Check file name: `single-service.php` or `archive-service.php` |
| Services not visible | Flush permalinks: Settings > Permalinks > Save |

## 📚 Documentation Files

- **[INDEX.md](INDEX.md)** - Full documentation index
- **[SETUP.md](SETUP.md)** - Detailed setup guide
- **[CONFIG.md](CONFIG.md)** - Technical configuration
- **[EXAMPLES.php](EXAMPLES.php)** - Code examples
- **[README.md](README.md)** - Plugin overview

## 🔐 Best Practices

✅ Always sanitize user input
✅ Escape output for display
✅ Check user capabilities
✅ Use nonces for form security
✅ Use get_post_meta() not direct DB queries

## 💡 Tips & Tricks

1. **Bulk Operations**: Use WordPress admin bulk editor for services
2. **Categories**: Organize services with service categories
3. **Revisions**: WordPress keeps revision history automatically
4. **SEO**: Use Yoast SEO with services (fully compatible)
5. **Import**: Use WordPress Importer plugin to bulk add services
6. **API**: Services are available via REST API at `/wp-json/wp/v2/services`

## 🎓 Learning Resources

- WordPress Plugin Dev: https://developer.wordpress.org/plugins/
- Post Types: https://developer.wordpress.org/plugins/post-types/
- Meta Boxes: https://developer.wordpress.org/plugins/metadata/
- WP_Query: https://developer.wordpress.org/reference/classes/wp_query/

---

**Need more help?** Check [SETUP.md](SETUP.md) for detailed instructions or [EXAMPLES.php](EXAMPLES.php) for code samples.

**Last Updated**: January 2, 2026
**Plugin Version**: 1.0.0
