@if ($menu['category_id'] === 6)
    <li class="firm-wrapper js-firm-row" itemprop="itemListElement" itemscope="" itemtype="https://schema.org/ListItem"
        data-wrap-url="{{ route('ajax.company.profile', ['slug' => $company->slug]) }}"
        entity-name="{{ $company->company_name }}" entity-id="{{ $company->id }}">
@else
    <li class="firm-wrapper" itemprop="itemListElement" itemscope="" itemtype="https://schema.org/ListItem"
        entity-name="{{ $company->company_name }}" entity-id="{{ $company->id }}">
@endif
        <meta itemprop="position" content="{{ $company->position }}"/>
        @include('service-listing.partials.list.new_firm_box.header')
        @include('service-listing.partials.list.new_firm_box.description')
        @include('service-listing.partials.list.new_firm_box.services')
        @include('service-listing.partials.list.new_firm_box.urls')
    </li>
