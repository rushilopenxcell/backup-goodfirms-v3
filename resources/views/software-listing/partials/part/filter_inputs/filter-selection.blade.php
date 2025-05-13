<?php
use App\Support\SoftwareFilters;
/**
 * @var SoftwareCategory $softwareCategory
 */
?>
@section('selectedFilters')

    @php
        $selectedFilters = SoftwareFilters::getSelectedFilters(null, $softwareCategory->slug);
        $totalSelectedFilters = SoftwareFilters::getTotalSelectedFilters($selectedFilters);
        $counter = 0;
    @endphp
    <div class="filter-selection-results-clear {{ ($totalSelectedFilters <= 0) ? 'hide' : '' }}">
        <div class="filter-selection-header">
            <label class="filterLabel">Applied filters</label><a class="web-reset-filter" href="{{ rtrim(url()->current(), '/') . '/'}}">Clear all</a>
        </div>
        <div class="filter-selection-results">
            @foreach( $selectedFilters as $index => $filters )

                @if(is_array($filters))

                    @foreach( $filters as $key => $filter )

                        @foreach( $filter as $filterValue )

                            <div class="selected-input" data-url="{{ SoftwareFilters::generateFilterUrl($index, $key) }}">
                                <button type="button" class="remove-input"></button>
                                <span>{!! $filterValue !!}</span>
                            </div>

                            @php($counter = $counter + 1)

                        @endforeach

                    @endforeach

                @endif

            @endforeach

        </div>
    </div>
@endsection
