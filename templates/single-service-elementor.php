<?php
/**
 * Template: single-service-elementor.php
 * 
 * This template displays a single service with its assigned Elementor template
 * 
 * Copy this to your theme's root directory to use it.
 * Make sure elementor-integration.php is loaded first (add to functions.php)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// Check if Elementor is active
if ( ! class_exists( '\Elementor\Plugin' ) ) {
	if ( have_posts() ) {
		while ( have_posts() ) {
			the_post();
			the_content();
		}
	}
	get_footer();
	return;
}

// Main content
?>
<div class="service-elementor-wrapper">
	<?php
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();

			// Get the template ID
			$template_id = get_service_elementor_template( get_the_ID() );

			if ( $template_id ) {
				// Display Elementor template
				echo \Elementor\Plugin::instance()->frontend->get_builder_content( $template_id );
			} else {
				// Fallback: show standard content
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'service-standard' ); ?>>
					<h1><?php the_title(); ?></h1>
					<?php
					if ( has_post_thumbnail() ) {
						the_post_thumbnail( 'large' );
					}
					the_content();
					?>
				</article>
				<?php
			}

		endwhile;
	endif;
	?>
</div>

<?php get_footer();
