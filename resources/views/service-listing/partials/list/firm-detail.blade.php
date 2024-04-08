@if ($menu['category_id'] == 6)
    <li class="firm-wrapper js-firm-row" data-wrap-url="{{ route('ajax.company.profile', ['slug' => $company->slug]) }}" entity-name="{{ $company->company_name }}" entity-id="{{ $company->id }}">
@else
    <li class="firm-wrapper" entity-name="{{ $company->company_name }}" entity-id="{{ $company->id }}">
@endif
    @include('service-listing.partials.list.firm_box.header')
    @include('service-listing.partials.list.firm_box.top-services')
    <div class="firm-container">
        @include('service-listing.partials.list.firm_box.description')
        @include('service-listing.partials.list.firm_box.services')
    </div>
</li>
