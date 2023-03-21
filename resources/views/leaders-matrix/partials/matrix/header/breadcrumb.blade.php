@section('leadersMatrixBreadcrumb')
    @if(isset($listingType) && $listingType == 'research')
        @include('leaders-matrix.partials.breadcrumb.research')
        @yield('breadcrumb')
    @elseif(isset($listingType) && $listingType == 'researchListing')
        @include('leaders-matrix.partials.breadcrumb.seoResearch')
        @yield('breadcrumb')
    @else
        @include('leaders-matrix.partials.breadcrumb.oldResearch')
        @yield('breadcrumb')
    @endif
@endsection
