@section('serviceFilter')
    <section id="filter" class="service-filter">
        <div class="container">
            <div class="filter-section">
                <div class="filter-inputs">
                    @if ($type !== 'country' && $type !== 'state' && $type !== 'city')
                        @php
                            $selectedFilters = \App\Support\ServiceFilters::getSelectedFilters();
                            $totalSelectedFilters = \App\Support\ServiceFilters::getTotalSelectedFilters($selectedFilters);
                        @endphp
                    @else
                        @php
                            $selectedFilters = \App\Support\ServiceFilters::getSelectedFilters(null, ['locations']);
                            $totalSelectedFilters = \App\Support\ServiceFilters::getTotalSelectedFilters($selectedFilters);
                        @endphp
                    @endif
                    <div class="filter-header">
                        @if($totalSelectedFilters > 0)
                        <a class="clear-link" href="{{ url()->current() }}">Clear All</a>
                        @endif
                        <label>Filter</label>
                        <button type="button" class="back-filter"></button>
                    </div>
                    @php
                        $categoryName = $categoryList[$menu['category_id']];
                        if($type !== 'country' &&  $type !== 'state'  && $type !== 'city' && $type !== 'industry')
                        {
                            $categoryName = $menu['name'];
                        }
                        if($menu['parent_focus_id'] > 0 && ($type === 'country' ||  $type === 'state' || $type === 'city' || $type === 'industry'))
                        {
                             if($menu['parent_focus_id'] === 99)
                                 $categoryName = 'SEO';
                             else
                                 $categoryName = ucwords(str_replace('-', ' ', $menu['parent_focus_slug']));
                        }
                    @endphp
                    <span class="location-label">Find a {{$categoryName}} Company Near you</span>
                    <div class="filter-input-elements-wrap">
                        <div class="filter-input-elements">
                            <span class="location-label">Find a {{$categoryName}} Company Near you</span>
                            @include('service-listing.partials.filter_inputs.location')
                            @include('service-listing.partials.filter_inputs.service')
                            @include('service-listing.partials.filter_inputs.rate')
                            @include('service-listing.partials.filter_inputs.employee')
                            @include('service-listing.partials.filter_inputs.review')
                            @include('service-listing.partials.filter_inputs.industry')
                            @include('service-listing.partials.filter_inputs.client')

                            @yield('locationFilterInput')
                            @yield('serviceFilterInput')
                            @yield('rateFilterInput')
                            @yield('employeeFilterInput')
                            @yield('reviewFilterInput')
                            @yield('industryFilterInput')
                            @yield('clientFilterInput')
                        </div>
                        <div class="filter-input-action">
                            <button type="button" class="apply-filter-action">Apply</button>
                        </div>
                    </div>
                </div>
                @include('service-listing.partials.filter_inputs.filter-selection')
                @yield('selectedFilters')
            </div>
        </div>
    </section>
@endsection
