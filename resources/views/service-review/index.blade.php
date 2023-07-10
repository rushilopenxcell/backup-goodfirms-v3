@extends('layouts.review')
@include('service-review.header')
@include('service-review.defaultContent')

@section('content')
    <main class="review-wrapper">
        @yield('defaultHeader')
        @yield('defaultContent')
    </main>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ url('static/css/review.css') }}?v={{filemtime('static/css/review.css')}}">
@endsection

@section('js')
    <script type="text/javascript" src="{{ asset_url('/static/js/review.js') }}"></script>
@endsection
