/*Project Details*/
function copy() {
    let Url = document.getElementById("firm-review-link");
    Url.type = 'text';
    Url.select();
    document.getElementById("copy-custom-tooltip").style.display = "inline";
    document.execCommand("copy");
    Url.type = 'hidden';
    setTimeout(function () {
        document.getElementById("copy-custom-tooltip").style.display = "none";
    }, 1000);
};

$('select').select2();
$('select#hidden_identity').select2({
    minimumResultsForSearch: -1,
});
$('select#location').select2({
    width: 'element',
    placeholder: "Select your country"
});

$('select').on("select2:select", function (e) {
    $("#review-product").valid()
});

$('select').on("select2:unselect", function (e) {
    $("#review-product").valid()
});

$.validator.addMethod("valid_url", function (value, element) {
    return this.optional(element) || /^((https?|s?ftp):\/\/)?(((([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(%[\da-f]{2})|[!\$&'\(\)\*\+,;=]|:)*@)?(((\d|[1-9]\d|1\d\d|2[0-4]\d|25[0-5])\.(\d|[1-9]\d|1\d\d|2[0-4]\d|25[0-5])\.(\d|[1-9]\d|1\d\d|2[0-4]\d|25[0-5])\.(\d|[1-9]\d|1\d\d|2[0-4]\d|25[0-5]))|((([a-z]|\d|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(([a-z]|\d|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])*([a-z]|\d|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])))\.)+(([a-z]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(([a-z]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])*([a-z]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])))\.?)(:\d*)?)(\/((([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(%[\da-f]{2})|[!\$&'\(\)\*\+,;=]|:|@)+(\/(([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(%[\da-f]{2})|[!\$&'\(\)\*\+,;=]|:|@)*)*)?)?(\?((([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(%[\da-f]{2})|[!\$&'\(\)\*\+,;=]|:|@)|[\uE000-\uF8FF]|\/|\?)*)?(#((([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(%[\da-f]{2})|[!\$&'\(\)\*\+,;=]|:|@)|\/|\?)*)?$/i.test(value);
}, 'Invalid URL');

$.validator.addMethod('regex', function (value, element, regexp) {
        if (regexp && regexp.constructor != RegExp)
            regexp = new RegExp(regexp);
        else if (regexp.global)
            regexp.lastIndex = 0;

        return this.optional(element) || regexp.test(value);
    }
);

$("#review-product").validate({
    rules: {
        "client_name": {
            required: true,
            maxlength: 50,
        },
        "client_company_name": {
            required: true,
            maxlength: 150,
        },
        "position": {
            required: true,
            maxlength: 100,
        },
        "location": {
            required: true,
        },
        "client_company_website": {
            required: false,
            maxlength: 150,
            valid_url: true,
        },
        "client_email": {
            required: true,
            email: true,
            maxlength: 150,
            regex: /^\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]+\b$/i
        },
        "client_profile_link": {
            valid_url: true
        },
    },
    errorPlacement: function (error, element) {
        var elem = $(element);
        if (elem.hasClass("select2-hidden-accessible")) {
            element = $("#select2-" + elem.attr("id") + "-container").parents('.select2');
            error.insertAfter(element);
        } else {
            error.insertAfter(element);
        }
    },
    messages: {
        "client_name": {
            required: "Please write your full name",
            maxlength: "Please enter max. 50 characters",
        },
        "client_company_name": {
            required: "Please write your company name",
            maxlength: "Please enter max. 150 characters",
        },
        "position": {
            required: "Please write your position in your company",
            maxlength: "Please enter max. 100 characters",
        },
        "location": {
            required: "Please select your country",
        },
        "client_company_website": {
            maxlength: "Please enter max. 150 characters",
            valid_url: "Please enter a valid URL",
        },
        "client_email": {
            required: "Please write your company email address",
            maxlength: "Please enter max. 150 characters",
            regex: "Please enter valid company email address"
        },
        "client_profile_link": {
            valid_url: "Please enter a valid URL",
        },
    }
});

$(".field-info svg").on({
    mouseenter: function () {
        if ($(window).width() > 1024)
            $('.field-info-text').removeClass('hide');
    },
    mouseleave: function (e) {
        if ($(window).width() > 1024)
            $('.field-info-text').addClass('hide');
    }
});
window.addEventListener('click', function(e){
    if (document.getElementById('svg-div').contains(e.target)){
        $('.field-info-text').toggleClass('hide');
    } else{
        $('.field-info-text').addClass('hide');
    }
});
/*End Project Details*/
