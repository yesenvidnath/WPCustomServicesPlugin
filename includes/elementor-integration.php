<?php
/**
 * ELEMENTOR INTEGRATION - Use with Services Manager Plugin
 * 
 * Add this to your theme's functions.php
 * 
 * This integrates Elementor templates with the Services post type
 * using WordPress categories to assign different templates
 */

// ============================================================
// OPTION 1: Auto-assign Elementor Templates by Category
// ============================================================

/**
 * Automatically assign Elementor templates based on service category
 */
function assign_elementor_template_by_category( $post_id ) {
    if ( 'service' !== get_post_type( $post_id ) ) {
        return;
    }

    // Get service categories
    $categories = get_the_category( $post_id );
    
    if ( empty( $categories ) || is_wp_error( $categories ) ) {
        return;
    }

    // Define category-to-template mapping
    // Replace IDs with your actual Elementor template IDs
    $template_map = array(
        'web-design'    => 2345,   // Template ID for Web Design category
        'consulting'    => 2346,   // Template ID for Consulting category
        'development'   => 2347,   // Template ID for Development category
    );

    // Get first category
    $first_category = $categories[0];
    $template_id = isset( $template_map[ $first_category->slug ] ) 
        ? $template_map[ $first_category->slug ] 
        : null;

    if ( $template_id ) {
        update_post_meta( $post_id, '_service_elementor_template', $template_id );
    }
}

add_action( 'save_post_service', 'assign_elementor_template_by_category' );


// ============================================================
// OPTION 2: Meta Box for Manual Template Assignment
// ============================================================

/**
 * Add Elementor template selector to service edit screen
 */
add_action( 'add_meta_boxes_service', function() {
    add_meta_box(
        'service_elementor_template',
        'Elementor Template',
        function( $post ) {
            $template_id = get_post_meta( $post->ID, '_service_elementor_template', true );
            
            // Get available Elementor templates
            $templates = new WP_Query( array(
                'post_type'      => 'elementor_library',
                'posts_per_page' => -1,
                'orderby'        => 'title',
                'order'          => 'ASC',
            ) );
            
            wp_nonce_field( 'save_service_template', 'service_template_nonce' );
            ?>
            <p>
                <label for="service_elementor_template" style="display: block; margin-bottom: 8px; font-weight: bold;">
                    <?php _e( 'Select Elementor Template:', 'services-manager' ); ?>
                </label>
                <select id="service_elementor_template" name="service_elementor_template" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                    <option value="">-- Select Template --</option>
                    <?php
                    if ( $templates->have_posts() ) {
                        while ( $templates->have_posts() ) {
                            $templates->the_post();
                            ?>
                            <option value="<?php the_ID(); ?>" <?php selected( $template_id, get_the_ID() ); ?>>
                                <?php the_title(); ?> (ID: <?php the_ID(); ?>)
                            </option>
                            <?php
                        }
                    } else {
                        echo '<option disabled>No Elementor templates found</option>';
                    }
                    wp_reset_postdata();
                    ?>
                </select>
                <small style="display: block; margin-top: 8px; color: #666;">
                    <?php _e( 'Leave empty to use category-based template', 'services-manager' ); ?>
                </small>
            </p>
            <?php
        },
        'service',
        'normal',
        'high'
    );
} );

/**
 * Save template selection
 */
add_action( 'save_post_service', function( $post_id ) {
    if ( ! isset( $_POST['service_template_nonce'] ) || 
         ! wp_verify_nonce( $_POST['service_template_nonce'], 'save_service_template' ) ) {
        return;
    }
    
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    if ( isset( $_POST['service_elementor_template'] ) ) {
        $template_id = absint( $_POST['service_elementor_template'] );
        
        if ( $template_id > 0 ) {
            update_post_meta( $post_id, '_service_elementor_template', $template_id );
        } else {
            delete_post_meta( $post_id, '_service_elementor_template' );
        }
    }
} );


// ============================================================
// OPTION 3: Display Elementor Template on Frontend
// ============================================================

/**
 * Load Elementor template for single service pages
 */
add_filter( 'single_template', function( $template ) {
    global $post;
    
    if ( 'service' === $post->post_type ) {
        // Check if Elementor is active
        if ( ! class_exists( '\Elementor\Plugin' ) ) {
            return $template;
        }

        // Get template ID (manual override takes precedence)
        $template_id = get_post_meta( $post->ID, '_service_elementor_template', true );

        // If no manual template, try category-based template
        if ( ! $template_id ) {
            $categories = get_the_category( $post->ID );
            
            if ( ! empty( $categories ) ) {
                $template_map = array(
                    'web-design'    => 2345,
                    'consulting'    => 2346,
                    'development'   => 2347,
                );
                
                $first_category = $categories[0];
                $template_id = isset( $template_map[ $first_category->slug ] ) 
                    ? $template_map[ $first_category->slug ] 
                    : false;
            }
        }

        // If we have a template ID, use Elementor
        if ( $template_id ) {
            return locate_template( 'single-service-elementor.php' );
        }
    }
    
    return $template;
} );


// ============================================================
// HELPER FUNCTION: Get Service Template ID
// ============================================================

/**
 * Get the Elementor template ID for a service
 * 
 * @param int $service_id Service post ID
 * @return int|false Template ID or false if none
 */
function get_service_elementor_template( $service_id = 0 ) {
    if ( ! $service_id ) {
        $service_id = get_the_ID();
    }

    // Manual override first
    $template_id = get_post_meta( $service_id, '_service_elementor_template', true );

    if ( $template_id ) {
        return absint( $template_id );
    }

    // Fall back to category-based
    $categories = get_the_category( $service_id );
    
    if ( empty( $categories ) ) {
        return false;
    }

    $template_map = array(
        'web-design'    => 2345,
        'consulting'    => 2346,
        'development'   => 2347,
    );

    $first_category = $categories[0];
    return isset( $template_map[ $first_category->slug ] ) 
        ? $template_map[ $first_category->slug ] 
        : false;
}


// ============================================================
// HELPER FUNCTION: Display Service with Elementor Template
// ============================================================

/**
 * Display a service with its assigned Elementor template
 * 
 * @param int $service_id Service post ID
 */
function display_service_with_template( $service_id = 0 ) {
    if ( ! $service_id ) {
        $service_id = get_the_ID();
    }

    if ( ! class_exists( '\Elementor\Plugin' ) ) {
        the_content();
        return;
    }

    $template_id = get_service_elementor_template( $service_id );

    if ( $template_id ) {
        // Display Elementor template
        echo \Elementor\Plugin::instance()->frontend->get_builder_content( $template_id );
    } else {
        // Fall back to post content
        the_content();
    }
}


// ============================================================
// QUICK REFERENCE
// ============================================================

/*
 * HOW TO USE:
 * 
 * 1. SETUP:
 *    - Create Elementor templates in Dashboard > Templates
 *    - Note the template IDs
 *    - Replace template IDs in $template_map arrays above
 *    - Add this code to your theme's functions.php
 * 
 * 2. CREATE TEMPLATE MAPPING:
 *    $template_map = array(
 *        'category-slug' => 2345,  // Template ID
 *        'another-slug'  => 2346,  // Template ID
 *    );
 * 
 * 3. IN YOUR SINGLE SERVICE TEMPLATE:
 *    <?php
 *    // Option A: Use helper function
 *    display_service_with_template();
 *    
 *    // Option B: Manual control
 *    $template_id = get_service_elementor_template();
 *    if ( $template_id && class_exists( '\Elementor\Plugin' ) ) {
 *        echo \Elementor\Plugin::instance()->frontend->get_builder_content( $template_id );
 *    } else {
 *        the_content();
 *    }
 *    ?>
 * 
 * 4. FIND YOUR TEMPLATE IDs:
 *    - Go to Dashboard > Templates
 *    - Look at each template URL: /wp-admin/post.php?post=2345&action=edit
 *    - The number is the template ID
 */
