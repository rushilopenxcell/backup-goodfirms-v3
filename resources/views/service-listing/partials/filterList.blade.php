@include('service-listing.partials.filter_inputs.location')
@include('service-listing.partials.filter_inputs.service')
@include('service-listing.partials.filter_inputs.rate')
@include('service-listing.partials.filter_inputs.employee')
@include('service-listing.partials.filter_inputs.review')
@include('service-listing.partials.filter_inputs.industry')
@include('service-listing.partials.filter_inputs.filter-selection')

<div class="filter-section">
    <div class="filter-inputs">
        <div class="filter-header">
            <a class="clear-link" href="{{ url()->current() }}">Clear All</a>
            <label>Filter</label>
            <button type="button" class="back-filter"></button>
        </div>
        @php
            $noCountry = '';
            if ($type == 'country' || $type == 'state' || $type == 'city')
                $noCountry = 'no-country-filter';
        @endphp
        <div class="filter-input-elements {{$noCountry}}">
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
