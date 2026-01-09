<?php

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'fshp_meta_key_hide_payment' ) ) {

	function fshp_meta_key_hide_payment( string|int $payment_id ): string {

		return '_fs_hide_payment_' . (string) $payment_id;
	}
}

if ( ! function_exists( 'fshp_meta_key_settings' ) ) {

	function fshp_meta_key_settings(): string {

		return 'fshp_settings';
	}
}

if ( ! function_exists( 'fshp_default_settings' ) ) {
	
	function fshp_default_settings(): array {

		return [
			'enable_hide_payments' => 'yes',
			'show_images'          => 'yes',
			'hide_payment_rules'   => 'qty_priority', // qty_priority, amount_priority, strict_hide 
		];
	}
}

if ( ! function_exists( 'fshp_get_settings' ) ) {
	
	function fshp_get_settings(): array {

		$default  = fshp_default_settings();
		$settings = get_option( fshp_meta_key_settings(), [] );

		return wp_parse_args( $settings, $default );
	}
}

if ( ! function_exists( 'fshp_update_settings' ) ) {
	
	function fshp_update_settings( array $data = [] ): bool {

		$settings = fshp_get_settings();
		$updated  = wp_parse_args( $data, $settings );

		if ( $updated === $settings ) return true;

		return update_option( fshp_meta_key_settings(), $updated );
	}
}

if ( ! function_exists( 'fshp_content_modal_add_product' ) ) {
	
	function fshp_content_modal_add_product( array $data = [] ): string {

		$selected = [
			'add_by' => 'product', // product, category
			'data'	 => [], // id and name
		];

		ob_start();
		?>

			<div class="fsc-d-flex fsc-flex-col fsc-gap-7">
				<?php
					fsc_template( 'radio', [
						'id'		=> 'product_by',
						'label'		=> 'Add Product by',
						'direction' => 'row',
						'options'   => [
							[
								'title' => 'Product Name',
								'value' => 'product',
							],
							[
								'title' => 'Product Category',
								'value' => 'categories',
							],
						],
					] );

					fsc_template( 'select', [
						'id'   				=> 'add_product',
						'mode'				=> 'select2',
						'label'				=> 'Select a Product',
						'with_placeholder'	=> false,
						'is_multiple'		=> true
					] ) ;
				?>
			</div>

		<?php

		return ob_get_clean();
	}
}

if ( ! function_exists( 'fshp_content_modal_update_image' ) ) {
	
	function fshp_content_modal_update_image( array $data = [] ): string {

		ob_start();
		?>

			<div class="fsc-d-flex fsc-flex-col fsc-gap-7">
				<?php
					fsc_template( 'image', [
						'id'    => 'update_image',
						'label' => 'Update Image',
					] );
				?>
			</div>

		<?php

		return ob_get_clean();
	}
}

if ( ! function_exists( 'fshp_footer_modal' ) ) {
	
	function fshp_footer_modal( string $id, string $title = 'Add' ) {

		ob_start();
		?>

			<div class="fsc-d-flex fsc-justify-between fsc-w-full fsc-gap-4">
				<?php
					fsc_template( 'button', [
						'title'     => 'Cancel',
						'variant'   => 'secondary',
						'className' => 'fsc-btn-close-modal',
					] );

					fsc_template( 'button', [
						'title' => $title,
						'id'	=> "fshp-btn-{$id}",
					] );
				?>
			</div>

		<?php

		return ob_get_clean();
	}
}