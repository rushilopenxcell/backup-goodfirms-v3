@if ($menu['category_id'] === 6)
    <li class="firm-wrapper js-firm-row" itemprop="itemListElement" itemscope="" itemtype="https://schema.org/ListItem"
        data-wrap-url="{{ route('ajax.company.profile', ['slug' => $company->slug]) }}"
        entity-name="{{ $company->company_name }}" entity-id="{{ $company->id }}">
@else
    <li class="firm-wrapper" itemprop="itemListElement" itemscope="" itemtype="https://schema.org/ListItem"
        entity-name="{{ $company->company_name }}" entity-id="{{ $company->id }}">
        @endif
        <meta itemprop="position" content="{{ $company->position }}"/>
        @if((isset($menu['focus_id']) && (($menu['focus_id'] === 99) || ($menu['parent_focus_id'] === 99))) || in_array($menu['category_id'], [19,5], true))
            @include('service-listing.partials.list.new_firm_box.header')
            @include('service-listing.partials.list.new_firm_box.description')
            @include('service-listing.partials.list.new_firm_box.services')
            @include('service-listing.partials.list.new_firm_box.urls')
        @else
            @include('service-listing.partials.list.firm_box.header')
            @include('service-listing.partials.list.firm_box.top-services')
            <div class="firm-container">
                @include('service-listing.partials.list.firm_box.description')
                @include('service-listing.partials.list.firm_box.services')
            </div>
        @endif
    </li>
