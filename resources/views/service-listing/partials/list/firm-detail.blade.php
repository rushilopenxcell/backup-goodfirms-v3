@if (in_array($menu['category_id'], config('global.listing_popup_categories', []), true))
    <li class="firm-wrapper js-firm-row"
        data-wrap-url="{{ route('modal.company.profile', ['slug' => $company->slug]) }}"
        data-param="{{ $company->slug }}" entity-name="{{ $company->company_name }}" entity-id="{{ $company->id }}">
@else
    <li class="firm-wrapper"
        entity-name="{{ $company->company_name }}" entity-id="{{ $company->id }}">
@endif
        <div class="firm-wrapper-item" >
            @include('service-listing.partials.list.new_firm_box.header')
            <div class="service-firm-content-services {{ $company->total_reviews === 0 ? 'no-review-wrap' : '' }}">
                @include('service-listing.partials.list.new_firm_box.description')
                @include('service-listing.partials.list.new_firm_box.services')
            </div>
            @if(is_listing_tab_enable($menu, $company))
                @include('service-listing.partials.list.new_firm_box.tab.index')
            @endif
            @include('service-listing.partials.list.new_firm_box.urls')
            @include('service-listing.partials.list.new_firm_box.why')
        </div>
    </li>

