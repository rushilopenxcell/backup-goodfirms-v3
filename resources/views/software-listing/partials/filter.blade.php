@php
    $sortBy = ['relevance' => 'Sponsored', 'reviews' => 'Most Reviews', 'rate' => 'Highest Rated'];
@endphp

@include('software-listing.partials.part.filter_inputs.feature')
@include('software-listing.partials.part.filter_inputs.pricing')
@include('software-listing.partials.part.filter_inputs.devices-supported')
@include('software-listing.partials.part.filter_inputs.deployment')
@include('software-listing.partials.part.filter_inputs.company-size')
@include('software-listing.partials.part.filter_inputs.filter-selection')

@section('softwareFilter')
    <section id="filter" class="software-filter">
        <div class="container">
            <div class="filter-head">
                <div class="filter-head-sort-by">
                    <div class="sort-by-title">Sort By:</div>
                    <div class="filter-input">
                        <div class="filter-selection">
                            <span class="sort-by-label">{{ request()->exists('sort_by')? $sortBy[request()->query('sort_by')] : $sortBy['relevance'] }}</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="6">
                                <path d="M1.073.25L-.018 1.341l4.586 4.586 4.586-4.586L8.063.25 4.568 3.745z" fill="#3a7af3"/>
                            </svg>
                        </div>
                        <ul>
                            <li>
                                <a href="javascript:;" data-sort="relevance" class="{{ ((request()->query('sort_by') != 'rate') && (request()->query('sort_by') != 'reviews')) ? 'active' : '' }} mob_sort"><span>Sponsored</span></a>
                            </li>
                            <li>
                                <a href="javascript:;" data-sort="reviews" class="{{ (request()->query('sort_by') == 'reviews') ? 'active' : '' }} mob_sort"><span>Most Reviews</span></a>
                            </li>
                            <li>
                                <a href="javascript:;" data-sort="rate" class="{{ (request()->query('sort_by') == 'rate') ? 'active' : '' }} mob_sort"><span>Highest Rated</span></a>
                            </li>
                        </ul>
                    </div>
                </div>
                <button type="button" class="show-filter hide">Filter</button>
                <button type="button" class="close-filter">Close Filter</button>
            </div>
            <div class="filter-section">
                <div class="filter-inputs">
                    <div class="filter-header">
                        <a class="clear-link" href="{{url()->current()}}">Clear All</a>
                        <label>Filter</label>
                        <button type="button" class="back-filter"></button>
                    </div>
                    <div class="filter-input-elements">
                        @yield('featureFilterInput')
                        @yield('pricingFilterInput')
                        @yield('devicesSupportedFilterInput')
                        @yield('deploymentFilterInput')
                        @yield('companySizeFilterInput')
                    </div>
                    <div class="filter-input-action">
                        <button type="submit" class="apply-filter-action">Apply</button>
                    </div>
                </div>
                @yield('selectedFilters')
            </div>
        </div>
        <div class="filter-overlay"></div>
    </section>
@endsection
