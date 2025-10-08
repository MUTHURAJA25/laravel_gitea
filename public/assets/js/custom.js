$(function () {

    // Time Picker
    $("#time").flatpickr({
        enableTime: true,
        noCalendar: true,
        dateFormat: "H:i",
        time_24hr: true
    });

    /**
     * Generate Forms
     *
     * @param form
     * @param redirectUrl
     */
    function ajaxFormGenerate(form, redirectUrl) {

        let keys;
        $('#' + form).submit(function (e) {
            e.preventDefault();
            $('.form_error_msg').text('');

            const _this = $(this);
            const CSRF = _this.find("[name=_token]").val();

            $.ajax({
                url: _this.attr('action'),
                type: "POST",
                data: _this.serialize(),
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': CSRF
                },
                success: function (response) {
                    _this[0].reset();
                    window.location.href = redirectUrl;
                },
                error: function (xhr) {
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
                        $.each(errors, function (key, value) {
                            keys = $('.' + key + '_error')
                            keys.text(value[0]);
                            keys.focus();
                        });
                    }
                }
            });
        });
    }

    // Enquiry Form
    ajaxFormGenerate('enquiry_form', '/thank-you');

    // Register Form
    ajaxFormGenerate('register_form', '/');

    // Login Form
    ajaxFormGenerate('login_form', '/');

    // Subscribe Form
    ajaxFormGenerate('subscribe_form', '/thank-you');

    // Contact-us Form
    ajaxFormGenerate('contactus_form', '/thank-you');
});