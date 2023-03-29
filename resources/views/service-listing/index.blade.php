@php
use Carbon\Carbon;
@endphp
@extends('layouts.default')
@include('service-listing.header')
@include('service-listing.filter')
@include('service-listing.list')
@include('service-listing.footer')
@include('service-listing.partials.scroll-cta')

@section('content')
    <main class="directory service-directory" itemscope itemtype="https://schema.org/WebPage">
        <meta content="<?=  Carbon::parse($menu['created'])->format('M j, Y'); ?>" itemprop="datePublished" >
        <meta content="<?=  Carbon::parse($last_update)->format('M j, Y'); ?>" itemprop="dateModified">
        <meta content="{{ url()->current() }}" itemprop="url">
        @yield('serviceHeader')
        @yield('serviceFilter')
        @yield('serviceList')
        @yield('serviceFooter')
        @yield('scrollCTA')
    </main>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset_url('static/css/listing.css') }}">
@endsection

@section('js')
    <script type="text/javascript" src="{{ asset_url('static/js/listing.js') }}"></script>
@endsection


