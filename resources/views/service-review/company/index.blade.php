@extends('layouts.review')
@include('service-review.company.header')
@include('service-review.company.project-form')

@section('content')
    <main class="review-wrapper">
        @yield('defaultHeader')
        @yield('projectForm')
    </main>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset_url('/static/css/select2.min.css', true) }}">
    <link rel="stylesheet" href="{{ url('static/css/review.css') }}?v={{filemtime('static/css/review.css')}}">
@endsection

@section('js')
    <script type="text/javascript" src="{{ asset_url('static/js/select2.min.js', true) }}"></script>
    <script type="text/javascript" src="{{ asset_url('static/js/jquery.validate.min.js', true) }}"></script>
    <script type="text/javascript" src="{{ asset_url('/static/js/projectReview.js') }}"></script>
@endsection
