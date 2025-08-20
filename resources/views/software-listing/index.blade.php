@php
    use Carbon\Carbon;
@endphp
@extends('layouts.default')
@include('software-listing.partials.header')
@include('software-listing.partials.list')
@include('software-listing.partials.tab')
@include('software-listing.partials.footer')
{{--@if(in_array($softwareCategory->slug,['website-builder-software','ecommerce-software','accounting-software','law-practice-management-software']))--}}
{{--    @include('software-listing.partials.banner')--}}
{{--@endif--}}
@include('software-listing.partials.compare-tray')

@section('content')

    <main class="directory software-directory" itemscope itemtype="https://schema.org/CollectionPage">
        <meta content="{{ url()->current() }}/" itemprop="url">
        <meta content="{{ trim( $softwareCategory->h1 ) }}" itemprop="name">
        <meta content="{{ trim( $softwareCategory->meta_description ) }}" itemprop="description">
        <meta content="{{ Carbon::parse($last_update)->format('M j, Y') }}" itemprop="dateModified">
        <meta content="{{ Carbon::parse($last_update)->format('M j, Y') }}" itemprop="lastReviewed">
        <meta content="en" itemprop="inLanguage">
        @yield('softwareHeader')
        @yield('softwareTab')
        @yield('softwareList')
        @yield('softwareFooter')
        @yield('compareTray')
    </main>
@endsection

{{-- @section('css')
    <link rel="stylesheet" href="{{ url('static/css/listing.css') }}?v={{filemtime('static/css/listing.css')}}">
@endsection --}}

@section('js')
    {{--    @include('layouts.partials.js.newListing') keep for old design --}}
    @include('layouts.partials.js.commonListing')
    @include('layouts.partials.js.softwareListing')
    <script data-cfasync="false" async type="text/javascript">
        (function(c,l,a,r,i,t,y){
            c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
            t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
            y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
        })(window, document, "clarity", "script", "swnytijz0j");
    </script>
@endsection
