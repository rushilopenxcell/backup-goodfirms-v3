@php
    use App\Support\ServiceFilters;
@endphp

@if ($type !== 'country' && $type !== 'state' && $type !== 'city')
    @php
        $selectedFilters = ServiceFilters::getSelectedFilters();
        $totalSelectedFilters = ServiceFilters::getTotalSelectedFilters($selectedFilters);
    @endphp
@else
    @php
        $selectedFilters = ServiceFilters::getSelectedFilters(null, ['locations']);
        $totalSelectedFilters = ServiceFilters::getTotalSelectedFilters($selectedFilters);
    @endphp
@endif
@section('serviceListHeader')
    <div class="list-header">
        @if( isset( $menu['subtitle_text'] ) )
            <h2>{{ $menu['subtitle_text'] }}</h2>
        @elseif( isset( $menu['h2'] ) )
            <h2>{{ $menu['h2'] }}</h2>
        @endif

            <div class="filter-head">
                <div class="filter-head-sort-by">
                    <div class="sort-by-title">Sort By:</div>
                    <div class="filter-input">
                        <div class="filter-selection">
                            <span
                                class="sort-by-label">{{ (request()->query('sort_by') == '1') ? 'Most Reviews' : 'Sponsored' }}</span>
                            <svg width="10px" height="6px" viewBox="0 0 10 6" xmlns="http://www.w3.org/2000/svg">
                                <path d="M1.073.25L-.018 1.341l4.586 4.586 4.586-4.586L8.063.25 4.568 3.745z"
                                      fill="#1B66F3"/>
                            </svg>
                        </div>
                        <ul>
                            <li>
                                <a data-sort="any" href="javascript:"
                                   class="{{ (request()->query('sort_by') != '1') ? 'active' : '' }} mob_sort">
                                    <span>Sponsored</span>
                                </a>
                            </li>
                            <li>
                                <a data-sort="1" href="javascript:"
                                   class="{{ (request()->query('sort_by') == '1') ? 'active' : '' }} mob_sort">
                                    <span>Most Reviews</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <button type="button" class="show-filter {{ ($totalSelectedFilters > 0) ? 'hide' : '' }}">Filter
                </button>
                <button type="button" class="close-filter {{ ($totalSelectedFilters > 0) ? '' : 'hide' }}">Close
                    Filter
                </button>
            </div>
    </div>
    @push('inline_js')
        $(document).on('click', '.show-filter', function () {
            $('.filter-section,.filter-overlay').show();
            $(this).addClass('hide');
            $('.close-filter').removeClass('hide');
        });
    @endpush
@endsection
