@php
use Carbon\Carbon;
@endphp
@extends('layouts.default')
@include('service-listing.header')
@include('service-listing.filter')
@include('service-listing.list')
@include('service-listing.footer')

@section('content')
    <main class="directory service-directory" itemscope itemtype="https://schema.org/WebPage">
        <meta content="{{  Carbon::parse($menu['created'])->format('M j, Y') }}" itemprop="datePublished" >
        <meta content="{{  Carbon::parse($last_update)->format('M j, Y') }}" itemprop="dateModified">
        <meta content="{{ url()->current() }}" itemprop="url">
        @yield('serviceHeader')
        @yield('serviceFilter')
        @yield('serviceList')
        @yield('serviceFooter')
    </main>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset_url('static/css/listing.css') }}">
@endsection

@section('js')
    <script defer data-cfasync="false" type="text/javascript" src="{{ asset_url('static/js/listing.js') }}"></script>
@endsection


