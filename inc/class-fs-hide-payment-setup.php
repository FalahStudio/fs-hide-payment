<?php

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'FS_Hide_Payment_Setup' ) ) {

    final class FS_Hide_Payment_Setup {

        public function __construct() {

            $this->check_plugin_update();
        }

        public function activation() {

            // Activation
        }

        public function deactivation() {
            
            // Deactivation
        }

        public function check_plugin_update(): void {

			if ( defined( 'DOING_AJAX' ) || defined( 'DOING_CRON' ) ) {
                
				return;
			}

			if ( version_compare( get_option( '_fshp_version', '1.0.0' ), FSHP_PLUGIN_VERSION, '<' ) ) {

				update_option( '_fshp_version', FSHP_PLUGIN_VERSION );
			}
		}
    }
}