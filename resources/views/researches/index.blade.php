@extends('layouts.default')

@include('researches.partials.header')
@include('researches.partials.scroll-cta')

@section('content')
    <main class="insights">
        @yield('researchHeader')

        @if($researches->currentPage() == 1 && Route::currentRouteName() !== 'research.software.category' && Route::currentRouteName() !== 'research.service.category' && empty($type))

            @if( isset($featuredResearches) && !$featuredResearches->isEmpty())
                @include('researches.partials.featured-research')
                @include('researches.partials.newsletter')
                @yield('featuredResearch')
                @yield('newsletter')
            @endif

            @include('researches.partials.latest-research')
            @yield('latestResearch')
        @endif

        @if($researches->currentPage() > 1 || Route::currentRouteName() == 'research.software.category' || Route::currentRouteName() == 'research.service.category' || isset($type))

            @include('researches.partials.list')
            @yield('researchList')
        @endif

        @yield('scrollCTA')
    </main>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ url('static/css/blog.css') }}?v={{filemtime('static/css/blog.css')}}">
@endsection

@section('js')
    <script type="text/javascript">
        $.when(
            $.getScript( "{{ asset_url('static/js/jsvalidation/jsvalidation.min.js', true) }}" ),
            $.Deferred(function( deferred ){
                $( deferred.resolve );
            })
        ).done(function() {

            @if($researches->currentPage() == 1 && Route::currentRouteName() !== 'research.software.category' && Route::currentRouteName() !== 'research.service.category' && empty($type))
                @if( isset($featuredResearches) && !$featuredResearches->isEmpty())
                    {!! JsValidator::formRequest('App\Http\Requests\ResearchSubscription', 'form#subscribe-form')->view('vendor.jsvalidation.research-subscription') !!}
                @endif
            @endif

            {!! JsValidator::formRequest('App\Http\Requests\ResearchPartner', 'form#participate-form')->view('vendor.jsvalidation.research-partner') !!}
        });

        $(document).ready(function () {

            $(window).on("scroll.detectScrollToRequiredPosition", (t = .25 * $(document).height(),
                    function () {
                        $(this).scrollTop() >= t && (function () {
                            let t = "slideInResearchCtaSeen";
                            if (!sessionStorage.getItem(t)) {
                                let i = $("#researchCta");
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
        });
    </script>
@endsection
