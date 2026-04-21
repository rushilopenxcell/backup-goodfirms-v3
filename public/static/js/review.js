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

function softwareResult(content) {
    let html = '';
    if (content.data.length == 0) {
        $('.software-firm-result').html('');
        $('.software-firm-result').addClass('hide');
    } else {
        $('.live-firm-result').removeClass('hide');
        for (let i = 0; i < content.data.length; ++i) {
            let hit = content.data[i];
            let pic = '';
            if (hit.logo != '')
                pic = 'https://assets.goodfirms.co/software/medium/' + hit.logo;

            html += "<div class='firm-division' firmId='" + hit._id + "'>";
            html += "<div class='firm-logo'><img alt='" + hit.name + "' src='" + pic + "'  /></div>";
            html += "<div class='firm-information'><h3>" + hit.name + "</h3><div class='firm-type'>Software</div></div>";
            html += "</div>";
        }
        $('.software-firm-result').removeClass('hide');
        $('.software-firm-result').html(html);
    }
}

function companyResult(content) {
    let html = '';
    if (content.data.length == 0) {
        $('.company-firm-result').html('');
        $('.company-firm-result').addClass('hide');
    } else {
        $('.live-firm-result').removeClass('hide');
        for (let i = 0; i < content.data.length; ++i) {
            let hit = content.data[i];
            let pic = '';
            if (hit.company_pic != '')
                pic = 'https://assets.goodfirms.co/services/medium/' + hit.company_pic;

            html += "<div class='firm-division' firmId='" + hit.objectID + "'>";
            html += "<div class='firm-logo'><img alt='" + hit.company_name + "' src='" + pic + "'  /></div>";
            html += "<div class='firm-information'><h3>" + hit.company_name + "</h3><div class='firm-type'>Company</div></div>";
            html += "</div>";
        }
        $('.company-firm-result').removeClass('hide');
        $('.company-firm-result').html(html);
    }
}

function hideFirmResult() {
    $('.live-firm-result').addClass('hide');
    $('.company-firm-result').html('');
    $('.software-firm-result').html('');
}

let selectedItem = '';
let ajaxRevReq = 'ToCancelAjaxRequest';
let liveField = $('.live-firm-input');

$(document).on('keyup', '.live-firm-input', function (e) {
    let term = $(this).val();
    if (e.keyCode == 40) {
        // 38-up, 40-down
        if (selectedItem === "") {
            selectedItem = 0;
        } else if ((selectedItem + 1) < $('.live-firm-result .firm-division').length) {
            selectedItem++;
        }
        $('.live-firm-result .firm-division').removeClass('active');
        $('.live-firm-result .firm-division:eq(' + selectedItem + ')').addClass('active');
        $('.live-firm-input').val($('.live-firm-result .firm-division:eq(' + selectedItem + ') h3').text());
        return false;
    } else if (e.keyCode == 38) {
        if (selectedItem === "") {
            selectedItem = 0;
        } else if (selectedItem > 0) {
            selectedItem--;
        }
        $('.live-firm-result .firm-division').removeClass('active');
        $('.live-firm-result .firm-division:eq(' + selectedItem + ')').addClass('active');
        $('.live-firm-input').val($('.live-firm-result .firm-division:eq(' + selectedItem + ') h3').text());
        return false;
    } else if (e.keyCode == 27) {
        $('.company-firm-result').html('');
        $('.software-firm-result').html('');
        $('.live-firm-result').addClass('hide');
        $(this).val('');
        return false;
    } else if (e.keyCode == 13) {
        if ($('.live-firm-result .firm-division').length > 0) {
            if (selectedItem === "") {
                selectedItem = 0;
            }
            let id = $('.live-firm-result .firm-division:eq(' + selectedItem + ')').attr('firmId');
            window.location.href = "/review/" + id;
        }
    } else {
        if (liveField.val() != '') {
            //$('.algoliacompanysearch label.error').remove();
            if (term.length < 3) {
                return; //You can always alter this condition to a better one that suits you.
            }
            ajaxRevReq = $.ajax({
                url: "/review/find/business",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: 'GET',
                data: {search: term},
                dataType: 'JSON',
                beforeSend: function () {
                    if (ajaxRevReq != 'ToCancelPrevReq' && ajaxRevReq.readyState < 3) {
                        ajaxRevReq.abort();
                    }
                },
                success: function (jsonResponse) {

                    if (term != $('.live-firm-input').val().trim())
                        return;

                    if (jsonResponse != 'null' && jsonResponse != null) {

                        let data = jsonResponse;
                        if ((data.companies.total_records == 0) && (data.software.total_records == 0)) {
                            $('.empty-search-result').removeClass('hide');
                            $('.company-firm-result').addClass('hide');
                            $('.software-firm-result').addClass('hide');
                            $('.live-firm-result').removeClass('hide');
                        } else {
                            $('.firm-error').addClass('hide');
                            $('.empty-search-result').addClass('hide');
                            companyResult(data.companies);
                            softwareResult(data.software);
                        }
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    if (thrownError == 'abort' || thrownError == 'undefined')
                        return;
                    ajaxRevReq.abort();
                }
            }); //end ajaxRevReq
        } else {
            hideFirmResult();
        }
    }
});
$(document).mouseup(function (e) {
    let container = $(".review-form");
    // if the target of the click isn't the container nor a descendant of the container
    if (!container.is(e.target) && container.has(e.target).length === 0) {
        $('.live-firm-result').addClass('hide');
    }
});
$('.live-firm-input').on('click', function () {
    if ($('.live-firm-result .firm-division').length > 0)
        $('.live-firm-result').removeClass('hide');
});

$('.live-firm-input').on('blur', function () {
    if ($('.live-firm-result .firm-division').length > 0)
        $('.live-firm-result').removeClass('hide');
});

$(document).on('click', '.firm-division', function () {
    window.location.href = "/review/" + $(this).attr('firmId');
});
$(document).on('click', '.go-to-review', function () {
    if ($('#firm-review-link').length == 0 && $('.live-firm-input').length == 1) {
        $('.live-firm-input').focus();
        $('.firm-error').removeClass('hide');
    } else if ($('#firm-review-link').length == 1 && $('#firm-review-link').val() != '') {
        window.location.href = $('#firm-review-link').val();
    }
});
