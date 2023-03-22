$("<?= $validator['selector']; ?>").each(function () {
    $(this).validate({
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
                url: "{{ route('research.download') }}",
                headers: {
                    'X-CSRF-TOKEN': $(form).find('input[name="_token"]').val()
                },
                data: {
                    _token: $(form).find('input[name="_token"]').val(),
                    _method: $(form).find('input[name="_method"]').val(),
                    email: $(form).find('input[name="email"]').val(),
                    file: $(form).find('input[name="file"]').val(),
                    research_id: $(form).find('input[name="research_id"]').val(),
                },
                beforeSend: function (data) {
                    $(".download-action.pdf-download").addClass("spin");
                },
                success: function (result) {
                    if (result.success == true) {

                        $(".download-action.pdf-download").removeClass("spin");
                        $('#download-form').find('input[name="email"]').val('');
                        window.open(result.file);
                    }
                },
                error: function (err) {

                    $(".download-action.pdf-download").removeClass("spin");
                    let responseData = JSON.parse(err.responseText);
                    if (responseData.success == false) {
                        if($('#download-form .form-group:first').children('#email-error').length) {
                            $("#email-error").show();
                            $("#email-error").html(responseData.error);
                        } else {
                            $('#download-form .form-group:first').append( '<label id="email-error" class="error" for="email">' + responseData.error + '</label>' );
                        }
                    } else {
                        if($('#download-form .form-group:first').children('#email-error').length) {
                            $("#email-error").show();
                            $("#email-error").html('Sorry something went wrong. Please try again later.');
                        } else {
                            $('#download-form .form-group:first').append( '<label id="email-error" class="error" for="email">Sorry something went wrong. Please try again later.</label>' );
                        }
                    }
                }
            });
            return false;
        },
        rules: <?= json_encode($validator['rules']); ?>
    });
});
