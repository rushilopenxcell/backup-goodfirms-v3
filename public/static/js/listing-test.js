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
            $('.compare-drawer-compare-button').attr('href', '/compare' + '/' + categorySlug + '/' + productSlug.join('-vs-'));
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
    if ($('.location-filter.open').length === 1 || $('.categories-filter.open').length === 1 || $('.industries-filter.open').length === 1) {
        eleSection.find('input[type="text"]').val('');
        eleSection.find('input[type="text"]').focus();
    }
});

$(document).mouseup(function (e) {
    let container = $('.filter-input');
    // if the target of the click isn't the container nor a descendant of the container
    if (!container.is(e.target) && container.has(e.target).length === 0)
        $('.filter-input').removeClass('open');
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

$(document).on('click', '.visit-website', function(e) {
    let id = $(this).parents('li.firm-wrapper').attr('entity-id');
    $.ajax({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: '/report/visit-website',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            website: $(this).attr('href'),
            id: id,
            type: 'service-listing'
        },
        type: 'POST',
        error: function() {
            return true;
        },
        success: function(msg) {
            return true;
        }
    });
});

$('.show-filter').on('click', function () {
    if ($(".filter-section")[0]) {
        $('.filter-section,.filter-overlay').show();
        $(this).addClass('hide');
        $('.close-filter').removeClass('hide');
    } else {
        $(this).prop('disabled', true);
        $.ajax({
            url : '/service-filter/filterList',
            data: {
                category_id: '1',
                type: 'platform'
            },
            type: 'GET',
            error: function () {
                return true;
            },
            success: function (data) {
                $('.service-filter .container').append(data);
                $('.filter-section').show();
                $('.show-filter').prop('disabled', false);
                if ($(window).width() < 1025) {
                    $('.filter-overlay').show();
                    $('.filter-section').show();
                }
                $('.show-filter').addClass('hide');
                $('.close-filter').removeClass('hide');
            }
        });
    }
});

$(document).on('click', '.listing-tabs a', function () {
    gtag('event', 'Service Listing to Leaders Matrix', {
        'event_category': 'Service Listing to Leaders Matrix',
        'event_label': 'Service Listing to Leaders Matrix'
    });
});
$(document).on('click', '.show-filter', function () {
    gtag('event', 'Service Listing - Filter', {
        'event_category': 'Service Listing - Filter',
        'event_label': 'Service Listing - Filter'
    });
});
$(document).on('click', '.firm-wrapper a.firm-logo.visit-profile', function () {
    gtag('event', 'Service Listing - Logo To Profile', {
        'event_category': 'Service Listing - Company Logo',
        'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
    });
});
$(document).on('click', '.firm-wrapper a.firm-logo.visit-website', function () {
    gtag('event', 'Service Listing - Logo To Website', {
        'event_category': 'Service Listing - Company Logo',
        'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
    });
});
$(document).on('click', '.firm-wrapper h3 a.visit-website', function () {
    gtag('event', 'Service Listing - Company Name To Website', {
        'event_category': 'Service Listing - Company Name',
        'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
    });
});
$(document).on('click', '.firm-wrapper H3 a.visit-profile', function () {
    gtag('event', 'Service Listing - Company Name To Profile', {
        'event_category': 'Service Listing - Company Name',
        'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
    });
});
$(document).on('click', '.firm-wrapper a.profile-link', function () {
    gtag('event', 'Service Listing - Company Read More', {
        'event_category': 'Service Listing - Company Read More',
        'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
    });
});
$(document).on('click', '.firm-wrapper a.web-url', function () {
    gtag('event', 'Service Listing - Visit Website', {
        'event_category': 'Service Listing - Visit Website',
        'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
    });
});
$(document).on('click', '.firm-wrapper .review-link-wrapper a', function () {
    gtag('event', 'Service Listing - Company Reviews', {
        'event_category': 'Service Listing - Company Reviews',
        'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
    });
});
$(document).on('click', '.firm-wrapper .firm-top-review a', function () {
    gtag('event', 'Service Listing - Add First Review', {
        'event_category': 'Service Listing - Add First Review',
        'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
    });
});
$(document).on('click', '.cta-wrapper a', function () {
    gtag('event', 'Service Listing - Get a Shortlist', {
        'event_category': 'Service Listing - Get a Shortlist',
        'event_label': 'Service Listing - Get a Shortlist'
    });
});
$(document).on('click', '.provider-helper a', function () {
    gtag('event', 'Service Listing - Get a Shortlist Bottom', {
        'event_category': 'Service Listing - Get a Shortlist Bottom',
        'event_label': 'Service Listing - Get a Shortlist Bottom'
    });
});
$(document).on('click', '#listingCta a', function () {
    gtag('event', 'Service Listing - Get a Shortlist SlideBar', {
        'event_category': 'Service Listing - Get a Shortlist SlideBar',
        'event_label': 'Service Listing - Get a Shortlist SlideBar'
    });
});
$(document).on('click', '.pagination a', function () {
    gtag('event', 'Service Listing - Pagination', {
        'event_category': 'Service Listing - Pagination',
        'event_label': 'Service Listing - Pagination'
    });
});
$(document).on('click', '.related-services-list a', function () {
    gtag('event', 'Service Listing - Related Pages', {
        'event_category': 'Service Listing - Related Pages',
        'event_label': $(this).text()
    });
});
let scrollCount = 0;
$(window).scroll(function() {
    if($('.pagination-wrapper').length) {
        var hT = $('.pagination-wrapper').offset().top,
            hH = $('.pagination-wrapper').outerHeight(),
            wH = $(window).height(),
            wS = $(this).scrollTop();
        if (wS > (hT+hH-wH) && scrollCount == 0){
            gtag('event', 'Service Listing - Scroll Upto BG', {
                'event_category': 'Service Listing - Scroll Upto BG',
                'event_label': 'Service Listing - Scroll Upto BG'
            });;
            scrollCount = 1;
        }
    }
});

$(window).on("scroll.detectScrollToRequiredPosition", (t = .60 * $(document).height(),
        function () {
            $(this).scrollTop() >= t && (function () {
                let t = "slideInListingCtaSeen";
                if (!sessionStorage.getItem(t)) {
                    $('main.directory').append('<div class="call-to-action-slide" id="listingCta"><button type="button" class="close-slide" aria-label="listing cta close button"><span class="icon-bar"></span><span class="icon-bar"></span></button><h4>Can\'t find what you are looking for?</h4><p>Get a personalized list <br>of the best-fit companies <br>that match your requirements.</p><p class="cta-spe-p"></p><a class="cta-link" href="' + COMPANY_RECOMMENDATION_ACTION + '">Get a Personalized Shortlist</a><div class="cta-graphics"></div></div>');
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
