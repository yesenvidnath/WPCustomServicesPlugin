# ELEMENTOR INTEGRATION - QUICK START

## ⚡ 5-Minute Setup

### Step 1: Create Elementor Templates
- Dashboard > Templates > Create Template
- Design your template
- Note the ID from URL: `/post.php?post=**2345**`

### Step 2: Add Code to functions.php
```php
// Elementor integration for Services
require_once get_template_directory() . '/includes/elementor-integration.php';

// Map categories to templates
$template_map = array(
    'web-design'    => 2345,  // Replace with your IDs
    'consulting'    => 2346,
    'development'   => 2347,
);
```

### Step 3: Create Service
- Go to Services > Add New
- Select a **Category**
- Publish
- **Done!** Template auto-assigned

---

## 🎯 Template Mapping Examples

### Example 1: By Service Type
```php
$template_map = array(
    'design'  => 2345,
    'coding'  => 2346,
    'support' => 2347,
);
```

### Example 2: By Price Tier
```php
$template_map = array(
    'premium'    => 2345,  // Fancy design
    'standard'   => 2346,  // Simple design
    'basic'      => 2347,  // Minimal design
);
```

### Example 3: All Same Template
```php
$template_map = array(
    'web-design'  => 2345,  // Same template
    'consulting'  => 2345,  // Same template
    'development' => 2345,  // Same template
);
```

---

## 📝 How to Use in Your Theme

### Option A: Copy Integration File
```bash
1. Copy: includes/elementor-integration.php
2. Paste to: your-theme/elementor-integration.php
3. Load in functions.php:
   require_once get_template_directory() . '/elementor-integration.php';
```

### Option B: Inline Code
```php
// Paste directly in functions.php:
// ... paste entire contents of elementor-integration.php
```

---

## 🔍 Find Your Template IDs

### Method 1: Dashboard
1. Go to Dashboard > Templates
2. Right-click template
3. Check URL: `post.php?post=2345` ← That's your ID

### Method 2: Add Debug Code
```php
add_action( 'admin_footer', function() {
    if ( ! current_user_can( 'manage_options' ) ) return;
    
    $templates = new WP_Query( array(
        'post_type'      => 'elementor_library',
        'posts_per_page' => -1,
    ) );
    
    echo '<pre style="background:#f5f5f5; padding:20px; margin:20px; border:1px solid #ddd;">';
    while ( $templates->have_posts() ) {
        $templates->the_post();
        echo get_the_title() . ' → ID: <strong>' . get_the_ID() . '</strong><br>';
    }
    echo '</pre>';
} );
```

---

## 💻 Full Code Example

```php
<?php
// In your theme's functions.php

// 1. Enable Elementor for services
add_filter( 'elementor_pro/documents/post_types', function( $post_types ) {
    $post_types[] = 'service';
    return $post_types;
} );

// 2. Auto-assign templates by category
function assign_elementor_template_by_category( $post_id ) {
    if ( 'service' !== get_post_type( $post_id ) ) {
        return;
    }

    $categories = get_the_category( $post_id );
    
    if ( empty( $categories ) ) {
        return;
    }

    // YOUR TEMPLATE MAP - EDIT THIS
    $template_map = array(
        'web-design'    => 2345,  // ← CHANGE TO YOUR ID
        'consulting'    => 2346,  // ← CHANGE TO YOUR ID
        'development'   => 2347,  // ← CHANGE TO YOUR ID
    );

    $first_category = $categories[0];
    $template_id = isset( $template_map[ $first_category->slug ] ) 
        ? $template_map[ $first_category->slug ] 
        : null;

    if ( $template_id ) {
        update_post_meta( $post_id, '_service_elementor_template', $template_id );
    }
}
add_action( 'save_post_service', 'assign_elementor_template_by_category' );

// 3. Display Elementor template on frontend
add_filter( 'single_template', function( $template ) {
    global $post;
    
    if ( 'service' !== $post->post_type || ! class_exists( '\Elementor\Plugin' ) ) {
        return $template;
    }

    $template_id = get_post_meta( $post->ID, '_service_elementor_template', true );

    if ( $template_id ) {
        return locate_template( 'single-service-elementor.php' );
    }
    
    return $template;
} );
```

---

## 🧪 Test It

1. Create Elementor template
2. Get template ID
3. Add code to functions.php
4. Create service with category
5. View service on website
6. **Should see Elementor template!**

---

## 🛠️ Manual Override (Optional)

Each service has "Elementor Template" meta box:
- Select different template for specific service
- Overrides category-based template
- Leave empty to use category default

---

## 📱 Make Templates Responsive

When creating templates:
- ✅ Design for mobile first
- ✅ Test on tablet
- ✅ Test on desktop
- ✅ Use Elementor's responsive tools
- ✅ Preview on devices

---

## ⚙️ Helper Functions Available

```php
// Get template ID for service
$template_id = get_service_elementor_template( $service_id );

// Display service with template
display_service_with_template( $service_id );

// Check if service has template
if ( get_service_elementor_template() ) {
    echo 'Has template';
}
```

---

## 🐛 Common Issues

### Template Not Showing
- ✓ Check template ID is correct
- ✓ Check category is assigned
- ✓ Check Elementor is active
- ✓ Clear WordPress cache

### Meta Box Not Showing
- ✓ Verify code is in functions.php
- ✓ Check user permissions
- ✓ Try different browser
- ✓ Clear browser cache

### Wrong Template Showing
- ✓ Check template_map array
- ✓ Verify category slug matches
- ✓ Check manual override isn't set

---

## 📚 Full Documentation

See `ELEMENTOR_GUIDE.md` for:
- Complete setup
- All configuration options
- Use cases
- Troubleshooting
- Advanced customization

---

## ✅ Checklist

- [ ] Create Elementor template
- [ ] Get template ID
- [ ] Add code to functions.php
- [ ] Update $template_map
- [ ] Create test service
- [ ] Assign category
- [ ] View on website
- [ ] Check if template shows
- [ ] Test on mobile
- [ ] Celebrate! 🎉

---

## 🚀 You're Ready!

Now your services can use custom Elementor templates based on categories!

**Next Step**: See `ELEMENTOR_GUIDE.md` for more details

---

**Status**: ✅ Ready to Use  
**Last Updated**: January 2, 2026
