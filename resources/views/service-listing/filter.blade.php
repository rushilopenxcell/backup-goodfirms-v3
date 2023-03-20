@include('service-listing.partials.filter_inputs.location')
@include('service-listing.partials.filter_inputs.service')
@include('service-listing.partials.filter_inputs.rate')
@include('service-listing.partials.filter_inputs.employee')
@include('service-listing.partials.filter_inputs.review')
@include('service-listing.partials.filter_inputs.industry')
@include('service-listing.partials.filter_inputs.filter-selection')

@section('serviceFilter')
    <section id="filter" class="service-filter">
        <div class="container">
            <div class="filter-head">
                <div class="filter-head-sort-by">
                    <div class="sort-by-title">Sort By:</div>
                    <div class="filter-input">
                        <div class="filter-selection">
                            <span class="sort-by-label">{{ (request()->query('sort_by') == '1') ? 'Most Reviews' : 'Sponsored' }}</span>
                            <svg width="10px" height="6px" viewBox="0 0 10 6" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                <path d="M1.073.25L-.018 1.341l4.586 4.586 4.586-4.586L8.063.25 4.568 3.745z" fill="#3a7af3"/>
                            </svg>
                        </div>
                        <ul>
                            <li>
                                <a data-sort="any" href="javascript:;" class="{{ (request()->query('sort_by') != '1') ? 'active' : '' }} mob_sort"><span>Sponsored</span></a>
                            </li>
                            <li>
                                <a data-sort="1" href="javascript:;" class="{{ (request()->query('sort_by') == '1') ? 'active' : '' }} mob_sort"><span>Most Reviews</span></a>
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
        </div>
        <div class="filter-overlay"></div>
    </section>
@endsection
