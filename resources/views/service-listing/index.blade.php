@extends('layouts.listing-default')
@include('service-listing.header')
@include('service-listing.filter')
@include('service-listing.list')
@include('service-listing.footer')

@section('content')
    @yield('serviceHeader')
    <main class="directory service-directory">
        @yield('serviceFilter')
        @yield('serviceList')
        @yield('serviceFooter')
    </main>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ url('/static/css/listing.css') }}">
@endsection

@section('js')
    <script data-cfasync="false" defer type="text/javascript" src="{{ url('/static/js/listing.js') }}"></script>
@endsection


