@if (in_array($menu['category_id'], [5, 6, 11, 19], true))
    <li class="firm-wrapper js-firm-row" itemprop="itemListElement" itemscope="" itemtype="https://schema.org/ListItem"
        data-wrap-url="{{ route('modal.company.profile', ['slug' => $company->slug]) }}"
        data-param="{{ $company->slug }}" entity-name="{{ $company->company_name }}" entity-id="{{ $company->id }}">
@else
    <li class="firm-wrapper" itemprop="itemListElement" itemscope="" itemtype="https://schema.org/ListItem"
        entity-name="{{ $company->company_name }}" entity-id="{{ $company->id }}">
@endif
        <meta itemprop="position" content="{{ $company->position }}"/>
        <div class="firm-wrapper-item" itemprop="item" itemscope itemtype="https://schema.org/Organization">
            @include('service-listing.partials.list.new_firm_box.header')
            @include('service-listing.partials.list.new_firm_box.description')
            @include('service-listing.partials.list.new_firm_box.services')
            @if(!in_array($menu['category_id'], [5, 6, 11, 19], true) && in_array($menu['category_id'], [1, 2], true))
                @include('service-listing.partials.list.new_firm_box.tab.index')
            @endif
            @include('service-listing.partials.list.new_firm_box.urls')
        </div>
    </li>
