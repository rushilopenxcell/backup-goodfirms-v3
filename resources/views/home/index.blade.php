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
    <script type="text/javascript" src="{{ asset_url('static/js/home.js') }}"></script>
@endsection


