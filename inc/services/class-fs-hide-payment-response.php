<?php

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'FS_Hide_Payment_Response' ) ) {

    class FS_Hide_Payment_Response {

        // Error codes as a class constant
        const MISSING_REQUIRED_FIELD    = 'missing_required_field';
        const INVALID_PARAMETER         = 'invalid_parameter';
        const UNAUTHORIZED_ACCESS       = 'unauthorized_access';
        const NOT_FOUND                 = 'not_found';

        const SERVER_ERROR              = 'server_error';
        const UNKNOWN_ERROR             = 'unknown_error';

        /**
         * Default HTTP Status Code for Error (can be set via constructor)
         *
         * @var int
         */
        protected $default_error_status;

        /**
         * Default HTTP Status Code for Success (can be set via constructor)
         *
         * @var int
         */
        protected $default_success_status;

        public function __construct( $error_status = 400, $success_status = 200 ) {

            $this->default_error_status   = $error_status;
            $this->default_success_status = $success_status;
        }

        /**
         * Get all error codes from constants
         *
         * @return array
         */
        public function get_all_codes() {

            $reflection = new ReflectionClass( __CLASS__ );
            return $reflection->getConstants();
        }

        /**
         * Create WP_Error response with error code validation
         *
         * @param string $code    Rrror Code
         * @param string $message Error message
         * @param int    $status  HTTP status code (optional)
         * @param array  $extra   Additional datta
         * @return WP_Error
         */
        public function error( $code, $message, $status = null, $extra = [] ) {

            $valid_codes = $this->get_all_codes();

            if ( ! in_array( $code, $valid_codes, true ) ) {

                $code    = self::UNKNOWN_ERROR;
                $message = 'An unknown error has occurred.';
                $status  = 500;
            }

            if ( $status === null ) {

                $status = $this->default_error_status;
            }

            $data = array_merge( array( 'status' => $status ), $extra );
            return new WP_Error( $code, $message, $data );
        }

        /**
         * Create a standard WP_REST_Response success
         *
         * @param array|object $data    Data response
         * @param int          $status  HTTP status code (optional)
         * @param array        $headers Additional header
         * @return WP_REST_Response
         */
        public function success( $data, $status = null, $headers = [] ) {

            if ( $status === null ) {
                
                $status = $this->default_success_status;
            }

            return new WP_REST_Response( $data, $status, $headers );
        }

         /**
         * AJAX specific success response
         *
         * @param array|object $data
         * @param string       $message
         */
        public function ajax_success( $data = [], $message = 'Success' ) {

            wp_send_json_success( [
                'message' => $message,
                'data'    => $data,
            ] );
        }

        /**
         * AJAX specific Error response
         *
         * @param string $code
         * @param string $message
         * @param int    $status
         * @param array  $extra
         */
        public function ajax_error( $code, $message, $status = null, $extra = [] ) {

            if ( $status === null ) {

                $status = $this->default_error_status;
            }

            $response = array_merge( [
                'code'    => $code,
                'message' => $message,
                'status'  => $status,
            ], $extra );

            wp_send_json_error( $response, $status );
        }

        /**
         * Automatically send error response depending on request type (AJAX or REST)
         *
         * @param string $code
         * @param string $message
         * @param int|null $status
         * @param array $extra
         */
        public function send_error_auto( $code, $message, $status = null, $extra = [] ) {

            if ( wp_doing_ajax() ) {

                $this->ajax_error( $code, $message, $status, $extra );
            } else {

                return $this->error( $code, $message, $status, $extra );
            }
        }

        /**
         * Automatically send success response depending on request type (AJAX or REST)
         *
         * @param mixed $data
         * @param string $message
         * @param int|null $status
         * @param array $headers
         */
        public function send_success_auto( $data, $message = 'Success', $status = null, $headers = [] ) {

            if ( wp_doing_ajax() ) {

                $this->ajax_success( $data, $message );
            } else {
                
                return $this->success( [
                    'message' => $message,
                    'data'    => $data,
                ], $status, $headers );
            }
        }
    }
}
