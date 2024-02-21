@section('serviceTab')
    @if(!empty($menu->tab_url))
        <div class="listing-tabs">
            <a href="{{ url($menu->tab_url) }}">Leaders Matrix</a>
        </div>
    @else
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
    @endif
@endsection
