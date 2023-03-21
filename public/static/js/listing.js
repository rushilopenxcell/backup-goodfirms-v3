function  inlineFilter(input) {
    var filter, ul, li, a, i, txtValue;
    //input = document.getElementById("location-filter");
    filter = input.value.toUpperCase();
    ul = $(input).parents('ul');
    li = ul.find('li');
    for (i = 0; i < li.length; i++) {
        if( li[i].getElementsByTagName("label").length ) {
            a = li[i].getElementsByTagName("label")[0];
            txtValue = a.textContent || a.innerText;
            if (txtValue.toUpperCase().indexOf(filter) > -1) {
                li[i].style.display = "";
            } else {
                li[i].style.display = "none";
            }
        }
    }
}

function generateFilterUrl() {

    let url = window.location.href.split('?')[0];
    let sortBy = $('.filter-head-sort-by ul li>a.active, .sort-by-filter ul li>a.active').attr('data-sort');
    let flag = false;

    if (sortBy !== 'any' && sortBy !== 'relevance') {
        url = url + '?' + 'sort_by=' + sortBy;
        flag = true;
    }

    $("#filter .filter-input-elements input:checkbox:checked, #filter .filter-input-elements input:radio:checked").each(function () {

        if (!flag) {

            if ($(this).val() !== 'all') {
                url = url + "?" + encodeURI($(this).attr('name')) + "=" + $(this).val();
                flag = true;
            }
        } else {
            if ($(this).val() !== 'all')
                url = url + "&" + encodeURI($(this).attr('name')) + "=" + $(this).val();
        }
    });

    window.location = url;
}

function updateCompareUrl() {

    let checkedCheckboxes = $( '.software-firm .addToCompareContainer input[type=checkbox]:checked' );

    if( checkedCheckboxes.length >= 2 ) {

        let categorySlug = $('.compare-bottom-tray').data('slug');
        let productSlug = $( '.software-firm .addToCompareContainer label input[type=checkbox]:checked:lt(3)' ).map( function() {
            return $(this).parents( '.software-firm' ).attr( 'entity-slug' );
        }).get();

        if( !$.isEmptyObject( productSlug ) )
            $('.compare-drawer-compare-button').attr('href', 'compare' + '/' + categorySlug + '/' + productSlug.join('-vs-'));
        else
            $( '.compare-drawer-compare-button' ).attr( 'href', 'javascript:;' );
    } else
        $( '.compare-drawer-compare-button' ).attr( 'href', 'javascript:;' );
}

function updateCompareTray() {

    $( '.compare-drawer-compare-button' ).attr( 'href', 'javascript:;' );
    $( '.compare-drawer-thumbnail-row .compare-drawer-thumbnail-column' ).removeClass( 'filled' ).html( '' );

    $( '.software-firm .addToCompareContainer label input[type=checkbox]:checked:lt(3)' ).each( function() {
        let thumbnailTemplate = $( '<button class="compare-drawer-thumbnail-remove-button"><i class="thumbnail-remove-icon"></i></button><div class="compare-drawer-logo-wrapper"><img class="compare-drawer-logo-image" src="http://assets.goodfirms.co/assets/img/goodfirms-loader-logo.svg"></div>' );
        let product = $(this).parents( '.software-firm' );

        $( thumbnailTemplate ).find( '.compare-drawer-logo-image' ).attr( 'src', $( product ).find( '.firm-logo img' ).attr( 'src' ) ?? $( product ).find( '.firm-logo img' ).data('src') );

        $( '.compare-drawer-thumbnail-column:not(.filled):first' ).html( thumbnailTemplate ).addClass( 'filled' ).attr( 'product-id', $( product ).attr( 'entity-id' ) );
    });

    updateCompareUrl();
}

function validURL(str) {
    let pattern = new RegExp('^(https?:\\/\\/)?'+ // protocol
        '((([a-z\\d]([a-z\\d-]*[a-z\\d])*)\\.)+[a-z]{2,}|'+ // domain name
        '((\\d{1,3}\\.){3}\\d{1,3}))'+ // OR ip (v4) address
        '(\\:\\d+)?(\\/[-a-z\\d%_.~+]*)*'+ // port and path
        '(\\?[;&a-z\\d%_.~+=-]*)?'+ // query string
        '(\\#[-a-z\\d_]*)?$','i'); // fragment locator
    return !!pattern.test(str);
}

function categoryResult(content) {
    let html = '';
    for (let i = 0; i < content.data.length; ++i) {
        let hit = content.data[i];
        let highlightResult = hit['_highlightResult'];
        let activeClass = '';
        if (i == 0)
            activeClass = 'active';
        html += "<div class='searched-item " + activeClass + " ' >";
        html += "<span class=\"searched-item-name\">" + highlightResult.name.value + "</span>";
        html += "<ipnut type='hidden' class='category-search' data-id='" + hit.id + "' data-url='" + $.trim(hit.link) + "' />";
        html += "</div>";
    }
    $('.location-results').removeClass('hide');
    $('.location-results').html(html);

}

$(".nofollow a").each(function() {
    if(validURL($(this).attr('href')))
    {
        let href = new URL( $(this).attr('href') ).hostname;
        if(href)
        {
            if (href.indexOf("goodfirms.co") < 0)
                $(this).attr("rel","nofollow");
        }
    }
});

$(window).resize(function () {
    if ($(window).width() < 1025) {
        if($('.show-filter').hasClass('hide'))
            $('.filter-section').removeAttr("style");
        $('.filter-overlay').hide();
    }
}).resize();

$(document).on('click', '.show-filter', function () {
    $('.filter-section,.filter-overlay').show();
    $(this).addClass('hide');
    $('.close-filter').removeClass('hide');
});

$(document).on('click', '.close-filter', function () {
    $('.filter-section, .filter-overlay').hide();
    $(this).addClass('hide');
    $('.show-filter').removeClass('hide');
});

$(document).on('click', '.back-filter', function () {
    $('.filter-section, .filter-overlay').hide();
});

$(document).on('click', '.filter-selection', function () {
    let eleSection = $(this).parents(".filter-input");
    eleSection.toggleClass('open');
    $(".filter-input").not(eleSection).removeClass('open');
    if ($('.categories-filter.open').length === 1 || $('.industries-filter.open').length === 1) {
        eleSection.find('input[type="text"]').val('');
        eleSection.find('input[type="text"]').focus();
    }
});

/* location Search */
let inputLocation = $('.live-location-search');
let activeLocationSelection = '';
let ajaxLiveLocationRevReq = 'ToCancelLocationReq';
$(document).on('keyup', '.live-location-search', function (e) {
    let term = $(this).val().trim();
    if (e.keyCode == 40) {
        // 38-up, 40-down
        if (activeLocationSelection === "")
            activeLocationSelection = 0;
        else if ((activeLocationSelection + 1) < $('.location-results .searched-item').length)
            activeLocationSelection++;

        $('.location-results .searched-item').removeClass('active');
        $('.location-results .searched-item:eq(' + activeLocationSelection + ')').addClass('active');
        return false;
    } else if (e.keyCode == 38) {
        if (activeLocationSelection === "")
            activeLocationSelection = 0;
        else if (activeLocationSelection > 0)
            activeLocationSelection--;

        $('.location-results .searched-item').removeClass('active');
        $('.location-results .searched-item:eq(' + activeLocationSelection + ')').addClass('active');
        return false;
    } else if (e.keyCode == 27) {
        if ($('.location-results .searched-item.active').length) {
            setBannerLocationSearchURL();
        }
        return false;
    } else if (e.keyCode == 13) {
        if ($('.location-results').hasClass('hide')) {
            redirectBannerSearchPage();
        } else {
            setBannerLocationSearchURL();
            return false;
        }
    } else {
        activeLocationSelection = 0;
        $('.live-location-search').removeAttr('data-url');
        let menuId = $('.live-category-search').attr('data-id');
        if (term != '' && menuId) {
            $('.location-action-button').addClass('spin').removeClass('close');
            ajaxLiveLocationRevReq = $.ajax({
                url: DEFAULT_SEARCH_LOCATION_ACTION,
                type: 'GET',
                dataType: 'JSON',
                data: {query: inputLocation.val(), id: menuId},
                beforeSend: function () {
                    if (ajaxLiveLocationRevReq != 'ToCancelPrevReq' && ajaxLiveLocationRevReq.readyState < 3)
                        ajaxLiveLocationRevReq.abort();
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    if (thrownError == 'abort' || thrownError == 'undefined')
                        return;

                    ajaxLiveLocationRevReq.abort();
                },
                success: function (response) {
                    if (term != $('.live-location-search').val().trim())
                        return;

                    if (response != 'null' && response != null) {
                        let data = response;
                        $('.location-action-button').addClass('close').removeClass('spin');
                        if ((data.category.total_records == 0)) {
                            $('.location-results').html('<label class="select-service">No matching results</label>');
                        } else {
                            $('.location-results').removeClass('hide');
                            categoryResult(data.category, 'location');
                        }
                    }
                }
            });
        } else {
            $('.location-results').html('');
            popularLocation();
            $('.location-action-button').removeClass('close').removeClass('spin');
        }
    }
});
/* End of location Search */


$(document).mouseup(function (e) {
    let container = $(".filter-input:not(.location-filter)");
    // if the target of the click isn't the container nor a descendant of the container
    if (!container.is(e.target) && container.has(e.target).length === 0)
        $(".filter-input").removeClass('open');
});

$(document).on('change', '.filter-input input[type=checkbox]', function () {
    if ($(this).is(":checked"))
        $(this).parents('label').addClass('checked');
    else
        $(this).parents('label').removeClass('checked');

    let parent = $(this).parents(".filter-input");
    let checkCount = parent.find("input[type='checkbox']:checked").length;
    if (checkCount === 1) {
        parent.find(".filter-selected").html(parent.find("input[type='checkbox']:checked").attr('data_name'));
        parent.find(".filter-selection").addClass('selected');
    } else if (checkCount === 0) {
        parent.find(".filter-selected").html("");
        parent.find(".filter-selection").removeClass('selected');
    } else {
        parent.find(".filter-selected").html(checkCount + ' Selected');
        parent.find(".filter-selection").addClass('selected');
    }
});

$(document).on('change', '.filter-input input[type=radio]', function () {
    $(this).parents(".filter-input").find('label').removeClass('checked');
    if ($(this).is(":checked"))
        $(this).parents('label').addClass('checked');

    let parent = $(this).parents(".filter-input");
    let checkCount = parent.find("input[type='radio'][data_name!='All Companies']:checked").length;
    if (checkCount === 1) {
        parent.find(".filter-selected").html(parent.find("input[type='radio']:checked").attr('data_name'));
        parent.find(".filter-selection").addClass('selected');
    } else if (checkCount === 0) {
        parent.find(".filter-selection").removeClass('selected');
    } else {
        parent.find(".filter-selected").html(checkCount + ' Selected');
        parent.find(".filter-selection").addClass('selected');
    }
});

$(document).on('click', '.read-more-intro', function () {
    $('.introduction-text').removeClass('mini-content');
    $(this).html('Read less <svg width="10px" height="6px" viewBox="0 0 10 6" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><g id="Page-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd" stroke-linecap="round" stroke-linejoin="round"><polyline id="up-arrow" stroke="#3A7AF3" stroke-width="2" transform="translate(5.000000, 3.000000) scale(1, -1) translate(-5.000000, -3.000000) " points="9 1 5 5 1 1"></polyline></g></svg>');
    $(this).addClass('read-less-intro').removeClass('read-more-intro');
});

$(document).on('click', '.read-less-intro', function () {
    $('.introduction-text').addClass('mini-content');
    $(this).html('Read more <svg width="10px" height="6px" viewBox="0 0 10 6" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><g id="Page-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd" stroke-linecap="round" stroke-linejoin="round"><polyline id="down-arrow" stroke="#3A7AF3" stroke-width="2" points="9 1 5 5 1 1"/></g></svg>');
    $(this).addClass('read-more-intro').removeClass('read-less-intro');
});

$(document).on('click', '.more-inputs.show-less', function () {
    $('.filter-selection-results .selected-input').removeClass('hide');
    $(this).html('show less').removeClass('show-less').addClass('show-more');
});

$(document).on('click', '.more-inputs.show-more', function () {
    let selectedFilters = $('.filter-selection-results .selected-input');
    selectedFilters.slice(4).addClass('hide');
    $(this).html('<span>+' + (selectedFilters.length - 4) + '</span> more').removeClass('show-more').addClass('show-less');
});

$(document).on('click', '.selected-input', function () {

    let redirectUrl = $(this).data('url');
    $(this).remove();
    let selectedFilters = $('.filter-selection-results .selected-input');
    if (selectedFilters.length > 4) {

        selectedFilters.slice(4).addClass('hide');
        $('.filter-selection-results .more-inputs').html('<span>+' + (selectedFilters.length - 4) + '</span> more').toggleClass('show-more').toggleClass('show-less');
    } else {

        selectedFilters.removeClass('hide');
        $('.filter-selection-results .more-inputs').addClass('hide').html('');
    }

    window.location.href = redirectUrl;
});

$(document).on('click', '#filter .filter-input-action .apply-filter-action', function () {
    generateFilterUrl();
});

$(document).on('click','.filter-head-sort-by ul li>a, .sort-by-filter ul li>a',function() {
    if($(this).hasClass('active'))
        return false
    else {

        $('.sort-by-filter .filter-input .filter-selection .sort-by-label, .filter-head-sort-by .filter-input .filter-selection .sort-by-label').text( $(this).text() );
        $('.filter-head-sort-by ul li>a.mob_sort, .sort-by-filter ul li>a.mob_sort').removeClass('active');
        $(".filter-head-sort-by ul li>a.mob_sort[data-sort='"+ $(this).data('sort') +"'], .sort-by-filter ul li>a.mob_sort[data-sort='"+ $(this).data('sort') +"']").addClass('active');
        $(this).parents(".filter-input").toggleClass('open');
        generateFilterUrl();
    }
});

$(document).on( 'change', '.addToCompareContainer label input[type=checkbox]', function() {

    let checkedCheckboxes = $( '.addToCompareContainer label input[type=checkbox]:checked' );

    if( $(this).is( ':checked' ) )
        $(this).parents( 'label' ).addClass( 'checked' );
    else
        $(this).parents( 'label' ).removeClass( 'checked' );

    if( checkedCheckboxes.length >= 3 ) {

        $( '.addToCompareContainer label input[type=checkbox]:not(:checked)' ).each( function() {

            $(this).attr( 'disabled', 'disabled' );
            $(this).parents( 'label' ).attr( 'disabled', 'disabled' );
        });
    } else {

        $( '.addToCompareContainer label input[type=checkbox]:not(:checked)' ).each( function() {

            $(this).removeAttr( 'disabled' );
            $(this).parents( 'label' ).removeAttr( 'disabled' );
        });
    }

    if( checkedCheckboxes.length >= 2 )
        $( '.compare-drawer-compare-button' ).removeClass( 'hide' );
    else
        $( '.compare-drawer-compare-button' ).addClass( 'hide' );

    updateCompareTray();

    if( checkedCheckboxes.length > 0 )
        $( '.compare-bottom-tray .compare-drawer' ).removeClass( 'hide-compare-drawer' ).addClass( 'show-compare-drawer' );
    else
        $( '.compare-bottom-tray .compare-drawer' ).removeClass( 'show-compare-drawer' ).addClass( 'hide-compare-drawer' );
});

$(document).on( 'click', '.compare-drawer-thumbnail-remove-button', function() {

    let productId = $(this).parents( '.compare-drawer-thumbnail-column' ).attr( 'product-id' );

    $( '.software-firm[entity-id="' + productId + '"]' ).find( '.addToCompareContainer label' ).removeClass( 'checked' );
    $( '.software-firm[entity-id="' + productId + '"]' ).find( '.addToCompareContainer label input[type=checkbox]' ).prop( 'checked', false ).change();
});

$(document).on( 'click', '.compare-drawer-remove-button', function() {

    $( '.compare-bottom-tray .compare-drawer' ).removeClass( 'show-compare-drawer' ).addClass( 'hide-compare-drawer' );

    $( '.software-firm .addToCompareContainer label input[type=checkbox]' ).each( function() {

        $(this).prop( 'checked', false ).removeAttr( 'disabled' );
        $(this).parents( 'label' ).removeClass( 'checked' ).removeAttr( 'disabled' );
    });

    $( '.compare-drawer-compare-button' ).attr( 'href', 'javascript:;' ).addClass( 'hide' );
    $('.compare-drawer-thumbnail-row .compare-drawer-thumbnail-column').removeClass( 'filled' ).removeAttr( 'product-id' ).html( '' );
});

$(document).on( 'click', '.compare-drawer-compare-button', function() {


    $( '.software-firm .addToCompareContainer label input[type=checkbox]' ).each( function() {

        $(this).prop( 'checked', false ).removeAttr( 'disabled' );
        $(this).parents( 'label' ).removeClass( 'checked' ).removeAttr( 'disabled' );
    });
});

$(window).on("scroll.detectScrollToRequiredPosition", (t = .25 * $(document).height(),
        function () {
            $(this).scrollTop() >= t && (function () {
                let t = "slideInListingCtaSeen";
                if (!sessionStorage.getItem(t)) {
                    let i = $("#listingCta");
                    i.addClass("show"),
                        sessionStorage.setItem(t, "true");
                    i.on("click", ".close-slide", (function () {
                            i.addClass("out"),
                                setTimeout((function () {
                                        i.hide()
                                    }
                                ), 2000)
                        }
                    ))
                }
            }(),
                $(window).off("scroll.detectScrollToRequiredPosition"))
        }
));

$(document).on('click', '.title-visit-website', function () {
    gtag('event', 'Visit Software Website - Software title', {
        'event_category': 'Software List - Visit Website',
        'event_label': $(this).parents('.software-firm').attr('entity-name')
    });
});

$(document).on('click', '.title-visit-profile', function () {
    gtag('event', 'Software Detail View - Software title', {
        'event_category': 'Software List - Detail',
        'event_label': $(this).parents('.software-firm').attr('entity-name')
    });
});

$(document).on('click', '.software-firm .visit-website', function () {
    gtag('event', 'Visit Software Website - Go To Website', {
        'event_category': 'Software List - Visit Website',
        'event_label': $(this).parents('.software-firm').attr('entity-name')
    });
});

$(document).on('click', '.review-visit-profile', function () {
    gtag('event', 'Software Detail View - Total Review', {
        'event_category': 'Software List - Detail',
        'event_label': $(this).parents('.software-firm').attr('entity-name')
    });
});

$(document).on('click', '.profile-link', function () {
    gtag('event', 'Software Detail View - Read More', {
        'event_category': 'Software List - Detail',
        'event_label': $(this).parents('.software-firm').attr('entity-name')
    });
});
