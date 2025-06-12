<script data-cfasync="false" defer type="text/javascript">
    function inlineFilter(b) {
        let c, d, e, f, g, h;
        for (c = b.value.toUpperCase(), d = $(b).parents("ul"), e = d.find("li"), g = 0; g < e.length; g++) e[g].getElementsByTagName("label").length && (f = e[g].getElementsByTagName("label")[0], h = f.textContent || f.innerText, e[g].style.display = -1 < h.toUpperCase().indexOf(c) ? "" : "none")
    }

    function validURL(a) {
        return !!/^(https?:\/\/)?((([a-z\d]([a-z\d-]*[a-z\d])*)\.)+[a-z]{2,}|((\d{1,3}\.){3}\d{1,3}))(\:\d+)?(\/[-a-z\d%_.~+]*)*(\?[;&a-z\d%_.~+=-]*)?(\#[-a-z\d_]*)?$/i.test(a)
    }

    function loadScripts(a = "") {
        let b = document.getElementsByTagName("script"),
            c = !1;
        if (b.length)
            for (let d in b) c || a !== b[d].src || (c = !0);
        if (!c && a) {
            let b = document.createElement("script");
            b.type = "text/javascript", b.src = a, b.async = !1, document.head.append(b)
        }
    }

    function getReviewModalTabs(a) {
        let b = APP_URL + "/modal/company/" + a + "/review";
        $.ajax({
            url: b,
            type: "GET",
            datatype: "html",
            success: function(a) {
                $(".modal-content #reviews").html(a)
            },
            error: function() {}
        })
    }

    function getPortfolioModalTabs(a) {
        let b = APP_URL + "/modal/company/" + a + "/portfolio";
        $.ajax({
            url: b,
            type: "GET",
            datatype: "html",
            success: function(a) {
                "object" == typeof a && (a.projectAnalytics && $(".modal-content #project").html(a.projectAnalytics), a.portfolio && $(".modal-content #portfolio").html(a.portfolio))
            },
            error: function() {}
        })
    }

    function getOverviewModalTabs(a) {
        let b = APP_URL + "/modal/company/" + a + "/overview";
        $.ajax({
            url: b,
            type: "GET",
            datatype: "html",
            success: function(a) {
                $(".modal-content #overview").html(a)
            },
            error: function() {}
        })
    }

    $(document).on("click", ".filter-selection", function()
    {
        let a = $(this).parents(".filter-input");
        a.toggleClass("open"), $(".filter-input").not(a).removeClass("open"), (1 === $(".location-filter.open").length || 1 === $(".categories-filter.open").length || 1 === $(".industries-filter.open").length) && (a.find("input[type=\"text\"]").val(""), a.find("input[type=\"text\"]").focus())
    })
    $(document).mouseup(function(a)
    {
        let b = $(".filter-input");
        b.is(a.target) || 0 !== b.has(a.target).length || $(".filter-input").removeClass("open"), b = $(".service-active-btn"), b.is(a.target) || 0 !== b.has(a.target).length || $(".firm-services-wrap").removeClass("open")
    })
    $(document).on("change", ".filter-input input[type=checkbox]", function()
    {
        $(this).is(":checked") ? $(this).parents("label").addClass("checked") : $(this).parents("label").removeClass("checked");
        let a = $(this).parents(".filter-input"),
            b = a.find("input[type='checkbox']:checked").length;
        1 === b ? (a.find(".filter-selected").html(a.find("input[type='checkbox']:checked").attr("data_name")), a.find(".filter-selection").addClass("selected")) : 0 === b ? (a.find(".filter-selected").html(""), a.find(".filter-selection").removeClass("selected")) : (a.find(".filter-selected").html(b + " Selected"), a.find(".filter-selection").addClass("selected"))
    })
    $(document).on("change", ".filter-input input[type=radio]", function()
    {
        $(this).parents(".filter-input").find("label").removeClass("checked"), $(this).is(":checked") && $(this).parents("label").addClass("checked");
        let a = $(this).parents(".filter-input"),
            b = a.find("input[type='radio'][data_name!='All Companies']:checked").length;
        1 === b ? (a.find(".filter-selected").html(a.find("input[type='radio']:checked").attr("data_name")), a.find(".filter-selection").addClass("selected")) : 0 === b ? a.find(".filter-selection").removeClass("selected") : (a.find(".filter-selected").html(b + " Selected"), a.find(".filter-selection").addClass("selected"))
    })
    $(document).on("keyup", ".inlineTextFilter", function() {
        inlineFilter(this)
    })
    $(document).on("click", ".more-inputs.show-less", function() {
        $(".filter-selection-results .selected-input")
            .removeClass("hide"), $(this)
            .html("show less")
            .removeClass("show-less")
            .addClass("show-more")
    })
    $(document).on("click", ".more-inputs.show-more", function() {
        let a = $(".filter-selection-results .selected-input");
        a.slice(4)
            .addClass("hide"), $(this)
            .html("<span>+" + (a.length - 4) + "</span> more")
            .removeClass("show-more")
            .addClass("show-less")
    })
    $(document).on("click", ".js-firm-row", function(a) {
        if($(a.target)
            .is("a:not(.js-modal-overlay-open)") || $(a.target)
            .is("button.m-show-review-highlight")) return !0;
        else {
            let b = $(this);
            if(!b.hasClass("enable-loader")) {
                a.stopPropagation(), gtag("event", "Service Listing - Popup Company Detail", {
                    event_category: "Service Listing - Popup Company Detail"
                    , event_label: $(this)
                        .attr("entity-name")
                });
                let c = ""
                    , d = $(this)
                    .attr("entity-id")
                    , e = $(this)
                    .attr("data-param");
                if($(a.target)
                    .is(".js-modal-reviews") && (c = "reviews-tab"), window.currentPopupFirm === d) $(".modal")
                    .addClass("in"), $(".modal-content")
                    .scrollTop(0), "reviews-tab" === c ? $("." + c)
                    .find("button")
                    .click() : $(".service-tab")
                    .find("button")
                    .click(), $(".modal")
                    .css("display", "flex"), $(".backdrop-overlay")
                    .removeClass("hide");
                else {
                    window.currentPopupFirm || (loadScripts(STATIC_ASSET_URL + "/assets/js/highcharts.js"), loadScripts(APP_URL + "/static/js/listingPopup.js"), $("head")
                        .append("<link rel=\"stylesheet\" href=\"" + APP_URL + "/static/css/listingpopup.css?v=" + POPUPCSS + "\">"));
                    let a = $(this)
                        .data("wrap-url");
                    $.ajax({
                        url: a
                        , type: "GET"
                        , datatype: "html"
                        , beforeSend: function() {
                            b.addClass("enable-loader")
                        }
                        , success: function(a) {
                            "object" == typeof a && a.services && ($(".modal-content")
                                .html(a.services), $(".modal")
                                .addClass("in"), $(".modal-content")
                                .scrollTop(0), window.currentPopupFirm = d, "reviews-tab" === c && $("." + c)
                                .find("button")
                                .click(), $(".modal")
                                .css("display", "flex"), $(".backdrop-overlay")
                                .removeClass("hide"), a.is_review_tab_enable && getReviewModalTabs(e), a.is_portfolio_tab_enable && getPortfolioModalTabs(e), getOverviewModalTabs(e)), b.removeClass("enable-loader")
                        }
                        , error: function() {
                            b.removeClass("enable-loader")
                        }
                    })
                }
                return !1
            }
            return !1
        }
    })
</script>
