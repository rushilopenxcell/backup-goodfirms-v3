@extends('layouts.default')
@include('press-release.partials.detail-header')

@section('content')
    <div itemscope itemtype="https://schema.org/Article">
        @yield('prNewsHeader')
        <main class="article-content-wrapper">
            <div class="container">
                <div class="article-content nofollow" itemprop="description">
                    {!! $prNews->description !!}

                    <div class="prNews-author">
                        <div class="author-image-name">
                            <div class="author-name">About Goodfirms</div>
                        </div>
                        <div class="author-information">
                            <div
                                class="author-position">{!! !empty($prNews->about_goodfirms)? $prNews->about_goodfirms : '<p>Goodfirms is a B2B reviews and ratings platform that helps buyers make informed decisions by providing detailed insights into IT companies and software solutions. Simultaneously, it assists IT companies and software vendors boost user acquisition, market share, and brand visibility. Goodfirms presently feature '.config("global.company_software_count","").' companies & software, '.config("global.review_count","").' verified client reviews, and 2500+ validated surveys and resources.</p>' !!}</div>
                        </div>
                    </div>

                    <div class="prNews-author-contact">
                        <div class="author-image-name">
                            <div class="author-name">Contact</div>
                        </div>
                        <div class="author-information">
                            <div class="author-position">{{ $prNews->author ?? "Sophia Jayden" }}</div>
                            <div class="author-position"><a
                                    href="mailto:{{ $prNews->author_email ?? "sophia@goodfirms.co" }}">{{ $prNews->author_email ?? "sophia@goodfirms.co" }}</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        {{--    @yield('author')--}}
    </div>
    @include('press-release.partials.similar-prNews')
    @yield('similarPrNews')
@endsection

@section('css')
    <link rel="stylesheet" href="{{ url('static/css/blog.css') }}?v={{filemtime('static/css/blog.css')}}">
@endsection

@section('js')
    <script type="text/javascript">
        $(document).ready(function () {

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

            $('.nofollow a').each(function () {

                if (validURL($(this).attr('href'))) {

                    let href = new URL($(this).attr('href')).hostname;
                    if (href) {
                        if (href.indexOf('goodfirms.co') < 0)
                            $(this).attr('rel', 'nofollow');
                    }
                }
            });
            $(document).on("click", ".sharing-button", function (e) {
                let title = $(this).parents('.prNewsHeader').find('h1').text();
                let url = $(location).attr('href');
                let lnkUrl = 'https://linkedin.com/shareArticle?mini=true&amp;url=' + url + '&amp;title=' + title + '%20%7C%20Goodfirms.co';
                let fbUrl = 'https://www.facebook.com/sharer/sharer.php?u=' + url + '&amp;description=' + title + 's%20%7C%20Goodfirms.co';
                let twUrl = 'https://twitter.com/intent/tweet?text=' + title + 's%20%7C%20Goodfirms.co&amp;url=' + url;
                let mailTo = 'subject=' + title + ' | Goodfirms.co&amp;body=' + url
                let sharePopUp = '<div id="sharingModal" class="share-modal modal"><div class="modal-dialog"><div class="modal-content"><h4 class="modal-heading">Share this {{ $prNews->is_pr ? "press release" : "news" }}</h4><p class="model-title">' + title + '</p><div class="input-wrapper"><input type="text" value="' + url + '" name="Sharing link" class="sharing-input" readonly="readonly"><button aria-label="Sharing Link Copy" class="sharing-button-copy" type="button">Copy</button></div><div>OR</div><p>Share Goodfirms review via email or social media</p><div class="sharing-modal-social-buttons"><a href="' + lnkUrl + '" target="_blank" class="sharing-linkedin" title="LinkedIn Sharing"></a><a href="' + fbUrl + '" target="_blank" class="sharing-facebook" title="Facebook Sharing"></a><a href="' + twUrl + '" target="_blank" class="sharing-twitter" title="Twitter Sharing"></a><a href="mailto:?' + mailTo + '" class="sharing-mail" title="Sharing Email"></a></div></div></div></div>';
                //document.body.innerHTML += sharePopUp;
                $(sharePopUp).appendTo('body');
                $('.backdrop-transparent').removeClass('hide');
            });

            $(document).mouseup(function (e) {
                let container = $(".modal-dialog");
                if (!container.is(e.target) && container.has(e.target).length === 0) {
                    if ($('.share-modal').length > 0) {
                        $('.share-modal').remove();
                        $('.backdrop-transparent').addClass('hide');
                    }
                }
            });
            $(document).on('keydown', function (event) {
                if (event.key == "Escape") {
                    if ($('.share-modal').length > 0) {
                        $('.share-modal').remove();
                        $('.backdrop-transparent').addClass('hide');
                    }
                }
            });

            $(document).on('click', '.sharing-button-copy,.sharing-input', function () {
                document.copyButton = true;
                document.execCommand("copy");
            });

            document.addEventListener("copy", function (event) {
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
                    }
                    document.copyButton = false;
                }

            });

        });
    </script>
    @php
        $structuredData = [
            "@context" => "https://schema.org",
            "@type" => "NewsArticle",
            "mainEntityOfPage" => [
                "@type" => "WebPage",
                "@id" => route('pressRelease.view', ['slug' => $prNews->slug])
            ],
            "headline" => $prNews->title,
            "datePublished" => $prNews->created,
            "dateModified" => $prNews->updated,
            "keywords" => "", // You might want to populate this with actual keywords
            "author" => [
                "@type" => "Person",
                "name" => $prNews->author ?? "Sophia Jayden"
            ],
            "publisher" => [
                "@type" => "Organization",
                "name" => "Goodfirms"
            ],
            "description" => strip_tags($prNews->meta_description)
        ];
    @endphp
    <script
        type="application/ld+json">{!! json_encode($structuredData, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}</script>
@endsection
