@extends('layouts.default')
@include('directory.serviceHeader')
@include('directory.serviceList')
@section('content')
    <main class="directories" id="service-directories">
        @yield('directoryHeader')
        @yield('serviceList')
    </main>
@endsection
@section('css')
    @if (config('app.debug'))
        <link rel="stylesheet" href="{{ url('/static/css/directory.css') }}">
    @else
        <link rel="stylesheet" href="{{ asset('static/css/directory.css') }}">
    @endif
@endsection
@section('js')
    <script type="text/javascript">
        $(document).ready(function() {

            let hash = document.location.hash;

            if (hash) {
                let tab = '';
                let dirMenu = hash;
                if(hash.includes("&"))
                {
                    dirMenu = hash.substring(0,hash.indexOf('&'));
                    tab = hash.split('&').pop();
                }

                setTimeout(function(){
                    if(tab) {
                        if($('.explore-menus li' + dirMenu + '-parent a').trigger('click')) {
                            if(!$(dirMenu).find('.tab-content-list-title[data-tab="' + tab + '"]').parents('.result-section').hasClass('open'))
                                $(dirMenu).find('.tab-content-list-title[data-tab="' + tab + '"]').find('button').trigger('click');
                        }
                    }
                    else
                        $('.explore-menus li'+dirMenu+'-parent a').trigger('click');
                }, 0);
            }

            $(document).on('click', '.browse-all-menu-link a[href*=\\#]', function (event) {
                hash = $(this).prop("hash");
                if(hash) {
                    let tab = '';
                    let dirMenu = hash;
                    if(hash.includes("&"))
                    {
                        dirMenu = hash.substring(0,hash.indexOf('&'));
                        tab = hash.split('&').pop();
                    }
                    if(tab) {
                        if($('.explore-menus li' + dirMenu + '-parent a').trigger('click')) {
                            if(!$(dirMenu).find('.tab-content-list-title[data-tab="' + tab + '"]').parents('.result-section').hasClass('open'))
                                $(dirMenu).find('.tab-content-list-title[data-tab="' + tab + '"]').find('button').trigger('click');
                        }
                    }
                    else
                        $('.explore-menus li'+dirMenu+'-parent a').trigger('click');
                }
                $(this).parents('.navbar-nav-li').find('.navbar-nav-button').trigger('click')
            });

            $(document).on("click", ".result-section .collapse", function (k) {
                k.preventDefault();
                if($(this).parents(".result-section").hasClass('open'))
                {
                    $('.result-section').removeClass('open');
                }
                else
                {
                    $('.result-section').removeClass('open');
                    $(this).parents(".result-section").addClass('open');
                }
                $('html, body').animate({
                    scrollTop: $(this).parents('.result-section').offset().top-100
                },250);
                return false
            });

            $(document).on("click", ".level-3-menu .sub-menu-tab", function (k) {
                k.preventDefault();
                if($(this).parents(".level-3-menu").hasClass('open'))
                {
                    $('.level-3-menu').removeClass('open');
                }
                else
                {
                    $('.level-3-menu').removeClass('open');
                    $(this).parents(".level-3-menu").addClass('open');
                }
                $('html, body').animate({
                    scrollTop: $(this).parents('.level-3-menu').offset().top-100
                },250);
                return false
            });

            $(document).on("click", ".view-all-menu-list", function (k) {
                k.preventDefault();
                $(this).parents('.lev_3_output').find('li').removeClass('hide');
                $(this).remove();
            });

            $(document).on("click", ".explore-title", function (k) {
                let targetDiv = $(this).attr('data-id');
                $('.explore-page-container ').addClass('hide');
                $('.explore-page-container .hunt').val('');
                $('.explore-page-container .result-not-found').removeClass("show").addClass("hide");
                $('#'+targetDiv).removeClass('hide');
                $('#'+targetDiv).find(".result-section:first").addClass('open');
                $('.explore-menus li').removeClass('active');
                $(this).parents('li').addClass('active');
                if ($(window).width() <= 1024) {
                    $('.explore-menu-wrapper,.explore-overlay').hide();
                }
            });

            $(document).on("click", ".tablet-explore-menu", function (k) {
                k.preventDefault();
                if ($(window).width() <= 1024) {
                    $('.explore-menu-wrapper,.explore-overlay').show();
                    $(".explore-menus").height($(window).height());
                }
            });

            $(document).mouseup(function(e)
            {
                if ($(window).width() <= 1024) {
                    let container = $(".explore-menu-wrapper");
                    // if the target of the click isn't the container nor a descendant of the container
                    if (!container.is(e.target) && container.has(e.target).length === 0)
                        $('.explore-menu-wrapper,.explore-overlay').hide();
                }
            });

            $(window).resize(function () {
                if ($(window).width() > 1024)
                {
                    $('.explore-overlay').hide();
                    $('.explore-menu-wrapper').removeAttr("style");
                    $(".explore-menus").removeAttr("style");
                }
            });
            $(document).on("click", ".explore-title", function (k) {

                if (typeof $(this).attr('href') === 'undefined' || $(this).attr('href') == '') {
                    k.preventDefault();
                    $(document).off("scroll");
                    window.scrollTo({top: 0, behavior: 'smooth'});
                }
            });

            $(document).on("keyup",'.hunt',function(){
                let val = $(this).val().toLowerCase();
                let find_from = $(this).parents('.explore-page-container').attr('id');
                $("#"+find_from+" .result-section").each(function(r, ele) {
                    return $(ele).find("li").each(function(r, ele) {
                        $(ele).text().search(new RegExp(val, "i")) < 0 ? ($(ele).addClass("hide"), $(ele).removeClass("show")) : ($(ele).addClass("show"), $(ele).removeClass("hide"))
                    }),
                        $(ele).find("li.show").length > 0 ? ($(ele).addClass("show"), $(ele).removeClass("hide")) : ($(ele).addClass("hide"), $(ele).removeClass("show"));
                });

                $("#"+find_from+" .result-section .lev_3_area").each(function(r, ele) {
                    return $(ele).find("li").each(function(r, ele) {
                        $(ele).text().search(new RegExp(val, "i")) < 0 ? ($(ele).addClass("hide"), $(ele).removeClass("show")) : ($(ele).addClass("show"), $(ele).removeClass("hide"))
                    }),
                        $(ele).find("li.show").length > 0 ?($(ele).addClass("show"),$(ele).removeClass("hide")):($(ele).addClass("hide"),$(ele).removeClass("show"));
                    //if($(ele).find('.lev_3_title .caret').hasClass('opcatet'))
                });

                $("#"+find_from+" .result-section").hasClass("show") ? ($("#"+find_from+" .result-not-found").removeClass("show"), $("#"+find_from+" .result-not-found").addClass("hide"),$("#"+find_from).removeClass("no-border")):($("#"+find_from+" .result-not-found").removeClass("hide"), $("#"+find_from+" .result-not-found").addClass("show"),$("#"+find_from).addClass("no-border"))

                if(val == '')
                {
                    $('.lev_3_area li').addClass("hide");
                    $('.lev_3_output').hide();
                    $('.lev_3_title .caret').removeClass('opcatet');
                    //$('.result-not-found').removeClass('hide');
                }
            });
        });
    </script>
@endsection
