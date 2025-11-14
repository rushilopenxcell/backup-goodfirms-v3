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
    <div class="firms-filter">
        <div class="filter-head-sort-by">
            <div class="sort-by-title">Sort By:</div>
            <div class="filter-input">
                <div class="filter-selection">
                    <span class="sort-by-label">
                        @if(request()->query('sort_by') !== 'reviews' && (request()->query('sort_by') !== 'rating'))
                            Sponsored
                        @elseif(request()->query('sort_by') === 'reviews')
                            Most Reviews
                        @elseif(request()->query('sort_by') === 'rating')
                            Review Rating
                        @endif
                    </span>
                    <svg width="10px" height="6px" viewBox="0 0 10 6" xmlns="http://www.w3.org/2000/svg"><path d="M1.073.25L-.018 1.341l4.586 4.586 4.586-4.586L8.063.25 4.568 3.745z" fill="#C5A063"/></svg>
                </div>
                <ul>
                    <li>
                        <a data-sort="sponsored" href="javascript:" class="{{ (request()->query('sort_by') != 'reviews') && (request()->query('sort_by') != 'rating') ? 'active' : '' }} mob_sort"><span>Sponsored</span></a>
                    </li>
                    <li>
                        <a data-sort="reviews" href="javascript:" class="{{ (request()->query('sort_by') == 'reviews') ? 'active' : '' }} mob_sort"><span>Most Reviews</span></a>
                    </li>
                    <li>
                        <a data-sort="rating" href="javascript:"class="{{ (request()->query('sort_by') == 'rating') ? 'active' : '' }} mob_sort"><span>Review Rating</span></a>
                    </li>
                </ul>
            </div>
        </div>
        @if($totalSelectedFilters > 0)
            <button type="button" class="show-filter applied-filter">Applied Filter</button>
        @else
            <button type="button" class="show-filter">Filter</button>
        @endif

    </div>
@endsection
