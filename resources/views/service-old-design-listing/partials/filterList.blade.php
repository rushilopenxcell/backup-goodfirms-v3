@include('service-old-design-listing.partials.filter_inputs.location')
@include('service-old-design-listing.partials.filter_inputs.service')
@include('service-old-design-listing.partials.filter_inputs.rate')
@include('service-old-design-listing.partials.filter_inputs.employee')
@include('service-old-design-listing.partials.filter_inputs.review')
@include('service-old-design-listing.partials.filter_inputs.industry')
@include('service-old-design-listing.partials.filter_inputs.filter-selection')

<div class="filter-section">
    <div class="filter-inputs">
        <div class="filter-header">
            <a class="clear-link" href="{{ url()->previous() }}">Clear All</a>
            <label>Filter</label>
            <button type="button" class="back-filter"></button>
        </div>
        <div class="filter-input-elements {{ ($type == 'country' || $type == 'state' || $type == 'city') ? 'no-country-filter' : '' }}">
            @yield('locationFilterInput')
            @yield('serviceFilterInput')
            @yield('rateFilterInput')
            @yield('employeeFilterInput')
            @yield('reviewFilterInput')
            @yield('industryFilterInput')
        </div>
        <div class="filter-input-action">
            <button type="button" class="apply-filter-action">Apply</button>
        </div>
    </div>
    @yield('selectedFilters')
</div>
<div class="filter-overlay"></div>
