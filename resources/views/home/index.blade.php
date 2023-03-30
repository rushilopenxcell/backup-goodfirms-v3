@extends('layouts.default')
@include('home.banner')
@include('home.shortlist')
@include('home.browse-service')
@include('home.write-review')
@include('home.testimonial')
@include('home.get-listed')
@section('content')
    <main>
        <article>
            @yield('banner')
            @yield('shortlist')
            @yield('browseService')
            @yield('writeareview')
            @yield('testimonial')
            @yield('getListed')
        </article>
    </main>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset_url('static/css/home.css') }}">
@endsection

@section('js')
    <script type="application/ld+json">{"@context": "https://schema.org","@type": "WebSite","name": "GoodFirms - B2B Reviews of IT Companies & Research","url": "https://www.goodfirms.co/","description": "The most trusted B2B reviews & research platform that holds a collection of client reviews & ratings, company profiles & CEO interviews of IT service. Find the world's best IT companies.","sameAs": ["https://www.linkedin.com/company/goodfirms", "https://www.facebook.com/goodfirms", "https://twitter.com/GoodFirms"],"potentialAction": {"@type": "SearchAction","target": {"@type": "EntryPoint","urlTemplate": "https://www.goodfirms.co/search?query={search_term_string}"},"query-input": "required name=search_term_string"}}</script>
    <script type="text/javascript" src="{{ asset_url('static/js/home.js') }}"></script>
@endsection


