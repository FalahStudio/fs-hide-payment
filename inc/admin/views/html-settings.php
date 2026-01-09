<?php

defined( 'ABSPATH' ) || exit;

$settings = fshp_get_settings();

?>

<div class="fsc-d-flex fsc-flex-col fsc-gap-8">
    <h1 class="fsc-text-semibold-title-xs"><?php echo esc_html( __( 'Settings', 'fs-hide-payment' ) ) ?></h1>

    <div class="fsc-d-flex fsc-flex-col fsc-gap-4">
       <div class="fsc-d-flex fsc-gap-6 fsc-justify-between fsc-items-center">
            <span class="fsc-text-regular-body-sm">
                <?php echo esc_html( __( 'Enable Hide Payment Method', 'fs-hide-payment' ) ) ?>
            </span>
            <?php
                fsc_template( 'switch', [
                    'id'            => 'hide-payments-setting',
                    'name'          => 'hide_payments_setting',
                    'show_label'    => false,
                    'is_checked'    => $settings[ 'enable_hide_payments' ] === 'yes' ? true : false,
                    'switch_class'  => 'custom-switch-class',
                ] );
            ?>
       </div>
       <div class="fsc-d-flex fsc-gap-6 fsc-justify-between fsc-items-center">
            <span class="fsc-text-regular-body-sm">
                <?php echo esc_html( __( 'Show Image to Detail Product', 'fs-hide-payment' ) ) ?>
            </span>
            <?php
                fsc_template( 'switch', [
                    'id'            => 'show-images',
                    'name'          => 'show_images',
                    'show_label'    => false,
                    'is_checked'    => $settings[ 'show_images' ] === 'yes' ? true : false,
                    'switch_class'  => 'custom-switch-class',
                ] );
            ?>
       </div>
        <div class="fsc-d-flex fsc-gap-6 fsc-justify-between fsc-items-center">
            <span class="fsc-text-regular-body-sm">
                <?php echo esc_html( __( 'Hide Payment Rules', 'fs-hide-payment' ) ) ?>
            </span>
            <?php
                fsc_template( 'select', [
                    'id'                => 'hide_payment_rules',
                    'mode'				=> 'select2',
                    'options'           => [
                        'qty_priority'      => 'Use payment from product with highest quantity',
                        'amount_priority'   => 'Use payment from product with highest amount',
                        'strict_hide'       => 'Strictly hide payment methods as set in products',
                    ],
                    'value'             => $settings[ 'hide_payment_rules' ] ?? 'qty_priority',
                    'with_placeholder'	=> false,
                ] ) ;
            ?>
        </div>
        <div class="fsc-d-flex fsc-justify-end fsc-mt-6">
            <?php
                fsc_template( 'button', [
                    'id'    => 'fshp-save-settings',
                    'title' => 'Save Settings',
                ] );
            ?>
        </div>
    </div>
</div>