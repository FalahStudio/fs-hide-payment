<?php

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'FS_Hide_Payment_Product' ) ) {

    class FS_Hide_Payment_Product {

        protected int $product_id = 0;

        public function __construct( $product_id = 0 ) {

            $this->product_id = $product_id;
        }

        protected function product(): object {
            
            $product = wc_get_product( $this->product_id );

            if ( ! $product ) return (object) [];

            return $product;
        }

        public function payment_available(): array {
            
            $active_gateways = WC()->payment_gateways->get_available_payment_gateways();
            $payment_icons   = get_option( fshp_payment_icons(), [] );
            $results         = [];

            if ( empty( $active_gateways ) ) return $results;

            foreach ( $active_gateways as $gateway_id => $gateway ) {

                $meta_key        = fshp_meta_key_hide_payment( $gateway_id );
                $product         = $this->product();
                $payment_product = $product->get_meta( $meta_key, true );

                if ( ! empty( $payment_product ) || $payment_product ) continue;

                $icon_data  = isset( $payment_icons[ $gateway_id ] ) ? $payment_icons[ $gateway_id ] : 0;
                $icon       = [
                    'id'    => 0,
                    'url'   => fsc_image(),
                ];

                if ( ! empty( $icon_data ) ) {

                    $icon = [
                        'id'    => $icon_data,
                        'url'   => wp_get_attachment_url( $icon_data ),
                    ];
                } else {

                    $icon_html  = $gateway->get_icon();
                    preg_match_all( '/<img[^>]+src="([^"]+)"/i', $icon_html, $matches );

                    $icon_urls  = $matches[ 1 ];
                    $icon[ 'url' ]   = ! empty( $icon_urls ) ? $icon_urls[ 0 ] : fsc_image();
                }

                $results[] = [
                    'id'        => $gateway_id,
                    'enabled'   => $gateway->enabled,
                    'title'     => $gateway->get_title(),
                    'desc'      => strip_tags( $gateway->get_description() ),
                    'icon'      => $icon
                ];
            }

            return $results;
        }
    }

    new FS_Hide_Payment_Product();
}