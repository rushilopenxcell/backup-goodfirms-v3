@if (in_array($menu['category_id'], config('global.listing_popup_categories', []), true))
    <li class="firm-wrapper js-firm-row" itemprop="itemListElement" itemscope="" itemtype="https://schema.org/ListItem"
        data-wrap-url="{{ route('modal.company.profile', ['slug' => $company->slug]) }}"
        data-param="{{ $company->slug }}" entity-name="{{ $company->company_name }}" entity-id="{{ $company->id }}">
@else
    <li class="firm-wrapper" itemprop="itemListElement" itemscope="" itemtype="https://schema.org/ListItem"
        entity-name="{{ $company->company_name }}" entity-id="{{ $company->id }}">
@endif
        <meta itemprop="position" content="{{ $company->position }}"/>
        @if (in_array($menu['category_id'], config('global.NEW_DESIGN_CATEGORY_ID', []), true))
            <article class="firm-wrapper-item" itemprop="item" itemscope itemtype="https://schema.org/Organization">
        @else
            <div class="firm-wrapper-item" itemprop="item" itemscope itemtype="https://schema.org/Organization">
        @endif
            @include('service-listing.partials.list.new_firm_box.header')
            @include('service-listing.partials.list.new_firm_box.description')
            @include('service-listing.partials.list.new_firm_box.services')
            @if(is_listing_tab_enable($menu, $company))
                @include('service-listing.partials.list.new_firm_box.tab.index')
            @endif
            @include('service-listing.partials.list.new_firm_box.urls')

        @if (in_array($menu['category_id'], config('global.NEW_DESIGN_CATEGORY_ID', []), true))
            </article>
        @else
            </div>
        @endif
    </li>
