<?php

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'FS_Hide_Payment_Admin' ) ) {

    class FS_Hide_Payment_Admin {

        protected $path_view = 'inc/admin/views/';

        protected $tables_columns = [];

        public function __construct() {

            $this->includes();
            
            // Register Menu
            add_filter( 'fs_core_menus', [ $this, 'add_menu' ] );
            add_filter( 'fs_core_headers', [ $this, 'add_header' ] );

            // Register Queue Scripts
            add_action( 'admin_enqueue_scripts', [ $this, 'register_enqueue' ] );
        }

        private function includes(): void {

            // Admin AJAX
            require_once FSHP_PLUGIN_DIR . 'inc/admin/class-fs-hide-payment-admin-ajax.php';
        }

        public function register_enqueue(): void {
            
            $get_page = isset( $_GET[ 'page' ] ) ? sanitize_text_field( wp_unslash( $_GET[ 'page' ] ) ) : '';
            $get_path = isset( $_GET[ 'path' ] ) ? sanitize_text_field( wp_unslash( $_GET[ 'path' ] ) ) : '';

            if ( $get_page !== 'fs-core' && $get_path !== 'fs-hide-payment' ) return;

            if ( fsc_views_page( 'fs-hide-payment', 'payment-id' ) ) {

                $this->tables_columns = [ 'product-columns' ];
                $render = 'product';
            } else {

                $this->tables_columns = [ 'payment-columns' ];
                $render = 'payment';
            }

            // CSS
            wp_enqueue_style( 'fshp-admin-style', FSHP_PLUGIN_URL . 'assets/css/admin/admin.css', [], FSHP_PLUGIN_VERSION );

            // JS
            if ( fsc_views_page( 'fs-hide-payment', 'tab' ) ) {
                wp_enqueue_script( 'fshp-settings-script', FSHP_PLUGIN_URL . 'assets/js/admin/settings.js', [ 'jquery' ], FSHP_PLUGIN_VERSION, true );

                wp_localize_script( 'fshp-settings-script', 'fshp_ajaxurl', [
                    'url'      => admin_url( 'admin-ajax.php' ),
                    'security' => wp_create_nonce( 'fs_ajax_nonce' ),
                ] );
            } else {
                wp_enqueue_media();
                wp_enqueue_script( 'fshp-admin-script', FSHP_PLUGIN_URL . 'assets/js/admin/admin.js', [ 'jquery' ], FSHP_PLUGIN_VERSION, true );

                wp_localize_script( 'fshp-admin-script', 'fshp_ajaxurl', [
                    'url'      => admin_url( 'admin-ajax.php' ),
                    'security' => wp_create_nonce( 'fs_ajax_nonce' ),
                    'render'   => $render
                ] );
            }

            foreach ( $this->tables_columns as $tables ) {
                wp_enqueue_script( "fshp-{$tables}-script", FSHP_PLUGIN_URL . "assets/js/admin/tables/{$tables}.js", [ 'jquery' ], FSHP_PLUGIN_VERSION, true );
            }
        }

        public function add_menu( $menus ): array {
            
            $menus[] = [
                'title' => 'Hide Payment',
                'icon'  => 'iconsax-empty-wallet',
                'id'    => 'fs-hide-payment',
                'data'  => [
                    [
                        'icon'      => 'iconsax-empty-wallet',
                        'title'     => 'Payment',
                        'redirect'  => '',
                        'callback'  => [ $this, 'fshp_view_payment_callback' ],
                        'position'  => 1,
                    ],
                    [
                        'icon'      => 'iconsax-empty-wallet',
                        'title'     => 'Settings',
                        'redirect'  => 'fshp-settings',
                        'callback'  => [ $this, 'fshp_view_settings_callback' ],
                        'position'  => 2,
                    ],
                ],
            ];

            return $menus;
        }

        function add_header( $headers ): array {
            
            $headers[] = [
                'parent_id'   => 'fs-hide-payment',
                'title'       => __( 'Hide Payment', 'fs-hide-payment' ),
                'plugin_name' => __( 'Hide Payment', 'fs-hide-payment' ),
                'icon'        => 'https://images.unsplash.com/photo-1592194996308-7b43878e84a6',
                'description' => __( 'Explore flexible payment visibility settings to match the right methods with the right products', 'fs-hide-payment' ),
            ];

            return $headers;
        }

        public function fshp_view_payment_callback(): void {

            if ( fsc_views_page( 'fs-hide-payment', 'payment-id' ) ) {
                
                $payment_id = $_GET[ 'payment-id' ];
                $payments   = WC()->payment_gateways->payment_gateways();

                if ( ! isset( $payments[ $payment_id ] ) ) {
                    
                    $previous_url = wp_get_referer();
                    $fallback_url = admin_url( 'admin.php?page=fs-core&path=fs-hide-payment' );

                    $redirect_url = $previous_url ? $previous_url : $fallback_url;
                    wp_safe_redirect( $redirect_url );
                    exit;
                }

                $payment = $payments[$payment_id];
                $payment = [
                    'id'       => $payment->id,
                    'enabled'  => $payment->enabled == 'yes',
                    'title'    => $payment->title,
                    'desc'     => $payment->description,
                ];

                require_once FSHP_PLUGIN_DIR . $this->path_view . 'html-product-payment.php';
            } else {

                require_once FSHP_PLUGIN_DIR . $this->path_view . 'html-payment.php';
            }
        }

        public function fshp_view_settings_callback(): void {

            require_once FSHP_PLUGIN_DIR . $this->path_view . 'html-settings.php';
        }
    }

    new FS_Hide_Payment_Admin();
}