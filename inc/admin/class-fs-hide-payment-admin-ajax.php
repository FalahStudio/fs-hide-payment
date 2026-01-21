<?php

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'FS_Hide_Payment_Admin_Ajax' ) ) {
    
    final class FS_Hide_Payment_Admin_Ajax {

        /**
         * Instance of the response handler.
         *
         * This property holds an instance of FS_Hide_Payment_Response class
         * which provides methods to create standardized success and error responses.
         *
         * @var FS_Hide_Payment_Response
         */
        protected $response;

        protected $validation;

        public function __construct() {

            $this->response     = new FS_Hide_Payment_Response();
            $this->validation   = new FS_Hide_Payment_Validation( false );

            // Get Payment
            add_action( 'wp_ajax_fshp_get_payment_methods', [ $this, 'fshp_get_payment_methods_callback' ] );
            
            // Get Product by Payment ID
            add_action( 'wp_ajax_fshp_get_hide_products', [ $this, 'fshp_get_hide_products_callback' ] );

            // Add Products to Payment
            add_action( 'wp_ajax_fshp_add_hide_product', [ $this, 'fshp_add_hide_product_callback' ] );

            // Deleted Product From Payment
            add_action( 'wp_ajax_fshp_deleted_products_from_payment', [ $this, 'fshp_deleted_products_from_payment_callback' ] );
            
            // Get Products
            add_action( 'wp_ajax_fshp_get_products', [ $this, 'fshp_get_products_callback' ] );

            // Get Category
            add_action( 'wp_ajax_fshp_get_category', [ $this, 'fshp_get_category_callback' ] );
            
            // Save Settings
            add_action( 'wp_ajax_fshp_save_settings', [ $this, 'fshp_save_settings_callback' ] );

            // Update Image Payment
            add_action( 'wp_ajax_fshp_update_payment_icon', [ $this, 'fshp_update_payment_icon_callback' ] );
        }

        public function fshp_get_payment_methods_callback(): void {

            check_ajax_referer( 'fs_ajax_nonce', 'security' );

            $page               = isset( $_POST[ 'page' ] ) ? (int) $_POST[ 'page' ] : 1;
            $limit              = isset( $_POST[ 'limit' ] ) ? (int) $_POST[ 'limit' ] : 10;
            $search             = isset( $_POST[ 'search' ][ 'value' ] ) ? sanitize_text_field( $_POST[ 'search' ][ 'value' ] ) : '';
            $response           = $this->response;
            
            $available_gateways = WC()->payment_gateways->payment_gateways();
            $payment_methods    = [];
            $payment_icons      = get_option( fshp_payment_icons(), [] );

            foreach ( $available_gateways as $gateway_id => $gateway ) {

                $icon_data  = isset( $payment_icons[ $gateway_id ] ) ? $payment_icons[ $gateway_id ] : 0;
                $icon       = [
                    'id' => 0,
                    'url' => fsc_image(),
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

                $count_args = [
                    'status'     => 'publish',
                    'limit'      => -1,
                    'return'     => 'ids',
                    'meta_key'   => fshp_meta_key_hide_payment( $gateway_id ),
                    'meta_value' => '1',
                ];

                $product_ids   = wc_get_products( $count_args );
                $total_product = count( $product_ids );

                $payment_methods[] = [
                    'id'        => $gateway_id,
                    'enabled'   => $gateway->enabled,
                    'title'     => $gateway->get_title(),
                    'desc'      => strip_tags( $gateway->get_description() ),
                    'icon'      => $icon,
                    'product'   => $total_product,
                    'redirect'  => admin_url( 'admin.php?page=fs-core&path=fs-hide-payment&payment-id=' . $gateway_id )
                ];
            }

            if ( ! empty( $search ) ) {

                $payment_methods = array_filter( $payment_methods, function( $method ) use ( $search ) {

                    $search = strtolower( $search );
                    return strpos( strtolower( $method[ 'title' ] ), $search ) !== false || strpos( strtolower( $method[ 'desc' ] ), $search ) !== false || strpos( strtolower( $method[ 'id' ] ), $search ) !== false;
                } );
            }

            $total          = count( $available_gateways );
            $total_filter   = count( $payment_methods );

            $offset         = ( $page - 1 ) * $limit;
            $paged_gateways = array_slice( $payment_methods, $offset, $limit );

            $response->ajax_success(
                [
                    'total'             => $total,
                    'page'              => $page,
                    'limit'             => $limit,
                    'total_filter'      => $total_filter,
                    'payment_methods'   => array_values( $paged_gateways ),
                ],
                'Payment methods retrieved successfully.'
            );
        }

        public function fshp_get_hide_products_callback(): void {
            
            check_ajax_referer( 'fs_ajax_nonce', 'security' );

            $payment_id = isset( $_POST[ 'payment_id' ] ) ? sanitize_text_field( $_POST[ 'payment_id' ] ) : '';
            $page       = isset( $_POST[ 'page' ] ) ? (int) sanitize_text_field( $_POST[ 'page' ] ) : 1;
            $limit      = isset( $_POST[ 'limit' ] ) ? (int) sanitize_text_field( $_POST[ 'limit' ] ) : 10;
            $search     = isset( $_POST[ 'search' ][ 'value' ] ) ? sanitize_text_field( $_POST[ 'search' ][ 'value' ] ) : '';
            $response   = $this->response;

            $validation = $this->validation->validate( [
                'payment_id' => 'required',
            ] );

            if ( $validation[ 'status' ] !== 200 ) $response->send_error_auto( $validation[ 'code' ], $validation[ 'message' ] );

            $payment    = WC()->payment_gateways->payment_gateways();

            if ( ! isset( $payment[ $payment_id ] ) ) {
                
                $response->ajax_error( FS_Hide_Payment_Response::NOT_FOUND, 'Payment not Found!', 404 );
            }

            $count_args = [
                'status'     => 'publish',
                'limit'      => -1,
                'return'     => 'ids',
                'meta_key'   => fshp_meta_key_hide_payment( $payment_id ),
                'meta_value' => '1',
            ];

            if ( ! empty( $search ) ) {
                $count_args['s'] = $search;
            }

            $product_ids  = wc_get_products( $count_args );
            $total_filter = count( $product_ids );

            $data_args = [
                'status'     => 'publish',
                'limit'      => $limit,
                'page'       => $page,
                'meta_key'   => fshp_meta_key_hide_payment( $payment_id ),
                'meta_value' => '1',
            ];

            if ( ! empty( $search ) ) $data_args['s'] = $search;

            $products = wc_get_products( $data_args );

            $results = array_map( function ( $product ) {

                $image_id  = $product->get_image_id();
                $image_url = $image_id ? wp_get_attachment_url( $image_id ) : wc_placeholder_img_src();

                $categories     = wp_get_post_terms( $product->get_id(), 'product_cat' );
                $category_names = [];

                if ( ! is_wp_error( $categories ) ) {

                    foreach ( $categories as $cat ) {

                        $category_names[] = $cat->name;
                    }
                }

                return [
                    'id'        => $product->get_id(),
                    'name'      => $product->get_name(),
                    'image'     => $image_url,
                    'stock'     => $product->get_stock_quantity() ?? 'N/A',
                    'status'    => $product->get_stock_status() === 'instock' ? 'In Stock' : 'Out of Stock',
                    'sku'       => $product->get_sku(),
                    'price'     => wc_price( $product->get_price() ),
                    'category'  => $category_names,
                ];

            }, $products );

            $response->ajax_success(
                [
                    'total'        => $total_filter,
                    'page'         => $page,
                    'limit'        => $limit,
                    'total_filter' => $total_filter,
                    'products'     => array_values( $results ),
                ],
                'Hide products retrieved successfully.'
            );
        }

        public function fshp_add_hide_product_callback(): void {
             
            check_ajax_referer( 'fs_ajax_nonce', 'security' );

            $payment_id = $_POST[ 'payment_id' ];
            $type       = $_POST[ 'type' ] ?? 'product'; // Can only product or categories
            $datas      = $_POST[ 'datas' ] ?? []; // Ids from product or categories, e.g. [ 1, 2, 3 ] 
            $response   = $this->response;

            $validation = $this->validation->validate( [
                'payment_id'    => $payment_id,
                'type'          => $type,
                'datas'         => $datas,
            ] );

            if ( $validation[ 'status' ] !== 200 ) $response->send_error_auto( $validation[ 'code' ], $validation[ 'message' ] );

            $payment    = WC()->payment_gateways->payment_gateways();

            if ( ! isset( $payment[ $payment_id ] ) ) {
                
                $response->ajax_error( FS_Hide_Payment_Response::NOT_FOUND, 'Payment not Found!', 404 );
            }

            if ( ! in_array( $type, [ 'product', 'categories' ] ) ) {
                
                $response->ajax_error( FS_Hide_Payment_Response::INVALID_PARAMETER, 'Invalid type!', 400 );
            }

            $meta_key       = fshp_meta_key_hide_payment( $payment_id );
            $product_ids    = [];

            foreach ( $datas as $data_id ) {

                if ( $type === 'product' ) {

                    $product = wc_get_product( $data_id );

                    if ( ! $product ) continue;

                    $check_meta = $product->get_meta( $meta_key, true );

                    if ( ! empty( $check_meta ) ) continue;

                    $product_ids[] = (int) $data_id;
                } elseif ( $type === 'categories' ) {

                    $term   = get_term( $data_id, 'product_cat' );

                    if ( ! $term || is_wp_error( $term ) ) continue;

                    $products_in_cat = get_posts( [
                        'post_type'         => 'product',
                        'posts_per_page'    => -1,
                        'fields'            => 'ids',
                        'tax_query'         => [
                            [
                                'taxonomy'  => 'product_cat',
                                'field'     => 'term_id',
                                'terms'     => (int) $data_id,
                            ]
                        ]
                    ] );

                    if ( ! empty( $products_in_cat ) ) {

                        $checked_products = array_filter( $products_in_cat, function( $product_id ) use ( $meta_key ) {

                            $product    = wc_get_product( $product_id );
                            $check_meta = $product->get_meta( $meta_key, true );

                            return empty( $check_meta );
                        } );

                        $product_ids    = array_merge( $product_ids, $checked_products );
                    }
                }
            }

            if ( empty( $product_ids ) ) {

                $response->ajax_success( $product_ids, 'Hide products updated successfully!' );
            }

            $product_ids    = array_unique( $product_ids );
            
            foreach ( $product_ids as $product_id ) {

                update_post_meta( $product_id, $meta_key, true );
            }

            $response->ajax_success( $product_ids, 'Hide products updated successfully!' );
        }

        public function fshp_deleted_products_from_payment_callback(): void {

            check_ajax_referer( 'fs_ajax_nonce', 'security' );

            $payment_id = $_POST[ 'payment_id' ] ?? null;
            $product_id = $_POST[ 'product_id' ] ?? null;
            $response   = $this->response;

            $validation = $this->validation->validate( [
                'payment_id' => $payment_id,
                'product_id' => $product_id,
            ] );

            if ( $validation[ 'status' ] !== 200 ) $response->send_error_auto( $validation[ 'code' ], $validation[ 'message' ] );

            $payment    = WC()->payment_gateways->payment_gateways();

            if ( ! isset( $payment[ $payment_id ] ) ) {
                
                $response->ajax_error( FS_Hide_Payment_Response::NOT_FOUND, 'Payment not Found!', 404 );
            }

            $product    = wc_get_product( $product_id );

            if ( ! $product_id ) {

                $response->ajax_error( FS_Hide_Payment_Response::NOT_FOUND, 'Product not found!', 404 );
            }

            $meta_key   = fshp_meta_key_hide_payment( $payment_id );

            $product->delete_meta_data( $meta_key );
            $product->save();

            $remaining = $product->get_meta( $meta_key, true );

            if ( ! empty( $remaining ) ) {
                
                $response->ajax_error( FS_Hide_Payment_Response::SERVER_ERROR, 'Something went wrong, try again later!', 500 );
            }

            $response->ajax_success( [ 'payment_id' => $payment_id ], 'The product has been successfully deleted' );
        }

        public function fshp_get_products_callback(): void {

            check_ajax_referer( 'fs_ajax_nonce', 'security' );

            $search   = isset( $_POST[ 'q' ] ) ? sanitize_text_field( $_POST[ 'q' ] ) : '';
            $results  = [];
            $response = $this->response;

            if ( ! empty( $search ) ) {
                $args = [
                    'status'     => 'publish',
                    'limit'      => 10,
                    'search'     => $search,
                ];

                $products = wc_get_products( $args );

                foreach ( $products as $product ) {

                    $results[] = [
                        'id'   => $product->get_id(),
                        'text' => $product->get_name(),
                    ];
                }
            }

            $response->ajax_success( $results );
        }

        public function fshp_get_category_callback(): void {

            check_ajax_referer( 'fs_ajax_nonce', 'security' );

            $search   = isset( $_POST[ 'q' ] ) ? sanitize_text_field( $_POST[ 'q' ] ) : '';
            $results  = [];
            $response = $this->response;

            if ( ! empty( $search ) ) {
                $args = [
                    'taxonomy'   => 'product_cat',
                    'hide_empty' => false,
                    'search'     => $search,
                    'number'     => 10,
                ];

                $categories = get_terms( $args );

                if ( ! is_wp_error( $categories ) ) {

                    foreach ( $categories as $category ) {
                        
                        $results[] = [
                            'id'   => $category->term_id,
                            'text' => $category->name,
                        ];
                    }
                }
            }

            $response->ajax_success( $results );
        }

        public function fshp_save_settings_callback(): void {

            check_ajax_referer( 'fs_ajax_nonce', 'security' );

            $hide_payments  = isset( $_POST[ 'hide_payments' ] ) ? $_POST[ 'hide_payments' ] : 'yes';
            $show_images    = isset( $_POST[ 'show_images' ] ) ? $_POST[ 'show_images' ] : 'yes';
            $payment_rule   = isset( $_POST[ 'payment_rule' ] ) ? sanitize_text_field( $_POST[ 'payment_rule' ] ) : 'qty_priority';
            $response       = $this->response;

            $validation = $this->validation->validate( [
                'payment_rule' => $payment_rule,
            ] );

            if ( $validation[ 'status' ] !== 200 ) $response->send_error_auto( $validation[ 'code' ], $validation[ 'message' ] );

            $settings = [
                'enable_hide_payments' => $hide_payments,
                'show_images'          => $show_images,
                'hide_payment_rules'   => $payment_rule,
            ];

            $updated = fshp_update_settings( $settings );

            if ( ! $updated ) {
                
                $response->ajax_error( FS_Hide_Payment_Response::SERVER_ERROR, 'Failed to update settings!', 500 );
            }

            $response->ajax_success( $settings, 'Settings updated successfully!' );
        }

        public function fshp_update_payment_icon_callback(): void {
            
            check_ajax_referer( 'fs_ajax_nonce', 'security' );

            $payment_id = isset( $_POST[ 'payment_id' ] ) ? $_POST[ 'payment_id' ] : '';
            $image_id   = isset( $_POST[ 'image_id' ] ) ? (int) $_POST[ 'image_id' ] : 0;
            $response   = $this->response;

            $validation = $this->validation->validate( [
                'payment_id' => $payment_id,
            ] );

            if ( $validation[ 'status' ] !== 200 ) $response->send_error_auto( $validation[ 'code' ], $validation[ 'message' ] );

            $payment_icons = get_option( fshp_payment_icons(), [] );
            $payment_icon  = (int) $payment_icons[ $payment_id ];

            if ( $payment_icon == (int) $image_id ) {
                
                $response->ajax_success( $payment_icon, 'Image updated successfully!' );
            } else {

                if ( ! empty( $image_id ) ) {

                    $file = get_attached_file( $image_id );

                    if ( ! $file || ! file_exists( $file ) ) $response->ajax_error( FS_Hide_Payment_Response::NOT_FOUND, 'Image not found', 404 );

                    if ( ! wp_get_attachment_image_src( $image_id, 'thumbnail' ) ) $response->ajax_error( FS_Hide_Payment_Response::INVALID_PARAMETER, 'Invalid image data', 400 );
                } else {

                    $image_id = 0;
                }

                $updated = fshp_update_payment_icons( $payment_id, $image_id );

                if ( ! $updated ) {
                
                    $response->ajax_error( FS_Hide_Payment_Response::SERVER_ERROR, 'Failed to update image!', 500 );
                }

                $response->ajax_success( $updated, 'Image updated successfully!' );
            }
        }
    }

    new FS_Hide_Payment_Admin_Ajax();
}