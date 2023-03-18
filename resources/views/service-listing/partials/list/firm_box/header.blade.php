@if(isset($listingType) && $listingType == 'industryListing')
    @include('service-listing.partials.list.firm_box.header.industry-listing')
@else
    @include('service-listing.partials.list.firm_box.header.old-listing')
@endif
