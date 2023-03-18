/*Project Details*/
function copy(){
    let Url = document.getElementById("firm-review-link");
    Url.type = 'text';
    Url.select();
    document.getElementById("copy-custom-tooltip").style.display = "inline";
    document.execCommand("copy");
    Url.type = 'hidden';
    setTimeout( function() {
        document.getElementById("copy-custom-tooltip").style.display = "none";
    }, 1000);
};
function countChar(val,ele,count)
{
    let len = val.value.length;
    if (len <= count) {
        $(ele).text(len);
    }
}
function getWordCount(wordString) {
    var words = wordString.split(" ");
    words = words.filter(function (words) {
        return words.length > 0
    }).length;
    return words;
}

function getPreviousVal(val)
{
    var index = val - 1;
    var newclr = 'rate-zero';
    if (index == 0)
        newclr = 'rate-one';
    else if (index == 1)
        newclr = 'rate-two';
    else if (index == 2)
        newclr = 'rate-three';
    else if (index == 3)
        newclr = 'rate-four';
    else if (index == 4)
        newclr = 'rate-five';
    return newclr;
}
function  getRateClassName(index)
{
    let newRateClass = 'rate-zero';
    if (index == 0)
        newRateClass = 'rate-one';
    else if (index == 1)
        newRateClass = 'rate-two';
    else if (index == 2)
        newRateClass = 'rate-three';
    else if (index == 3)
        newRateClass = 'rate-four';
    else if (index == 4)
        newRateClass = 'rate-five';

    return newRateClass;
}
let CustomSelectionAdapter = $.fn.select2.amd.require("select2/selection/customSelectionAdapter");

$("#category_id").select2({
    maximumSelectionLength: 3,
    selectionAdapter: CustomSelectionAdapter,
    placeholder:"Search for the service"
});
countChar(document.getElementById('conclusion'),'#conclusion_count',100);
countChar(document.getElementById('feedback_summary'),'#feedback_summary_count',1000);
countChar(document.getElementById('strength'),'#strength_count',500);
countChar(document.getElementById('weakness'),'#weakness_count',500);

$('#category_id').on("select2:select", function (e) {
    $("#review-product").valid()
});

$('#category_id').on("select2:unselect", function (e) {
    $("#review-product").valid()
});

$('.rating-layout   input[type=hidden]').each(function (i) {
    var tempval = $(this).val();
    if (tempval > 0)
    {
        var index = tempval - 1;
        var newRateClass = getRateClassName(index);

        $(this).parents('.rating-wrapper').find('.rating-star-wrapper').attr('class', newRateClass + ' rating-star-wrapper');
    }
});

$('.rating-layout button').hover(function (e){
    let iOS = /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream;
    if (iOS == true)
        return false;
    let index = $(this).index();
    let newRateClass = getRateClassName(index);
    $(this).parents('.rating-star-wrapper').attr('class', newRateClass + ' rating-star-wrapper');
    getPreviousVal($(this).parents('.rating-wrapper').find('.rating-input').val());
}, function () {
    let iOS = /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream;
    if (iOS == true)
        return false;
    let selectedStar = getPreviousVal($(this).parents('.rating-wrapper').find('.rating-input').val());
    $(this).parents('.rating-star-wrapper').attr('class', selectedStar + ' rating-star-wrapper');
});

$(document).on('click', '.rating-star-wrapper button', function () {
        let index = $(this).index();
        let newRateClass = getRateClassName(index);
        $(this).parents('.rating-star-wrapper').attr('class', newRateClass + ' rating-star-wrapper');
        $(this).parents('.rating-wrapper').find('.rating-input').val(index + 1);
    });

//add the custom validation method
$.validator.addMethod("wordCount", function (value, element, params) {
    let count = getWordCount(value);
    if (count >= params) return true;
}, "A minimum of {0} words is required here.");

$.validator.addMethod("valueNotEquals", function (value, element, arg) {
    return arg != value;
}, "Please choose valid option");

$("#review-product").validate({
    rules: {
        "category_id[]": {
            required: true,
            valueNotEquals: "-1"
        },
        "conclusion": {
            required: true,
            maxlength: 100,
        },
        "feedback_summary": {
            required: true,
            maxlength:1000,
            wordCount: ['25'],
        },
        "strength": {
            required: true,
            maxlength:500
        },
        "weakness": {
            required: true,
            maxlength:500
        },
    },
    errorPlacement: function (error, element) {
        if (element.attr('name') == 'category_id[]') {
            if($("#category_id:selected").length == 0)
                error.insertAfter('div.select2-container');
        }
        else
            error.insertAfter(element);
    },
    messages: {
        "category_id[]": {
            required: "Please select categories",
        },
        "conclusion": {
            required: "Please enter review title",
            maxlength: "Please enter max. 100 characters",
        },
        "feedback_summary": {
            required: "Please write an overall experience with more than 25 words.",
            maxlength: "Please enter max. 1000 characters",
        },
        "strength": {
            required: "Please write company's strength",
            maxlength: "Please enter max. 500 characters",
        },
        "weakness": {
            required: "Please write company's weakness",
            maxlength: "Please enter max. 500 characters",
        },
    }
});

$("#review-product").on('submit', function (e) {
    console.log('review-product');
   // e.preventDefault();
    $(".rating-error").html('');
    let noRatingError = true;
    $('.rating-layout   input[type=hidden]').each(function (i) {
        if ($(this).val() == 0) {
            noRatingError = false;
        }
    });


    if (noRatingError == false) {
        $(".rating-error").html('Please select all rating');
        return false;
    }

    return true;

    // if (!$("#review-product").valid()) {
    //     return false;
    // }
});
/*End Project Details*/

