@extends('layouts.default')

@include('blogs.partials.detail.header')
@include('blogs.partials.detail.author')
@include('blogs.partials.detail.similar-blog')

@section('content')
    @yield('detailHeader')
    <main class="blog-content-wrapper" itemscope itemtype="https://schema.org/BlogPosting">
        <div class="outer-container {{isset(config('global.blog_banner')[$blog->id])?'banner-outer-container':''}}">
            <div class="container">
                <div class="schema-meta">
                    <link itemprop="mainEntityOfPage" href="/blog/{{ $blog->slug }}"/>
                    <meta itemprop="headline" content="{{ $blog->title }}"/>
                    <div itemprop="image" itemscope itemtype="https://schema.org/ImageObject">
                        <meta itemprop="url" content="{{ asset_url('blog/'. $blog->image, true) }}">
                        <meta itemprop="width" content="700">
                        <meta itemprop="height" content="390">
                    </div>
                    <div itemprop="publisher" itemscope itemtype="https://schema.org/Organization">
                        <div itemprop="logo" itemscope itemtype="https://schema.org/ImageObject">
                            <meta itemprop="url" content="https://assets.goodfirms.co/images/goodfirms.png">
                            <meta itemprop="width" content="30">
                            <meta itemprop="height" content="150">
                        </div>
                        <meta itemprop="name" content="GoodFirms">
                    </div>
                    <meta itemprop="dateModified" content="{{ date('Y-m-d', strtotime($blog->updated))  }}"/>
                    <div itemprop="author" itemscope itemtype="https://schema.org/Person">
                        <meta itemprop="name" content="GoodFirms">
                    </div>
                </div>
                <div class="blog-content nofollow" itemprop="description">
                    {!! $blog->detail_description !!}
                    <div class="content-bottom-share">
                        Share this article
                        <button type="button" class="sharing-button">Share</button>
                    </div>
                </div>
            </div>
            @if(isset(config('global.blog_banner')[$blog->id]))
            <a href="{{ config('global.blog_banner')[$blog->id]}}" target="_blank" class="banner-event article-sponsor-banner" rel="nofollow">
                <img alt="semrush" src="" data-src="https://assets.goodfirms.co/images/semrush-logo.png" loading="lazy" class="lazy bHeader" width="154" height="21.233" />
                <div class="banner-heading bContent">Unveil your competitors’ marketing strategy and tactics</div>
                <img alt="semrush" src="" data-src="https://assets.goodfirms.co/images/sponsor-stand-banner.png" loading="lazy" class="lazy bContentBanner" width="190" height="160.23" />
                <span class="banner-link bLink">Try It Free</span>
            </a>
            @endif
        </div>
    </main>
    @yield('author')
    @yield('similarBlog')
@endsection

@section('css')
    <link rel="stylesheet" href="{{ url('static/css/blog.css') }}?v={{filemtime('static/css/blog.css')}}">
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

            $('.blog-content a').each(function () {
                if (this.href.indexOf("semrush.sjv.io") >= 0) {
                    $(this).addClass('banner-event');
                }
            });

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
                let lnkUrl = 'https://linkedin.com/shareArticle?mini=true&amp;url='+url+'&amp;title='+title+'%20%7C%20GoodFirms.co';
                let fbUrl = 'https://www.facebook.com/sharer/sharer.php?u='+url+'&amp;description='+title+'s%20%7C%20GoodFirms.co';
                let twUrl = 'https://twitter.com/intent/tweet?text='+title+'s%20%7C%20GoodFirms.co&amp;url='+url;
                let mailTo = 'subject='+title+' | GoodFirms.co&amp;body='+url
                let sharePopUp =  '<div id="sharingModal" class="share-modal modal"><div class="modal-dialog"><div class="modal-content"><h4 class="modal-heading">Share this article</h4><p class="model-title">'+title+'</p><div class="input-wrapper"><input type="text" value="'+url+'" name="Sharing link" class="sharing-input" readonly="readonly"><button aria-label="Sharing Link Copy" class="sharing-button-copy" type="button">Copy</button></div><div>OR</div><p>Share this blog via email or social media</p><div class="sharing-modal-social-buttons"><a href="'+lnkUrl+'" target="_blank" class="sharing-linkedin" title="LinkedIn Sharing"></a><a href="'+fbUrl+'" target="_blank" class="sharing-facebook" title="Facebook Sharing"></a><a href="'+twUrl+'" target="_blank" class="sharing-twitter" title="Twitter Sharing"></a><a href="mailto:?'+mailTo+'" class="sharing-mail" title="Sharing Email"></a></div></div></div></div>';
                $('body').addClass('modal-open');
                document.body.innerHTML += sharePopUp;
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
