@php
    use App\Models\SoftwareCategory;
    use App\Support\SoftwareFilters;
    /**
     * @var SoftwareCategory $softwareCategory
     */
    $sortBy = ['relevance' => 'Sponsored', 'reviews' => 'Most Reviews', 'rate' => 'Highest Rated'];
    $selectedFilters = SoftwareFilters::getSelectedFilters(null, $softwareCategory->slug);
    $totalSelectedFilters = SoftwareFilters::getTotalSelectedFilters($selectedFilters);
@endphp

@section('softwareFilter')
    <section id="filter" class="software-filter">
        <div class="container">
            <div class="filter-head">
                <div class="filter-head-sort-by">
                    <div class="sort-by-title">Sort By:</div>
                    <div class="filter-input">
                        <div class="filter-selection">
                            <span
                                class="sort-by-label">{{ request()->exists('sort_by') && array_key_exists(request()->exists('sort_by'), $sortBy) ? $sortBy[request()->query('sort_by')] : $sortBy['relevance'] }}</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="6">
                                <path d="M1.073.25L-.018 1.341l4.586 4.586 4.586-4.586L8.063.25 4.568 3.745z"
                                      fill="#1B66F3"/>
                            </svg>
                        </div>
                        <ul>
                            <li>
                                <a href="javascript:" data-sort="relevance"
                                   class="{{ ((request()->query('sort_by') !== 'rate') && (request()->query('sort_by') !== 'reviews')) ? 'active' : '' }} mob_sort"><span>Sponsored</span></a>
                            </li>
                            <li>
                                <a href="javascript:" data-sort="reviews"
                                   class="{{ (request()->query('sort_by') === 'reviews') ? 'active' : '' }} mob_sort"><span>Most Reviews</span></a>
                            </li>
                            <li>
                                <a href="javascript:" data-sort="rate"
                                   class="{{ (request()->query('sort_by') === 'rate') ? 'active' : '' }} mob_sort"><span>Highest Rated</span></a>
                            </li>
                        </ul>
                    </div>
                </div>
                <button type="button" class="show-filter {{ ($totalSelectedFilters > 0) ? 'hide' : '' }}">Filter</button>
                <button type="button" class="close-filter {{ ($totalSelectedFilters > 0) ? '' : 'hide' }}">Close Filter
                </button>
            </div>
            @if($totalSelectedFilters > 0)
                @include('software-listing.partials.part.filter_inputs.feature')
                @include('software-listing.partials.part.filter_inputs.pricing')
                @include('software-listing.partials.part.filter_inputs.devices-supported')
                @include('software-listing.partials.part.filter_inputs.deployment')
                @include('software-listing.partials.part.filter_inputs.company-size')
                @include('software-listing.partials.part.filter_inputs.filter-selection')
                <div class="filter-section">
                    <div class="filter-inputs">
                        <div class="filter-header">
                            <a class="clear-link" href="{{ rtrim(url()->current(), '/') . '/'}}">Clear All</a>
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
                    var id = "";
                    $.ajax({
                        url : '{{route('software.filter',['categorySlug'=>$softwareCategory->slug])}}',
                        data: { },
                        type: 'GET',
                        error: function () {
                            return true;
                        },
                        success: function (data) {
                            $(".software-filter .container").append(data);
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
