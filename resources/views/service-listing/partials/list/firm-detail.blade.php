@if ($menu['category_id'] == 1)
    <li class="firm-wrapper listing-firm" itemprop="itemListElement" itemscope="" data-wrap-url="{{ route('ajax.company.profile', ['slug' => $company->company_name]) }}" itemtype="https://schema.org/ListItem" entity-name="{{ $company->company_name }}" entity-id="{{ $company->id }}">
@else
    <li class="firm-wrapper" itemprop="itemListElement" itemscope="" itemtype="https://schema.org/ListItem" entity-name="{{ $company->company_name }}" entity-id="{{ $company->id }}">
@endif
    <meta itemprop="position" content="{{ $company->position }}" />
    @include('service-listing.partials.list.firm_box.header')
    @include('service-listing.partials.list.firm_box.top-services')
    <div class="firm-container">
        @include('service-listing.partials.list.firm_box.description')
        @include('service-listing.partials.list.firm_box.services')
    </div>
</li>
