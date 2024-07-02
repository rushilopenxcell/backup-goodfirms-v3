@section('serviceBreadcrumb')
    @if(isset($menu, $menu->breadcrumbs) && !empty($menu->breadcrumbs) && is_array($menu->breadcrumbs))
        @include('service-listing.partials.breadcrumb.new-listing')
        @yield('breadcrumb')
    @else
        @if(isset($listingType) && $listingType === 'seoListing')
            @include('service-listing.partials.breadcrumb.seo-listing')
            @yield('breadcrumb')
        @elseif(isset($listingType) && $listingType === 'listing')
            @include('service-listing.partials.breadcrumb.listing')
            @yield('breadcrumb')
        @elseif(isset($listingType) && $listingType === 'industryListing')
            @include('service-listing.partials.breadcrumb.industry-listing')
            @yield('breadcrumb')
        @else
            @include('service-listing.partials.breadcrumb.old-listing')
            @yield('breadcrumb')
        @endif
    @endif
@endsection
