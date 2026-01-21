jQuery(document).ready(function($) {

    $(document).on('mouseenter', '.fshp-payment-icon', function () {

        const title = $(this).attr('title');
        if (!title) return;

        $(this).data('title', title).removeAttr('title').append(`<span class="fshp-tooltip">${title}</span>`);
    });

    $(document).on('mouseleave', '.fshp-payment-icon', function () {

        const title = $(this).data('title');
        if (!title) return;

        $(this).attr('title', title).find('.fshp-tooltip').remove();
    });
});