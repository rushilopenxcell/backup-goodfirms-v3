@extends('layouts.default')

@include('researches.partials.detail-header')
@include('researches.partials.author')

@section('content')
    <div itemscope itemtype="https://schema.org/Article">
    @yield('researchHeader')
    <main class="article-content-wrapper">
        <div class="container">
            <div class="article-content nofollow" itemprop="description">
                {!! $research->description !!}

                @isset($research->pdf)
                    @include('researches.partials.pdf-download-form')
                    @yield('pdfDownloadForm')
                @endisset

                @if($research->popuptitle && $research->popupdesc)
                    <div class="openPopupModal">
                        <div class="popup-header">{{ $research->popuptitle }}</div>
                        <div class="popup-body">{!! $research->popupdesc !!}</div>
                        <div class="popup-arrow"></div>
                    </div>
                @endif
            </div>
        </div>
    </main>
    @yield('author')
    </div>
    @if(isset($recentResearches) && !$recentResearches->isEmpty())
        @include('researches.partials.similar-researches')
        @yield('similarResearches')
    @endif

@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset_url('static/css/blog.css') }}">
@endsection

@section('js')
    <script type="text/javascript" data-cfasync="false" {{ $mobileAgent }} src="//s7.addthis.com/js/300/addthis_widget.js#pubid=ra-5c4adc186f587f78"></script>
    <script type="text/javascript">

        @isset($research->pdf)
            $.when(
                $.getScript( "{{ asset_url('static/js/jsvalidation/jsvalidation.min.js', true) }}" ),
                $.Deferred(function( deferred ){
                    $( deferred.resolve );
                })
            ).done(function() {
                {!! JsValidator::formRequest('App\Http\Requests\ResearchDownload', 'form#download-form')->view('vendor.jsvalidation.research-pdf-download') !!}
            });
        @endisset

        $(document).ready(function () {

            $.post('{{ route('blog.view.log', ['slug' => $research->slug]) }}', {
                _token: $('meta[name="csrf-token"]').attr('content')
            });

            $(document).mouseup(function (e) {
                if (!$('.openPopupModal, .openPopup').is(e.target) && $('.openPopupModal, .openPopup').has(e.target).length === 0)
                    $('.openPopupModal').removeClass('show');
            });

            $('.openPopup').on('click', function (event) {

                event.preventDefault();
                if ($('.openPopupModal').hasClass('show'))
                    $('.openPopupModal').removeClass('show');
                else {

                    let x = $(this).position(),
                        leftPo = $(this).offset().left - $('.article-content').offset().left;

                    $('.openPopupModal').addClass('show');
                    $('.openPopupModal').css('top', x.top - 375);
                    $('.openPopupModal .popup-arrow').css('left', leftPo + 20);
                }
            });

            $('.guruul a[href^="#"], .about-guru a[href^="#"]').on('click', function (e) {

                e.preventDefault();
                $(document).off('scroll');

                let $target = $('.' + this.hash.substring(1)),
                    scrollUpTo = $target.offset().top - 20;

                $('html, body').stop().animate({
                    'scrollTop': scrollUpTo,
                }, 1000, 'swing', function () {
                    $('html,body').scrollTop(scrollUpTo);
                });
            });

            function validURL(str) {

                let pattern = new RegExp('^(https?:\\/\\/)?' + // protocol
                    '((([a-z\\d]([a-z\\d-]*[a-z\\d])*)\\.)+[a-z]{2,}|' + // domain name
                    '((\\d{1,3}\\.){3}\\d{1,3}))' + // OR ip (v4) address
                    '(\\:\\d+)?(\\/[-a-z\\d%_.~+]*)*' + // port and path
                    '(\\?[;&a-z\\d%_.~+=-]*)?' + // query string
                    '(\\#[-a-z\\d_]*)?$', 'i'); // fragment locator
                return !!pattern.test(str);
            }

            $('.nofollow a, .openPopupModal a').each(function () {

                if (validURL($(this).attr('href'))) {

                    let href = new URL($(this).attr('href')).hostname;
                    if (href) {
                        if (href.indexOf('goodfirms.co') < 0)
                            $(this).attr('rel', 'nofollow');
                    }
                }
            });
        });
    </script>
@endsection
