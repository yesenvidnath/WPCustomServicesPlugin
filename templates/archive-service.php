<?php
/**
 * Template for displaying services archive/listing
 *
 * This is a simple template example showing how to display services
 * in a list/grid format. Copy this to your theme's root directory as 
 * archive-service.php to use it.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header(); ?>

<div class="container">
	<header class="page-header">
		<h1 class="page-title"><?php _e( 'Our Services', 'services-manager' ); ?></h1>
		<?php
		the_archive_description( '<div class="archive-description">', '</div>' );
		?>
	</header>

	<div class="services-grid">
		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();
				?>

				<div <?php post_class( 'service-card' ); ?>>
					<!-- Service Image -->
					<?php if ( has_post_thumbnail() ) : ?>
						<div class="service-image">
							<a href="<?php the_permalink(); ?>">
								<?php the_post_thumbnail( 'medium' ); ?>
							</a>
						</div>
					<?php endif; ?>

					<div class="service-card-content">
						<!-- Service Title -->
						<h2 class="service-title">
							<a href="<?php the_permalink(); ?>">
								<?php the_title(); ?>
							</a>
						</h2>

						<!-- Service Description -->
						<?php
						$description = get_post_meta( get_the_ID(), '_service_description', true );
						if ( $description ) :
							echo '<p class="service-excerpt">' . wp_kses_post( wp_trim_words( $description, 20 ) ) . '</p>';
						else :
							echo '<p class="service-excerpt">' . wp_kses_post( wp_trim_words( get_the_content(), 20 ) ) . '</p>';
						endif;
						?>

						<!-- Pricing -->
						<?php
						$price = get_post_meta( get_the_ID(), '_service_price', true );
						$is_discounted = get_post_meta( get_the_ID(), '_service_is_discounted', true );
						$discounted_price = get_post_meta( get_the_ID(), '_service_discounted_price', true );
						?>

						<?php if ( $price ) : ?>
							<div class="service-price">
								<?php if ( $is_discounted && $discounted_price ) : ?>
									<span class="original">$<?php echo number_format( (float) $price, 2 ); ?></span>
									<span class="discounted">$<?php echo number_format( (float) $discounted_price, 2 ); ?></span>
									<span class="badge-discount"><?php _e( 'On Sale', 'services-manager' ); ?></span>
								<?php else : ?>
									<span class="price">$<?php echo number_format( (float) $price, 2 ); ?></span>
								<?php endif; ?>
							</div>
						<?php endif; ?>

						<!-- Read More Link -->
						<a href="<?php the_permalink(); ?>" class="service-link">
							<?php _e( 'View Service', 'services-manager' ); ?> &rarr;
						</a>
					</div>
				</div>

				<?php
			endwhile;

			// Pagination
			the_posts_pagination( array(
				'prev_text' => __( 'Previous', 'services-manager' ),
				'next_text' => __( 'Next', 'services-manager' ),
			) );

		else :
			echo '<p>' . __( 'No services found.', 'services-manager' ) . '</p>';
		endif;
		?>
	</div>
</div>

<?php get_footer(); ?>
