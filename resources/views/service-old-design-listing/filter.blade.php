@section('serviceFilter')
    <section id="filter" class="service-filter">
        <div class="container">
            <div class="filter-section">
                <div class="filter-inputs">
                    <div class="filter-header">
                        <a class="clear-link" href="{{ url()->current() }}">Clear All</a>
                        <label>Filter</label>
                        <button type="button" class="back-filter"></button>
                    </div>
                    <div class="filter-input-elements">
                        @include('service-old-design-listing.partials.filter_inputs.location')
                        @include('service-old-design-listing.partials.filter_inputs.service')
                        @include('service-old-design-listing.partials.filter_inputs.rate')
                        @include('service-old-design-listing.partials.filter_inputs.employee')
                        @include('service-old-design-listing.partials.filter_inputs.review')
                        @include('service-old-design-listing.partials.filter_inputs.industry')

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
                @include('service-old-design-listing.partials.filter_inputs.filter-selection')
                @yield('selectedFilters')
            </div>
            <div class="filter-overlay"></div>
        </div>
    </section>
@endsection
