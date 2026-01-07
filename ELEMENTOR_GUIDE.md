# Elementor Integration Guide - Services Manager Plugin

## Overview

The plugin now uses **standard WordPress categories** instead of a custom taxonomy. This makes it easy to:
- Use Elementor templates for different service categories
- Organize services with familiar WordPress categories
- Assign templates automatically or manually per service

---

## 🚀 QUICK SETUP (5 minutes)

### Step 1: Create Elementor Templates
1. Go to **Dashboard > Templates** (Elementor)
2. Create templates for each service type:
   - Template for "Web Design" services
   - Template for "Consulting" services
   - etc.
3. Note the **template IDs** (shown in URL: `/post.php?post=**2345**`)

### Step 2: Add Integration Code
1. Open your **theme's `functions.php`**
2. Copy code from `includes/elementor-integration.php`
3. **Replace template IDs** in the `$template_map` array:
   ```php
   $template_map = array(
       'web-design'    => 2345,  // Your actual template ID
       'consulting'    => 2346,  // Your actual template ID
       'development'   => 2347,  // Your actual template ID
   );
   ```
4. Save and test

### Step 3: Assign Categories
1. Go to **Services > Add/Edit Service**
2. Select a **WordPress Category** for the service
3. The template will be auto-assigned based on category
4. (Optional) Manually override in "Elementor Template" meta box

---

## 📋 HOW IT WORKS

### Category-Based Automatic Assignment
```php
// When you save a service with category "web-design"
// It automatically gets the template ID: 2345

$template_map = array(
    'web-design'    => 2345,  // Auto-assigned
    'consulting'    => 2346,
    'development'   => 2347,
);
```

### Manual Override (Optional)
Each service has an "Elementor Template" meta box where you can manually select a template. This overrides the category-based assignment.

---

## 🎨 SETUP OPTIONS

### Option A: Full Auto (Simplest)
**Uses categories only - template assigned automatically**

```php
// In functions.php, just include this:
require_once get_template_directory() . '/includes/elementor-integration.php';

// Services auto-get templates based on their category
```

### Option B: Manual Override
**Allows per-service template selection**

The integration file includes both automatic and manual options. Use the meta box to override if needed.

### Option C: Hybrid (Recommended)
**Use both automatic categories AND manual overrides**

- Default: Uses category-based template
- Meta box: Allows manual override per service
- Best flexibility!

---

## 🔍 HOW TO FIND TEMPLATE IDs

### Method 1: Dashboard
1. Go to **Dashboard > Templates**
2. Right-click on template name
3. Check URL: `post.php?post=**2345**&action=edit`
4. That number (2345) is your template ID

### Method 2: Using Code
Add this to `functions.php` temporarily:
```php
// Show all Elementor templates and their IDs
add_action( 'wp_footer', function() {
    if ( current_user_can( 'manage_options' ) && is_admin() ) {
        $templates = new WP_Query( array(
            'post_type'      => 'elementor_library',
            'posts_per_page' => -1,
        ) );
        
        echo '<pre>';
        while ( $templates->have_posts() ) {
            $templates->the_post();
            echo get_the_title() . ' - ID: ' . get_the_ID() . "\n";
        }
        echo '</pre>';
    }
} );
```

### Method 3: Browser Inspector
1. Go to Dashboard > Templates
2. Hover over template name
3. Look at link in browser status bar: `post.php?post=2345`

---

## 📝 TEMPLATE MAP CONFIGURATION

### Basic Setup
```php
$template_map = array(
    'category-slug' => template_id,  // Format
    'web-design'    => 2345,         // Example
    'consulting'    => 2346,         // Example
);
```

### Common Slugs
- `web-design` (URL slug: /category/web-design/)
- `consulting` (URL slug: /category/consulting/)
- `development` (URL slug: /category/development/)
- `seo` (URL slug: /category/seo/)

**To find category slugs:**
1. Go to **Dashboard > Categories**
2. Hover over category name
3. Look at URL: `category.php?cat=5&taxonomy=category` or check "Slug" column

---

## 🛠️ INSTALLATION STEPS

### Step 1: Copy Files
Copy from plugin:
- `includes/elementor-integration.php` → your theme folder
- `templates/single-service-elementor.php` → your theme folder

### Step 2: Load Integration Code
In your **theme's `functions.php`**, add:
```php
// Load Elementor integration for Services
if ( file_exists( get_template_directory() . '/elementor-integration.php' ) ) {
    require_once get_template_directory() . '/elementor-integration.php';
}
```

Or directly paste the code from `includes/elementor-integration.php`

### Step 3: Update Template Map
Edit the `$template_map` array with YOUR template IDs:
```php
$template_map = array(
    'your-category-1' => YOUR_TEMPLATE_ID_1,
    'your-category-2' => YOUR_TEMPLATE_ID_2,
    'your-category-3' => YOUR_TEMPLATE_ID_3,
);
```

### Step 4: Test
1. Create a service with a category
2. View it on the front-end
3. You should see your Elementor template!

---

## 📊 META BOX: Elementor Template

In the service editor, you'll see:

**"Elementor Template" Meta Box**
- Shows all available Elementor templates
- Allows manual selection per service
- Empty = uses category-based template
- Manual selection = overrides category

This gives you flexibility for special cases.

---

## 💡 USE CASES

### Use Case 1: Different Designs by Service Type
```
Web Design Services     → Use "Modern" template
Consulting Services    → Use "Professional" template
Development Services  → Use "Tech" template
```

### Use Case 2: Service Category-Specific Layout
```
Premium Services   → Use "Premium Design" template
Standard Services  → Use "Standard Design" template
```

### Use Case 3: Category + Overrides
```
Default: Use category template
Override: Specific high-value service gets custom template
```

---

## 🔧 CUSTOMIZATION

### Change Template for Specific Category
In `$template_map`:
```php
$template_map = array(
    'web-design' => 2345,  // Change this number
);
```

### Add New Category-Template Pair
```php
$template_map = array(
    'existing-category' => 2345,
    'new-category'      => 2346,  // Add new line
);
```

### Use Same Template for Multiple Categories
```php
$template_map = array(
    'category-1' => 2345,  // Same template ID
    'category-2' => 2345,  // Same template ID
    'category-3' => 2346,  // Different template
);
```

---

## 📱 RESPONSIVE TEMPLATES

When creating Elementor templates, remember:
- Design for mobile first
- Test on all devices
- Use Elementor's responsive features
- Services will be viewed on desktop and mobile

---

## ⚙️ HELPER FUNCTIONS

### Get Template ID for Service
```php
$template_id = get_service_elementor_template( $service_id );
```

### Display Service with Template
```php
display_service_with_template( $service_id );
```

### Check if Template Exists
```php
if ( get_service_elementor_template() ) {
    // Has template
}
```

---

## 🐛 TROUBLESHOOTING

### Template Not Showing
1. Check if Elementor is active
2. Verify template ID is correct
3. Check category slug matches map
4. Verify category is assigned to service

### Template Shows but Looks Wrong
1. Check Elementor template design
2. Test template in preview
3. Check for CSS conflicts
4. View page source for errors

### Meta Box Not Showing
1. Check integration code is loaded
2. Verify nonce code is correct
3. Clear WordPress cache
4. Check user permissions

---

## 🔐 SECURITY

All code includes:
- ✅ Nonce verification
- ✅ User capability checks
- ✅ Input sanitization
- ✅ Output escaping

---

## 📚 FILES INCLUDED

| File | Purpose |
|------|---------|
| `includes/elementor-integration.php` | Main integration code |
| `templates/single-service-elementor.php` | Elementor display template |

Copy these to your theme to use!

---

## ✅ CHECKLIST

- [ ] Create Elementor templates
- [ ] Get template IDs
- [ ] Copy integration code to functions.php
- [ ] Update $template_map with IDs
- [ ] Create service categories
- [ ] Create test service with category
- [ ] Assign template (auto or manual)
- [ ] View on front-end
- [ ] Test on mobile
- [ ] Celebrate! 🎉

---

## 🎯 NEXT STEPS

1. **Create Templates**: Build your Elementor templates
2. **Get IDs**: Note down the template IDs
3. **Install Code**: Add to functions.php
4. **Test**: Create a test service
5. **Launch**: Go live!

---

**Questions?** Check the helper functions in `elementor-integration.php` or see the quick reference comments.

**Need help?** Review the EXAMPLES.php file for additional code patterns.

---

**Version**: 1.0.0  
**Status**: ✅ Ready to Use  
**Last Updated**: January 2, 2026
