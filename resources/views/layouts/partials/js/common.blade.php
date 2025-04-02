<script data-cfasync="false" async type="text/javascript">
    function getMenu() {
        $('[data-list="menu_list"]').on("click mouseover focus", ".menu-request", (function(e) {
            e.preventDefault();
            let t = $(this),
                n = t.next();
            t.removeClass("menu-request"), $.ajax({
                type: "GET",
                url: t.data("request"),
                datatype: "html"
            }).done((function(e) {
                n.html(e), menuHover()
            }))
        }))
    }

    function menuHover() {
        $("ul.left-submenu li.category-menu").hover(function() {
            $("ul.left-submenu li.category-menu").removeClass("active-menu"), $(this).addClass("active-menu"), $(this).parents(".allMenu").hasClass("softwareMenu") ? $(".allMenu").removeClass("fullWidthMenu") : ($(this).parents(".allMenu").addClass("fullWidthMenu"), $(this).hasClass("menu-browse-all") && $(this).parents(".allMenu").removeClass("fullWidthMenu"))
        })
    }

    function notificationMessageX(e) {
        $(e).fadeOut("fast", function() {
            $(this).remove()
        })
    }

    function notificationMessage(e = "", t = "") {
        e && t && ("alert-success" == t ? $("body").prepend('<div class="alert alert-success flex"><div class="icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"><circle cx="12" cy="12" r="12" fill="#62b444"/><path fill-rule="evenodd" d="M8.376 11.231a.83.83 0 0 0-1.17 0 .83.83 0 0 0 0 1.17l2.926 2.926a.83.83 0 0 0 .988.138l.047-.029c.048-.031.093-.068.135-.109l5.267-5.267a.83.83 0 0 0 0-1.17.83.83 0 0 0-1.17 0l-4.682 4.682-2.341-2.341z" fill="#fff"/></svg></div> <strong>' + e + "</strong></div>") : "alert-danger" == t && $("body").prepend('<div class="alert alert-danger flex"><div class="icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"><circle cx="12" cy="12" r="12" fill="#e75454"/><path fill-rule="evenodd" d="M15.618 16.596a.83.83 0 0 0 1.17 0 .83.83 0 0 0 0-1.17L13.363 12l3.426-3.426a.83.83 0 0 0 0-1.17.83.83 0 0 0-1.17 0l-3.426 3.426-3.426-3.426a.83.83 0 0 0-1.17 0 .83.83 0 0 0 0 1.17L11.022 12l-3.426 3.426a.83.83 0 0 0 0 1.17.83.83 0 0 0 1.17 0l3.426-3.426 3.426 3.426z" fill="#fff"/></svg></div> <strong>' + e + "</strong></div>"));
        let s = $(".alert.flex");
        s.on("click", function() {
            notificationMessageX($(this))
        }), setTimeout(function() {
            notificationMessageX(s)
        }, 4e3)
    }

    function fireCloseSearch() {
        0 == $(".live-search-input").val().length && $(".logo-search-wrapper").hasClass("open") && hideSearch()
    }

    function hideSearch() {
        $(".live-search-input").val(), $(".logo-search-wrapper").removeClass("open"), $(".live-search-result").addClass("hide"), $(".searching-action-button").removeClass("close")
    }

    function setSearch() {
        $(".logo-search-wrapper").addClass("open"), $(".searching-action-button").addClass("close")
    }

    function c_Result(e, t) {
        let s = "";
        if (0 == e.data.length) $(".company-result-section .result-container").html(""), $(".company-result-section").addClass("hide");
        else {
            let a = "";
            for (let l = 0; l < e.data.length; ++l) {
                let i = e.data[l],
                    r = 'href="/company/' + $.trim(i.slug) + '"',
                    o = i._highlightResult,
                    c = STATIC_ASSET_URL + "/services/small/" + i.company_pic;
                ("service.png" == i.company_pic || "" == i.company_pic) && (c = STATIC_ASSET_URL + "/services/service.png"), s += "<div class='result-entity'>", s += "<a class='detail_page' " + r + " title='" + i.company_name + "'>", s += "<div class='search-logo'><img alt='" + $.trim(i.company_name).replace(/\s/g, "-") + "' src='" + c + "' /></div>", s += "<span class='enity-tilte'>" + o.company_name.value + "</span>", s += "</a>", s += "</div>"
            }
            a = "Companies (" + e.total_records + ")", $(".company-result-section .search-result-label").html(a), $(".company-result-section").removeClass("hide"), $(".company-result-section .result-container").html(s)
        }
    }

    function s_Result(e, t) {
        let s = "";
        if (0 == e.data.length) $(".software-result-section .result-container").html(""), $(".software-result-section").addClass("hide");
        else {
            let a;
            for (let l = 0; l < e.data.length; ++l) {
                let i = e.data[l],
                    r = 'href="/software/' + $.trim(i.slug) + '"',
                    o = STATIC_ASSET_URL + "/software/small/" + i.logo,
                    c = i._highlightResult;
                s += "<div class='result-entity'>", s += "<a class='detail_page' " + r + " title='" + i.name + "'>", s += "<div class='search-logo'><img alt='" + $.trim(i.name).replace(/\s/g, "-") + "' src='" + o + "'  /></div>", s += "<span class='enity-tilte'>" + c.name.value + "</span>", s += "</a>", s += "</div>"
            }
            a = "Software (" + e.total_records + ")", $(".software-result-section .search-result-label").html(a), $(".software-result-section").removeClass("hide"), $(".software-result-section .result-container").html(s)
        }
    }

    function m_Result(e, t) {
        var s = "";
        if (0 == e.data.length) $(".menu-result-section .result-container").html(""), $(".menu-result-section").addClass("hide");
        else {
            let a;
            for (let l = 0; l < e.data.length; ++l) {
                let i = e.data[l],
                    r = 'href="' + $.trim(i.url) + '"',
                    o = i._highlightResult;
                s += "<div class='result-entity'>", s += "<a " + r + " data-type='" + i.type + "' title='" + i.full_name + "'>", s += "<span class='enity-tilte'>" + o.full_name.value + "</span>", s += "</a>", s += "</div>"
            }
            a = "Categories (" + e.total_records + ")", $(".menu-result-section .search-result-label").html(a), $(".menu-result-section").removeClass("hide"), $(".menu-result-section .result-container").html(s)
        }
    }

    function b_Result(e, t) {
        let s = "";
        if (0 == e.data.length) $(".blog-result-section .result-container").html(""), $(".blog-result-section").addClass("hide");
        else {
            let a;
            for (let l = 0; l < e.data.length; ++l) {
                let i = e.data[l],
                    r = 'href="/blog/' + $.trim(i.slug) + '"';
                i.software_category_id && (r = 'href="/' + $.trim(i.software_category_slug) + "/blog/" + $.trim(i.slug) + '"');
                let o = i._highlightResult;
                s += "<div class='result-entity'>", s += "<a " + r + " title='" + i.title + "'>", s += "<span class='enity-tilte'>" + o.title.value + "</span>", s += "</a>", s += "</div>"
            }
            a = "Blog (" + e.total_records + ")", $(".blog-result-section .search-result-label").html(a), $(".blog-result-section").removeClass("hide"), $(".blog-result-section .result-container").html(s)
        }
    }

    function r_Result(e, t) {
        var s = "";
        if (0 == e.data.length) $(".research-result-section .result-container").html(""), $(".research-result-section").addClass("hide");
        else {
            let a;
            for (let l = 0; l < e.data.length; ++l) {
                let i = e.data[l],
                    r = 'href="/resources/' + $.trim(i.slug) + '"',
                    o = i._highlightResult;
                s += "<div class='result-entity'>", s += "<a " + r + " title='" + i.title + "'>", s += "<span class='enity-tilte'>" + o.title.value + "</span>", s += "</a>", s += "</div>"
            }
            a = "Research (" + e.total_records + ")", $(".research-result-section .search-result-label").html(a), $(".research-result-section").removeClass("hide"), $(".research-result-section .result-container").html(s)
        }
    }
    $(document).ready(function() {
        $(document).on("click", ".navbar-nav-button", function() {
            let e = $(this).parents("li");
            $("ul li.navbar-nav-li").not(e).removeClass("active"), $(this).parents("li").toggleClass("active"), $(".allMenu").removeClass("fullWidthMenu"), $(".allMenu .section-entity").removeClass("open"), $(".allMenu .category-menu").removeClass("active-menu")
        }), menuHover(), getMenu(), $(document).on("click", ".section-title", function() {
            $(this).parents(".section-entity").hasClass("open") ? $(".allMenu .section-entity").removeClass("open") : ($(".allMenu .section-entity").removeClass("open"), $(this).parents(".section-entity").addClass("open"))
        }), $(".website-search-form .tab-searching-button").on("click", function(e) {
                return setSearch(), $(".live-search-input").focus(), e.stopPropagation(), !1
        }), $(".live-search-input").on("blur", function() {
            fireCloseSearch()
        }), $(".live-search-input").on("focus", function() {
            setSearch(), $("#website-header.slide-active").length && $(".nav-toggle.open").trigger("click"), $("#website-header.r-slide-active").length && $(".profile-access").trigger("click")
        }), $(document).on("click", ".close.searching-action-button", function() {
            $(".live-search-input").val(""), hideSearch()
        }), $(document).keyup(function(e) {
            27 === e.keyCode && $(".live-search-input").blur()
        }), $(document).on("click", "button.service-title", function(e) {
            if (1024 >= $(window).width()) return e.preventDefault(), $(this).parents("li.category-menu").hasClass("open") ? $("ul#service-category-menu li.category-menu").removeClass("open") : ($("ul#service-category-menu li.category-menu").removeClass("open"), $(this).parents("li.category-menu").addClass("open")), !1
        });
        let e = $(".live-search-input"),
            t = "",
            s = "ToCanajaxRevReq";
        $(document).on("keyup", ".live-search-input", function(a) {
            var l = $(this).val().trim();
            if (40 == a.keyCode) return "" === t ? t = 0 : t + 1 < $(".live-search-result .result-entity").length && t++, $(".live-search-result .result-entity").removeClass("active"), $(".live-search-result .result-entity:eq(" + t + ")").addClass("active"), $(".live-search-input").val($(".live-search-result .result-entity:eq(" + t + ") .enity-tilte").text()), !1;
            if (38 == a.keyCode) return "" === t ? t = 0 : t > 0 && t--, $(".live-search-result .result-entity").removeClass("active"), $(".live-search-result .result-entity:eq(" + t + ")").addClass("active"), $(".live-search-input").val($(".live-search-result .result-entity:eq(" + t + ") .enity-tilte").text()), !1;
            if (27 == a.keyCode) return $(this).val(""), $(".live-search-result .result-container").html(""), $(".empty-search-result").addClass("hide"), $(".live-search-result").addClass("hide"), $(".view-all-search-result-section").addClass("hide"), $(".view-all-search-result-section").find("a").remove(), !1;
            if (13 == a.keyCode) return $(".live-search-result .result-entity").length > 0 ? 0 == t.length ? $("form.website-search-form").unbind().submit() : $(".live-search-result .result-entity:eq(" + t + ") a")[0].click() : $("form.website-search-form").unbind().submit(), !1;
            t = "", "" != l ? ($(".searching-action-button").removeClass("close").addClass("spin"), s = $.ajax({
                url: DEFAULT_SEARCH_ALGOLIA_ACTION,
                type: "GET",
                dataType: "JSON",
                data: {
                    query: e.val()
                },
                beforeSend: function() {
                    "ToCancelPrevReq" != s && s.readyState < 3 && s.abort()
                },
                error: function(e, t, a) {
                    "abort" != a && "undefined" != a && s.abort()
                },
                success: function(t) {
                    if (l == $(".live-search-input").val().trim() && "null" != t && null != t) {
                        let s = t;
                        0 == s.companies.total_records && 0 == s.softwares.total_records && 0 == s.blog.total_records && 0 == s.menu.total_records && 0 == s.research.total_records ? ($(".empty-search-result").removeClass("hide"), $(".searching-action-button").removeClass("spin"), $(".live-search-result").removeClass("hide"), $(".menu-result-section").addClass("hide"), $(".company-result-section").addClass("hide"), $(".software-result-section").addClass("hide"), $(".blog-result-section").addClass("hide"), $(".research-result-section").addClass("hide"), $(".view-all-search-result-section").addClass("hide"), $(".view-all-search-result-section").find("a").remove()) : ($(".empty-search-result").addClass("hide"), $(".searching-action-button").removeClass("spin").addClass("close"), $(".live-search-result").removeClass("hide"), $(".view-all-search-result-section").find("a").remove(), $(".view-all-search-result-section").append('<a href="' + DEFAULT_SEARCH_ACTION + "?query=" + l + '">View all results <svg width="17px" height="17px" viewBox="0 0 17 17" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><path d="M8.5 0a8.5 8.5 0 1 1 0 17 8.5 8.5 0 1 1 0-17zm.429 5.172c-.229-.229-.6-.229-.828 0s-.229.6 0 .828l1.857 1.857H4.586c-.324 0-.586.262-.586.586s.262.586.586.586h5.455l-1.941 1.942c-.229.229-.229.6 0 .828s.6.229.828 0l2.899-2.899c.229-.229.229-.6 0-.828z" fill="#3a7af3" fill-rule="evenodd"></path></svg></a>'), $(".view-all-search-result-section").removeClass("hide"), c_Result(s.companies, e.val()), s_Result(s.softwares, e.val()), b_Result(s.blog, e.val()), r_Result(s.research, e.val()), m_Result(s.menu, e.val()))
                    }
                }
            })) : ($(this).val(""), $(".searching-action-button").removeClass("spin"), $(".live-search-result .result-container").html(""), $(".empty-search-result").addClass("hide"), $(".live-search-result").addClass("hide"), $(".view-all-search-result-section").addClass("hide"), $(".view-all-search-result-section").find("a").remove())
        }), $(".reviewer-logged-in-error").on("click", function() {
            notificationMessage("You are currently logged in as a user. Kindly log in from a vendor profile to continue.", "alert-danger")
        })
    }),
        function() {
            let lazyLoadInstance;

            function lazyLoadImages() {
                let e = document.querySelectorAll(".lazy");
                if ("IntersectionObserver" in window) {
                    let s = new IntersectionObserver(e => {
                        e.forEach(e => {
                            if (e.isIntersecting) {
                                let a = e.target;
                                a.src = a.dataset.src, a.classList.remove("lazy"), s.unobserve(a)
                            }
                        })
                    });
                    e.forEach(e => {
                        s.observe(e)
                    })
                } else e.forEach(e => {
                    e.offsetTop < window.innerHeight + window.pageYOffset && (e.src = e.dataset.src, e.classList.remove("lazy"))
                });
                0 === e.length && (document.removeEventListener("scroll", lazyLoadImages), window.removeEventListener("resize", lazyLoadImages), window.removeEventListener("orientationChange", lazyLoadImages))
            }
            document.addEventListener("DOMContentLoaded", lazyLoadImages, !1);
            const observer = new MutationObserver(lazyLoadImages);
            observer.observe(document.body, {
                childList: !0,
                subtree: !0
            }), e = ".custom_tooltip", (n = $(document)).off("mouseover"), n.on("mouseover", "".concat(e), function() {
                var e = $(this).attr("data-tooltip-position"),
                    t = document.createElement("div"),
                    s = $(this).attr("data-props"),
                    a = $(this).attr("data-content"),
                    l = "";
                s && (l = s), t.setAttribute("class", "custom_tooltip__container ".concat(l)), t.insertAdjacentHTML("beforeend", a), e ? $(this).find("".concat(e)).append(t) : $(this).append(t)
            }), n.off("mouseout"), n.on("mouseout", "".concat(e), function() {
                $(this).find(".custom_tooltip__container").remove()
            });
            $(".logo-wrapper").on("click", ".nav-toggle", (function() {
                $("#website-header.r-slide-active").length && $(".logged-in-button.profile-access").trigger("click");
                let e = $("#website-header").hasClass("slide-active");
                $(".menu-insights-wrapper").height(e ? "" : $(window).height()), $(this).toggleClass("open", !e), $(".menu-wrapper li").removeClass("active active-menu"), $(".backdrop-transparent").toggleClass("hide"), $("body").toggleClass("open-navbar"), $(".menu-wrapper .section-entity").removeClass("open"), $("#website-header").toggleClass("slide-active"), $(".live-search-input").val().length > 0 && ($(".live-search-input").val(""), hideSearch())
            })), $(document).mouseup((function(e) {
                if ($(window).width() > 1024) {
                    let a = $(".menu-wrapper li.navbar-nav-li");
                    a.is(e.target) || 0 !== a.has(e.target).length || ($("ul li.navbar-nav-li").removeClass("active"), $(".allMenu").removeClass("fullWidthMenu"), $(".allMenu .section-entity").removeClass("open"), $(".allMenu .category-menu").removeClass("active-menu"));
                    let i = $(".signIn-wrapper");
                    i.is(e.target) || 0 !== i.has(e.target).length || $(".profile-menu").removeClass("active")
                }
            })), $(window).resize((function() {
                $(".backdrop-transparent").addClass("hide"), $("body").removeClass("open-navbar"), $("#website-header").removeClass("slide-active r-slide-active"), $(".nav-toggle").removeClass("open"), $(".category-menu").removeClass("active-menu open"), $(".section-entity").removeClass("open"), $(".profile-menu").removeClass("active"), $(window).width() > 1024 && $(".nav-toggle").is(":hidden") ? ($(".menu-insights-wrapper").removeAttr("style"), $(".profile-menu").removeAttr("style"), $(".navbar-nav-li").removeClass("active")) : $(".menu-insights-wrapper").css("height", "0px")
            })), $(document).on("click", ".signIn-wrapper .profile-access", (function(e) {
                if ($(".signIn-wrapper .profile-menu").toggleClass("active"), $("#website-header.slide-active").length && $(".nav-toggle.open").trigger("click"), $(window).width() <= 1024) {
                    const e = $(".profile-menu").hasClass("slide-active");
                    $(".profile-menu").height(e ? 0 : $(window).height()), $(".backdrop-transparent").toggleClass("hide"), $("body").toggleClass("open-navbar"), $("#website-header").toggleClass("r-slide-active")
                }
            }));
        }();
</script>
