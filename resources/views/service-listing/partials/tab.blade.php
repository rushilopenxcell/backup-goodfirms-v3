@section('serviceTab')
    @if(isset($listingType) && $listingType == 'oldListing')
        @include('service-listing.partials.tab.old-tab')
        @yield('tab')
    @elseif(isset($listingType) && $listingType == 'seoListing')
        @include('service-listing.partials.tab.seo-tab')
        @yield('tab')
    @elseif(isset($listingType) && $listingType == 'industryListing')
    @else
        @include('service-listing.partials.tab.old-tab')
        @yield('tab')
    @endif
@endsection
