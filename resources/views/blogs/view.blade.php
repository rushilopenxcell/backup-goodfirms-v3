@extends('layouts.default')

@include('blogs.partials.detail.header')
@include('blogs.partials.detail.author')
@include('blogs.partials.detail.similar-blog')

@section('content')
    @yield('detailHeader')
    <main class="blog-content-wrapper" itemscope itemtype="http://schema.org/BlogPosting">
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
                <meta itemprop="datePublished" content="{{ date('Y-m-d', strtotime($blog->created))  }}"/>
                <meta itemprop="dateModified" content="{{ date('Y-m-d', strtotime($blog->updated))  }}"/>
                <div itemprop="author" itemscope itemtype="https://schema.org/Person">
                    <meta itemprop="name" content="GoodFirms">
                </div>
            </div>
            <div class="blog-content nofollow" itemprop="description">
                {!! $blog->detail_description !!}
            </div>
        </div>
    </main>
    @yield('author')
    @yield('similarBlog')
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset_url('static/css/blog.css') }}">
@endsection

@section('js')
    <script type="text/javascript" data-cfasync="false" {{ $mobileAgent }} src="//s7.addthis.com/js/300/addthis_widget.js#pubid=ra-5c4adc186f587f78"></script>
    <script type="text/javascript">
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

            $(".nofollow a,#researchModal a").each(function() {
                if(validURL($(this).attr('href')))
                {
                    var href = new URL( $(this).attr('href') ).hostname;
                    if(href)
                    {
                        if (href.indexOf("goodfirms.co") < 0)
                            $(this).attr("rel","nofollow");
                    }
                }
            });

            $('.access-data a[href^="#"]').on('click', function (e) {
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
        });
    </script>
@endsection
