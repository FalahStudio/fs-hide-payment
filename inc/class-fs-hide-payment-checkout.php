<?php

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'FS_Hide_Payment_Checkout' ) ) {
    
    class FS_Hide_Payment_Checkout {

        public function __construct() {
            
            add_action( 'woocommerce_available_payment_gateways', [ $this, 'fshp_available_payment_gateways' ] );
        }

        public function fshp_available_payment_gateways( array $gateways ): array {

            if ( is_admin() && ! wp_doing_ajax() ) return $gateways;
            if ( ! WC()->cart || WC()->cart->is_empty() ) return $gateways;

            $settings = fshp_get_settings();
            $rule     = $settings['hide_payment_rules'];

            if ( $rule === 'strict_hide' ) {

                foreach ( $gateways as $gateway_id => $gateway ) {

                    foreach ( WC()->cart->get_cart() as $cart_item ) {

                        $product = $cart_item['data'];
                        if ( ! $product ) continue;

                        $meta_key = fshp_meta_key_hide_payment( $gateway_id );

                        if ( wc_string_to_bool( $product->get_meta( $meta_key, true ) ) ) {
                            unset( $gateways[ $gateway_id ] );
                            break;
                        }
                    }
                }

                return $gateways;
            }

            $winner_product = $this->fshp_get_priority_product( $rule );

            if ( ! $winner_product ) {
                return $gateways;
            }

            foreach ( $gateways as $gateway_id => $gateway ) {

                $meta_key = fshp_meta_key_hide_payment( $gateway_id );

                if ( wc_string_to_bool( $winner_product->get_meta( $meta_key, true ) ) ) {
                    unset( $gateways[ $gateway_id ] );
                }
            }

            return $gateways;
        }
        
        public function fshp_get_priority_product( string $rule ) {

            $winner    = null;
            $max_value = 0;

            foreach ( WC()->cart->get_cart() as $cart_item ) {

                $product = $cart_item[ 'data' ];
                if ( ! $product ) continue;

                $value = ( $rule === 'qty_priority' ) ? (int) $cart_item[ 'quantity' ] : (float) $cart_item[ 'line_total' ];

                if ( $value > $max_value ) {
                    
                    $max_value = $value;
                    $winner    = $product;
                }
            }

            return $winner;
        }
    }

    new FS_Hide_Payment_Checkout();
}