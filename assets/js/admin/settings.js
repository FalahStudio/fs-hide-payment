jQuery(document).ready(function($) {
    $(document).on('click', '#hide-payments-setting', function (e) {
        const checkbox = $('#hide-payments-setting');
        const isChecked = checkbox.is(':checked');

        if (!isChecked) {
            e.preventDefault();
            window.showAlert({
                title: 'Warning!',
                text: `Disabling this setting will make all payment methods visible to customers, including those previously hidden. Are you sure you want to proceed?`,
                confirmButtonText: 'Disable',
                type: 'warning',
                showCancelButton: true,
                reverseButtons: true,
                preConfirm: () => {
                    checkbox.prop('checked', false);
                }
            });
        }
    });

    $(document).on('click', '#fshp-save-settings', function () {
        window.showAlert({
            title: 'Confirm Save',
            text: 'Are you sure you want to save the settings?',
            confirmButtonText: 'Save',
            type: 'question',
            showCancelButton: true,
            reverseButtons: true,
            preConfirm: () => {
                window.showAlert({
                    title: 'Please wait',
                    text: 'We are saving your settings',
                    type: 'loading',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                return new Promise((resolve) => {
                    const hidePayments = $('#hide-payments-setting').is(':checked') ? 'yes' : 'no';
                    const showImages = $('#show-images').is(':checked') ? 'yes' : 'no';
                    const paymentRule = $("#hide_payment_rules").val();

                    const ajaxData = {
                        action: 'fshp_save_settings',
                        security: fshp_ajaxurl.security,
                        hide_payments: hidePayments,
                        show_images: showImages,
                        payment_rule: paymentRule
                    };

                    $.ajax({
                        url: fshp_ajaxurl.url,
                        type: 'POST',
                        dataType: 'json',
                        data: ajaxData,
                        success: function (response) {
                            if (response.success) {
                                window.showToast(response.data.message || 'Settings saved successfully.', { status: 'success' });
                                window.showAlert({
                                    title: 'Success',
                                    text: 'Settings have been saved successfully.',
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
});