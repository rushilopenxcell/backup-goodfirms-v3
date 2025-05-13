@php
    use App\Models\SoftwareCategory;
    use App\Support\SoftwareFilters;
    /**
     * @var SoftwareCategory $softwareCategory
     */
    $selectedFilters = SoftwareFilters::getSelectedFilters(null, $softwareCategory->slug);
    $totalSelectedFilters = SoftwareFilters::getTotalSelectedFilters($selectedFilters);
@endphp

@section('softwareFilter')
    <aside id="filter" class="software-filter">
        @include('software-listing.partials.part.filter_inputs.feature')
        @include('software-listing.partials.part.filter_inputs.pricing')
        @include('software-listing.partials.part.filter_inputs.devices-supported')
        @include('software-listing.partials.part.filter_inputs.deployment')
        @include('software-listing.partials.part.filter_inputs.company-size')
        @include('software-listing.partials.part.filter_inputs.filter-selection')
        <div class="filter-input-elements">
            <div class="filter-header">
                @if($totalSelectedFilters > 0)
                    <a class="clear-link" href="{{  rtrim(url()->previous(), '/') . '/' }}">Clear All</a>
                @endif
                <label>Filter</label>
                <button type="button" class="back-filter"></button>
            </div>
            @yield('selectedFilters')
            @yield('featureFilterInput')
            @yield('pricingFilterInput')
            @yield('devicesSupportedFilterInput')
            @yield('deploymentFilterInput')
            @yield('companySizeFilterInput')
        </div>
        <div class="filter-input-action">
            <button type="submit" class="apply-filter-action">Apply</button>
        </div>
    </aside>
@endsection
