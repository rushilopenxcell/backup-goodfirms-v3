let isTyped = false;

function popularCategory() {
    $('.category-results').removeClass('hide');
    if (!$.trim($('.category-results').html())) {
        $('.category-results').html('<label class="popular-categories">POPULAR CATEGORIES</label>\n' +
            '                                <div class="searched-item active">\n' +
            '                                    <span class="searched-item-name">Mobile App Development</span>\n' +
            '                                    <ipnut type="hidden" class="category-search" data-id="49" data-url="/directory/platform/app-development"/>\n' +
            '                                </div>\n' +
            '                                <div class="searched-item">\n' +
            '                                    <span class="searched-item-name">Web Development</span>\n' +
            '                                    <ipnut type="hidden" class="category-search" data-id="109" data-url="/directory/cms/top-website-development-companies"/>\n' +
            '                                </div>\n' +
            '                                <div class="searched-item">\n' +
            '                                    <span class="searched-item-name">Software Development</span>\n' +
            '                                    <ipnut type="hidden" class="category-search" data-id="52" data-url="/directory/languages/top-software-development-companies"/>\n' +
            '                                </div>\n' +
            '                                <div class="searched-item">\n' +
            '                                    <span class="searched-item-name">E-commerce Development</span>\n' +
            '                                    <ipnut type="hidden" class="category-search" data-id="112" data-url="/ecommerce-development-companies"/>\n' +
            '                                </div>\n' +
            '                                <div class="searched-item">\n' +
            '                                    <span class="searched-item-name">Digital Marketing</span>\n' +
            '                                    <ipnut type="hidden" class="category-search" data-id="121" data-url="/directory/marketing-services/top-digital-marketing-companies"/>\n' +
            '                                </div>\n' +
            '                                <div class="searched-item">\n' +
            '                                    <span class="searched-item-name">Web Designing (UI/UX)</span>\n' +
            '                                    <ipnut type="hidden" class="category-search" data-id="127" data-url="/directory/platforms/top-web-design-companies"/>\n' +
            '                                </div>\n' +
            '                                <div class="searched-item">\n' +
            '                                    <span class="searched-item-name">IT Services</span>\n' +
            '                                    <ipnut type="hidden" class="category-search" data-id="1416" data-url="/it-services"/>\n' +
            '                                </div>');
    }
}

function popularLocation() {
    $('.location-results').removeClass('hide');
    if ($('.live-category-search').val() == '')
        $('.location-results').html('<label class="select-service">Select a service first</label>');
    else {
        if (!$.trim($('.location-results').html()))
            $('.location-results').html('<div class="searched-item"><span class="searched-item-name">All Locations</span></div>');
    }
}

function clearLocation() {
    $('.live-location-search').removeAttr('data-id');
    $('.live-location-search').removeAttr('data-url');
    $('.live-location-search').val('');
    $('.location-results').html('');
    $('.location-action-button').removeClass('close');
}

function redirectBannerSearchPage() {
    let action = $('.banner-search-form').attr('data-action');
    action && (window.location.href = action);
}

function setBannerSearchURL() {
    if (isTyped == true) {
        let dataId = $('.category-results .searched-item.active').find('.category-search').attr('data-id');
        let dataUrl = $('.category-results .searched-item.active').find('.category-search').attr('data-url');
        $('.live-category-search').val($('.category-results .searched-item.active').find('.searched-item-name').text().trim());
        $('.live-category-search').attr('data-id', dataId);
        $('.live-category-search').attr('data-url', dataUrl);
        $('form.banner-search-form').attr('data-action', dataUrl);
        $('.category-action-button').addClass('close').removeClass('spin');
    }
    $('.category-results').addClass('hide');
}

function setBannerLocationSearchURL() {
    let dataId = $('.location-results .searched-item.active').find('.category-search').attr('data-id');
    let dataUrl = $('.location-results .searched-item.active').find('.category-search').attr('data-url');
    $('.live-location-search').val($('.location-results .searched-item.active').find('.searched-item-name').text().trim());
    $('.live-location-search').attr('data-id', dataId);
    $('.live-location-search').attr('data-url', dataUrl);
    $('form.banner-search-form').attr('data-action', dataUrl);
    $('.location-results').addClass('hide');
    $('.location-action-button').removeClass('spin');
}

function categoryResult(content, type = '') {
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
    if (type == 'location') {
        $('.location-results').removeClass('hide');
        $('.location-results').html(html);
    } else {
        $('.category-results').removeClass('hide');
        $('.category-results').html(html);
    }
}

$(document).mouseup(function (e) {

    let container = $(".service-search-wrapper");
    // if the target of the click isn't the container nor a descendant of the container

    if (!container.is(e.target) && container.has(e.target).length === 0) {
        $('.category-results').addClass('hide');
    }

    container = $(".location-search-wrapper");
    // if the target of the click isn't the container nor a descendant of the container
    if (!container.is(e.target) && container.has(e.target).length === 0) {
        $('.location-results').addClass('hide');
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
        $('.live-location-search').removeAttr('data-id');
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
                            $('.location-results').html('<label class="select-service">No matching results</label><div class="searched-item active"><span class="searched-item-name">All Locations</span></div>');
                        } else {
                            $('.location-results').removeClass('hide');
                            categoryResult(data.category, 'location');
                            $('.location-results').append('<div class="searched-item"><span class="searched-item-name">All Locations</span></div>');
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

$(".live-location-search").click(function () {
    if ($('.category-results .searched-item.active').length) {
        if (!$(this).val())
            setBannerSearchURL();
    }
    popularLocation();
});
$(document).on("click", ".location-action-button.close", function () {
    let dataUrl = $('.live-category-search').attr('data-url');
    $('form.banner-search-form').attr('data-action', dataUrl);
    $('.live-location-search').removeAttr('data-id');
    $('.live-location-search').removeAttr('data-url');
    $('.live-location-search').val('');
    $('.location-results').html('');
    $(this).removeClass('close');
});


/* Category Search */
let inputCategory = $('.live-category-search');
let activeCategorySelection = 0;
let ajaxLiveCateRevReq = 'ToCancelCategoryReq';
$(document).on('keyup', '.live-category-search', function (e) {
    let term = $(this).val().trim();
    if (e.keyCode == 40) {
        // 38-up, 40-down
        if (activeCategorySelection === "")
            activeCategorySelection = 0;
        else if ((activeCategorySelection + 1) < $('.category-results .searched-item').length)
            activeCategorySelection++;

        $('.category-results .searched-item').removeClass('active');
        $('.category-results .searched-item:eq(' + activeCategorySelection + ')').addClass('active');
        return false;
    } else if (e.keyCode == 38) {
        if (activeCategorySelection === "")
            activeCategorySelection = 0;
        else if (activeCategorySelection > 0)
            activeCategorySelection--;

        $('.category-results .searched-item').removeClass('active');
        $('.category-results .searched-item:eq(' + activeCategorySelection + ')').addClass('active');
        return false;
    } else if (e.keyCode == 27) {
        if ($('.category-results .searched-item.active').length) {
            setBannerSearchURL();
        }
        return false;
    } else if (e.keyCode == 13) {
        if ($('.category-results').hasClass('hide')) {
            redirectBannerSearchPage();
        } else {
            if (activeCategorySelection > 0)
                isTyped = true;
            clearLocation();
            setBannerSearchURL();
            return false;
        }
    } else {
        activeCategorySelection = 0;
        $('.live-category-search').removeAttr('data-id');
        $('.live-category-search').removeAttr('data-url');
        $('.banner-search-form').removeAttr('data-action');
        $('.live-location-search').removeAttr('data-id');
        $('.live-location-search').removeAttr('data-url');
        $('.live-location-search').val('');

        if (term != '' && term.length > 1) {
            $('.service-search-wrapper').find('label.error').remove();
            $('.category-action-button').addClass('spin').removeClass('close');
            isTyped = true;
            ajaxLiveCateRevReq = $.ajax({
                url: DEFAULT_SEARCH_CATEGORY_ACTION,
                type: 'GET',
                dataType: 'JSON',
                data: {query: inputCategory.val()},
                beforeSend: function () {
                    if (ajaxLiveCateRevReq != 'ToCancelPrevReq' && ajaxLiveCateRevReq.readyState < 3)
                        ajaxLiveCateRevReq.abort();
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    if (thrownError == 'abort' || thrownError == 'undefined')
                        return;

                    ajaxLiveCateRevReq.abort();
                },
                success: function (response) {
                    if (term != $('.live-category-search').val().trim())
                        return;

                    if (response != 'null' && response != null) {
                        let data = response;
                        $('.category-action-button').addClass('close').removeClass('spin');
                        if ((data.category.total_records == 0)) {
                            $('.category-results').html('<label class="select-service">No matching results</label>');
                        } else {
                            $('.category-results').removeClass('hide');
                            categoryResult(data.category);
                        }
                    }
                }
            });
        } else {
            if (term.length <= 1) {
                isTyped = false;
                $('.category-results').html('');
                popularCategory();
                $('.category-action-button').addClass('close').removeClass('spin');
                if (term.length == 0)
                    $('.category-action-button').removeClass('close').removeClass('spin');
            }
        }
    }
});
/* End of location Search */

$(".live-category-search").click(function () {
    popularCategory();
    if (!$('.live-location-search').attr('data-id')) {
        $('.live-location-search').val('');
        $('.location-action-button').removeClass('close');
    }
});

$(document).on("click", ".searched-item", function () {
    $('.service-search-wrapper').find('label.error').remove();
    $(this).parents('.searched-item-results').find('.searched-item').removeClass('active');
    $(this).addClass('active');
    if ($(this).parents('.searched-item-results').hasClass('location-results')) {
        setBannerLocationSearchURL();
    } else {
        isTyped = true;
        clearLocation();
        setBannerSearchURL();
    }
});

$(document).on("click", ".category-action-button.close", function () {
    $('.live-category-search').removeAttr('data-id');
    $('.live-category-search').removeAttr('data-url');
    $('.banner-search-form').removeAttr('data-action');
    $('.live-category-search').val('');
    $('.live-location-search').removeAttr('data-id');
    $('.live-location-search').removeAttr('data-url');
    $('.live-location-search').val('');
    $('.category-results').html('');
    $('.category-results').addClass('hide');
    $('.location-results').html('');
    $('.location-action-button').removeClass('close');
    $(this).removeClass('close');
});

$(document).on("click", ".banner-search-action", function () {
    if ($('.banner-search-form').attr('data-action') && $('.live-category-search').attr('data-url') && $('.live-category-search').attr('data-id')) {
        redirectBannerSearchPage();
    } else {
        $('.service-search-wrapper').find('label.error').remove();
        $("<label for=\"service\" class=\"error\">Please select a service</label>").insertAfter("input.live-category-search");
    }
});

$(document).on("click", ".segment-title", function (k) {
    if ($(window).width() <= 767) {
        k.preventDefault();
        if ($(this).parents(".service-segment-element").hasClass('open')) {
            $('.service-segment-element').removeClass('open');
        } else {
            $('.service-segment-element').removeClass('open');
            $(this).parents(".service-segment-element").addClass('open');
        }
        return false
    }
});

$(document).on('click touchstart', '.map-point', function(e) {
    let target_div = $(this).attr('id');
    $('.category-by-country').addClass('hide').removeClass('open');
    $('.'+target_div).removeClass('hide').addClass('open').removeClass('hoverShow');
    $('.map-point').removeClass('open');
    $(this).addClass('open');
    $('.map-point').find('.icon-wrapper').html('');
    $('#'+$(this).attr('id')).find('.icon-wrapper').html('<div class="custom_tooltip__container "><i>'+$('#'+$(this).attr('id')).attr("value")+'</i></div>');
});

window.addEventListener("touchstart", touchHandler, false);

function touchHandler(event){
    if(event.touches.length > 1){
        //the event is multi-touch
        //you can then prevent the behavior
        event.preventDefault()
    }
}

$(document).on('touchend', '.map-point', function(e) {
    e.preventDefault();
});

$(".map-point").on({
    mouseenter: function () {
        if ($(window).width() > 1024) {
            if(!$('.'+$(this).attr('id')).hasClass('open'))
            {
                $('.map-point').find('.icon-wrapper').html('');
                $('.'+$(this).attr('id')).removeClass('hide').addClass('hoverShow');
            }
        }
    },
    mouseleave: function (e) {
        if ($(window).width() > 1024)
        {
            if(!$('.'+$(this).attr('id')).hasClass('open'))
            {
                let defaultOpen = $('.map-point.open');
                $('#'+defaultOpen.attr('id')).find('.icon-wrapper').html('<span class="custom_tooltip__container"><i>'+$('#'+defaultOpen.attr('id')).attr("value")+'</i></span>');
                $('.'+$(this).attr('id')).removeClass('hoverShow').addClass('hide');
            }
            else
            {
                e.preventDefault();
                    return false;
            }
        }
        else
            {
                e.preventDefault();
                return false;
            }
        }
});

$(document).on("click", ".country-header h3", function (k) {
    if ($(window).width() <= 767) {
        k.preventDefault();
        if (!$(this).parents(".category-by-country").hasClass('open')) {
            $('.category-by-country').removeClass('open').addClass('hide');
            $(this).parents(".category-by-country").addClass('open').removeClass('hide');
            $('.map-point').removeClass('open').find('.icon-wrapper').html('');
            $('#' + $(this).parents(".category-by-country").data('id') ).addClass('open').find('.icon-wrapper').html('<span class="custom_tooltip__container"><i>' + $(this).text() + '</i></span>');
        }
        return false
    }
});

$(document).on("click", ".show-providers", function (k) {
    $('.category-all-list ul li').removeClass('active');
    $(this).parents('li').addClass('active');
    $('.provider').removeClass('active');
    $('.'+$(this).attr('id')).addClass('active');
    const defaultCategories = { 'app-development': "Mobile App Development", 'top-software-development-companies': "Software Development", 'top-website-development-companies': "Web Development",'ecommerce-development-companies':"E-commerce Development",'list-blockchain-technology-companies':"Blockchain Technology",'top-digital-marketing-companies':"Digital Marketing",'seo-agencies':"SEO",'top-web-design-companies':"Web Designing (UI/UX)",'big-data-analytics':"Big Data & BI",'artificial-intelligence':"Artificial Intelligence" };
    $('.category-selected').text(defaultCategories[$(this).attr('id')]).addClass('changed');
    if ($(window).width() <= 1024)
    {
        $(this).parents(".category-all-list").toggleClass('open');
    }
});

$(document).on("click", ".select-category", function (k) {
    if ($(window).width() <= 1024)
        $(this).parents(".category-all-list").toggleClass('open');
});
