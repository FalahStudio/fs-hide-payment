<?php

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'FS_Hide_Payment_Detail_Product' ) ) {
    
    class FS_Hide_Payment_Detail_Product {

        public function __construct() {
            // Register Queue Scripts
            add_action( 'wp_enqueue_scripts', [ $this, 'register_enqueue' ] );

            add_action( 'woocommerce_after_add_to_cart_form', [ $this, 'fshp_after_add_to_cart_form' ] );
        }

        public function register_enqueue(): void {

            if ( is_admin() || ! is_product() ) return;

            // CSS
            wp_enqueue_style( 'fshp-product-style', FSHP_PLUGIN_URL . 'assets/css/detail-product.css', [], FSHP_PLUGIN_VERSION );

            // JS
            wp_enqueue_script( 'fshp-product-script', FSHP_PLUGIN_URL . 'assets/js/detail-product.js', [ 'jquery' ], FSHP_PLUGIN_VERSION, true );
        }

        public function fshp_after_add_to_cart_form(): void {

            global $product;

            $fshp_settings = fshp_get_settings();
            $fshp_status   = $fshp_settings[ 'enable_hide_payments' ];
            $fshp_image    = $fshp_settings[ 'show_images' ];

            if ( $fshp_status !== 'yes' || $fshp_image !== 'yes' ) return;

            $active_gateways = fshp_hide_payment_product( $product->get_id() )->payment_available();
            
            ?>
                <div class="fshp-payment-available">
                    <span class="fshp-payment-title">
                        <?php esc_html_e( 'Payment available for this product', 'fs-hide-payment' ); ?>
                    </span>

                    <?php if ( empty( $active_gateways ) ) : ?>
                        <span class="fshp-payment-title">
                            <?php esc_html_e( 'No Payment Available', 'fs-hide-payment' ); ?>
                        </span>
                    <?php else : ?>
                        <div class="fshp-payment-icons">
                            <?php foreach ( $active_gateways as $gateway ) : ?>
                                <div
                                    class="fshp-payment-icon"
                                    title="<?php echo esc_attr( $gateway[ 'title' ] ); ?>"
                                >
                                    <img
                                        src="<?php echo esc_url( $gateway[ 'icon' ][ 'url' ] ); ?>"
                                        alt="<?php echo esc_attr( $gateway[ 'title' ] ); ?>"
                                        loading="lazy"
                                    />
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php
        }
    }

    new FS_Hide_Payment_Detail_Product();
}