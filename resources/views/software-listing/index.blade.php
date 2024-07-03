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

    <main class="directory software-directory" itemscope itemtype="https://schema.org/CollectionPage">
        <meta content="{{ url()->current() }}" itemprop="url">
        <meta content="{{ trim( $softwareCategory->h1 ) }}" itemprop="name">
        <meta content="{{ trim( $softwareCategory->meta_description ) }}" itemprop="description">
        <meta content="{{ Carbon::parse($last_update)->format('M j, Y') }}" itemprop="dateModified">
        <meta content="{{ Carbon::parse($last_update)->format('M j, Y') }}" itemprop="lastReviewed">
        <meta content="en" itemprop="inLanguage">
        @yield('softwareHeader')
        @yield('softwareFilter')
        @yield('softwareList')
        @yield('softwareFooter')
        @yield('compareTray')
    </main>
@endsection

{{-- @section('css')
    <link rel="stylesheet" href="{{ url('static/css/listing.css') }}?v={{filemtime('static/css/listing.css')}}">
@endsection --}}

@section('js')
    {{-- <script type="text/javascript" src="{{ url('static/js/listing.js') }}"></script> --}}
    {{--    @include('layouts.partials.js.listing') keep for old design --}}
    @include('layouts.partials.js.newListing')
@endsection
