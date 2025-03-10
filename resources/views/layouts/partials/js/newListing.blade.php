<script data-cfasync="false" defer type="text/javascript">
    function inlineFilter(input) {
        var filter, ul, li, a, i, txtValue;
        filter = input.value.toUpperCase();
        ul = $(input).parents('ul');
        li = ul.find('li');
        for (i = 0; i < li.length; i++) {
            if (li[i].getElementsByTagName("label").length) {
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
    var timer;
    function generateFilterUrl(pURL = '') {
        let url = window.location.href.split('?')[0];
        let sortBy = $('.filter-head-sort-by ul li>a.active, .sort-by-filter ul li>a.active').attr('data-sort');
        let flag = false;

        let dataId = $('.live-location').attr('data-id');
        let dataUrl = $('.live-location').attr('data-url');
        let dataType = $('.live-location').attr('data-type');

        let parentDataType = $('.find-location-wrapper').attr('data-type');
        let parentURL = url;
        if(parentDataType === 'country' || parentDataType === 'state' || parentDataType === 'city')
        {
            parentURL = $('.breadcrumb ul li:nth-last-child(2)').find('a').attr('href');
        }
        if(pURL)
        {
            url = parentURL;
        }

        if(dataType === 'url')
        {
            url = dataUrl;
        }
        else if(dataType === 'city')
        {
            url = parentURL + '?' + 'cid=' + dataId;
            flag = true;
        }
        else if(dataType === 'state')
        {
            url = parentURL + '?' + 'sid=' + dataId;
            flag = true;
        }
        else if(dataType === 'country')
        {
            url = parentURL + '?' + 'location=' + dataId.toLowerCase();
            flag = true;
        }


        if (sortBy !== 'any' && sortBy !== 'relevance') {
            if (!flag) {
                url = url + '?' + 'sort_by=' + sortBy;
                flag = true;
            }
            else{
                url = url + '&' + 'sort_by=' + sortBy;
            }
        }

        $("#filter .filter-input-elements input:checkbox:checked, #filter .filter-input-elements input:radio:checked").each(function() {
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
        $('.directory-list').css('opacity','0.3');
        clearTimeout(timer);
        timer = setTimeout(function (event) {
            window.location = url;
        }, 1250);
       // window.location = url;
    }

    function updateCompareUrl() {
        let checkedCheckboxes = $('.software-firm .addToCompareContainer input[type=checkbox]:checked');
        if (checkedCheckboxes.length >= 2) {
            let categorySlug = $('.compare-bottom-tray').data('slug');
            let productSlug = $('.software-firm .addToCompareContainer label input[type=checkbox]:checked:lt(3)').map(function() {
                return $(this).parents('.software-firm').attr('entity-slug');
            }).get();
            if (!$.isEmptyObject(productSlug))
                $('.compare-drawer-compare-button').attr('href', '/compare' + '/' + categorySlug + '/' + productSlug.join('-vs-'));
            else
                $('.compare-drawer-compare-button').attr('href', 'javascript:;');
        } else
            $('.compare-drawer-compare-button').attr('href', 'javascript:;');
    }

    function updateCompareTray() {
        $('.compare-drawer-compare-button').attr('href', 'javascript:;');
        $('.compare-drawer-thumbnail-row .compare-drawer-thumbnail-column').removeClass('filled').html('');
        $('.software-firm .addToCompareContainer label input[type=checkbox]:checked:lt(3)').each(function() {
            let thumbnailTemplate = $('<button class="compare-drawer-thumbnail-remove-button"><i class="thumbnail-remove-icon"></i></button><div class="compare-drawer-logo-wrapper"><img class="compare-drawer-logo-image" src="http://assets.goodfirms.co/assets/img/goodfirms-loader-logo.svg"></div>');
            let product = $(this).parents('.software-firm');
            $(thumbnailTemplate).find('.compare-drawer-logo-image').attr('src', $(product).find('.firm-logo img').attr('src') ?? $(product).find('.firm-logo img').data('src'));
            $('.compare-drawer-thumbnail-column:not(.filled):first').html(thumbnailTemplate).addClass('filled').attr('product-id', $(product).attr('entity-id'));
        });
        updateCompareUrl();
    }

    function validURL(str) {
        let pattern = new RegExp('^(https?:\\/\\/)?' +
            '((([a-z\\d]([a-z\\d-]*[a-z\\d])*)\\.)+[a-z]{2,}|' +
            '((\\d{1,3}\\.){3}\\d{1,3}))' +
            '(\\:\\d+)?(\\/[-a-z\\d%_.~+]*)*' +
            '(\\?[;&a-z\\d%_.~+=-]*)?' +
            '(\\#[-a-z\\d_]*)?$', 'i');
        return !!pattern.test(str);
    }

    function loadScripts(desiredSource = '') {
        let scripts       = document.getElementsByTagName('script'),
            alreadyLoaded = false;

        if(scripts.length) {
            for(let scriptIndex in scripts) {
                if(!alreadyLoaded && desiredSource === scripts[scriptIndex].src) {
                    alreadyLoaded = true;
                }
            }
        }

        if(!alreadyLoaded && desiredSource) {

            let script = document.createElement("script");
            script.type = "text/javascript";
            script.src = desiredSource;
            script.async    = false;
            document.head.append(script);
        }
    }

    function getReviewModalTabs(slug) {
        let ajaxUrl = APP_URL + '/modal/company/' + slug + '/review';
        $.ajax({
            url: ajaxUrl,
            type: 'GET',
            datatype: 'html',
            success: function(response) {
                $('.modal-content #reviews').html(response);
            },
            error: function() {
            }
        });
    }

    function getPortfolioModalTabs(slug) {
        let ajaxUrl = APP_URL + '/modal/company/' + slug + '/portfolio';
        $.ajax({
            url: ajaxUrl,
            type: 'GET',
            datatype: 'html',
            success: function(response) {
                if(typeof response == "object") {
                    if(response.projectAnalytics) {
                        $('.modal-content #project').html(response.projectAnalytics);
                    } else {
                    }

                    if(response.portfolio) {
                        $('.modal-content #portfolio').html(response.portfolio);
                    } else {
                    }
                } else {
                }
            },
            error: function() {
            }
        });
    }

    function getOverviewModalTabs(slug) {
        let ajaxUrl = APP_URL + '/modal/company/' + slug + '/overview';
        $.ajax({
            url: ajaxUrl,
            type: 'GET',
            datatype: 'html',
            success: function(response) {
                $('.modal-content #overview').html(response);
            },
            error: function() {
            }
        });
    }

    $(".nofollow a").each(function() {
        if (validURL($(this).attr('href'))) {
            let href = new URL($(this).attr('href')).hostname;
            if (href) {
                if (href.indexOf("goodfirms.co") < 0)
                    $(this).attr("rel", "nofollow");
            }
        }
    });
    $(window).resize(function() {
        if ($(window).width() < 1025) {
            if ($('.show-filter:visible').length == 0) {
                $('.filter-section').removeAttr("style");
                $('.filter-overlay').hide();
            }
        }
    }).resize();
    $(document).on('click', '.close-filter', function() {
        $('.filter-section, .filter-overlay').hide();
        $(this).addClass('hide');
        $('.show-filter').removeClass('hide');
    });
    $(document).on('click', '.back-filter', function() {
        $('.filter-section, .filter-overlay').hide();
        $('.close-filter').addClass('hide');
        $('.show-filter').removeClass('hide');
    });
    $(document).on('click', '.filter-selection', function() {
        let eleSection = $(this).parents(".filter-input");
        eleSection.toggleClass('open');
        $(".filter-input").not(eleSection).removeClass('open');
        if ($('.location-filter.open').length === 1 || $('.categories-filter.open').length === 1 || $('.industries-filter.open').length === 1) {
            eleSection.find('input[type="text"]').val('');
            eleSection.find('input[type="text"]').focus();
        }
    });
    $(document).mouseup(function(e) {
        let container = $('.filter-input');
        if (!container.is(e.target) && container.has(e.target).length === 0)
            $('.filter-input').removeClass('open');

        container = $(".service-active-btn");
        if (!container.is(e.target) && container.has(e.target).length === 0)
        {
            $('.firm-services-wrap').removeClass('open');
        }
    });
    $(document).on('change', '.filter-input input[type=checkbox]', function() {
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
        if($('main').hasClass('service-directory'))
            generateFilterUrl();
    });
    $(document).on('change', '.filter-input input[type=radio]', function() {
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
        if($('main').hasClass('service-directory'))
            generateFilterUrl();
    });
    $(document).on('click', '.read-more-intro', function () {
        $('.introduction-text').removeClass('mini-content');

        if($('.page-intro-text').hasClass('head-content-more'))
            $('.page-intro-text').removeClass('head-content-more').addClass('head-content-less');

        if($('.page-intro-text').hasClass('m-head-content-more'))
            $('.page-intro-text').removeClass('m-head-content-more').addClass('m-head-content-less');
        $(this).html('Read less <svg width="10px" height="6px" viewBox="0 0 10 6" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><g id="Page-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd" stroke-linecap="round" stroke-linejoin="round"><polyline id="up-arrow" stroke="#3A7AF3" stroke-width="2" transform="translate(5.000000, 3.000000) scale(1, -1) translate(-5.000000, -3.000000) " points="9 1 5 5 1 1"></polyline></g></svg>');
        $(this).addClass('read-less-intro').removeClass('read-more-intro');
    });
    $(document).on('click', '.read-less-intro', function () {
        $('.introduction-text').addClass('mini-content');

        if($('.page-intro-text').hasClass('head-content-less'))
            $('.page-intro-text').removeClass('head-content-less').addClass('head-content-more');

        if($('.page-intro-text').hasClass('m-head-content-less'))
            $('.page-intro-text').removeClass('m-head-content-less').addClass('m-head-content-more');
        $(this).html('Read more <svg width="10px" height="6px" viewBox="0 0 10 6" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><g id="Page-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd" stroke-linecap="round" stroke-linejoin="round"><polyline id="down-arrow" stroke="#3A7AF3" stroke-width="2" points="9 1 5 5 1 1"/></g></svg>');
        $(this).addClass('read-more-intro').removeClass('read-less-intro');
    });
    $(document).on('click', '.read-more-summary', function () {
        $(this).parents('.review-summary-text').find('.more-summary-text').addClass('show');
        $(this).html(' ...read less');
        $(this).addClass('read-less-summary').removeClass('read-more-summary');
    });
    $(document).on('click', '.read-less-summary', function () {
        $(this).parents('.review-summary-text').find('.more-summary-text').removeClass('show');
        $(this).html(' ...read more');
        $(this).addClass('read-more-summary').removeClass('read-less-summary');
    });
    $(document).on('click', '.more-inputs.show-less', function() {
        $('.filter-selection-results .selected-input').removeClass('hide');
        $(this).html('show less').removeClass('show-less').addClass('show-more');
    });
    $(document).on('click', '.more-inputs.show-more', function() {
        let selectedFilters = $('.filter-selection-results .selected-input');
        selectedFilters.slice(4).addClass('hide');
        $(this).html('<span>+' + (selectedFilters.length - 4) + '</span> more').removeClass('show-more').addClass('show-less');
    });
    $(document).on('click', '.selected-input', function() {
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
    $(document).on('click', '#filter .filter-input-action .apply-filter-action', function() {
        generateFilterUrl();
    });
    $(document).on('click', '.filter-head-sort-by ul li>a, .sort-by-filter ul li>a', function() {
        if ($(this).hasClass('active'))
            return false
        else {
            $('.sort-by-filter .filter-input .filter-selection .sort-by-label, .filter-head-sort-by .filter-input .filter-selection .sort-by-label').text($(this).text());
            $('.filter-head-sort-by ul li>a.mob_sort, .sort-by-filter ul li>a.mob_sort').removeClass('active');
            $(".filter-head-sort-by ul li>a.mob_sort[data-sort='" + $(this).data('sort') + "'], .sort-by-filter ul li>a.mob_sort[data-sort='" + $(this).data('sort') + "']").addClass('active');
            $(this).parents(".filter-input").toggleClass('open');
            generateFilterUrl();
        }
    });
    $(document).on('change', '.addToCompareContainer label input[type=checkbox]', function() {
        let checkedCheckboxes = $('.addToCompareContainer label input[type=checkbox]:checked');
        if ($(this).is(':checked'))
            $(this).parents('label').addClass('checked');
        else
            $(this).parents('label').removeClass('checked');
        if (checkedCheckboxes.length >= 3) {
            $('.addToCompareContainer label input[type=checkbox]:not(:checked)').each(function() {
                $(this).attr('disabled', 'disabled');
                $(this).parents('label').addClass('disabled');
            });
        } else {
            $('.addToCompareContainer label input[type=checkbox]:not(:checked)').each(function() {
                $(this).removeAttr('disabled');
                $(this).parents('label').removeClass('disabled');
            });
        }
        if (checkedCheckboxes.length >= 2)
            $('.compare-drawer-compare-button').removeClass('hide');
        else
            $('.compare-drawer-compare-button').addClass('hide');
        updateCompareTray();
        if (checkedCheckboxes.length > 0)
            $('.compare-bottom-tray .compare-drawer').removeClass('hide-compare-drawer').addClass('show-compare-drawer');
        else
            $('.compare-bottom-tray .compare-drawer').removeClass('show-compare-drawer').addClass('hide-compare-drawer');
    });
    $(document).on('click', '.compare-drawer-thumbnail-remove-button', function() {
        let productId = $(this).parents('.compare-drawer-thumbnail-column').attr('product-id');
        $('.software-firm[entity-id="' + productId + '"]').find('.addToCompareContainer label').removeClass('disabled');
        $('.software-firm[entity-id="' + productId + '"]').find('.addToCompareContainer label input[type=checkbox]').prop('checked', false).change();
    });
    $(document).on('click', '.compare-drawer-remove-button', function() {
        $('.compare-bottom-tray .compare-drawer').removeClass('show-compare-drawer').addClass('hide-compare-drawer');
        $('.software-firm .addToCompareContainer label input[type=checkbox]').each(function() {
            $(this).prop('checked', false).removeAttr('disabled');
            $(this).parents('label').removeClass('checked').removeClass('disabled');
        });
        $('.compare-drawer-compare-button').attr('href', 'javascript:;').addClass('hide');
        $('.compare-drawer-thumbnail-row .compare-drawer-thumbnail-column').removeClass('filled').removeAttr('product-id').html('');
    });
    $(document).on('click', '.compare-drawer-compare-button', function() {
        $('.software-firm .addToCompareContainer label input[type=checkbox]').each(function() {
            $(this).prop('checked', false).removeAttr('disabled');
            $(this).parents('label').removeClass('checked').removeClass('disabled');
        });
    });
    $(window).on("scroll.detectScrollToRequiredPosition", (t = .60 * $(document).height(), function() {
        $(this).scrollTop() >= t && (function() {
            let t = "slideInListingCtaSeen";
            if (!sessionStorage.getItem(t)) {
                $('main.directory').append('<div class="call-to-action-slide" id="listingCta"><button type="button" class="close-slide" aria-label="listing cta close button"><span class="icon-bar"></span><span class="icon-bar"></span></button><h4>Do you need our assistance?</h4><p>Are you looking for best service providers for your next big project?</p><p class="cta-spe-p">Don\’t worry, we are here for you.</p><a class="cta-link" href="' + COMPANY_RECOMMENDATION_ACTION + '">Get a Personalized Shortlist</a></div>');
                let i = $("#listingCta");
                i.addClass("show"), sessionStorage.setItem(t, "true");
                i.on("click", ".close-slide", (function() {
                    i.addClass("out"), setTimeout((function() {
                        i.hide()
                    }), 2000)
                }))
            }
        }(), $(window).off("scroll.detectScrollToRequiredPosition"))
    }));
    $(document).on('keyup', '.inlineTextFilter', function(e) {
        inlineFilter(this);
    });
    $(document).on('click', '.selected-profile-tab', function(e) {
        if ($(window).width() <= 767) {
            if ($('.profile-tab-container').hasClass('open'))
                $('.profile-tab-container').removeClass('open');
            else
                $('.profile-tab-container').addClass('open');
        }
        e.stopPropagation()
    });

    $(document).on('click', '.js-firm-row', function(e) {
        if ($(e.target).is("a:not(.js-modal-overlay-open)") || $(e.target).is("button.m-show-review-highlight")) {
            return true;
        } else {
            let that = $(this);
            if(!that.hasClass('enable-loader')) {
                e.stopPropagation();

                gtag('event', 'Service Listing - Popup Company Detail', {
                    'event_category': 'Service Listing - Popup Company Detail',
                    'event_label': $(this).attr('entity-name')
                });

                let modalTab = '',
                    currentFirm = $(this).attr("entity-id"),
                    currentFirmParam = $(this).attr("data-param");

                if ($(e.target).is(".js-modal-reviews"))
                    modalTab = 'reviews-tab';

                if (window.currentPopupFirm === currentFirm) {
                    $('.modal').addClass('in');
                    $('.modal-content').scrollTop(0);

                    if (modalTab === 'reviews-tab')
                        $('.' + modalTab).find('button').click();
                    else
                        $('.service-tab').find('button').click();

                    $('.modal').css("display", "flex");
                    $('.backdrop-overlay').removeClass('hide');
                } else {
                    if (!window.currentPopupFirm) {

                        loadScripts(STATIC_ASSET_URL + '/assets/js/highcharts.js');
                        loadScripts(APP_URL + '/static/js/listingPopup.js');

                        $('head').append('<link rel="stylesheet" href="' + APP_URL + '/static/css/listingpopup.css?v=' + POPUPCSS + '">');
                    }
                    let ajaxUrl = $(this).data('wrap-url');
                    $.ajax({
                        url: ajaxUrl,
                        type: 'GET',
                        datatype: 'html',
                        beforeSend: function() {
                            that.addClass('enable-loader');
                        },
                        success: function (response) {

                            if (typeof response == "object" && response.services) {
                                $('.modal-content').html(response.services);

                                $('.modal').addClass('in');
                                $('.modal-content').scrollTop(0);
                                window.currentPopupFirm = currentFirm;

                                if (modalTab === 'reviews-tab')
                                    $('.' + modalTab).find('button').click();

                                $('.modal').css("display", "flex");
                                $('.backdrop-overlay').removeClass('hide');

                                if (response.is_review_tab_enable) {
                                    getReviewModalTabs(currentFirmParam);
                                }

                                if (response.is_portfolio_tab_enable) {
                                    getPortfolioModalTabs(currentFirmParam);
                                }

                                getOverviewModalTabs(currentFirmParam);
                            } else {
                            }

                            that.removeClass('enable-loader');
                        },
                        error: function () {
                            that.removeClass('enable-loader');
                        }
                    });
                }
                return false;
            } else {
                return false;
            }
        }
    });

    $(document).on('click', '.open.list-show-more', function () {
        $(this).parents('li.firm-wrapper').find('.firm-list-tabs-wrapper').removeClass('show');
        $(this).removeClass('open');
    });
    function makeUlLi(currentEle,targetDiv,targetClass,targetTab,targetText)
    {
        let e = currentEle.parents('li.firm-wrapper').find('.firm-list-tabs-wrapper');
        let i = '';
        if(e.find(targetDiv).hasClass('active'))
            return i += '<li class="'+targetClass+' active"><button class="tab-links" data-tab="'+targetTab+'">'+targetText+'</button></li>'
        else
            return i += '<li class="'+targetClass+'"><button class="tab-links" data-tab="'+targetTab+'">'+targetText+'</button></li>'
    }
    $(document).on('click', '.list-show-more:not(.open)', function () {
        let targetShowElement = $(this).parents('li.firm-wrapper').find('.firm-list-tabs-wrapper');
        if(targetShowElement.find('ul.firm-list-tabs').length == 0)
        {
            let firmTabUlLi ='';
            let firmTabUl = '';
            if(targetShowElement.find('.features.list-tab-content').length)
                firmTabUlLi += makeUlLi($(this),'.features.list-tab-content','features-tab','features','Features');
            if(targetShowElement.find('.key-details.list-tab-content').length)
                firmTabUlLi += makeUlLi($(this),'.key-details.list-tab-content','key-details-tab','key-details','Key Details');
            if(targetShowElement.find('.review-insights.list-tab-content').length)
                firmTabUlLi += makeUlLi($(this),'.review-insights.list-tab-content','reviews-tab','review-insights','Reviews');
            if(targetShowElement.find('.packages.list-tab-content').length)
                firmTabUlLi += makeUlLi($(this),'.packages.list-tab-content','packages-tab','packages','Packages');
            if(targetShowElement.find('.integration.list-tab-content').length)
                firmTabUlLi += makeUlLi($(this),'.integration.list-tab-content','integration-tab','integration','Integration');

            firmTabUl = '<ul class="firm-list-tabs">'+firmTabUlLi+'</ul>';
            targetShowElement.prepend(firmTabUl);
        }
        targetShowElement.addClass('show');
        $(this).addClass('open');
    });

    $(document).on('click', '.firm-less-more-button', function () {
        let targetShowElement = $(this).parents('li.firm-wrapper').find('.firm-list-tabs-wrapper');
        if(targetShowElement.find('ul.firm-list-tabs').length == 0)
        {
            let firmTabUlLi ='';
            let firmTabUl = '';
            if(targetShowElement.find('.key-details.list-tab-content').length)
                firmTabUlLi += makeUlLi($(this),'.key-details.list-tab-content','key-details-tab','key-details','Key Details');
            if(targetShowElement.find('.user-say.list-tab-content').length)
                firmTabUlLi += makeUlLi($(this),'.user-say.list-tab-content','user-say-tab','user-say','What User\'s Say');
            if(targetShowElement.find('.project-analytics.list-tab-content').length)
                firmTabUlLi += makeUlLi($(this),'.project-analytics.list-tab-content','project-analytics-tab','project-analytics','Project Analytics');
            if(targetShowElement.find('.portfolios.list-tab-content').length)
                firmTabUlLi += makeUlLi($(this),'.portfolios.list-tab-content','portfolios-tab','portfolios','Portfolios');

            firmTabUl = '<ul class="firm-list-tabs">'+firmTabUlLi+'</ul>';
            targetShowElement.prepend(firmTabUl);
        }
        targetShowElement.addClass('show');
        $(this).parents('.firm-wrapper').find('.review-highlight-information').addClass('show');
        $(this).addClass('firm-less-button').removeClass('firm-less-more-button');
    });

    $(document).on('click', '.firm-less-button', function () {
        $(this).parents('li.firm-wrapper').find('.firm-list-tabs-wrapper').removeClass('show');
        $(this).addClass('firm-less-more-button').removeClass('firm-less-button');
    });

    $(document).on('click', '.review-more-btn', function () {
        $(this).parents('.firm-wrapper').find('.review-highlight-information').removeClass('m-hidden');
        $(this).addClass('review-less-btn').removeClass('review-more-btn');
    });

    $(document).on('click', '.review-less-btn', function () {
        $(this).parents('.firm-wrapper').find('.review-highlight-information').addClass('m-hidden');
        $(this).addClass('review-more-btn').removeClass('review-less-btn');
    });


    $(document).on('click', '.firm-list-tabs .tab-links', function(e) {
        $(this).parents('li.firm-wrapper').find('.list-tab-content').removeClass('active').removeClass('m-active').removeAttr('open');
        $(this).parents('li.firm-wrapper').find('.' + $(this).data('tab')).addClass('active');
        $(this).parents('li.firm-wrapper').find('.' + $(this).data('tab')).addClass('m-active');
        if($(this).parents('li.firm-wrapper').find('details.' + $(this).data('tab')).length) {
            $(this).parents('li.firm-wrapper').find('details.' + $(this).data('tab')).attr('open', '');
        }
        $(this).parents('li.firm-wrapper').find('.m-list-tab-head').removeClass('active');
        $(this).parents('li.firm-wrapper').find('.' + $(this).data('tab')+'-tab').addClass('active');
        $(this).parents('li.firm-wrapper').find('.firm-list-tabs li').removeClass('active');
        $(this).parents('li').addClass('active');
    });
    $(document).on('click', '.m-list-tab-head', function(e) {
        if ($(window).width() < 768) {
            $(this).parents('li.firm-wrapper').find('.list-tab-content').removeClass('active');
            $(this).parents('li.firm-wrapper').find('.' + $(this).data('tab')).addClass('active');
            $(this).parents('li.firm-wrapper').find('.' + $(this).data('tab')).toggleClass('m-active');
            //$(this).parents('li.firm-wrapper').find('.m-list-tab-head').removeClass('active');
            $(this).toggleClass('active');
            $(this).parents('li.firm-wrapper').find('.firm-list-tabs li').removeClass('active');
            $(this).parents('li.firm-wrapper').find('.firm-list-tabs button[data-tab = '+$(this).data('tab')+']').parent('li').addClass('active');
        }
    });

    $(document).on('click', '.list-tab-content[open]', function(e) {
        if ($(window).width() < 768) {
            e.preventDefault();
        }
    });

    $(".popoverContainer").hover(function () {
        $(this).toggleClass("show");
    });
    $(document).on({
        mouseenter: function () {
            $(this).addClass("show");
        },
        mouseleave: function () {
            $(this).removeClass("show");
        }
    }, ".popoverContainer");
    $(document).on('click', '.view-all-industries', function () {
        $(this).parents('.industry-list-wrap').find('li.hide').removeClass('hide');
        $(this).addClass('hide');
    });
    $(document).on('click', '.all-project-industries', function () {
        $(this).parents('.item-list').find('.item-wrap.hide').removeClass('hide');
        $(this).addClass('hide');
    });



    $(document).on('click', '.service-active-btn', function () {
        if($(this).parents('.firm-services-wrap').hasClass('open'))
            $(this).parents('.firm-services-wrap').removeClass('open');
        else
            $(this).parents('.firm-services-wrap').addClass('open');
    });

    $(document).on("click", ".company-services .service-tab-btn", function (k) {
        let targetId = $(this).attr('data-target');
        let parentDiv = $(this).parents('.services-list-wrap');
        parentDiv.find('.service-tab-btn').removeClass('active');
        $(this).addClass('active');
        parentDiv.find('.focus-list-wrap').removeClass('active');
        parentDiv.find('.'+targetId).addClass('active');
        parentDiv.find('.service-active-btn').text($(this).text());
    });
</script>
