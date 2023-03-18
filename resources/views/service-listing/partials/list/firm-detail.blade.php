<li class="firm-wrapper" entity-name="{{ $company['company_name'] }}" entity-id="{{ $company['id'] }}">
    @include('service-listing.partials.list.firm_box.header')
    <div class="firm-container">
        @include('service-listing.partials.list.firm_box.description')
        @include('service-listing.partials.list.firm_box.services')
    </div>
</li>
