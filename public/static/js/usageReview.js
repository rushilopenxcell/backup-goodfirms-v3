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

function formatRepo(repo) {
    if (repo.loading) {
        return repo.name;
    }
    if ($(repo.element).attr('data-image')) {
        repo.logo = $(repo.element).attr('data-image');
        repo.name = $(repo.element).attr('data-name');
    }
    var $container = $(
        "<div class='software-firm-result'>" +
        "<div class='firm-division'>" +
        "<div class='firm-logo'>" +
        "<img alt='" + repo.name + "' src='" + repo.logo +"'>" +
        "</div>" +
        "<div class='firm-information'><h3>" + repo.name + "</h3></div>" +
        "</div></div>"
    );
    return $container;
}

function formatRepoSelection(repo) {
    if ($(repo.element).attr('data-image')) {
        repo.logo = $(repo.element).attr('data-image');
        repo.name = $(repo.element).attr('data-name');
    }
    var $container = $(
        "<div class='software-firm-result'>" +
        "<div class='firm-division'>" +
        "<div class='firm-logo'>" +
        "<img alt='" + repo.name + "' src='" + repo.logo + "'>" +
        "</div>" +
        "<div class='firm-information'><h3>" + repo.name + "</h3></div>" +
        "</div></div>"
    );
    return $container;
}


$('select').select2({placeholder: "Select", minimumResultsForSearch: -1});
let CustomSelectionAdapter = $.fn.select2.amd.require("select2/selection/customSelectionAdapter");

$("#category_id").select2({
    selectionAdapter: CustomSelectionAdapter,
    placeholder: "Search for Software features"
});

$("#integrate_software").select2({
    selectionAdapter: CustomSelectionAdapter,
    placeholder: "Search for the software",
    minimumInputLength: 3,
    maximumSelectionLength: 10,
    multiple: true,
    ajax: {
        delay: 250,
        url: "/review/findSoftwareFirms",
        dataType: 'json',
        type: 'GET',
        data: function (params) {
            return {'query': params.term};
        },
        processResults: function (data, page) {

            return {
                results: data.items
            };
        },
        cache: true
    },
    escapeMarkup: function (markup) {
        return markup;
    }, // let our custom formatter work
    templateResult: formatRepo,
    templateSelection: formatRepoSelection
});
$("#used_software").select2({
    selectionAdapter: CustomSelectionAdapter,
    placeholder: "Search for the software",
    minimumInputLength: 3,
    maximumSelectionLength: 5,
    multiple: true,
    ajax: {
        delay: 250,
        url: "/review/findSoftwareFirms",
        dataType: 'json',
        type: 'GET',
        data: function (params) {
            return {'query': params.term};
        },
        processResults: function (data, page) {

            return {
                results: data.items
            };
        },
        cache: true
    },
    escapeMarkup: function (markup) {
        return markup;
    }, // let our custom formatter work
    templateResult: formatRepo,
    templateSelection: formatRepoSelection
});

$(document).on('click', '.review-pricing input[type=radio]', function () {
    $(this).parents('ul').find('li').removeClass('checked');
    if ($(this).is(":checked")) {
        $(this).parents('li').addClass('checked');
    }
});
$(document).on('click', 'input[name=is_integrated][type=radio]', function () {
    console.log('here ' + $(this).val());
    $(this).parents('ul').find('li').removeClass('checked');
    if ($(this).is(":checked")) {
        $(this).parents('li').addClass('checked');
        if ($(this).val() == 'yes') {
            $('.integrated-section').removeClass('hide');
            //$('.integrated-section').html('<div class="form-group"><label for="integrate_software" class="required relative">Which software have you integrated with Orderhive?</label><div class="find-software-block"><input type="text" autocomplete="off" placeholder="Search for the Software" id="used_software" maxlength="50" name="q" value="" class="live-firm-input"></div></div>');
            //$('.integrated-section .find-software-block').html('<input type="search" autocomplete="off" placeholder="Search for the Software" id="integrate_software" value="" maxlength="50" name="query" class="live-firm-input">');
            $('.integrated-section .find-software-block').html('<select class="form-select" name="integrate_software[]" multiple  id="integrate_software"></select>');
            $('#integrate_software').rules('add', {"required": true, messages: {required: 'Please select software'}});
            $("#integrate_software").select2({

                selectionAdapter: CustomSelectionAdapter,
                placeholder: "Search for the software",
                minimumInputLength: 3,
                maximumSelectionLength: 10,
                multiple: true,
                ajax: {
                    delay: 250,
                    url: "/review/findSoftwareFirms",
                    dataType: 'json',
                    type: 'GET',
                    data: function (params) {
                        return {'query': params.term};
                    },
                    processResults: function (data, page) {

                        return {
                            results: data.items
                        };
                    },
                    cache: true
                },
                escapeMarkup: function (markup) {
                    return markup;
                }, // let our custom formatter work
                templateResult: formatRepo,
                templateSelection: formatRepoSelection
            });
            $('#integrate_software').on("select2:select", function (e) {
                $("#review-product").valid()
            });

            $('#integrate_software').on("select2:unselect", function (e) {
                $("#review-product").valid()
            });
        } else {
            $('.integrated-section').addClass('hide');
            $('.integrated-section .find-software-block').html('');
        }
    }
});


$(document).on('click', 'input[name=switched_from][type=radio]', function () {
    console.log('here ' + $(this).val());
    $(this).parents('ul').find('li').removeClass('checked');
    if ($(this).is(":checked")) {
        $(this).parents('li').addClass('checked');
        if ($(this).val() == 'yes') {
            $('.switched-section').removeClass('hide');
            $('.switched-section .find-software-block').html('<select class="form-select" name="used_software[]" multiple  id="used_software"></select>');
            $('#used_software').rules('add', {"required": true, messages: {required: 'Please select software'}});
            $("#used_software").select2({
                selectionAdapter: CustomSelectionAdapter,
                placeholder: "Search for the software",
                minimumInputLength: 3,
                maximumSelectionLength: 5,
                multiple: true,
                ajax: {
                    delay: 250,
                    url: "/review/findSoftwareFirms",
                    dataType: 'json',
                    type: 'GET',
                    data: function (params) {
                        return {'query': params.term};
                    },
                    processResults: function (data, page) {

                        return {
                            results: data.items
                        };
                    },
                    cache: true
                },
                escapeMarkup: function (markup) {
                    return markup;
                }, // let our custom formatter work
                templateResult: formatRepo,
                templateSelection: formatRepoSelection
            });
            $('#used_software').on("select2:select", function (e) {
                $("#review-product").valid()
            });

            $('#used_software').on("select2:unselect", function (e) {
                $("#review-product").valid()
            });
        } else {
            $('.switched-section').addClass('hide');
            $('.switched-section .find-software-block').html('');
        }
    }
});

$('select').on("select2:select", function (e) {
    $("#review-product").valid()
});

$('select').on("select2:unselect", function (e) {
    $("#review-product").valid()
});


$("#review-product").validate({
    rules: {
        "category_id[]": {
            required: true,
        },
        "use_in_time": {
            required: true,
            number: true,
            min: 0
        },
        "use_time_format": {
            required: true,
        },
        "frequent_use": {
            required: true,
        },
        "software_pricing": {
            required: true,
        },
        "integrate_software[]": {
            required: true,
        },
        "used_software[]": {
            required: true,
        },
        "is_integrated": {
            required: true,
        },
        "switched_from": {
            required: true,
        },
    },
    errorPlacement: function (error, element) {
        if (element.attr('name') == 'category_id[]') {
            if ($("#category_id:selected").length == 0)
                error.insertAfter('.category_id_block div.select2-container');
        } else if (element.attr('name') == 'integrate_software[]') {
            if ($("#integrate_software:selected").length == 0)
                error.insertAfter('.integrated-section div.select2-container');
        } else if (element.attr('name') == 'used_software[]') {
            if ($("#used_software:selected").length == 0)
                error.insertAfter('.switched-section div.select2-container');
        } else if (element.hasClass('select2-hidden-accessible')) {
            if (element.attr('name') == 'frequent_use')
                error.insertAfter('.frequent_use_block span.select2');
            if (element.attr('name') == 'use_time_format')
                error.insertAfter('.use_time_format_block span.select2');
        } else if (element.attr('name') == 'software_pricing') {
            error.insertAfter('.review-pricing ul');
        } else if (element.attr('name') == 'is_integrated') {
            error.insertAfter('.is_integrated_block ul');
        } else if (element.attr('name') == 'switched_from') {
            error.insertAfter('.switched_from_block ul');
        } else
            error.insertAfter(element);
    },
    messages: {
        "category_id[]": {
            required: "Please select features",
        },
        "integrate_software[]": {
            required: "Please select software",
        },
        "used_software[]": {
            required: "Please select software",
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
/*End Project Details*/
