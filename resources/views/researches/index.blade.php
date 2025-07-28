@extends('layouts.default')
@include('researches.partials.header')
@include('researches.partials.scroll-cta')

@section('content')
    <main class="insights">
        @yield('researchHeader')
        @if($researches->currentPage() === 1 && Route::currentRouteName() !== 'research.software.category' && Route::currentRouteName() !== 'research.service.category' && empty($type))
            @include('researches.partials.home')
            @yield('listingHome')
        @endif

        @if($researches->currentPage() > 1 || Route::currentRouteName() === 'research.software.category' || Route::currentRouteName() === 'research.service.category' || isset($type))
            @include('researches.partials.list')
            @yield('researchList')
        @endif
    </main>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ url('static/css/resources.css') }}?v={{filemtime('static/css/resources.css')}}">
@endsection

@section('js')
    <script type="text/javascript">
        $.when(
            $.getScript( "{{ asset_url('static/js/jsvalidation/jsvalidation.min.js', true) }}" ),
            $.Deferred(function( deferred ){
                $( deferred.resolve );
            })
        ).done(function() {
            {!! JsValidator::formRequest('App\Http\Requests\ResearchSubscription', 'form#subscribe-form')->view('vendor.jsvalidation.research-subscription') !!}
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
