<?php

defined( 'ABSPATH' ) || exit;

?>

<div class="fsc-d-flex fsc-flex-col fsc-gap-8">
    <h1 class="fsc-text-semibold-title-xs">
        <?php echo esc_html( __( 'Payment Method', 'fs-hide-payment' ) ) ?>
    </h1>

    <?php
        fsc_template( 'table', [
            'id'      => 'paymentTable',
            'columns' => [ 'Image', 'Title', 'Description', 'Total Product', 'Status', 'Action' ],
            'search'  => true,
            'filter'  => true,
        ] );

        $content = fshp_content_modal_update_image();
        $footer  = fshp_footer_modal( 'update-image', 'Update' );
        
        fsc_template( 'modal', [
            'id'        => 'updateImage',
            'title'     => 'Update Image',
            'content'   => $content,
            'footer'    => $footer,
        ] );
    ?>
</div>