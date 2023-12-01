function notificationMessageX(element) {
    $(element).fadeOut('fast', function () {
        $(this).remove();
    });
}

function notificationMessage(message = '', messageType = '') {
    if (message && messageType) {
        if (messageType == 'alert-success') {
            $("body").prepend('<div class="alert alert-success flex"><div class="icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"><circle cx="12" cy="12" r="12" fill="#62b444"/><path fill-rule="evenodd" d="M8.376 11.231a.83.83 0 0 0-1.17 0 .83.83 0 0 0 0 1.17l2.926 2.926a.83.83 0 0 0 .988.138l.047-.029c.048-.031.093-.068.135-.109l5.267-5.267a.83.83 0 0 0 0-1.17.83.83 0 0 0-1.17 0l-4.682 4.682-2.341-2.341z" fill="#fff"/></svg></div> <strong>' + message + '</strong></div>');
        } else if (messageType == 'alert-danger') {
            $("body").prepend('<div class="alert alert-danger flex"><div class="icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"><circle cx="12" cy="12" r="12" fill="#e75454"/><path fill-rule="evenodd" d="M15.618 16.596a.83.83 0 0 0 1.17 0 .83.83 0 0 0 0-1.17L13.363 12l3.426-3.426a.83.83 0 0 0 0-1.17.83.83 0 0 0-1.17 0l-3.426 3.426-3.426-3.426a.83.83 0 0 0-1.17 0 .83.83 0 0 0 0 1.17L11.022 12l-3.426 3.426a.83.83 0 0 0 0 1.17.83.83 0 0 0 1.17 0l3.426-3.426 3.426 3.426z" fill="#fff"/></svg></div> <strong>' + message + '</strong></div>');
        }
    }
    let $container = $('.alert.flex');
    $container.on('click', function () {
        notificationMessageX($(this));
    });

    setTimeout(function () {
        notificationMessageX($container);
    }, 4000);
}

function fireCloseSearch() {
    let a = $('.live-search-input').val().length;
    if (a == 0) {
        if ($('.logo-search-wrapper').hasClass('open'))
            hideSearch()
    }
}

function hideSearch() {
    $(".live-search-input").val();
    $('.logo-search-wrapper').removeClass('open');
    $('.live-search-result').addClass('hide');
    $(".searching-action-button").removeClass('close');
}

function setSearch() {
    $(".logo-search-wrapper").addClass('open');
    $(".searching-action-button").addClass('close');
}

function c_Result(content, query) {
    let html = '';
    if (content.data.length == 0) {
        $('.company-result-section .result-container').html('');
        $('.company-result-section').addClass('hide');
    } else {
        let head = '';
        for (let i = 0; i < content.data.length; ++i) {
            let hit = content.data[i];
            let url = 'href="/company/' + $.trim(hit.slug) + '"';
            let visit_website = 'detail_page';
            let highlightResult = hit['_highlightResult'];
            let image = STATIC_ASSET_URL + '/services/small/' + hit.company_pic;
            if (hit.company_pic == 'service.png' || hit.company_pic == '')
                image = STATIC_ASSET_URL + '/services/service.png';

            html += "<div class='result-entity'>";
            html += "<a class='" + visit_website + "' " + url + " title='" + hit.company_name + "'>";
            html += "<div class='search-logo'><img alt='" + $.trim(hit.company_name).replace(/\s/g, "-") + "' src='" + image + "' /></div>";
            html += "<span class='enity-tilte'>" + highlightResult.company_name.value + "</span>";
            html += "</a>";
            html += "</div>";
        }
        head = 'Companies (' + content.total_records + ')';
        $('.company-result-section .search-result-label').html(head);
        $('.company-result-section').removeClass('hide');
        $('.company-result-section .result-container').html(html);
    }
}

function s_Result(content, query) {
    let html = '';
    if (content.data.length == 0) {
        $('.software-result-section .result-container').html('');
        $('.software-result-section').addClass('hide');
    } else {
        let head;
        for (let i = 0; i < content.data.length; ++i) {
            let hit = content.data[i];
            let url = 'href="/software/' + $.trim(hit.slug) + '"';
            let visit_website = 'detail_page';
            let image = STATIC_ASSET_URL + '/software/small/' + hit.logo;
            let highlightResult = hit['_highlightResult'];
            html += "<div class='result-entity'>";
            html += "<a class='" + visit_website + "' " + url + " title='" + hit.name + "'>";
            html += "<div class='search-logo'><img alt='" + $.trim(hit.name).replace(/\s/g, "-") + "' src='" + image + "'  /></div>";
            html += "<span class='enity-tilte'>" + highlightResult.name.value + "</span>";
            html += "</a>";
            html += "</div>";
        }
        head = 'Software (' + content.total_records + ')';
        $('.software-result-section .search-result-label').html(head);
        $('.software-result-section').removeClass('hide');
        $('.software-result-section .result-container').html(html);
    }
}

function m_Result(content, query) {
    var html = '';
    if (content.data.length == 0) {
        $('.menu-result-section .result-container').html('');
        $('.menu-result-section').addClass('hide');
    } else {
        let head;
        for (let i = 0; i < content.data.length; ++i) {
            let hit = content.data[i];
            let url = 'href="' + $.trim(hit.url) + '"';
            let highlightResult = hit['_highlightResult'];
            html += "<div class='result-entity'>";
            html += "<a " + url + " data-type='"+hit.type+"' title='" + hit.full_name + "'>";
            html += "<span class='enity-tilte'>" + highlightResult.full_name.value + "</span>";
            html += "</a>";
            html += "</div>";
        }
        head = 'Categories (' + content.total_records + ')';
        $('.menu-result-section .search-result-label').html(head);
        $('.menu-result-section').removeClass('hide');
        $('.menu-result-section .result-container').html(html);
    }
}

function b_Result(content, query) {
    let html = '';
    if (content.data.length == 0) {
        $('.blog-result-section .result-container').html('');
        $('.blog-result-section').addClass('hide');

    } else {
        let head;
        for (let i = 0; i < content.data.length; ++i) {
            let hit = content.data[i];
            let url = 'href="/blog/' + $.trim(hit.slug) + '"';
            if (hit.software_category_id)
                url = 'href="/' + $.trim(hit.software_category_slug) + '/blog/' + $.trim(hit.slug) + '"';

            let highlightResult = hit['_highlightResult'];
            html += "<div class='result-entity'>";
            html += "<a " + url + " title='" + hit.title + "'>";
            html += "<span class='enity-tilte'>" + highlightResult.title.value + "</span>";
            html += "</a>";
            html += "</div>";
        }
        head = 'Blog (' + content.total_records + ')';
        $('.blog-result-section .search-result-label').html(head);
        $('.blog-result-section').removeClass('hide');
        $('.blog-result-section .result-container').html(html);
    }
}

function r_Result(content, query) {
    var html = '';
    if (content.data.length == 0) {
        $('.research-result-section .result-container').html('');
        $('.research-result-section').addClass('hide');

    } else {
        let head;
        for (let i = 0; i < content.data.length; ++i) {
            let hit = content.data[i];
            let url = 'href="/resources/' + $.trim(hit.slug) + '"';
            let highlightResult = hit['_highlightResult'];
            html += "<div class='result-entity'>";
            html += "<a " + url + " title='" + hit.title + "'>";
            html += "<span class='enity-tilte'>" + highlightResult.title.value + "</span>";
            html += "</a>";
            html += "</div>";
        }
        head = 'Research (' + content.total_records + ')';
        $('.research-result-section .search-result-label').html(head);
        $('.research-result-section').removeClass('hide');
        $('.research-result-section .result-container').html(html);
    }
}

$(document).ready(function () {
    $(document).mouseup(function (e) {
        if ($(window).width() > 1024) {
            let container = $(".menu-wrapper li.navbar-nav-li");
            // if the target of the click isn't the container nor a descendant of the container

            if (!container.is(e.target) && container.has(e.target).length === 0) {
                $("ul li.navbar-nav-li").removeClass('active');
                $('.allMenu').removeClass('fullWidthMenu');
                $('.allMenu .section-entity').removeClass('open');
                $('.allMenu .category-menu').removeClass('active-menu');
            }

            container = $(".signIn-wrapper");
            // if the target of the click isn't the container nor a descendant of the container
            if (!container.is(e.target) && container.has(e.target).length === 0) {
                $('.profile-menu').removeClass('active');
            }
        }
    });

    $(document).on("click", ".navbar-nav-button", function () {
        let $div = $(this).parents("li");
        $("ul li.navbar-nav-li").not($div).removeClass('active');
        $(this).parents("li").toggleClass('active');
        $('.allMenu').removeClass('fullWidthMenu');
        $('.allMenu .section-entity').removeClass('open');
        $('.allMenu .category-menu').removeClass('active-menu');
    });

    /*$(document).on("click", ".logged-in-button", function () {
        $('.profile-menu').toggleClass('active');
        if ($('#website-header.slide-active').length)
            $(".nav-toggle.open").trigger("click");
        if ($(window).width() <= 1024) {
            const k = $(".profile-menu").hasClass("slide-active");
            $(".profile-menu").height(k ? "0px" : $(window).height() - 45);
            $('.backdrop-transparent').toggleClass('hide');
            $("#website-header").toggleClass("r-slide-active");
        }
    });*/

    $("ul.left-submenu li.category-menu").hover(function () {
        $("ul.left-submenu li.category-menu").removeClass("active-menu");
        $(this).addClass("active-menu");
        if (!$(this).parents('.allMenu').hasClass('softwareMenu')) {
            $(this).parents('.allMenu').addClass('fullWidthMenu');
            if ($(this).hasClass('menu-browse-all'))
                $(this).parents('.allMenu').removeClass('fullWidthMenu');
        } else
            $('.allMenu').removeClass('fullWidthMenu');
    });

    $(document).on("click", ".section-title", function () {
        if ($(this).parents('.section-entity').hasClass('open')) {
            $('.allMenu .section-entity').removeClass('open');
        } else {
            $('.allMenu .section-entity').removeClass('open');
            $(this).parents('.section-entity').addClass('open');
        }
    });

    $(".live-search-input").on("click", function (k) {
        setSearch();
        k.stopPropagation();
        return false
    });

    $(".live-search-input").on("blur", function () {
        fireCloseSearch()
    });

    $(".live-search-input").on("focus", function () {
        setSearch();
        if ($('#website-header.slide-active').length)
            $(".nav-toggle.open").trigger("click");

        if ($('#website-header.r-slide-active').length)
            $(".logged-in-button").trigger("click");
    });

    $(document).on("click", ".close.searching-action-button", function () {
        $(".live-search-input").val("");
        hideSearch()
    });

    $(document).keyup(function (k) {
        if (k.keyCode === 27) {
            $(".live-search-input").blur()
        }
    });

    $(document).on("click", ".category-inner-arrow", function (k) {
        if ($(window).width() <= 1024) {
            k.preventDefault();
            if ($(this).parents("li.category-menu").hasClass('open')) {
                $('ul#service-category-menu li.category-menu').removeClass('open');
            } else {
                $('ul#service-category-menu li.category-menu').removeClass('open');
                $(this).parents("li.category-menu").addClass('open');
            }
            return false
        }
    });

    $(".logo-wrapper").on("click", ".nav-toggle", function () {
        if ($('#website-header.r-slide-active').length)
            $(".logged-in-button").trigger("click");

        const k = $("#website-header").hasClass("slide-active");
        $(".menu-insights-wrapper").height(k ? "0px" : $(window).height());
        $(this).toggleClass("open", !k);
        $(".menu-wrapper li").removeClass('active active-menu');
        $('.backdrop-transparent').toggleClass('hide');
        $('body').toggleClass('open-navbar');
        $(".menu-wrapper .section-entity").removeClass('open');
        $("#website-header").toggleClass("slide-active");
        var search_len = $(".live-search-input").val().length;
        if (search_len > 0) {
            $(".live-search-input").val("");
            hideSearch()
        }
    });

    $(window).resize(function () {
        $('.backdrop-transparent').addClass('hide');
        $('body').removeClass('open-navbar');
        $('#website-header').removeClass("slide-active r-slide-active");
        $('.nav-toggle').removeClass("open");
        $('.category-menu').removeClass('active-menu open');
        $('.section-entity').removeClass('open');
        $('.profile-menu').removeClass('active');
        if ($(window).width() > 1024 && $(".nav-toggle").is(":hidden")) {
            $(".menu-insights-wrapper").removeAttr("style");
            $('.profile-menu').removeAttr("style");
            $('.navbar-nav-li').removeClass('active');
        } else {
            $(".menu-insights-wrapper").css("height", "0px");
        }
    });

    /* Default Search */
    let $inputfield = $('.live-search-input');
    let activeSelection = '';
    let ajaxLiveRevReq = 'ToCanajaxRevReq';
    $(document).on('keyup', '.live-search-input', function (e) {
        var term = $(this).val().trim();
        if (e.keyCode == 40) {
            // 38-up, 40-down
            if (activeSelection === "")
                activeSelection = 0;
            else if ((activeSelection + 1) < $('.live-search-result .result-entity').length)
                activeSelection++;

            $('.live-search-result .result-entity').removeClass('active');
            $('.live-search-result .result-entity:eq(' + activeSelection + ')').addClass('active');
            $('.live-search-input').val($('.live-search-result .result-entity:eq(' + activeSelection + ') .enity-tilte').text());

            return false;
        } else if (e.keyCode == 38) {
            if (activeSelection === "")
                activeSelection = 0;
            else if (activeSelection > 0)
                activeSelection--;

            $('.live-search-result .result-entity').removeClass('active');
            $('.live-search-result .result-entity:eq(' + activeSelection + ')').addClass('active');
            $('.live-search-input').val($('.live-search-result .result-entity:eq(' + activeSelection + ') .enity-tilte').text());

            return false;
        } else if (e.keyCode == 27) {
            $(this).val('');
            $('.live-search-result .result-container').html('');
            $('.empty-search-result').addClass('hide');
            $('.live-search-result').addClass('hide');
            $('.view-all-search-result-section').addClass('hide');
            $('.view-all-search-result-section').find("a").remove();

            return false;
        } else if (e.keyCode == 13) {
            if ($('.live-search-result .result-entity').length > 0) {
                if (activeSelection.length == 0)
                    $("form.website-search-form").unbind().submit();
                else
                    $('.live-search-result .result-entity:eq(' + activeSelection + ') a')[0].click();
            } else
                $("form.website-search-form").unbind().submit();

            return false;
        } else {
            activeSelection = '';
            if (term != '') {
                $('.searching-action-button').removeClass('close').addClass('spin');

                ajaxLiveRevReq = $.ajax({
                    url: DEFAULT_SEARCH_ALGOLIA_ACTION,
                    type: 'GET',
                    dataType: 'JSON',
                    data: {
                        query: $inputfield.val()
                    },
                    beforeSend: function () {
                        if (ajaxLiveRevReq != 'ToCancelPrevReq' && ajaxLiveRevReq.readyState < 3)
                            ajaxLiveRevReq.abort();
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        if (thrownError == 'abort' || thrownError == 'undefined')
                            return;

                        ajaxLiveRevReq.abort();
                    },
                    success: function (response) {
                        if (term != $('.live-search-input').val().trim())
                            return;

                        if (response != 'null' && response != null) {
                            let data = response;
                            if ((data.companies.total_records == 0) && (data.softwares.total_records == 0) && (data.blog.total_records == 0) && (data.menu.total_records == 0) && (data.research.total_records == 0)) {
                                $('.empty-search-result').removeClass('hide');
                                $('.searching-action-button').removeClass('spin');
                                $('.live-search-result').removeClass('hide');
                                $('.menu-result-section').addClass('hide');
                                $('.company-result-section').addClass('hide');
                                $('.software-result-section').addClass('hide');
                                $('.blog-result-section').addClass('hide');
                                $('.research-result-section').addClass('hide');
                                $('.view-all-search-result-section').addClass('hide');
                                $('.view-all-search-result-section').find('a').remove();
                            } else {

                                $('.empty-search-result').addClass('hide');
                                $('.searching-action-button').removeClass('spin').addClass('close');
                                $('.live-search-result').removeClass('hide');
                                $('.view-all-search-result-section').find('a').remove();
                                $('.view-all-search-result-section').append('<a href="' + DEFAULT_SEARCH_ACTION + '?query=' + decodeURIComponent(term).replace(/ /g, '+') +'">View all results <svg width="17px" height="17px" viewBox="0 0 17 17" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><path d="M8.5 0a8.5 8.5 0 1 1 0 17 8.5 8.5 0 1 1 0-17zm.429 5.172c-.229-.229-.6-.229-.828 0s-.229.6 0 .828l1.857 1.857H4.586c-.324 0-.586.262-.586.586s.262.586.586.586h5.455l-1.941 1.942c-.229.229-.229.6 0 .828s.6.229.828 0l2.899-2.899c.229-.229.229-.6 0-.828z" fill="#3a7af3" fill-rule="evenodd"></path></svg></a>');
                                $('.view-all-search-result-section').removeClass('hide');
                                c_Result(data.companies, $inputfield.val());
                                s_Result(data.softwares, $inputfield.val());
                                b_Result(data.blog, $inputfield.val());
                                r_Result(data.research, $inputfield.val());
                                m_Result(data.menu, $inputfield.val());
                            }
                        }
                    }
                });
            } else {
                $(this).val('');
                $('.searching-action-button').removeClass('spin');
                $('.live-search-result .result-container').html('');
                $('.empty-search-result').addClass('hide');
                $('.live-search-result').addClass('hide');
                $('.view-all-search-result-section').addClass('hide');
                $('.view-all-search-result-section').find('a').remove();
            }
        }
    });
    /* End of Default Search */

    $('.reviewer-logged-in-error').on('click', function ()
    {
        notificationMessage("You are currently logged in as a user. Kindly log in from a vendor profile to continue.", 'alert-danger');
    });
});

!function () {
    window.lazyLoadOptions = {
        elements_selector: ".lazy"
    },
        window.addEventListener("LazyLoad::Initialized", (function (e) {
                window.lazyLoadInstance = e.detail.instance
            }
        ), !1);
    var e = function () {
        var e, t;
        if ("IntersectionObserver" in window) {
            e = document.querySelectorAll(".lazy");
            var n = new IntersectionObserver((function (e) {
                    $.each(e, (function (e, t) {
                            if (t.isIntersecting) {
                                var r = t.target;
                                r.src = r.dataset.src,
                                    r.classList.remove("lazy"),
                                    n.unobserve(r)
                            }
                        }
                    ))
                }
            ));
            $.each(e, (function (e, t) {
                    n.observe(t)
                }
            ))
        } else
            e = document.querySelectorAll(".lazy"),
                r(),
                document.addEventListener("scroll", r),
                window.addEventListener("resize", r),
                window.addEventListener("orientationChange", r);

        function r() {
            t && clearTimeout(t),
                t = setTimeout((function () {
                        var t = window.pageYOffset;
                        $.each(e, (function (e, n) {
                                n.offsetTop < window.innerHeight + t && (n.src = n.dataset.src,
                                    n.classList.remove("lazy"))
                            }
                        )),
                        0 === e.length && (document.removeEventListener("scroll", r),
                            window.removeEventListener("resize", r),
                            window.removeEventListener("orientationChange", r))
                    }
                ), 20)
        }
    };
    window.addEventListener("DOMContentLoaded", e, !1),
        window.addEventListener("DOMNodeInserted", e, !1);

    e = ".custom_tooltip",
        (n = $(".container")).off("mouseover"),
        n.on("mouseover", "".concat(e), (function () {
                var t = $(this).attr("data-tooltip-position")
                    , e = document.createElement("div")
                    , n = $(this).attr("data-props")
                    , r = $(this).attr("data-content")
                    , i = "";
                n && (i = n),
                    e.setAttribute("class", "custom_tooltip__container ".concat(i)),
                    e.insertAdjacentHTML("beforeend", r),
                    t ? $(this).find("".concat(t)).append(e) : $(this).append(e)
            }
        )),
        n.off("mouseout"),
        n.on("mouseout", "".concat(e), (function () {
                $(this).find(".custom_tooltip__container").remove()
            }
        ));
}();
