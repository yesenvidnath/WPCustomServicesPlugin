<?php
/**
 * Services Meta Boxes Class
 *
 * Adds custom meta boxes for service details
 */

class Services_Meta_Boxes {

	/**
	 * Add service meta boxes
	 */
	public static function add_service_meta_boxes() {
		add_meta_box(
			'service_details',
			__( 'Service Details', 'services-manager' ),
			array( self::class, 'render_service_details_box' ),
			'service',
			'normal',
			'high'
		);

		add_meta_box(
			'service_pricing',
			__( 'Pricing Information', 'services-manager' ),
			array( self::class, 'render_service_pricing_box' ),
			'service',
			'normal',
			'high'
		);
	}

	/**
	 * Render service details meta box
	 *
	 * @param WP_Post $post Post object
	 */
	public static function render_service_details_box( $post ) {
		wp_nonce_field( 'service_meta_nonce', 'service_nonce' );

		$description = get_post_meta( $post->ID, '_service_description', true );
		$info         = get_post_meta( $post->ID, '_service_info', true );

		?>
		<div class="service-meta-box">
			<p>
				<label for="service_description"><?php _e( 'Service Description', 'services-manager' ); ?></label>
				<textarea id="service_description" name="service_description" rows="5" cols="50" style="width: 100%; padding: 8px; font-family: monospace;"><?php echo esc_textarea( $description ); ?></textarea>
			</p>

			<p>
				<label for="service_info"><?php _e( 'Additional Info', 'services-manager' ); ?></label>
				<textarea id="service_info" name="service_info" rows="5" cols="50" style="width: 100%; padding: 8px; font-family: monospace;"><?php echo esc_textarea( $info ); ?></textarea>
				<small><?php _e( 'Add any additional information about this service', 'services-manager' ); ?></small>
			</p>
		</div>
		<?php
	}

	/**
	 * Render service pricing meta box
	 *
	 * @param WP_Post $post Post object
	 */
	public static function render_service_pricing_box( $post ) {
		$price           = get_post_meta( $post->ID, '_service_price', true );
		$is_discounted   = get_post_meta( $post->ID, '_service_is_discounted', true );
		$discounted_price = get_post_meta( $post->ID, '_service_discounted_price', true );

		?>
		<div class="service-pricing-box">
			<p>
				<label for="service_price"><?php _e( 'Price ($)', 'services-manager' ); ?></label>
				<input type="number" id="service_price" name="service_price" value="<?php echo esc_attr( $price ); ?>" placeholder="0.00" step="0.01" style="width: 100%; padding: 8px;" />
			</p>

			<p>
				<label for="service_is_discounted">
					<input type="checkbox" id="service_is_discounted" name="service_is_discounted" value="1" <?php checked( $is_discounted, 1 ); ?> />
					<?php _e( 'This service is on discount', 'services-manager' ); ?>
				</label>
			</p>

			<p id="discounted_price_field" style="display: <?php echo $is_discounted ? 'block' : 'none'; ?>;">
				<label for="service_discounted_price"><?php _e( 'Discounted Price ($)', 'services-manager' ); ?></label>
				<input type="number" id="service_discounted_price" name="service_discounted_price" value="<?php echo esc_attr( $discounted_price ); ?>" placeholder="0.00" step="0.01" style="width: 100%; padding: 8px;" />
				<small><?php _e( 'Enter the discounted price', 'services-manager' ); ?></small>
			</p>
		</div>

		<script>
			(function() {
				const checkbox = document.getElementById('service_is_discounted');
				const field = document.getElementById('discounted_price_field');

				checkbox.addEventListener('change', function() {
					field.style.display = this.checked ? 'block' : 'none';
				});
			})();
		</script>
		<?php
	}

	/**
	 * Save service meta data
	 *
	 * @param int $post_id Post ID
	 */
	public static function save_service_meta( $post_id ) {
		// Verify nonce
		if ( ! isset( $_POST['service_nonce'] ) || ! wp_verify_nonce( $_POST['service_nonce'], 'service_meta_nonce' ) ) {
			return;
		}

		// Check user capabilities
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		// Avoid autosave
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		// Save service description
		if ( isset( $_POST['service_description'] ) ) {
			update_post_meta( $post_id, '_service_description', sanitize_textarea_field( $_POST['service_description'] ) );
		}

		// Save service info
		if ( isset( $_POST['service_info'] ) ) {
			update_post_meta( $post_id, '_service_info', sanitize_textarea_field( $_POST['service_info'] ) );
		}

		// Save service price
		if ( isset( $_POST['service_price'] ) ) {
			update_post_meta( $post_id, '_service_price', sanitize_text_field( $_POST['service_price'] ) );
		}

		// Save discount status
		$is_discounted = isset( $_POST['service_is_discounted'] ) ? 1 : 0;
		update_post_meta( $post_id, '_service_is_discounted', $is_discounted );

		// Save discounted price
		if ( isset( $_POST['service_discounted_price'] ) ) {
			update_post_meta( $post_id, '_service_discounted_price', sanitize_text_field( $_POST['service_discounted_price'] ) );
		}
	}
}
