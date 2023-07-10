@extends('layouts.default')

@include('glossary.header')
@include('glossary.listing')

@section('content')
    <main class="glossaries-list">
        @yield('glossaryHeader')
        @yield('listing')
    </main>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ url('static/css/glossary.css') }}?v={{filemtime('static/css/glossary.css')}}">
@endsection

@section('js')
    <script type="text/javascript">
        $(window).resize(function () {
            if ($(window).width() > 1024)
                $('.filter-section').removeAttr("style");
        });

        $(document).on('click','.search-by-alpha',function() {
            if ($(window).width() <= 1024)
                $(this).parents(".alphabet-list").toggleClass('open');
        });

        $(document).mouseup(function(e) {
            if (!$(".alphabet-list").is(e.target) && $(".alphabet-list").has(e.target).length === 0)
                $(".alphabet-list").removeClass('open');
        });
        let t = 'slideInProfileCtaSeen';
        if (!sessionStorage.getItem(t)) {
            setTimeout(function () {
                $('main.glossaries-list').append('<div class="call-to-action-slide" id="profileCta"><button type="button" class="close-slide" aria-label="listing cta close button"><span class="icon-bar"></span><span class="icon-bar"></span></button><h4>Do you need our assistance?</h4><p>Are you looking for best service providers for your next big project?</p><p class="cta-spe-p">Don\’t worry, we are here for you.</p><a class="cta-link" href="' + COMPANY_RECOMMENDATION_ACTION + '">Get a Personalized Shortlist</a></div>');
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
    </script>
@endsection
