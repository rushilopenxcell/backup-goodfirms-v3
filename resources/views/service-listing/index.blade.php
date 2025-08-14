@php
    use Carbon\Carbon;
@endphp

@extends('layouts.listing-default')
@include('service-listing.header')
@include('service-listing.partials.tab')
@if (($menu['category_id'] === 36) || ($menu['category_id'] === 10 && $menu['focus_id'] === 0) || ($menu['category_id'] === 23 && $menu['focus_id'] === 0) || ($menu['category_id'] === 23 && $menu['focus_id'] === 755) || ($menu['category_id'] === 23 && $menu['focus_id'] === 4165) || ($menu['category_id'] === 23 && $menu['focus_id'] === 750) || ($menu['category_id'] === 23 && $menu['focus_id'] === 757))
    @include('service-listing.banner')
@endif
@include('service-listing.filter')
@include('service-listing.list')
@include('service-listing.footer')

@section('content')
    @php

        if(isset($listingType) && $listingType === 'industryListing')
        {
            $description = strip_tags($menu['description']);
            $description = nl2br($description);
            $schemaTitle = trim( $menu['h1']);
            $schemaDesc = $menu['description'] ?: $metaDescription;
        }
        else
        {
            $schemaTitle = trim( $menu['heading_text']);
            $description = strip_tags($menu['heading_description']);
            $description = nl2br($description);
            $schemaDesc = $description ?: $metaDescription;
        }
    @endphp

    @php
        $structuredData = [
            "@context" => "https://schema.org",
            "@graph" => [
                [
                    "@type" => "WebPage",
                    "url" => url()->current(),
                    "name" => $schemaTitle,
                    "description" => $schemaDesc,
                    "inLanguage" => "en-US",
                    "potentialAction" => [
                        [
                            "@type" => "ReadAction",
                            "target" => [url()->current()]
                        ]
                    ]
                ]
            ]
        ];
    @endphp
    <script
        type="application/ld+json">{!! json_encode($structuredData, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}</script>

    {{--    <main class="directory service-directory" itemscope itemtype="https://schema.org/CollectionPage">--}}
    <main class="directory service-directory">
        {{--        <meta content="{{ url()->current() }}" itemprop="url">--}}

        {{--        @if(isset($listingType) && $listingType === 'industryListing')--}}
        {{--            <meta content="{{ trim( $menu['h1'] ) }}" itemprop="name">--}}
        {{--        @else--}}
        {{--            <meta content="{{ trim( $menu['heading_text'] ) }}" itemprop="name">--}}
        {{--        @endif--}}

        {{--        @php--}}
        {{--            $lastUpdated = isset($companiesList['last_update']) ? $companiesList['last_update'] : now();--}}
        {{--        @endphp--}}
        {{--        <meta content="{{ trim( $menu['meta_description'] ) }}" itemprop="description">--}}
        {{--        <meta content="{{ Carbon::parse($lastUpdated)->format('M j, Y') }}" itemprop="dateModified">--}}
        {{--        <meta content="{{ Carbon::parse($lastUpdated)->format('M j, Y') }}" itemprop="lastReviewed">--}}
        {{--        <meta content="en" itemprop="inLanguage">--}}

        @yield('serviceHeader')
        @if (($menu['category_id'] === 36) || ($menu['category_id'] === 10 && $menu['focus_id'] === 0) || ($menu['category_id'] === 23 && $menu['focus_id'] === 0) || ($menu['category_id'] === 23 && $menu['focus_id'] === 755) || ($menu['category_id'] === 23 && $menu['focus_id'] === 4165) || ($menu['category_id'] === 23 && $menu['focus_id'] === 750) || ($menu['category_id'] === 23 && $menu['focus_id'] === 757))
            @yield('serviceBanner')
        @endif
        @yield('serviceTab')
        @yield('serviceFilter')
        @yield('serviceList')
        @yield('serviceFooter')
    </main>

    <div id="overlayModal" class="modal fade" style="display: none;">
        <div class="backdrop-overlay hide"></div>
        <div class="modal-dialog modal-confirm">
            <button type="button" class="model-close"></button>
            <div class="modal-content"></div>
        </div>
    </div>
@endsection

{{-- @section('css')
    <link rel="stylesheet" href="{{ url('static/css/listing.css') }}?v={{filemtime('static/css/listing.css')}}">
@endsection --}}

@section('js')
    @push('inline_js')
        $(document).on('click', '.visit-website', function(e) {
        let id = $(this).parents('li.firm-wrapper').attr('entity-id');
        $.ajax({
        headers: {
        'X-CSRF-TOKEN': "{{ csrf_token() }}"
        },
        url: '{{ route('report.visitWebsite') }}',
        data: {
        _token: "{{ csrf_token() }}",
        website: $(this).attr('href'),
        id: id,
        type: 'service-listing'
        },
        type: 'POST',
        error: function() {
        return true;
        },
        success: function(msg) {
        return true;
        }
        });
        });
    @endpush
    {{-- @if(isset($companiesList) && !empty($companiesList['schema']))
        <script type="application/ld+json">{!! json_encode($companiesList['schema'], JSON_THROW_ON_ERROR) !!}</script>
    @endif--}}
    {{-- <script data-cfasync="false" defer type="text/javascript" src="{{ url('/static/js/listing.js') }}?v={{filemtime('static/js/listing.js')}}"></script> --}}
    {{--    @include('layouts.partials.js.listing') keep for old design --}}
    {{--    @include('layouts.partials.js.newListing')--}}
    @include('layouts.partials.js.commonListing')
    @include('layouts.partials.js.serviceListing')
@endsection


