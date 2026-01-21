<?php

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'FS_Hide_Payment' ) ) {

    final class FS_Hide_Payment {

        private static ?self $instance = null;

        public function __construct() {

            $this->includes();
            
            add_filter( 'plugin_action_links_' . FSHP_PLUGIN_BASENAME, [ $this, 'fshp_add_settings_link' ], 10 );
        }

        public function includes(): void {

            // Services
            require_once FSHP_PLUGIN_DIR . 'inc/services/class-fs-hide-payment-response.php';
            require_once FSHP_PLUGIN_DIR . 'inc/services/class-fs-hide-payment-validation.php';

            // Admin
            require_once FSHP_PLUGIN_DIR . 'inc/class-fs-hide-payment-admin.php';
            
            // Detail Product
            require_once FSHP_PLUGIN_DIR . 'inc/class-fs-hide-payment-detail-product.php';
            
            // Checkout
            require_once FSHP_PLUGIN_DIR . 'inc/class-fs-hide-payment-checkout.php';

        }

        public function fshp_add_settings_link( array $links ): array {

			$url           = admin_url( 'admin.php?page=fs-hide-payment' );
			$settings_link = '<a href="' . $url . '">' . __( 'Settings' ) . '</a>';

			array_unshift( $links, $settings_link );

			return $links;
		}

        public static function instance(): self {

            if ( is_null( self::$instance ) ) {
                self::$instance = new self();
            }

            return self::$instance;
        }
    }
}