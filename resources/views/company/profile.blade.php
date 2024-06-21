@extends('layouts.default')

@include('company.partials.header')
@include('company.partials.tab')
@include('company.partials.tab.overview')

@include('company.reviews')
@include('company.noreviews')
@include('company.ebooks')
@include('company.notClaimedProfile')

@section('content')
    <main class="firm-profile" itemscope itemtype="https://schema.org/Organization">
        @yield('companyHeader')
        @yield('companyTab')
        @yield('companyTabOverview')

        @if((isset($serviceFoci) && $serviceFoci->isNotEmpty()) || (isset($clientFocus) && $clientFocus->isNotEmpty()) || (isset($industryFoci) && $industryFoci->isNotEmpty()))
            @include('company.partials.tab.focus-area')
            @yield('companyTabFocus')
        @endif

        @isset($interview)
            @include('company.partials.tab.interview')
            @yield('companyTabInterview')
        @endisset

        @if((isset($keyClients) && $keyClients->isNotEmpty()) || (isset($companyPortfolio) && $companyPortfolio->isNotEmpty()))
            @include('company.partials.tab.portfolios')
            @yield('companyTabPortfolio')
        @endif

        @if($nonFeaturedReviews->count())
            @yield('reviews')
        @else
            @yield('noreviews')
        @endif

        @yield('ebooks')

        @if(!$company->is_claimed)
            @yield('notClaimedProfile')
        @endif
    </main>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ url('static/css/profile.css') }}?v={{filemtime('static/css/profile.css')}}" >
@endsection

@section('js')
    <script type="text/javascript" src="{{ asset_url('/static/js/carousel.js') }}"></script>
    <script type="text/javascript" src="{{ asset_url('static/js/jquery.validate.min.js', true) }}"></script>
    <script type="text/javascript" async src="https://platform.twitter.com/widgets.js"></script>
    <script data-cfasync="false" type="text/javascript">
         window.fbAsyncInit = function () {FB.init({appId: '{{ env('FB_APP_ID') }}',xfbml: true,version: 'v2.10'});FB.AppEvents.logPageView();};
        (function (d, s, id) {var js, fjs = d.getElementsByTagName(s)[0];if (d.getElementById(id)) {return;}js = d.createElement(s);js.id = id;js.src = "//connect.facebook.net/en_US/sdk.js";fjs.parentNode.insertBefore(js, fjs);}(document, 'script', 'facebook-jssdk'));
    </script>
    <script data-cfasync="false" type="text/javascript">!function (d, s, id) {var js, fjs = d.getElementsByTagName(s)[0];if (!d.getElementById(id)) {js = d.createElement(s);js.id = id;js.src = "//platform.twitter.com/widgets.js";fjs.parentNode.insertBefore(js, fjs);}}(document, "script", "twitter-wjs");</script>
    <script type="text/javascript">
        @if($company->sponsor_type <= 0)
            let t = 'slideInProfileCtaSeen';
            if (!sessionStorage.getItem(t)) {
                setTimeout(function () {
                    $('main.firm-profile').append('<div class="call-to-action-slide" id="profileCta"><button type="button" class="close-slide" aria-label="listing cta close button"><span class="icon-bar"></span><span class="icon-bar"></span></button><h4>Get a Free Personalized Shortlist</h4><p>Click below to get a curated list of companies that best-fit your project requirements.</p><a class="cta-link" href="' + COMPANY_RECOMMENDATION_ACTION + '">Get Free Shortlist</a></div>');
                    let i = $('#profileCta');
                    i.addClass('show'),
                        sessionStorage.setItem(t, 'true');

                    i.on('click', '.close-slide', (function () {
                        i.addClass('out'),
                            setTimeout((function () {
                                i.hide()
                            }), 2000)
                    }))
                }, 3000);
            }
        @endif

        let lastId,
            topMenu = $("#profile-tab-wrapper"),
            topMenuHeight = topMenu.outerHeight()+15,
            // All list items
            menuItems = topMenu.find("ul li a"),
            // Anchors corresponding to menu items
            scrollItems = menuItems.map(function(){
                let item = $($(this).attr("href"));
                if (item.length) { return item; }
            });

        let header = document.getElementById("profile-tab-wrapper");
        function stickHead() {
            let sticky = 330;
            if ($(window).width() <= 1024)
                sticky = 268;

            if (window.pageYOffset > sticky) {
                header.classList.add("sticky");
            } else {
                header.classList.remove("sticky");
            }
        }

        $( window ).on( 'resize', function() {
            stickHead();
        }).resize();

        $( window ).bind( 'scroll', function() {
            stickHead();
        });

        function labnolIframe( div ) {

            var iframe = document.createElement( 'iframe' );
            iframe.setAttribute( 'src', 'https://www.youtube.com/embed/' + div.dataset.id + '?autoplay=1&rel=0' );
            iframe.setAttribute( 'frameborder', '0' );
            iframe.setAttribute( 'allowfullscreen', '1' );
            iframe.setAttribute( 'allow', 'accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture' );

            div.parentNode.replaceChild( iframe, div );
        }

        function initYouTubeVideos() {

            let playerElements = document.getElementsByClassName( 'youtube-player' );

            for( let n = 0; n < playerElements.length; n++ ) {

                let videoId = playerElements[n].dataset.id,
                    div = document.createElement( 'div' ),
                    div2 = document.createElement( 'div' ),
                    playButton = document.createElement( 'div' ),
                    thumbNode = document.createElement( 'img' ),
                    defautimg = 'https://i.ytimg.com/vi/' + videoId + '/hqdefault.jpg',
                    //loaderimg = 'img/goodfirms-loader-logo.svg';
                    loaderimg = 'https://i.ytimg.com/vi/' + videoId + '/hqdefault.jpg';

                div2.setAttribute( 'class', 'ytimg-out');
                div.setAttribute( 'class', 'ytimg-layout' );
                div.setAttribute( 'data-id', videoId );
                div2.setAttribute( 'style', 'background:url( https://i.ytimg.com/vi/' + videoId + '/hqdefault.jpg)' );

                thumbNode.src = loaderimg;
                thumbNode.setAttribute( 'class', 'lazy' );
                thumbNode.setAttribute( 'data-src', defautimg );
                div.appendChild( thumbNode );

                playButton.setAttribute( 'class', 'play' );
                playButton.innerHTML = '<svg height="100%" version="1.1" viewBox="0 0 68 48" width="100%"><path class="ytp-large-play-button-bg" d="M66.52,7.74c-0.78-2.93-2.49-5.41-5.42-6.19C55.79,.13,34,0,34,0S12.21,.13,6.9,1.55 C3.97,2.33,2.27,4.81,1.48,7.74C0.06,13.05,0,24,0,24s0.06,10.95,1.48,16.26c0.78,2.93,2.49,5.41,5.42,6.19 C12.21,47.87,34,48,34,48s21.79-0.13,27.1-1.55c2.93-0.78,4.64-3.26,5.42-6.19C67.94,34.95,68,24,68,24S67.94,13.05,66.52,7.74z" fill="#f00"></path><path d="M 45,24 27,14 27,34" fill="#fff"></path></svg>';
                div.appendChild( playButton );

                div.onclick = function() {
                    labnolIframe( this );
                };

                playerElements[n].appendChild( div );
                playerElements[n].appendChild( div2 );
            }
        }

        function validURL(str) {

            let pattern = new RegExp('^(https?:\\/\\/)?' + // protocol
                '((([a-z\\d]([a-z\\d-]*[a-z\\d])*)\\.)+[a-z]{2,}|' + // domain name
                '((\\d{1,3}\\.){3}\\d{1,3}))' + // OR ip (v4) address
                '(\\:\\d+)?(\\/[-a-z\\d%_.~+]*)*' + // port and path
                '(\\?[;&a-z\\d%_.~+=-]*)?' + // query string
                '(\\#[-a-z\\d_]*)?$', 'i'); // fragment locator
            return !!pattern.test(str);
        }

        document.addEventListener( 'DOMContentLoaded', initYouTubeVideos );

        $( '.profile-tab-wrapper ul.nav-tabs' ).find( 'li a[href^="#"]' ).on( 'click', function() {

            if(!$(this).parent().hasClass('active')) {
                let container = $($(this).attr('href'));
                if (container.length) {
                    let scrollAmount = (container.attr('id') != 'overview') ? container.offset().top - $('#profile-tab-wrapper').outerHeight() : 0;
                    $('html, body').animate({
                        scrollTop: scrollAmount
                    }, 1e3);
                }
            }
            return false;
        });

        $(document).on('click', '.read-more-summary', function () {
            $('.mini-content').find('.hide').removeClass('hide');
            $(this).remove();
        });
        $(document).on('click', '.show-full-review', function () {
            $(this).parents('.review-details').removeClass('short');
        });
        $(document).on('click', '.hide-full-review', function () {
            $([document.documentElement, document.body]).animate({
                scrollTop: $(this).parents('.review-container').offset().top - topMenuHeight
            }, 1e3);
            $(this).parents('.review-details').addClass('short');
        });
        $(document).on('click', '.read-full-interview', function () {
            $(this).parents('.interview-qna-wrapper').removeClass('short');
        });
        $(document).on('click', '.read-less-interview', function () {
            $(this).parents('.interview-qna-wrapper').addClass('short');
        });
        $(document).on('click', '.show-all-location', function () {
            $(this).parents('.profile-locations').removeClass('short');
        });
        $(document).on('click', '.show-less-location', function () {
            $(this).parents('.profile-locations').addClass('short');
        });
        $(document).on('click', '.show-all-portfolios', function () {
            $(this).parents('.portfolio-list').removeClass('short');
        });
        $(document).on('click', '.show-less-portfolios', function () {
            $(this).parents('.portfolio-list').addClass('short');
        });

        $(document).ready(function () {
            $('#servicesSelectBox .filter-selected').html($('#servicesSelectBox > ul > li.checked').html());
            $('#sortSelectBox .filter-selected').html($('#sortSelectBox > ul > li.checked').html());
            $("#claimed-message").hide();
            $('.review-summary p > a').attr('rel','nofollow');

            const url = window.location.href,
                urlElements = url.split('#');

            if (urlElements[1] && $("#" + urlElements[1]).length) {
                $([document.documentElement, document.body]).animate({
                    scrollTop: $("#" + urlElements[1]).offset().top - topMenuHeight
                }, 1e3);
                if ($(window).width() <= 767)
                {
                    $("#" + urlElements[1]).addClass('open');
                }
            }

            $(document).on("click",".sharing-button", function(e) {
                let reviewId = $(this).parents('.review-container').attr('id');
                /*let title = $('#'+reviewId).find('h2').text();
                console.log(title);
                let url = $(location).attr('href');*/

                var title = $(this).attr( 'data-title' ),
                    url = $(this).attr( 'data-url' );

                let lnkUrl = 'https://linkedin.com/shareArticle?mini=true&amp;url='+encodeURIComponent(url)+'&amp;title='+title+'%20%7C%20GoodFirms.co';
                let fbUrl = 'https://www.facebook.com/sharer/sharer.php?u='+encodeURIComponent(url)+'&amp;description='+title+'s%20%7C%20GoodFirms.co';
                let twUrl = 'https://twitter.com/intent/tweet?text='+title+'s%20%7C%20GoodFirms.co&amp;url='+encodeURIComponent(url);
                let mailTo = 'subject='+title+' | GoodFirms.co&amp;body='+encodeURIComponent(url);
                let sharePopUp =  '<div id="sharingModal" class="share-modal modal"><div class="modal-dialog"><div class="modal-content"><h4 class="modal-heading">Copy {{ $company->company_name }} review link below</h4><div class="input-wrapper"><input type="text" value="'+url+'" name="Sharing link" class="sharing-input" readonly="readonly"><button aria-label="Sharing Link Copy" class="sharing-button-copy" type="button">Copy</button></div><div>OR</div><p>Share GoodFirms review via email or social media</p><div class="sharing-modal-social-buttons"><a href="'+lnkUrl+'" target="_blank" class="sharing-linkedin" title="LinkedIn Sharing"></a><a href="'+fbUrl+'" target="_blank" class="sharing-facebook" title="Facebook Sharing"></a><a href="'+twUrl+'" target="_blank" class="sharing-twitter" title="Twitter Sharing"></a><a href="mailto:?'+mailTo+'" class="sharing-mail" title="Sharing Email"></a></div></div></div></div>';
                // document.body.innerHTML += sharePopUp;
                $(sharePopUp).appendTo('body');
                $('.backdrop-transparent').removeClass('hide');
            });

            $(document).mouseup(function(e)  {
                let container = $(".modal-dialog");
                if (!container.is(e.target) && container.has(e.target).length === 0)
                {
                    if ($('.share-modal').length > 0) {
                        $('.share-modal').remove();
                        $('.backdrop-transparent').addClass('hide');
                    }
                }
            });
            $(document).on('keydown', function(event) {

                if (event.key == "Escape") {
                    if ($('.share-modal').length > 0) {

                        $('.share-modal').remove();
                        $('.backdrop-transparent').addClass('hide');
                    }
                }
            });

            $(document).on('click','.sharing-button-copy,.sharing-input',function(){
                document.copyButton = true;
                document.execCommand("copy");
            });

            document.addEventListener("copy", function(event) {
                if (document.copyButton) {
                    event.preventDefault();
                    if (event.clipboardData) {
                        event.clipboardData.setData("text/plain", $('.sharing-input').val());
                        $('.sharing-button-copy').text('Copied!');
                        $('.sharing-button-copy').addClass('sharing-button-copied');
                        setTimeout(function () {
                            $('.sharing-button-copy').text('Copy');
                            $('.sharing-button-copy').removeClass('sharing-button-copied')
                        }, 3000);
                        console.log(event.clipboardData.getData("text"))
                    }
                    document.copyButton = false;
                }
            });
        });

        $(window).scroll(function(){
            let fromTop = $(this).scrollTop()+(topMenuHeight + 10);

            let cur = scrollItems.map(function(){
                if ($(this).offset().top < fromTop)
                    return this;
            });

            cur = cur[cur.length-1];

            let id = cur && cur.length ? cur[0].id : "";
            if(!id)
                id = 'overview';
            if (lastId !== id) {
                lastId = id;
                // Set/remove active class
                menuItems
                    .parent().removeClass("active")
                    .end().filter("[href='#"+id+"']").parent().addClass("active");
            }
        });

        $('.carousel').carousel();
        $(document).on("click", "h2 .collapse", function (k) {
            if ($(window).width() <= 767)
            {
                k.preventDefault();
                if($(this).parents("section").hasClass('open'))
                {
                    $(this).parents("section").removeClass('open');
                }
                else
                {
                    $('section').removeClass('open');
                    $(this).parents("section").addClass('open');
                }
                return false
            }
        });

        $(document).on('click', '.portfolio-image-overlay', function (e) {
            e.preventDefault();
            let container = $( this ).parents( '.portfolio-card' );
            $( '.portfolio-preview' ).find( 'h3' ).html( container.find( '.portfolio-meta-title' ).html() );
            $( '.portfolio-preview' ).find( '.portfolio-images-container' ).html( container.find( '.portfolio-images-card' ).html() );
            $( '.portfolio-preview' ).find( '.portfolio-meta-container' ).html( container.find( '.portfolio-meta-card' ).html() );
            $( '.portfolio-preview' ).addClass('show');

            container = $( '.portfolio-list' );
            let scrollAmount = container.offset().top - 75;
            $( 'html, body' ).animate({
                scrollTop: scrollAmount
            }, 1e3);
            return false;
        });

        $(document).on('click', '.closePortfolio', function () {
            $(this).parents('.portfolio-preview').removeClass('show');
            let container = $( '.portfolio-list' ),
                scrollAmount = container.offset().top - 75;
            $( 'html, body' ).animate({
                scrollTop: scrollAmount
            }, 1e3);
            return false;
        });

        $(document).on('click','.filter-selection',function(){
            let eleSection = $(this).parents(".reviews-filter-input");
            eleSection.toggleClass('open');
            $(".reviews-filter-input").not(eleSection).removeClass('open');
        });
        $(document).mouseup(function(e)
        {
            let container = $(".reviews-filter-input");
            // if the target of the click isn't the container nor a descendant of the container
            if (!container.is(e.target) && container.has(e.target).length === 0)
                $(".reviews-filter-input").removeClass('open');
        });

        $(document).on('click', '.show-all-ebooks', function () {
            $(this).parents('.ebooks-list').removeClass('short');
        });
        $(document).on('click', '.show-less-ebooks', function () {
            $(this).parents('.ebooks-list').addClass('short');
        });
        $(document).on('click', '.ebook-image-overlay', function (e) {
            e.preventDefault();
            let container = $( this ).parents( '.ebook-card' );
            $( '.ebooks-preview' ).find( 'h3' ).html( container.find( '.ebookTitle' ).val() );
            let download = container.find( '.ebookTotalDownload' ).val();
            if(download <=  1)
                $( '.ebooks-preview' ).find( '.ebooks-download' ).html( download+' Download' );
            else
                $( '.ebooks-preview' ).find( '.ebooks-download' ).html( download+' Downloads' );

            $( '.ebooks-preview' ).find( '.ebooks-description' ).html( container.find( '.ebookDescription' ).val() );
            $( '.ebooks-preview' ).find( '.portfolio-meta-container' ).html( container.find( '.portfolio-meta-card' ).html() );

            let downloadURL = '/company_resources/download/'+container.find( '.ebookSlug' ).val();
            $( '.ebooks-preview' ).find("form").attr('action',downloadURL);
            $( '.ebooks-preview' ).addClass('show');
            $( '.ebooks-preview' ).find("img").prop("alt", container.find( '.ebookTitle' ).val());
            $( '.ebooks-preview' ).find("img").prop("src", container.find( 'img' ).attr('src'));

            container = $( '.ebooks-preview' );
            let scrollAmount = container.offset().top - 25;
            $( 'html, body' ).animate({
                scrollTop: scrollAmount
            }, 1e3);
            return false;
        });
        $(document).on('click', '.closeEbooks', function () {
            $(this).parents('.ebooks-preview').removeClass('show');
        });
        $(document).on('click', '.claim-profile-btn', function () {
            $('.claim-profile-form').addClass('show');
            $(this).remove();
        });

        $(document).on('click', '#servicesSelectBox > ul > li', function ()
        {
            var params = JSON.parse($('#servicesSelectBox').attr('data-query'));
            var id = $(this).attr('data-filter');
            params.filter_by_service = id;
            makeurl(params,'','servicesSelectBox');
        });

        $(document).on('click', '#sortSelectBox > ul > li', function ()
        {
            var params = JSON.parse($('#sortSelectBox').attr('data-query'));
            var val = $(this).attr('data-sort');
            params.sort_by = val;
            makeurl(params,val,'sortSelectBox');
        });

        function makeurl(params,val,type)
        {
            var url = document.location.href.split('?')[0];
            url = url.split('#')[0];
            var arr = [];
            for(let x in params){
                if (x + "=" + params[x] !== "page=" + params.page){
                    arr.push(x + "=" + params[x]);
                }
            }
            if ( (type == 'servicesSelectBox' && params.filter_by_service) || (type == 'sortSelectBox') ){
                url += '?' + arr.join('&');
            }

            url += '#reviews';
            if (val){
                ajaxSortBy(url,val);
                // document.location = url; // if use Sort By: using reload page then uncomment this line and comment  ajaxSortBy(url,val); this function
            } else {
                ajaxServicesSortBy(url);
                // document.location = url; // if use Services Sort By: using reload page then uncomment this line and comment  ajaxServicesSortBy(url); this function
            }

        }

        //Reviews Services:
        function ajaxServicesSortBy(url){
            var prevUrl = '' . concat( window.location.pathname ) . concat( window.location.search ) . concat( window.location.hash );
            $.ajax({
                type: 'GET',
                url: url,
                datatype: 'html',
                beforeSend: function() {
                    var container = $( '#reviews' );
                    if( container.length ) {
                        $( 'html, body' ).animate({
                            scrollTop: container.offset().top - topMenuHeight
                        }, 1e3);
                    }
                },
                success: function( e ) {

                    window.history.pushState( "", "", url ),
                        sessionStorage.setItem( prevUrl, prevUrl ),
                        sessionStorage.setItem( url, url );

                    if( $( '#reviews' ).length ) {

                        $( '#reviews' ).html( e );
                        $('#servicesSelectBox .filter-selected').html($('#servicesSelectBox > ul > li.checked').html());
                        $('#sortSelectBox .filter-selected').html($('#sortSelectBox > ul > li.checked').html());
                        $('.review-summary p > a').attr('rel','nofollow')
                        initYouTubeVideos();
                        reInitLazyLoad();
                    }
                },
                error: function() {
                    window.location = url
                }
            })
        }

        //Reviews Sort By:
        function ajaxSortBy(url,val){
            var prevUrl = '' . concat( window.location.pathname ) . concat( window.location.search ) . concat( window.location.hash );
            $.ajax({
                type: 'GET',
                url: url,
                datatype: 'html',
                beforeSend: function() {
                    let container = $( '#reviews' );
                    if( container.length ) {
                        $( 'html, body' ).animate({
                            scrollTop: container.offset().top - topMenuHeight
                        }, 1e3);
                    }
                },
                success: function( e ) {

                    window.history.pushState( "", "", url ),
                        sessionStorage.setItem( prevUrl, prevUrl ),
                        sessionStorage.setItem( url, url );

                    if( $( '#reviews' ).length ) {

                        $( '#reviews' ).html( e );
                        if (val == 'relevance'){
                            $('#sortByRelevance').addClass('checked');

                            $('#sortByMostRecent').removeClass('checked');
                            $('#sortByRatingDesc').removeClass('checked');
                            $('#sortByRatingAsc').removeClass('checked');
                        }
                        $('#servicesSelectBox .filter-selected').html($('#servicesSelectBox > ul > li.checked').html());
                        $('#sortSelectBox .filter-selected').html($('#sortSelectBox > ul > li.checked').html());
                        $('.review-summary p > a').attr('rel','nofollow')
                        initYouTubeVideos();
                        reInitLazyLoad();
                    }
                },
                error: function() {
                    window.location = url
                }
            })
        }

        //pagination
        $( '#reviews' ).delegate( '.all-reviews-container .pagination li a', 'click', function( e ) {

            let that, currentUrl, prevUrl;
            e.preventDefault(),
                that = $( this ),
                currentUrl = '' . concat( that.attr( 'data-href' ), '#reviews' ),
                prevUrl = '' . concat( window.location.pathname ) . concat( window.location.search ) . concat( window.location.hash );
            $.ajax({
                type: 'GET',
                url: currentUrl,
                datatype: 'html',
                beforeSend: function() {

                    that.addClass( 'loading' );
                    var container = $( '#reviews' );

                    if( container.length ) {

                        scrollAmount = container.offset().top - ( ( ( ( $('#profile-tab-wrapper').length ) ? $('#profile-tab-wrapper').outerHeight() : 0 ) + ( ( $('.entity-detail-sticky-header-wrapper.sticky').length ) ? $('.entity-detail-sticky-header-wrapper.sticky').outerHeight() : 89.08 ) ) - 1);

                        $( 'html, body' ).animate({
                            // scrollTop: scrollAmount
                            scrollTop: container.offset().top - topMenuHeight
                        }, 1e3);
                    }
                }
            }).done( function( e ) {

                window.history.pushState( '', '', currentUrl ),
                    sessionStorage.setItem( prevUrl, prevUrl ),
                    sessionStorage.setItem( currentUrl, currentUrl );


                if( $( '#reviews' ).length ) {

                    $( '#reviews' ).html( e );
                    $('#servicesSelectBox .filter-selected').html($('#servicesSelectBox > ul > li.checked').html());
                    $('#sortSelectBox .filter-selected').html($('#sortSelectBox > ul > li.checked').html());
                    $('.review-summary p > a').attr('rel','nofollow')
                    initYouTubeVideos();
                    reInitLazyLoad();
                }
            }).fail( function() {
                window.location = currentUrl
            });
        });

        function reInitLazyLoad() {

            var e;if("IntersectionObserver"in window){e=document.querySelectorAll(".lazy");var n=new IntersectionObserver(function(e,t){e.forEach(function(e){if(e.isIntersecting){var t=e.target;t.src=t.getAttribute("data-src"),t.classList.remove("lazy"),n.unobserve(t)}})});e.forEach(function(e){n.observe(e)})}else{var t;function r(){t&&clearTimeout(t),t=setTimeout(function(){var n=window.pageYOffset;e.forEach(function(e){e.offsetTop<window.innerHeight+n&&(e.src=e.getAttribute("data-src"),e.classList.remove("lazy"))}),0==e.length&&(document.removeEventListener("scroll",r),window.removeEventListener("resize",r),window.removeEventListener("orientationChange",r))},20)}e=document.querySelectorAll(".lazy"),document.addEventListener("scroll",r),window.addEventListener("resize",r),window.addEventListener("orientationChange",r)};
        }

        $( document ).on( 'click', '.facebook-share-btn', function() {

            var title = $( this ).parents( '.social-share-wrapper' ).attr( 'data-title' ),
                url = $( this ).parents( '.social-share-wrapper' ).attr( 'data-url' ),
                description = $( this ).parents( '.social-share-wrapper' ).attr( 'data-desc' ),
                src = $( this ).parents( '.social-share-wrapper' ).attr( 'data-img' );

            FB.ui({
                    method: 'share_open_graph',
                    action_type: 'og.shares',
                    action_properties: JSON.stringify({
                        object: {
                            'og:url': url,
                            'og:title': title,
                            'og:description': description,
                            'og:image': src,
                            'og:image:width': "115",
                            'og:image:height': "115"
                        }
                    })
                },
                function( response ) {
                });
        });

        $( document ).on( 'click', '.linkedin-share-btn', function() {

            let title = $( this ).parents( '.social-share-wrapper' ).attr( 'data-title' ),
                url = $( this ).parents( '.social-share-wrapper' ).attr( 'data-url' ),
                furl = url + '&title=' + title;

            window.open( 'http://www.linkedin.com/shareArticle?mini=true&url=' + furl, '', 'left=0,top=0,width=650,height=420,personalbar=0,toolbar=0,scrollbars=0,resizable=0' );

        });

        $.validator.addMethod("lettersonly", function(value, element) {
            return this.optional(element) || /^[A-Za-z\s]+$/i.test(value);}, "Letters are allowed only");

        $.validator.addMethod("email", function(value, element) {
            return this.optional(element) || /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,13}$/.test(value);}, 'Invalid email');

        $( '#RequestClaimForm' ).validate({
            rules: {
                "firstname": {
                    required: true,
                    minlength: 2,
                    maxlength: 25,
                    lettersonly: true
                },
                "lastname": {
                    required: true,
                    minlength: 2,
                    maxlength: 25
                },
                "email": {
                    required: true,
                    minlength: 2,
                    maxlength: 100,
                    email:true
                }
            },
            messages: {
                "firstname": {
                    required: "Please enter your firstname",
                    minlength: "Firstname must be of minimum 2 digits",
                    maxlength: "Firstname must be of maximum 25 digits",
                    lettersonly: "Firstname must be in alphabets"
                },
                "lastname": {
                    required: "Please enter your lastname",
                    minlength: "Lastname must be of minimum 2 digits",
                    maxlength: "Lastname must be of maximum 25 digits"
                },
                "email": {
                    required: "Please enter your email",
                    minlength: "Email is too short",
                    maxlength: "Email is too long",
                    email:"Please enter valid email address"
                }
            },
            submitHandler: function( form ) {

                $.ajax({
                    url: '{{ route('company.claimProfile') }}',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    type: 'POST',
                    data: $( form ).serialize(),
                    dataType: 'json',
                    beforeSend: function() {

                        $( '.error-msg-wrapper' ).html( '' ).parent().addClass( 'hide' );
                        $( '#RequestClaimForm .submit-btn' ).addClass( 'loading' ).prop( 'disabled', true );
                    },
                    success: function( response ) {
                        if( response.status == 200 ) {

                            $("#claimed-form-wrapper").hide();
                            $("#claimed-message").show();

                            $( '#RequestClaimModal' ).modal( 'toggle' );
                            $( '.entity-claim-profile-container' ).addClass( 'hide' );
                            notification_message( 'success', response.message );
                        } else
                            $( '.errorMsg' ).html( response.message ).removeClass( 'hide' );
                    },
                    error: function() {

                        $( '.errorMsg' ).html( 'Something went wrong, Please try again later.' ).removeClass( 'hide' );
                    },
                    complete: function() {

                        $( '#RequestClaimForm .submit-btn' ).removeClass( 'loading' ).prop( 'disabled', false );
                    }
                });
                return false;
            }
        });

        $( document ).ready( function() {
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '{{ route('company.visit.profile') }}',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    company_id: {{ $company->id }},
                },
                type: 'POST',
                error: function() {
                    return true
                },
                success: function() {
                    return true
                }
            });


            @if($company->is_active == 1)
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('profile.session') }}",
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    type: 'company-profile',
                    id: {{ $company->id }}
                },
                type: 'POST',
                error: function() {
                    return true;
                },
                success: function() {
                    return true;
                }
            });
            @endif

        });

        $( '.visit-website' ).on( 'click', function() {
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '{{ route('report.visitWebsite') }}',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    website: $( this ).attr( 'href' ),
                    id: {{ $company->id }},
                    type: 'company-profile'
                },
                type: 'POST',
                error: function() {
                    return true
                },
                success: function() {
                    return true
                }
            });
        });


        $('.nofollow a').each(function () {

            if (validURL($(this).attr('href'))) {

                let href = new URL($(this).attr('href')).hostname;
                if (href) {
                    if (href.indexOf('goodfirms.co') < 0)
                        $(this).attr('rel', 'nofollow');
                }
            }
        });
    </script>
@endsection
