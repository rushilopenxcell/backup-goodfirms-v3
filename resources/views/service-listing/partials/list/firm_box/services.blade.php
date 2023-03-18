@if(isset($listingType) && $listingType == 'industryListing')
    @include('service-listing.partials.list.firm_box.services.industry-listing')
@else
    @include('service-listing.partials.list.firm_box.services.old-listing')
@endif
