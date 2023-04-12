@if ($type != 'country' && $type != 'state' && $type != 'city')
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
                                <a data-sort="any" href="javascript:;" class="{{ (request()->query('sort_by') != '1') ? 'active' : '' }} mob_sort">
                                    <span>Sponsored</span>
                                </a>
                            </li>
                            <li>
                                <a data-sort="1" href="javascript:;" class="{{ (request()->query('sort_by') == '1') ? 'active' : '' }} mob_sort">
                                    <span>Most Reviews</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <button type="button" class="show-filter {{ ($totalSelectedFilters > 0) ? 'hide' : '' }}">Filter</button>
                <button type="button" class="close-filter {{ ($totalSelectedFilters > 0) ? '' : 'hide' }}">Close Filter</button>
            </div>
            @if($totalSelectedFilters > 0)
                <div class="filter-section">
                    <div class="filter-inputs">
                        <div class="filter-header">
                            <a class="clear-link" href="{{ url()->current() }}">Clear All</a>
                            <label>Filter</label>
                            <button type="button" class="back-filter"></button>
                        </div>
                        <div class="filter-input-elements {{ ($type == 'country' || $type == 'state' || $type == 'city') ? 'no-country-filter' : '' }}">
                            @include('service-listing.partials.filter_inputs.location')
                            @include('service-listing.partials.filter_inputs.service')
                            @include('service-listing.partials.filter_inputs.rate')
                            @include('service-listing.partials.filter_inputs.employee')
                            @include('service-listing.partials.filter_inputs.review')
                            @include('service-listing.partials.filter_inputs.industry')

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
                    @include('service-listing.partials.filter_inputs.filter-selection')
                    @yield('selectedFilters')
                </div>
                <div class="filter-overlay"></div>
            @endif
        </div>
    </section>
    @if($totalSelectedFilters > 0)
        @push('inline_js')
            $(document).on('click', '.show-filter', function () {
                $('.filter-section,.filter-overlay').show();
                $(this).addClass('hide');
                $('.close-filter').removeClass('hide');
            });
        @endpush
    @else
        @push('inline_js')
            $('.show-filter').on('click', function () {
                if ($(".filter-section")[0]) {
                    $('.filter-section,.filter-overlay').show();
                    $(this).addClass('hide');
                    $('.close-filter').removeClass('hide');
                } else {
                    $(this).prop('disabled', true);
                    $.ajax({
                        url : '{{route('service.filter')}}',
                        data: {
                            category_id: '{{ $category_id }}',
                            type: '{{ $type }}'
                        },
                        type: 'GET',
                        error: function () {
                            return true;
                        },
                        success: function (data) {
                            $('.service-filter .container').append(data);
                            $('.filter-section').show();
                            $('.show-filter').prop('disabled', false);
                            if ($(window).width() < 1025) {
                                $('.filter-overlay').show();
                                $('.filter-section').show();
                            }
                            $('.show-filter').addClass('hide');
                            $('.close-filter').removeClass('hide');
                        }
                    });
                }
            });
        @endpush
    @endif
@endsection
