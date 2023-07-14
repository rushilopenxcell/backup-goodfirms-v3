@php
    use Carbon\Carbon;
@endphp
@extends('layouts.default')

@include('blogs.partials.listing.header')

@section('content')
    <main class="blog">
        @yield('blogHeader')

        @if($blogs->currentPage() == 1 && Route::currentRouteName() !== 'blog.software.category' && Route::currentRouteName() !== 'blog.service.category' && empty($type))

            @include('blogs.partials.listing.home')
            @yield('listingHome')

        @endif

        @if($blogs->currentPage() > 1 || Route::currentRouteName() == 'blog.software.category' || Route::currentRouteName() == 'blog.service.category' || isset($type))

            @include('blogs.partials.listing.list')
            @yield('BlogList')

        @endif
    </main>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ url('static/css/blog.css') }}?v={{filemtime('static/css/blog.css')}}">
@endsection

@section('js')
    <script type="application/ld+json">
        {
            "@context":"https://schema.org/",
            "@type":["WebPage","CollectionPage"],
            "@id":"https://www.goodfirms.co/blog/#webpage",
            "url":"https://www.goodfirms.co/blog",
            "name":"Mobile App, Web Development & Software Blogs | GoodFirms",
            "keywords": "News Web Design, Website design blogs, web development blogs, software blogs, mobile app development blogs, software development blogs, app development blog",
            "datePublished":"2016-07-09",
            "dateModified":"{{ Carbon::now()->format('Y-m-d') }}",
            "description":"As we research and review firms, we present updated lists of software and services in 2021. We also focus on the latest technologies in mobile app development, web design & development, software trends, and industry news & blogs."
        }
    </script>
    <script type="text/javascript">
        $.when(
            $.getScript( "{{ asset_url('static/js/jsvalidation/jsvalidation.min.js', true) }}" ),
            $.Deferred(function( deferred ){
                $( deferred.resolve );
            })
        ).done(function() {
            {!! JsValidator::formRequest('App\Http\Requests\BlogSubscription', 'form#subscribe-form')->view('vendor.jsvalidation.blog-subscription') !!}
        });

        @isset($topics)
            $(document).ready(function() {
                $(document).on("click", ".blog-tabs-button", function() {
                    if ($(this).parents('.blog-tabs').hasClass('open'))
                        $(this).parents('.blog-tabs').removeClass('open');
                    else
                        $(this).parents('.blog-tabs').addClass('open');
                });
            });
        @endisset
    </script>
@endsection
