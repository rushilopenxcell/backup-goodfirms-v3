@section('serviceIntroduction')
    @if(isset($listingType) && $listingType === 'seoListing')
        @include('service-old-design-listing.partials.intro.seo-listing')
        @yield('introduction')
    @elseif(isset($listingType) && $listingType === 'industryListing')
        @include('service-old-design-listing.partials.intro.industry-listing')
        @yield('introduction')
    @else
        @include('service-old-design-listing.partials.intro.old-listing')
        @yield('introduction')
    @endif
@endsection
