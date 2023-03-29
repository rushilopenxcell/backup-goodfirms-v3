@php
    use Carbon\Carbon;
@endphp
@extends('layouts.default')
@include('software-listing.partials.header')
@include('software-listing.partials.filter')
@include('software-listing.partials.list')
@include('software-listing.partials.list')
@include('software-listing.partials.footer')
@include('software-listing.partials.compare-tray')

@section('content')

    <main class="directory software-directory" itemscope itemtype="https://schema.org/WebPage">
        <meta content="<?=  Carbon::parse($softwareCategory->created)->format('M j, Y'); ?>" itemprop="datePublished" >
        <meta content="<?=  Carbon::parse($last_update)->format('M j, Y'); ?>" itemprop="dateModified">
        <meta content="{{ url()->current() }}" itemprop="url">
        @yield('softwareHeader')
        @yield('softwareFilter')
        @yield('softwareList')
        @yield('softwareFooter')
        @yield('compareTray')
    </main>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset_url('static/css/listing.css') }}">
@endsection

@section('js')
    <script type="text/javascript" src="{{ asset_url('static/js/listing.js') }}"></script>
@endsection
