jQuery(document).ready(function($) {

    const renderPage = fshp_ajaxurl.render;
    const isPaymentPage = renderPage === 'payment'; 
    const renderTable = isPaymentPage ? '#paymentTable' : '#productPaymentTable';
    const renderColumns = isPaymentPage ? paymentColumns : productColumns;
    const action = isPaymentPage ? 'fshp_get_payment_methods' : 'fshp_get_hide_products';
    const paymentId = !isPaymentPage ? document.getElementById('fshp-indicator')?.dataset.payment || '' : '';
    const paymentName = !isPaymentPage ? document.getElementById('fshp-indicator')?.dataset.paymentName || '' : '';

    window.initBaseTable(renderTable, {
        serverSide: true,
        processing: true,
        ordering: false,
        columns: renderColumns,
        ajax: function(data, callback) {
            const page   = Math.floor(data.start / data.length) + 1;
            const limit  = data.length;
            const search = data.search ? data.search.value : "";

            const ajaxData = {
                action: action,
                security: fshp_ajaxurl.security,
                page: page,
                limit: limit,
                search: { value: search }
            };

            if (!isPaymentPage && paymentId) {
                ajaxData.payment_id = paymentId;
            }

            $.ajax({
                url: fshp_ajaxurl.url,
                type: 'POST',
                dataType: 'json',
                data: ajaxData,
                success: function(response) {

                    if (response.success) {
                        const res = response.data.data;
                        callback({
                            draw: data.draw,
                            data: isPaymentPage ? res.payment_methods : res.products,
                            recordsTotal: res.total,
                            recordsFiltered: res.total_filter,
                        });

                    } else {
                        callback({
                            draw: data.draw,
                            data: [],
                            recordsTotal: 0,
                            recordsFiltered: 0
                        });
                    }
                },
                error: function( xhr, status, error ) {
                    console.error('AJAX Error:', {
                        status: status,
                        error: error,
                        responseText: xhr.responseText
                    });
                    callback({
                        draw: data.draw,
                        data: [],
                        recordsTotal: 0,
                        recordsFiltered: 0
                    });
                }
            });
        },
        emptyInnerContent: `
            <div class="fsc-d-flex fsc-flex-col fsc-gap-1 fsc-justify-center fsc-items-center">
                <span class="fsc-text-medium-body-xl fsc-text-secondary-950">
                    No products linked to this payment method yet
                </span>
                <span class="fsc-text-medium-body-md fsc-text-secondary-500">
                    Start by adding a new product to enable transactions using this method.
                </span>
            </div>
        `,
    });

    $('.dt-processing').removeAttr('style');

    function getProductByValue() {
        return $('input[name="product_by"]:checked').val() || 'product';
    }

    function initProductSelect() {
        const productBy = getProductByValue();

        let placeholder = '';
        let ajaxAction = '';

        if (productBy === 'product') {
            placeholder = 'Search product...';
            ajaxAction = 'fshp_get_products';
        } else {
            placeholder = 'Search category...';
            ajaxAction = "fshp_get_category";
        }

        initBaseSelect('#add_product', {
            placeholder: placeholder,
            with_placeholder: true,

            select2: {
                minimumInputLength: 3
            },

            ajax: function (params, success) {
                const ajaxData = {
                    action: ajaxAction,
                    security: fshp_ajaxurl.security,
                    q: params.term
                };

                $.ajax({
                    url: fshp_ajaxurl.url,
                    type: 'POST',
                    dataType: 'json',
                    data: ajaxData,
                    success: function (res) {                        
                        success({
                            results: res.data.data || []
                        });
                    },
                    error: function( xhr, status, error ) {
                        console.error('AJAX Error:', {
                            status: status,
                            error: error,
                            responseText: xhr.responseText
                        });
                        success({ results: [] });
                    }
                });
            }
        });
    }

    initProductSelect();

    $(document).on('change', 'input[name="product_by"]', function () {
        $('#add_product').val(null).trigger('change');
        initProductSelect();
    });

    $(document).on('click', '#fshp-btn-add-product', function () {
        const productBy = getProductByValue();
        const selectedData = $('#add_product').select2('data');
        const closeButton = $(this).closest('.fsc-modal').find('.fsc-btn-close-modal');
        const btn = $(this);
        
        if (!btn.data('text')) {
            btn.data('text', btn.text().trim());
        }

        btn.html('<span class="fsc-btn-title fsc-spinner-loader"></span>').attr("disabled", "disabled");

        if (closeButton.length) {
            closeButton.attr('disabled', 'disabled');
        }

        if (selectedData.length === 0) {
            alert('Please select a product or category to add.');

            btn.html(btn.data('text')).removeAttr('disabled');
            if (closeButton.length) {
                closeButton.removeAttr('disabled');
            }
            return;
        }

        const selectedId = selectedData.map(item => item.id);

        const ajaxData = {
            action: 'fshp_add_hide_product',
            security: fshp_ajaxurl.security,
            type: productBy,
            datas: selectedId,
            payment_id: paymentId
        };
        
        $.ajax({
            url: fshp_ajaxurl.url,
            type: 'POST',
            dataType: 'json',
            data: ajaxData,
            success: function (response) {
                btn.html(btn.data("text")).removeAttr("disabled");

                if (response.success) {
                    $(renderTable).DataTable().ajax.reload();
                    $('#add_product').val(null).trigger('change');

                    btn.html(btn.data("text")).removeAttr("disabled");

                    if (closeButton.length) {
                        closeButton.removeAttr('disabled').click();
                    }

                    window.showToast(response.data.message || 'Product added successfully.', { status: 'success' });
                } else {
                    window.showToast(response.data.message || 'An error occurred while adding the product/category.', { status: 'error' });

                    btn.html(btn.data("text")).removeAttr("disabled");

                    if (closeButton.length) {
                        closeButton.removeAttr('disabled');
                    }
                }
            },
            error: function( xhr, status, error ) {
                console.error('AJAX Error:', {
                    status: status,
                    error: error,
                    responseText: xhr.responseText
                });

                window.showToast('An error occurred while adding the product/category.', { status: 'error' });

                btn.html(btn.data('text')).removeAttr('disabled');

                if (closeButton.length) {
                    closeButton.removeAttr('disabled');
                }
            }
        });
    });

    $(document).on('click', '#fshp-delete', function () {
        window.showAlert({
            title: 'Warning!',
            text: `Are you sure you want to remove this product from <b class="fsc-capitalize">${paymentName}</b> payment method?`,
            confirmButtonText: 'Delete',
            type: 'warning',
            showCancelButton: true,
            reverseButtons: true,
            preConfirm: () => {
                window.showAlert({
                    title: 'Please wait',
                    text: `We are removing this product from <b class="fsc-capitalize">${paymentName}</b> payment method`,
                    type: 'loading',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                return new Promise((resolve) => {
                    const productId = $(this).data("id");

                    const ajaxData = {
                        action: 'fshp_deleted_products_from_payment',
                        security: fshp_ajaxurl.security,
                        payment_id: paymentId,
                        product_id: productId
                    };

                    $.ajax({
                        url: fshp_ajaxurl.url,
                        type: 'POST',
                        dataType: 'json',
                        data: ajaxData,
                        success: function (response) {
                            if (response.success) {
                                $(renderTable).DataTable().ajax.reload();
                                window.showToast(response.data.message || 'The product has been successfully deleted', { status: 'success' });
                                window.showAlert({
                                    title: 'Success',
                                    text: response.data.message || 'The product has been successfully deleted',
                                    type: 'success',
                                    showConfirmButton: false,
                                    timer: 3000,
                                    timerProgressBar: true,
                                });
                                setTimeout(() => Swal.close(), 3000);
                                resolve();
                            } else {
                                window.showToast(response.data.message || 'An error occurred while saving settings.', { status: 'error' });
                                reject();
                            }
                        },
                        error: function( xhr, status, error ) {
                            console.error('AJAX Error:', {
                                status: status,
                                error: error,
                                responseText: xhr.responseText
                            });

                            window.showToast('An error occurred while saving settings.', { status: 'error' });
                            reject();
                        }
                    });
                });
            }
        });
    });

    let paymentDecodeData = [];

    $(document).on('click', '#fshp-update-image', function () {
        const paymentData = $(this).data('payment');
        const decodedData = JSON.parse(atob(paymentData));

        const wrapper = $("#updateImage");

        paymentDecodeData = decodedData;        

        window.setUploadPreview(wrapper, { id: decodedData.icon.id, url: decodedData.icon.url });
    });

    $(document).on('click', '#fshp-btn-update-image', function () {
        const imageId = $("#updateImage").find("#fshp-logo-payment").val();
        const closeButton = $(this).closest('.fsc-modal').find('.fsc-btn-close-modal');
        const btn = $(this);
        
        if (!btn.data('text')) {
            btn.data('text', btn.text().trim());
        }

        btn.html('<span class="fsc-btn-title fsc-spinner-loader"></span>').attr("disabled", "disabled");

        if (closeButton.length) {
            closeButton.attr('disabled', 'disabled');
        }

        if ( !paymentDecodeData || Object.keys(paymentDecodeData).length === 0 ) {
            alert('An error occurred, please try again later');

            btn.html(btn.data('text')).removeAttr('disabled');
            if (closeButton.length) {
                closeButton.removeAttr('disabled');
            }
            return;
        }

        const ajaxData = {
            action: 'fshp_update_payment_icon',
            security: fshp_ajaxurl.security,
            image_id: parseInt(imageId),
            payment_id: paymentDecodeData.id
        };        

        $.ajax({
            url: fshp_ajaxurl.url,
            type: 'POST',
            dataType: 'json',
            data: ajaxData,
            success: function (response) {
                if (response.success) {
                    $(renderTable).DataTable().ajax.reload();

                    window.showToast(response.data.message || 'Payment icon updated successfully.', { status: 'success' });

                    btn.html(btn.data("text")).removeAttr("disabled");

                    if (closeButton.length) {
                        closeButton.removeAttr('disabled').click();
                    }
                } else {

                    window.showToast(response.data.message || 'An error occurred while updating the payment icon.', { status: 'error' });

                    btn.html(btn.data("text")).removeAttr("disabled");

                    if (closeButton.length) {
                        closeButton.removeAttr('disabled');
                    }
                }
            },
            error: function( xhr, status, error ) {
                console.error('AJAX Error:', {
                    status: status,
                    error: error,
                    responseText: xhr.responseText
                });

                window.showToast('An error occurred while updating the payment icon.', { status: 'error' });

                btn.html(btn.data("text")).removeAttr("disabled");

                if (closeButton.length) {
                    closeButton.removeAttr('disabled');
                }
            }
        });
    });
});