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

function countChar(val, ele, count) {
    let len = val.value.length;
    if (len <= count) {
        $(ele).text(len);
    }
}

$('select').select2();
$('select#industry_id').select2({
    width: 'element',
    placeholder: "Select industry"
});
$('select#cost').select2({
    minimumResultsForSearch: -1,
    placeholder: "Select your project cost"
});
$('select#project_status').select2({
    minimumResultsForSearch: -1,
    placeholder: "Select project status"
});
countChar(document.getElementById('project_name'), '#project_name_count', 60);
countChar(document.getElementById('project_summary'), '#project_summary_count', 1000);

$('select').on("select2:select", function (e) {
    $("#review-product").valid()
});

$('select').on("select2:unselect", function (e) {
    $("#review-product").valid()
});


$("#review-product").validate({
    rules: {
        "project_name": {
            required: true,
            maxlength: 60,
        },
        "cost": {
            required: true,
        },
        "industry_id": {
            required: true,
        },
        "project_status": {
            required: true,
        },
        "project_summary": {
            maxlength: 1000
        }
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
        "project_name": {
            required: "Please write project name",
            maxlength: "Please enter max. 60 characters",
        },
        "cost": {
            required: "Please select cost of project",
        },
        "industry_id": {
            required: "Please select industry",
        },
        "project_status": {
            required: "Please select project status",
        },
        "project_summary": {
            maxlength: "Please enter max. 1000 characters",
        },
    }
});
/*End Project Details*/
