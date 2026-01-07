<?php
/**
 * EXAMPLES.php - Code Examples for Services Manager Plugin
 * 
 * This file contains example code snippets for using the Services Manager plugin
 * Add these examples to your theme's functions.php or custom plugin files
 */

// ============================================================
// EXAMPLE 1: Display Services with Discount Badge
// ============================================================

function services_shortcode_with_badges( $atts ) {
	ob_start();
	
	$args = array(
		'post_type'      => 'service',
		'posts_per_page' => isset( $atts['count'] ) ? $atts['count'] : 6,
	);
	
	$services = new WP_Query( $args );
	
	if ( $services->have_posts() ) :
		?>
		<div class="services-grid">
			<?php while ( $services->have_posts() ) : $services->the_post(); 
				$is_discounted = get_post_meta( get_the_ID(), '_service_is_discounted', true );
				$price = get_post_meta( get_the_ID(), '_service_price', true );
				$discounted_price = get_post_meta( get_the_ID(), '_service_discounted_price', true );
				?>
				
				<div class="service-card">
					<?php if ( has_post_thumbnail() ) : ?>
						<div class="service-image">
							<?php the_post_thumbnail( 'medium' ); ?>
							<?php if ( $is_discounted ) : ?>
								<span class="discount-badge">SALE</span>
							<?php endif; ?>
						</div>
					<?php endif; ?>
					
					<h3><?php the_title(); ?></h3>
					
					<div class="service-pricing">
						<?php if ( $is_discounted && $discounted_price ) : ?>
							<span class="original-price">$<?php echo number_format( (float) $price, 2 ); ?></span>
							<span class="sale-price">$<?php echo number_format( (float) $discounted_price, 2 ); ?></span>
						<?php elseif ( $price ) : ?>
							<span class="price">$<?php echo number_format( (float) $price, 2 ); ?></span>
						<?php endif; ?>
					</div>
					
					<a href="<?php the_permalink(); ?>" class="btn">Learn More</a>
				</div>
			<?php endwhile; ?>
		</div>
		<?php
		wp_reset_postdata();
	endif;
	
	return ob_get_clean();
}

add_shortcode( 'services_grid', 'services_shortcode_with_badges' );


// ============================================================
// EXAMPLE 2: Display Only Discounted Services
// ============================================================

function discounted_services_shortcode() {
	ob_start();
	
	$args = array(
		'post_type'      => 'service',
		'posts_per_page' => -1,
		'meta_query'     => array(
			array(
				'key'   => '_service_is_discounted',
				'value' => 1,
			),
		),
	);
	
	$services = new WP_Query( $args );
	
	if ( $services->have_posts() ) :
		echo '<h2>Special Offers</h2>';
		echo '<ul class="discounted-services">';
		
		while ( $services->have_posts() ) : $services->the_post();
			$price = get_post_meta( get_the_ID(), '_service_price', true );
			$discounted_price = get_post_meta( get_the_ID(), '_service_discounted_price', true );
			$discount_percent = round( ( ( $price - $discounted_price ) / $price ) * 100 );
			?>
			
			<li class="service-item">
				<h4><?php the_title(); ?></h4>
				<p>
					<strong>Save <?php echo $discount_percent; ?>%</strong><br>
					<span class="old-price">Was: $<?php echo number_format( (float) $price, 2 ); ?></span><br>
					<span class="new-price">Now: $<?php echo number_format( (float) $discounted_price, 2 ); ?></span>
				</p>
				<a href="<?php the_permalink(); ?>">View Details</a>
			</li>
			
			<?php endwhile;
		
		echo '</ul>';
		wp_reset_postdata();
	else :
		echo '<p>No discounted services at this time.</p>';
	endif;
	
	return ob_get_clean();
}

add_shortcode( 'discounted_services', 'discounted_services_shortcode' );


// ============================================================
// EXAMPLE 3: Services by Category
// ============================================================

function services_by_category_shortcode( $atts ) {
	$category_slug = isset( $atts['category'] ) ? $atts['category'] : '';
	
	if ( empty( $category_slug ) ) {
		return '<p>Please specify a category slug.</p>';
	}
	
	ob_start();
	
	$args = array(
		'post_type'  => 'service',
		'tax_query'  => array(
			array(
				'taxonomy' => 'service_category',
				'field'    => 'slug',
				'terms'    => $category_slug,
			),
		),
	);
	
	$services = new WP_Query( $args );
	
	if ( $services->have_posts() ) :
		?>
		<div class="category-services">
			<?php while ( $services->have_posts() ) : $services->the_post(); ?>
				<div class="service-item">
					<h3><?php the_title(); ?></h3>
					<p><?php the_excerpt(); ?></p>
					<a href="<?php the_permalink(); ?>">Read More</a>
				</div>
			<?php endwhile; ?>
		</div>
		<?php
		wp_reset_postdata();
	else :
		echo '<p>No services found in this category.</p>';
	endif;
	
	return ob_get_clean();
}

add_shortcode( 'services_category', 'services_by_category_shortcode' );
// Usage: [services_category category="web-design"]


// ============================================================
// EXAMPLE 4: Get All Service Data at Once
// ============================================================

function get_service_full_data( $service_id ) {
	return array(
		'id'                 => $service_id,
		'title'              => get_the_title( $service_id ),
		'content'            => get_post_field( 'post_content', $service_id ),
		'featured_image'     => get_the_post_thumbnail_url( $service_id ),
		'description'        => get_post_meta( $service_id, '_service_description', true ),
		'info'               => get_post_meta( $service_id, '_service_info', true ),
		'price'              => get_post_meta( $service_id, '_service_price', true ),
		'is_discounted'      => get_post_meta( $service_id, '_service_is_discounted', true ),
		'discounted_price'   => get_post_meta( $service_id, '_service_discounted_price', true ),
		'categories'         => wp_get_post_terms( $service_id, 'service_category', array( 'fields' => 'names' ) ),
		'permalink'          => get_the_permalink( $service_id ),
	);
}

// Usage:
// $service_data = get_service_full_data( 123 );
// echo $service_data['title'];


// ============================================================
// EXAMPLE 5: Services with Average Rating (if using Reviews)
// ============================================================

function services_with_ratings_shortcode() {
	ob_start();
	
	$args = array(
		'post_type'      => 'service',
		'posts_per_page' => 10,
		'orderby'        => 'rand',
	);
	
	$services = new WP_Query( $args );
	
	if ( $services->have_posts() ) :
		?>
		<div class="services-with-ratings">
			<?php while ( $services->have_posts() ) : $services->the_post();
				$price = get_post_meta( get_the_ID(), '_service_price', true );
				?>
				
				<div class="service-card-with-rating">
					<?php if ( has_post_thumbnail() ) : ?>
						<?php the_post_thumbnail( 'thumbnail' ); ?>
					<?php endif; ?>
					
					<h4><?php the_title(); ?></h4>
					
					<div class="rating">
						<span class="stars">★★★★★</span>
						<span class="reviews">(12 reviews)</span>
					</div>
					
					<p class="description">
						<?php echo wp_trim_words( get_the_content(), 15 ); ?>
					</p>
					
					<p class="price">From: <strong>$<?php echo number_format( (float) $price, 2 ); ?></strong></p>
					
					<a href="<?php the_permalink(); ?>" class="btn btn-primary">View Service</a>
				</div>
			<?php endwhile; ?>
		</div>
		<?php
		wp_reset_postdata();
	endif;
	
	return ob_get_clean();
}

add_shortcode( 'services_ratings', 'services_with_ratings_shortcode' );


// ============================================================
// EXAMPLE 6: Filter Services by Price Range
// ============================================================

function get_services_by_price_range( $min_price = 0, $max_price = 9999 ) {
	return array(
		'post_type'      => 'service',
		'posts_per_page' => -1,
		'meta_query'     => array(
			array(
				'key'     => '_service_price',
				'value'   => array( $min_price, $max_price ),
				'compare' => 'BETWEEN',
				'type'    => 'NUMERIC',
			),
		),
	);
}

// Usage:
// $budget_services = new WP_Query( get_services_by_price_range( 0, 500 ) );


// ============================================================
// EXAMPLE 7: Display Services on Widget
// ============================================================

class Services_Widget extends WP_Widget {
	
	public function __construct() {
		parent::__construct( 'services_widget', 'Featured Services' );
	}
	
	public function widget( $args, $instance ) {
		echo $args['before_widget'];
		
		if ( ! empty( $instance['title'] ) ) {
			echo $args['before_title'] . apply_filters( 'widget_title', $instance['title'] ) . $args['after_title'];
		}
		
		$services = new WP_Query( array(
			'post_type'      => 'service',
			'posts_per_page' => 5,
		) );
		
		if ( $services->have_posts() ) :
			echo '<ul>';
			while ( $services->have_posts() ) : $services->the_post();
				echo '<li>';
				echo '<a href="' . get_the_permalink() . '">' . get_the_title() . '</a>';
				echo '</li>';
			endwhile;
			echo '</ul>';
			wp_reset_postdata();
		endif;
		
		echo $args['after_widget'];
	}
	
	public function form( $instance ) {
		$title = isset( $instance['title'] ) ? $instance['title'] : 'Services';
		?>
		<p>
			<label for="<?php echo $this->get_field_id( 'title' ); ?>">Title:</label>
			<input class="widefat" id="<?php echo $this->get_field_id( 'title' ); ?>" name="<?php echo $this->get_field_name( 'title' ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>" />
		</p>
		<?php
	}
}

// Register the widget
function register_services_widget() {
	register_widget( 'Services_Widget' );
}
add_action( 'widgets_init', 'register_services_widget' );


// ============================================================
// EXAMPLE 8: Calculate Discount Percentage
// ============================================================

function get_discount_percentage( $service_id ) {
	$price = get_post_meta( $service_id, '_service_price', true );
	$discounted_price = get_post_meta( $service_id, '_service_discounted_price', true );
	
	if ( ! $price || ! $discounted_price || $price <= 0 ) {
		return 0;
	}
	
	return round( ( ( $price - $discounted_price ) / $price ) * 100 );
}

// Usage:
// $discount = get_discount_percentage( 123 );
// echo 'Save ' . $discount . '%';


// ============================================================
// EXAMPLE 9: REST API Support (Already Built-In)
// ============================================================

// The plugin registers the service post type with show_in_rest enabled
// You can access services via:
// GET /wp-json/wp/v2/services
// GET /wp-json/wp/v2/services/123
// POST /wp-json/wp/v2/services (with authentication)

// Example FETCH from frontend JavaScript:
/*
fetch('/wp-json/wp/v2/services')
	.then(response => response.json())
	.then(services => {
		services.forEach(service => {
			console.log(service.title.rendered);
		});
	});
*/


// ============================================================
// EXAMPLE 10: Admin Columns for Services
// ============================================================

function add_service_custom_columns( $columns ) {
	$columns['service_price'] = 'Price';
	$columns['service_discount'] = 'Discount';
	return $columns;
}
add_filter( 'manage_service_posts_columns', 'add_service_custom_columns' );

function render_service_custom_columns( $column, $post_id ) {
	if ( 'service_price' === $column ) {
		$price = get_post_meta( $post_id, '_service_price', true );
		echo $price ? '$' . number_format( (float) $price, 2 ) : '—';
	}
	
	if ( 'service_discount' === $column ) {
		$is_discounted = get_post_meta( $post_id, '_service_is_discounted', true );
		$discounted_price = get_post_meta( $post_id, '_service_discounted_price', true );
		
		if ( $is_discounted && $discounted_price ) {
			echo '<span style="color: green; font-weight: bold;">Yes</span>';
		} else {
			echo '—';
		}
	}
}
add_action( 'manage_service_posts_custom_column', 'render_service_custom_columns', 10, 2 );
