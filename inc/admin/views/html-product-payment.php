<?php

defined( 'ABSPATH' ) || exit;

?>

<div class="fsc-d-flex fsc-flex-col fsc-gap-8">
    <div class="fsc-d-flex fsc-flex-row fsc-items-center fsc-gap-4">
        <?php
            fsc_template( 'button', [
                'children'  => '<i class="icon iconsax-arrow-left-01"></i>',
                'isCustom'  => true,
                'className' => 'fsc-btn-back',
            ]);
        ?>
        <h1 class="fsc-text-semibold-title-xs fsc-capitalize">
            <?php echo esc_html( __( $payment[ 'title' ], 'fs-hide-payment' ) ) ?>
        </h1>

        <span 
            id="fshp-indicator"
            data-payment-name="<?php echo esc_attr( $payment[ 'title' ] ) ?>"
            data-payment="<?php echo esc_attr( $payment[ 'id' ] ) ?>"
            class="fsc-w-3 fsc-h-3 fsc-bg-<?php echo esc_attr( $payment[ 'enabled' ] ? 'success' : 'danger' ) ?>-500 fsc-rounded-full"
        ></span>

        <?php
            $content = fshp_content_modal_add_product();
            $footer  = fshp_footer_modal( 'add-product' );
            
            fsc_template( 'modal', [
                'id'        => 'addProduct',
                'title'     => 'Add Product',
                'content'   => $content,
                'footer'    => $footer,
            ] );
        ?>
    </div>

    <?php
        fsc_template( 'table', [
            'id'            => 'productPaymentTable',
            'columns'       => [ 'Image', 'Name', 'SKU', 'Price', 'Category', 'Stock', 'Stock Status', 'Action' ],
            'search'        => true,
            'filter'        => true,
            'add_button'    => true,
        ] );
    ?>
</div>