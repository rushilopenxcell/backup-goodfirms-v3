<script data-cfasync="false" defer type="text/javascript">
    function makeUlLi(a, b, c, d, f) {
        let g = a.parents("li.firm-wrapper")
            .find(".firm-list-tabs-wrapper")
            , e = "";
        return g.find(b)
            .hasClass("active") ? e += "<li class=\"" + c + " active\"><button class=\"tab-links\" data-tab=\"" + d + "\">" + f + "</button></li>" : e += "<li class=\"" + c + "\"><button class=\"tab-links\" data-tab=\"" + d + "\">" + f + "</button></li>"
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
    $(document)
        .on("click", ".open.list-show-more", function() {
            $(this)
                .parents("li.firm-wrapper")
                .find(".firm-list-tabs-wrapper")
                .removeClass("show"), $(this)
                .removeClass("open")
        });
    $(document)
        .on("click", ".list-show-more:not(.open)", function() {
            let a = $(this)
                .parents("li.firm-wrapper")
                .find(".firm-list-tabs-wrapper");
            if(0 == a.find("ul.firm-list-tabs")
                .length) {
                let b = ""
                    , c = "";
                a.find(".features.list-tab-content")
                    .length && (b += makeUlLi($(this), ".features.list-tab-content", "features-tab", "features", "Features")), a.find(".key-details.list-tab-content")
                    .length && (b += makeUlLi($(this), ".key-details.list-tab-content", "key-details-tab", "key-details", "Key Details")), a.find(".review-insights.list-tab-content")
                    .length && (b += makeUlLi($(this), ".review-insights.list-tab-content", "reviews-tab", "review-insights", "Reviews")), a.find(".packages.list-tab-content")
                    .length && (b += makeUlLi($(this), ".packages.list-tab-content", "packages-tab", "packages", "Packages")), a.find(".integration.list-tab-content")
                    .length && (b += makeUlLi($(this), ".integration.list-tab-content", "integration-tab", "integration", "Integration")), c = "<ul class=\"firm-list-tabs\">" + b + "</ul>", a.prepend(c)
            }
            a.addClass("show"), $(this)
                .addClass("open")
        })
    $(document)
        .on("click", ".firm-list-tabs .tab-links", function() {
            $(this)
                .parents("li.firm-wrapper")
                .find(".list-tab-content")
                .removeClass("active")
                .removeClass("m-active")
                .removeAttr("open"), $(this)
                .parents("li.firm-wrapper")
                .find("." + $(this)
                    .data("tab"))
                .addClass("active"), $(this)
                .parents("li.firm-wrapper")
                .find("." + $(this)
                    .data("tab"))
                .addClass("m-active"), $(this)
                .parents("li.firm-wrapper")
                .find("details." + $(this)
                    .data("tab"))
                .length && $(this)
                .parents("li.firm-wrapper")
                .find("details." + $(this)
                    .data("tab"))
                .attr("open", ""), $(this)
                .parents("li.firm-wrapper")
                .find(".m-list-tab-head")
                .removeClass("active"), $(this)
                .parents("li.firm-wrapper")
                .find("." + $(this)
                    .data("tab") + "-tab")
                .addClass("active"), $(this)
                .parents("li.firm-wrapper")
                .find(".firm-list-tabs li")
                .removeClass("active"), $(this)
                .parents("li")
                .addClass("active")
        })
    $(document)
        .on("click", ".m-list-tab-head", function() {
            768 > $(window)
                .width() && ($(this)
                .parents("li.firm-wrapper")
                .find(".list-tab-content")
                .removeClass("active"), $(this)
                .parents("li.firm-wrapper")
                .find("." + $(this)
                    .data("tab"))
                .addClass("active"), $(this)
                .parents("li.firm-wrapper")
                .find("." + $(this)
                    .data("tab"))
                .toggleClass("m-active"), $(this)
                .toggleClass("active"), $(this)
                .parents("li.firm-wrapper")
                .find(".firm-list-tabs li")
                .removeClass("active"), $(this)
                .parents("li.firm-wrapper")
                .find(".firm-list-tabs button[data-tab = " + $(this)
                    .data("tab") + "]")
                .parent("li")
                .addClass("active"))
        })
    $(document)
        .on("click", ".list-tab-content[open]", function(a) {
            768 > $(window)
                .width() && a.preventDefault()
        })
    $(document)
        .on("click", ".read-more-summary", function() {
            $(this)
                .parents(".review-summary-text")
                .find(".more-summary-text")
                .addClass("show"), $(this)
                .html(" ...read less"), $(this)
                .addClass("read-less-summary")
                .removeClass("read-more-summary")
        })
    $(document)
        .on("click", ".read-less-summary", function() {
            $(this)
                .parents(".review-summary-text")
                .find(".more-summary-text")
                .removeClass("show"), $(this)
                .html(" ...read more"), $(this)
                .addClass("read-more-summary")
                .removeClass("read-less-summary")
        })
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
</script>
