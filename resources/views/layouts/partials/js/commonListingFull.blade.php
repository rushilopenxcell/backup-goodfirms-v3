<script data-cfasync="false" defer type="text/javascript">
    function validURL(a) {
        return !!/^(https?:\/\/)?((([a-z\d]([a-z\d-]*[a-z\d])*)\.)+[a-z]{2,}|((\d{1,3}\.){3}\d{1,3}))(\:\d+)?(\/[-a-z\d%_.~+]*)*(\?[;&a-z\d%_.~+=-]*)?(\#[-a-z\d_]*)?$/i.test(a)
    }
    function generateFilterUrl(pURL = '') {
        let url = window.location.href.split('?')[0];
        //let furl = url;
        let furl = window.location.href;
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


        if (sortBy !== 'any' && sortBy !== 'relevance' && sortBy ) {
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

        if (furl != url) {
            $('.directory-list').css('opacity', '0.3');
            window.location = url;
        }
    }
    const detailsList = document.querySelectorAll("#faqs details");
    function handleDetailToggle(event) {
        if (!event.target.open) return;
        for (let details of detailsList) {
            details.open = details === event.target;
        }
    }
    for (let details of detailsList) {
        details.addEventListener("toggle", handleDetailToggle);
    }
    let lastId,
        buyerGuidesItems = $('aside.table-of-contents').find("ul li a"),
        // Anchors corresponding to menu items
        scrollItems = buyerGuidesItems.map(function(){
            let item = $($(this).attr("href"));
            if (item.length) { return item; }
        });
    function buyersGuide()
    {
        let fromTop = $(this).scrollTop()+(21);

        let cur = scrollItems.map(function(){
            if ($(this).offset().top < fromTop)
                return this;
        });

        cur = cur[cur.length-1];

        let id = cur && cur.length ? cur[0].id : "";
        if(!id)
            id = 'bgtopic0';
        if (lastId !== id) {
            lastId = id;

            let $activeLink = buyerGuidesItems.filter("[href='#" + id + "']");
            let $activeListItem = $activeLink.parent();
            let $scrollableContainer = $activeListItem.closest('.table-of-contents ul'); // Replace with the actual selector of your VERTICALLY scrollable container

            if ($scrollableContainer.length) {
                let containerTop = $scrollableContainer.offset().top;
                let containerBottom = containerTop + $scrollableContainer.height();
                let itemTop = $activeListItem.offset().top;
                let itemBottom = itemTop + $activeListItem.outerHeight();

                if (itemTop < containerTop) {
                    $scrollableContainer.animate({
                        scrollTop: $scrollableContainer.scrollTop() + (itemTop - containerTop) - 10 // Adjust buffer as needed
                    }, 300); // Add animation
                } else if (itemBottom > containerBottom) {
                    $scrollableContainer.animate({
                        scrollTop: $scrollableContainer.scrollTop() + (itemBottom - containerBottom) + 10 // Adjust buffer as needed
                    }, 300); // Add animation
                }
            }

            buyerGuidesItems
                .parent().removeClass("active")
                .end().filter("[href='#"+id+"']").parent().addClass("active");
        }
    }
    function setFullHeight() {
        let vh = window.innerHeight * 0.01;
        document.documentElement.style.setProperty('--vh', `${vh}px`);
    }

    let lastNavId,
        listNavItems = $('#listTab').find("ul li a"),
        // Anchors corresponding to menu items
        scrollNavItems = listNavItems.map(function(){
            let item = $($(this).attr("href"));
            if (item.length) { return item; }
        });
    function  listNavTabs()
    {
        let fromTop = $(this).scrollTop()+(10);

        let cur = scrollNavItems.map(function(){
            if ($(this).offset().top < fromTop)
                return this;
        });

        cur = cur[cur.length-1];

        let id = cur && cur.length ? cur[0].id : "";
        if(!id)
            id = 'firms';
        if (lastNavId !== id) {
            lastNavId = id;

            listNavItems
                .parent().removeClass("active")
                .end().filter("[href='#"+id+"']").parent().addClass("active");
        }
    }
    setFullHeight();
    $(window).scroll(function(){
        if ($(window).width() > 1024) {
            buyersGuide();
        }
        if ($(window).width() > 767) {
            listNavTabs();
        }
    });
    window.addEventListener('resize', setFullHeight);
    $(window).resize(function() {
        if ($(window).width() > 1024) {
            $('#filter').removeAttr('style');
            $('.firm-container').removeClass('filterOpened');
        }
        if($(window).width() < 768) {
            setFullHeight();
        }
    });

    $(".nofollow a").each(function() {
        if (validURL($(this).attr("href"))) {
            let a = new URL($(this).attr("href")).hostname;
            a && 0 > a.indexOf("goodfirms.co") && $(this).attr("rel", "nofollow")
        }
    })
    $(document).on("click", ".read-more-intro", function() {
        $(".introduction-text")
            .removeClass("mini-content"), $(".page-intro-text")
            .hasClass("head-content-more") && $(".page-intro-text")
            .removeClass("head-content-more")
            .addClass("head-content-less"), $(".page-intro-text")
            .hasClass("m-head-content-more") && $(".page-intro-text")
            .removeClass("m-head-content-more")
            .addClass("m-head-content-less"), $(this)
            .html("Read less"), $(this)
            .addClass("read-less-intro")
            .removeClass("read-more-intro")
    })
    $(document).on("click", ".read-less-intro", function() {
        $(".introduction-text")
            .addClass("mini-content"), $(".page-intro-text")
            .hasClass("head-content-less") && $(".page-intro-text")
            .removeClass("head-content-less")
            .addClass("head-content-more"), $(".page-intro-text")
            .hasClass("m-head-content-less") && $(".page-intro-text")
            .removeClass("m-head-content-less")
            .addClass("m-head-content-more"), $(this)
            .html("Read more"), $(this)
            .addClass("read-more-intro")
            .removeClass("read-less-intro")
    })
    $(".filterToggle").click(function(){
        $(this).parents('.filter-input').find('li.more').toggleClass("hide");
        if ($(this).text() === 'View all') {
            $(this).text('View less');
        } else {
            $(this).text('View all');
            $(this).text('View all');
        }
    });
    $(document)
        .on("change", ".filter-input input[type=checkbox]", function() {
            $(this)
                .is(":checked") ? $(this)
                .parents("label")
                .addClass("checked") : $(this)
                .parents("label")
                .removeClass("checked");
            let a = $(this)
                .parents(".filter-input")
                , b = a.find("input[type='checkbox']:checked")
                .length;
            1 === b ? (a.find(".filter-selected")
                .html(a.find("input[type='checkbox']:checked")
                    .attr("data_name")), a.find(".filter-selection")
                .addClass("selected")) : 0 === b ? (a.find(".filter-selected")
                .html(""), a.find(".filter-selection")
                .removeClass("selected")) : (a.find(".filter-selected")
                .html(b + " Selected"), a.find(".filter-selection")
                .addClass("selected"))
        })
    $(document)
        .on("click", "#filter .filter-input-action .apply-filter-action", function() {
            generateFilterUrl()
        });
    $(document)
        .on("click", ".selected-input", function() {
            let a = $(this).data("url");
            $(this).remove();
            $(".directory-list").css("opacity", "0.3");
            window.location.href = a;
        });
    $(document).on('click', '.show-filter', function () {
        $('#filter').show();
        $('.firm-container').addClass('filterOpened')
    });
    $(document).on('click', '.back-filter', function() {
        $('#filter').hide();
        $('.firm-container').removeClass('filterOpened');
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
    $('.table-of-contents a[href^="#"],.nav.nav-tabs a[href^="#"]').on('click', function (e) {
        e.preventDefault();
        $(document).off('scroll');
        $(this).parents('ul').find('li').removeClass('active');
        $(this).parents('li').addClass('active');
        let $target = $('#' + this.hash.substring(1)),
            scrollUpTo = $target.offset().top - 20;

        $('html, body').stop().animate({
            'scrollTop': scrollUpTo,
        }, 1000, 'swing', function () {
            $('html,body').scrollTop(scrollUpTo);
        });
    });
</script>
