@extends('layouts.default')

@include('blogs.partials.detail.header')
@include('blogs.partials.detail.author')
@include('blogs.partials.detail.similar-blog')

@section('content')
    @yield('detailHeader')
    <main class="blog-content-wrapper" itemscope itemtype="https://schema.org/BlogPosting">
        <div class="outer-container banner-outer-container">
            <div class="container">
                <div class="schema-meta">

                    <meta itemprop="headline" content="{{ $blog->title }}"/>
                    <div itemprop="image" itemscope itemtype="https://schema.org/ImageObject">
                        <meta itemprop="url" content="{{ asset_url('blog/'. $blog->image, true) }}">
                        <meta itemprop="width" content="700">
                        <meta itemprop="height" content="390">
                    </div>
                    @if(!empty($blog->author))
                        <div itemprop="author" itemscope itemtype="https://schema.org/Person">
                            <meta itemprop="name" content="{{ $blog->author }}">
                            <meta itemprop="url" content="{{ url('/') }}" />
                        </div>
                    @else
                        <div itemprop="author" itemscope itemtype="https://schema.org/Person">
                            <meta itemprop="name" content="Goodfirms">
                            <meta itemprop="url" content="{{ url('/') }}" />
                        </div>
                    @endif
                    <div itemprop="publisher" itemscope itemtype="https://schema.org/Organization">
                        <meta itemprop="name" content="Goodfirms">
                        <div itemprop="logo" itemscope itemtype="https://schema.org/ImageObject">
                            <meta itemprop="url" content="https://assets.goodfirms.co/images/goodfirms.png">
                            <meta itemprop="width" content="30">
                            <meta itemprop="height" content="150">
                        </div>
                    </div>
                    <meta itemprop="datePublished" content="{{ date('Y-m-d\TH:i:s\Z', strtotime($blog->publish_date))  }}"/>
                    <meta itemprop="dateModified" content="{{ date('Y-m-d\TH:i:s\Z', strtotime($blog->modified_blog))  }}"/>

                    <div itemprop="copyrightHolder" itemscope itemtype="https://schema.org/Organization">
                        <meta itemprop="name" content="Goodfirms">
                    </div>
                    <div itemprop="mainEntityOfPage" itemscope itemtype="https://schema.org/WebPage">
                        <meta itemprop="url" content="{{url()->current()}}"/>
                    </div>
                    <meta itemprop="wordCount" content="{{$blog->description_count}}"/>
                    <meta itemprop="abstract" content="{{ $blog->meta_description }}"/>
                </div>
                <div class="blog-content nofollow" >
                    <div class="nofollow" itemprop="articleBody"> {!! $blog->detail_description !!}</div>
                </div>
            </div>
            <div class="article-sponsor-banner">
                @if(isset(config('global.blog_banner')[$blog->id]))
                    <a href="{{ config('global.blog_banner')[$blog->id]}}" target="_blank" class="banner-event" rel="nofollow">
                        <img alt="Freshworks Banner"  data-src="https://assets.goodfirms.co/static/img/freshworks-service-list.png" loading="lazy" class="lazy bHeader"  width="266" height="150" />
                        <img alt="Freshworks Logo"  data-src="https://assets.goodfirms.co/static/img/freshworks-logo.png" loading="lazy" class="lazy bContentBanner" width="164" height="33" />
                        <div class="banner-heading bContent">The time-saving <span>ticketing tool</span></div>
                        <span class="sponsor-banner-link bLink">BOOK DEMO</span>
                    </a>
                @else
                    @if(!empty($insightsCompanies))
                        <div class="article-sponsor-companies">
                            <h3>Top Companies</h3>
                            <ul class="provider-list">
                                @foreach ($insightsCompanies as $companyKey => $company)
                                    <li class="firm-provider-section">
                                        @if(!empty($company['company']['sponsor_type']) && $company['company']['sponsor_type']>0)
                                            <a target="_blank" rel="nofollow" title="{{ $company['company']['company_name'] }}" class="blog-company-sponsor" href="{{ $company['company']['website'] }}">
                                        @else
                                            <a target="_blank" title="{{ $company['company']['company_name'] }}" class="blog-company-profile" href="{{ $company['company']['profile_url'] }}">
                                        @endif

                                            <div class="firm-provider">
                                                <div class="provider-logo">
                                                    <img property="image" loading="lazy" alt="{{ $company['company']['company_name'] }}" data-src="{{ $company['company']['listing_logo'] }}" class="lazy" width="36" height="36" />
                                                </div>
                                                <div class="provider-info">
                                                    <h4>{{ $company['company']['company_name'] }}</h4>
                                                    <div class="review-wrapper">
                                                        <span class="review-rating">{{ number_format($company['company']['final_average_rating'], 1, '.', '') }}</span>
                                                        <span class="rating-star-container-base">
                                                        <span class="rating-star-container" style="width: {{ ($company['company']['final_average_rating'] * 100) / 5 }}%"></span>
                                                    </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                @endif

                <div class="pro-banner">
                    <div class="banner-img">
                        <img data-src="https://assets.goodfirms.co/static/img/join-goodfirms-pro-now.svg" alt="Join Goodfirms Pro" loading="lazy" class="lazy" property="image" width="191px" height="116px" src="" />
                    </div>
                    <p>Upgrade to <strong>Goodfirms Pro</strong>, attract clients and grow fast</p>
                    <a class="banner-link" target="_blank" href="{{ route('static.goodfirms-pro') }}">Join Pro Now</a>
                </div>
            </div>
        </div>
    </main>
    @yield('author')
    @yield('similarBlog')
    @php
        $structuredData = [
            "@context" => "https://schema.org/",
            "@type" => "Article",
            "url" => url()->current(),
            "headline" => $blog->title,
            "image" => asset_url('blog/'. $blog->image, true),
            "abstract" => mb_convert_encoding($blog->meta_description, 'UTF-8', 'UTF-8'),
            "datePublished" => date('Y-m-d\TH:i:s\Z', strtotime($blog->publish_date)),
            "dateModified" => date('Y-m-d\TH:i:s\Z', strtotime($blog->modified_blog)),
            "inLanguage" => "en",
            "author" => [
                "@type" => "Person",
                "name" => !empty($blog->author) ? $blog->author : 'Goodfirms',
                "url" => url('/')
            ]
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($structuredData, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}</script>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ url('static/css/resources.css') }}?v={{filemtime('static/css/resources.css')}}">
@endsection

@section('js')
    <script async type="text/javascript">
        function validURL(str) {
            let pattern = new RegExp('^(https?:\\/\\/)?'+ // protocol
                '((([a-z\\d]([a-z\\d-]*[a-z\\d])*)\\.)+[a-z]{2,}|'+ // domain name
                '((\\d{1,3}\\.){3}\\d{1,3}))'+ // OR ip (v4) address
                '(\\:\\d+)?(\\/[-a-z\\d%_.~+]*)*'+ // port and path
                '(\\?[;&a-z\\d%_.~+=-]*)?'+ // query string
                '(\\#[-a-z\\d_]*)?$','i'); // fragment locator
            return !!pattern.test(str);
        }
        $(document).ready(function () {

            // $('.blog-content a').each(function () {
            //     if (this.href.indexOf("semrush.sjv.io") >= 0) {
            //         $(this).addClass('banner-event');
            //     }
            // });

            $(".nofollow a,#researchModal a").each(function() {
                if(validURL($(this).attr('href'))) {
                    let href = $(this).attr('href');

                    try {
                        href = new URL($(this).attr('href')).hostname;
                    } catch (e) {}

                    if(href) {
                        if (href.indexOf("goodfirms.co") < 0 && href.indexOf("www.openxcell.com") < 0)
                            $(this).attr("rel","nofollow");
                    }
                }
            });

            $('.access-data a[href^="#"]').on('click', function (e) {
                $("#blog-author-wrapper").css("content-visibility", "visible");
                $(".blog-content blockquote").css("content-visibility", "visible");
                $(".blog-content table").css("content-visibility", "visible");
                $(".blog-content .responsive-table").css("content-visibility", "visible");
                $(".blog-content .access-data").css("content-visibility", "visible");
                $(".blog-content .scrollmove").css("content-visibility", "visible");
                $(".latest-blog-wrapper").css("content-visibility", "visible");
                $(".blog-content p").css("content-visibility", "visible");
                $(".blog-content h2").css("content-visibility", "visible");
                $(".blog-content h3").css("content-visibility", "visible");
                $(".blog-content ol, .blog-content ul").css("content-visibility", "visible");
                $(".blog-content h4").css("content-visibility", "visible");
                $(".blog-content iframe").css("content-visibility", "visible");
                e.preventDefault();
                $(document).off("scroll");
                let target = this.hash.substring(1);
                let $target = $('.'+target);
                let scrollUpTo = $target.offset().top-100;

                $('html, body').stop().animate({
                    'scrollTop': scrollUpTo,
                }, 1000, 'swing', function () {
                    $('html,body').scrollTop(scrollUpTo);
                });
            });

            $('.scrollmove a[href^="#"]').on('click', function (e) {
                $("#blog-author-wrapper").css("content-visibility", "visible");
                $(".blog-content blockquote").css("content-visibility", "visible");
                $(".blog-content table").css("content-visibility", "visible");
                $(".blog-content .responsive-table").css("content-visibility", "visible");
                $(".blog-content .access-data").css("content-visibility", "visible");
                $(".blog-content .scrollmove").css("content-visibility", "visible");
                $(".latest-blog-wrapper").css("content-visibility", "visible");
                $(".blog-content p").css("content-visibility", "visible");
                $(".blog-content h2").css("content-visibility", "visible");
                $(".blog-content h3").css("content-visibility", "visible");
                $(".blog-content ol, .blog-content ul").css("content-visibility", "visible");
                $(".blog-content h4").css("content-visibility", "visible");
                $(".blog-content iframe").css("content-visibility", "visible");
                e.preventDefault();
                $(document).off("scroll");
                let target = $(this).attr('id');
                let $target = $('.'+target);
                let scrollUpTo = $target.offset().top-100;

                $('html, body').stop().animate({
                    'scrollTop': scrollUpTo,
                }, 1000, 'swing', function () {
                    $('html,body').scrollTop(scrollUpTo);
                });
            });

            $.post('{{ route('blog.view.log', ['slug' => $blog->slug]) }}', {
                _token: $('meta[name="csrf-token"]').attr('content')
            });


            $(document).on("click",".sharing-button", function(e) {
                let title = $('.blog-header-info').find('h1').text();
                let url = $(location).attr('href');
                let lnkUrl = 'https://linkedin.com/shareArticle?mini=true&amp;url='+url+'&amp;title='+title+'%20%7C%20Goodfirms.co';
                let fbUrl = 'https://www.facebook.com/sharer/sharer.php?u='+url+'&amp;description='+title+'s%20%7C%20Goodfirms.co';
                let twUrl = 'https://twitter.com/intent/tweet?text='+title+'s%20%7C%20Goodfirms.co&amp;url='+url;
                let mailTo = 'subject='+title+' | Goodfirms.co&amp;body='+url
                let sharePopUp =  '<div id="sharingModal" class="share-modal modal"><div class="modal-dialog"><div class="modal-content"><h4 class="modal-heading">Share this article</h4><p class="model-title">'+title+'</p><div class="input-wrapper"><input type="text" value="'+url+'" name="Sharing link" class="sharing-input" readonly="readonly"><button aria-label="Sharing Link Copy" class="sharing-button-copy" type="button">Copy</button></div><div>OR</div><p>Share this blog via email or social media</p><div class="sharing-modal-social-buttons"><a href="'+lnkUrl+'" target="_blank" class="sharing-linkedin" title="LinkedIn Sharing"></a><a href="'+fbUrl+'" target="_blank" class="sharing-facebook" title="Facebook Sharing"></a><a href="'+twUrl+'" target="_blank" class="sharing-twitter" title="Twitter Sharing"></a><a href="mailto:?'+mailTo+'" class="sharing-mail" title="Sharing Email"></a></div></div></div></div>';
                $('body').addClass('modal-open');
                //document.body.innerHTML += sharePopUp;
                $(sharePopUp).appendTo('body');
                $('.backdrop-transparent').removeClass('hide');
            });

            $(document).mouseup(function(e)  {
                let container = $(".modal-dialog");
                if (!container.is(e.target) && container.has(e.target).length === 0)
                {

                    if ($('.share-modal').length > 0)
                    {
                        $('.share-modal').remove();
                        $('body').removeClass('modal-open');
                        $('.backdrop-transparent').addClass('hide');
                    }

                }
            });
            $(document).on('keydown', function(event) {
                if (event.key == "Escape") {

                    if ($('.share-modal').length > 0)
                    {
                        $('.share-modal').remove();
                        $('body').removeClass('modal-open');
                        $('.backdrop-transparent').addClass('hide');
                    }

                }
            });

            $(document).on('click','.sharing-button-copy,.sharing-input',function(){
                document.copyButton = true;
                document.execCommand("copy");
            });

            document.addEventListener("copy", function(event) {
                if (document.copyButton)
                {
                    event.preventDefault();
                    if (event.clipboardData) {
                        event.clipboardData.setData("text/plain", $('.sharing-input').val());
                        $('.sharing-button-copy').text('Copied!');
                        $('.sharing-button-copy').addClass('sharing-button-copied');
                        setTimeout(function() { $('.sharing-button-copy').text('Copy');$('.sharing-button-copy').removeClass('sharing-button-copied')}, 3000);
                    }
                    document.copyButton = false;
                }

            });
        });
    </script>
@endsection
