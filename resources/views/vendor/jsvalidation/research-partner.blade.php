$("<?= $validator['selector']; ?>").each(function () {

var formValidator = $(this).validate({
        errorElement: 'label',
        errorClass: 'error',
        errorPlacement: function (error, element) {
            error.insertAfter(element);
        },
        highlight: function (element) {
            $(element).closest('.form-group').removeClass('has-success').addClass('has-error'); // add the Bootstrap error class to the control group
        },
        <?php if (isset($validator['ignore']) && is_string($validator['ignore'])): ?>
        ignore: "<?= $validator['ignore']; ?>",
        <?php endif; ?>
        unhighlight: function (element) {
            $(element).closest('.form-group').removeClass('has-error').addClass('has-success');
        },
        success: function (element) {
            $(element).closest('.form-group').removeClass('has-error').addClass('has-success'); // remove the Boostrap error class from the control group
        },
        focusInvalid: true, // do not focus the last invalid input
        <?php if (Config::get('jsvalidation.focus_on_error')): ?>
        invalidHandler: function (form, validator) {

            if (!validator.numberOfInvalids())
                return;

            $('html, body').animate({
                scrollTop: $(validator.errorList[0].element).offset().top
            }, <?= Config::get('jsvalidation.duration_animate') ?>);
            $(validator.errorList[0].element).focus();

        },
        <?php endif; ?>
        submitHandler: function (form) {

            $.ajax({
                type: "POST",
                url: "{{ route('research.partner') }}",
                headers: {
                    'X-CSRF-TOKEN': $(form).find('input[name="_token"]').val()
                },
                data: {
                    _token: $(form).find('input[name="_token"]').val(),
                    _method: $(form).find('input[name="_method"]').val(),
                    email: $(form).find('input[name="email"]').val()
                },
                beforeSend: function (data) {
                    $("#participate-form #email-error").hide();
                    $("#participate-action").addClass("spin");
                },
                success: function (result) {
                    if (result.success == true) {

                        $('.call-to-action-slide .close-slide').click();
                        notificationMessage(result.message,'alert-success');
                        $("#participate-action").removeClass("spin");
                        $("#participate-form #email-error").hide();
                        $(form).find('input[name="email"]').val('');
                    } else
                        notificationMessage(result.message,'alert-danger');
                    formValidator.resetForm();
                },
                error: function (err) {

                    $("#participate-action").removeClass("spin");
                    let responseData = JSON.parse(err.responseText);
                    if (responseData.success == false)  {
                        if($('#participate-form .form-group:first').children('#email-error').length) {
                            $("#participate-form #email-error").css('display', '');
                            $("#participate-form #email-error").html(responseData.error);
                        } else {
                            $('#participate-form .form-group:first').append( '<label id="email-error" class="error" for="email">' + responseData.error + '</label>' );
                        }
                    } else {
                        if($('#participate-form .form-group:first').children('#email-error').length) {
                            $("#participate-form #email-error").css('display', '');
                            $("#participate-form #email-error").html('Sorry something went wrong. Please try again later.');
                        } else {
                            $('#participate-form .form-group:first').append( '<label id="email-error" class="error" for="email">Sorry something went wrong. Please try again later.</label>' );
                        }
                    }
                }
            });
            return false;
        },
        rules: <?= json_encode($validator['rules']); ?>
    });
});
