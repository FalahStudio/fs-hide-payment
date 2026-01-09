<?php

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'FS_Hide_Payment_Validation' ) ) {

    class FS_Hide_Payment_Validation extends FS_Hide_Payment_Response {

        /**
         * Indicates whether the data source comes from API request or standard AJAX request.
         *
         * @var bool
         */
        protected bool $api_response_type;

        /**
         * Stores API request object if available.
         *
         * @var WP_REST_Request|null
         */
        protected ?WP_REST_Request $api_request = null;

        /**
         * Constructor.
         *
         * @param bool                 $api_response  Set to true if data should be retrieved from API request.
         * @param WP_REST_Request|null $request       Optional request object for API calls.
         */
        public function __construct( bool $api_response = true, ?WP_REST_Request $request = null ) {

            $this->api_response_type = $api_response;
            $this->api_request       = $request;
        }

        /**
         * Get parameter value based on request type (API or AJAX).
         *
         * If API mode is enabled, retrieves data from WP_REST_Request.
         * Otherwise, retrieves data from standard $_POST or $_GET.
         *
         * @param string $key     The parameter key to retrieve.
         * @param mixed  $default The default value if the parameter does not exist.
         *
         * @return mixed
         */
        protected function get_param_value( string $key, $default = null ) {

            if ( $this->api_response_type && $this->api_request instanceof WP_REST_Request ) {

                return $this->api_request->get_param( $key ) ?? $default;
            }

            return $_POST[ $key ] ?? $_GET[ $key ] ?? $default;
        }

        /**
         * Validate multiple parameters.
         *
         * @param array $validation An associative array where keys are parameter names
         *              and values are callbacks or validation rules.
         * @return void
         */
        public function validate( array $validation ): array {

            foreach ( $validation as $key => $validate ) {

                $value = $this->get_param_value( $key );

                // Example: validation rule could be a callable
                if ( is_callable( $validate ) ) {

                    call_user_func( $validate, $value, $key );
                }
                // Or validation rule could be a string type check
                elseif ( $validate === 'required' && empty( $value ) ) {

                    return [
                        'status' => 404,
                        'code'    => self::MISSING_REQUIRED_FIELD,
                        'message' => sprintf( __( 'Parameter "%s" is required.', 'fs-hide-payment' ), $key ),
                    ];
                }
            }

            return [ 'status' => 200 ];
        }
    }
}
