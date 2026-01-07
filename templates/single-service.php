<?php
/**
 * Template for displaying a single service
 *
 * This is a simple template example showing how to display a service
 * on the frontend. Copy this to your theme's root directory as 
 * single-service.php to use it.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header(); ?>

<div class="container">
	<div class="service-single">
		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();
				?>

				<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
					
					<!-- Service Featured Image -->
					<?php if ( has_post_thumbnail() ) : ?>
						<div class="service-featured-image">
							<?php the_post_thumbnail( 'large' ); ?>
						</div>
					<?php endif; ?>

					<header class="service-header">
						<h1><?php the_title(); ?></h1>
					</header>

					<div class="service-content">
						<!-- Service Description -->
						<div class="service-section">
							<h2><?php _e( 'Description', 'services-manager' ); ?></h2>
							<?php 
							$description = get_post_meta( get_the_ID(), '_service_description', true );
							if ( $description ) {
								echo wp_kses_post( wpautop( $description ) );
							}
							?>
						</div>

						<!-- Service Main Content -->
						<div class="service-section">
							<?php the_content(); ?>
						</div>

						<!-- Service Info -->
						<?php 
						$info = get_post_meta( get_the_ID(), '_service_info', true );
						if ( $info ) :
						?>
							<div class="service-section">
								<h3><?php _e( 'Additional Information', 'services-manager' ); ?></h3>
								<?php echo wp_kses_post( wpautop( $info ) ); ?>
							</div>
						<?php endif; ?>

						<!-- Pricing Section -->
						<div class="service-pricing-section">
							<h2><?php _e( 'Pricing', 'services-manager' ); ?></h2>
							<?php
							$price = get_post_meta( get_the_ID(), '_service_price', true );
							$is_discounted = get_post_meta( get_the_ID(), '_service_is_discounted', true );
							$discounted_price = get_post_meta( get_the_ID(), '_service_discounted_price', true );
							?>

							<?php if ( $price ) : ?>
								<div class="price-display">
									<?php if ( $is_discounted && $discounted_price ) : ?>
										<p class="original-price">
											<strong><?php _e( 'Original Price:', 'services-manager' ); ?></strong> 
											<span class="price-amount">$<?php echo number_format( (float) $price, 2 ); ?></span>
										</p>
										<p class="discounted-price">
											<strong><?php _e( 'Discounted Price:', 'services-manager' ); ?></strong> 
											<span class="price-amount discount">$<?php echo number_format( (float) $discounted_price, 2 ); ?></span>
										</p>
									<?php else : ?>
										<p class="service-price">
											<strong><?php _e( 'Price:', 'services-manager' ); ?></strong> 
											<span class="price-amount">$<?php echo number_format( (float) $price, 2 ); ?></span>
										</p>
									<?php endif; ?>
								</div>
							<?php endif; ?>
						</div>

						<!-- Service Category -->
						<?php
						$categories = get_the_category( get_the_ID() );
						if ( $categories && ! is_wp_error( $categories ) ) :
						?>
							<div class="service-categories">
								<strong><?php _e( 'Category:', 'services-manager' ); ?></strong>
								<?php
								foreach ( $categories as $category ) {
									echo '<a href="' . esc_url( get_category_link( $category->term_id ) ) . '">' . esc_html( $category->name ) . '</a> ';
								}
								?>
							</div>
						<?php endif; ?>
					</div>
				</article>

				<?php
			endwhile;
		endif;
		?>
	</div>
</div>

<?php get_footer(); ?>
