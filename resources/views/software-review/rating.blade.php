@extends('layouts.review')
@include('software-review.partials.header')
@include('software-review.partials.rating-form')

@section('content')
    <main class="review-wrapper">
        @yield('defaultHeader')
        @yield('ratingForm')
    </main>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset_url('static/css/select2.min.css', true) }}" />
    <link rel="stylesheet" href="{{ url('static/css/review.css') }}?v={{filemtime('static/css/review.css')}}">
@endsection

@section('js')
    <script type="text/javascript" src="{{ asset_url('static/js/jquery.validate.min.js', true) }}"></script>
    <script type="text/javascript" src="{{ asset_url('static/js/ratingSoftwareReview.js') }}"></script>
@endsection
