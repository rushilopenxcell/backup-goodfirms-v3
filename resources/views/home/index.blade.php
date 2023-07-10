@extends('layouts.default')
@include('home.banner')
@include('home.shortlist')
@include('home.browse-service')
@include('home.write-review')
@include('home.testimonial')
@include('home.get-listed')
@include('home.map')
@include('home.service-provider-category')
@section('content')
    <main>
        <article>
            @yield('banner')
            @yield('shortlist')
            @yield('browseService')
            @yield('map')
            @yield('serviceProvider')
            @yield('writeareview')
            @yield('testimonial')
            @yield('getListed')
        </article>
    </main>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ url('static/css/home.css') }}?v={{filemtime('static/css/home.css')}}">
@endsection

@section('js')
    <script type="application/ld+json">{"@context": "https://schema.org","@type": "WebSite","name": "GoodFirms - B2B Reviews of IT Companies & Research","url": "https://www.goodfirms.co/","description": "GoodFirms is your trusted B2B Reviews & Rating platform, helping you choose the right partner from hand-picked lists of vetted companies using credible, verified reviews from real users.","sameAs": ["https://www.linkedin.com/company/goodfirms", "https://www.facebook.com/goodfirms", "https://twitter.com/GoodFirms"],"potentialAction": {"@type": "SearchAction","target": {"@type": "EntryPoint","urlTemplate": "https://www.goodfirms.co/search?query={search_term_string}"},"query-input": "required name=search_term_string"}}</script>
    <script type="text/javascript" src="{{ url('/static/js/home.js') }}"></script>
@endsection


