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
        <div class="filter-selection-results">
            @foreach( $selectedFilters as $index => $filters )

                @if(is_array($filters))

                    @foreach( $filters as $key => $filter )

                        @foreach( $filter as $filterValue )

                            <div class="selected-input {{ ($counter >= 4) ? 'hide' : '' }}" data-url="{{ SoftwareFilters::generateFilterUrl($index, $key) }}">
                                <lable>{!! config('global.allowed_software_filters_labels.' . $index, '') !!}</lable>
                                <span>{!! $filterValue !!}</span>
                                <button type="button" class="remove-input"></button>
                            </div>

                            @php($counter = $counter + 1)

                        @endforeach

                    @endforeach

                @endif

            @endforeach

            @if($totalSelectedFilters > 4)
                <div class="more-inputs show-less"><span>+{{ $totalSelectedFilters - 4 }}</span> more</div>
            @endif
        </div>
        <a class="web-reset-filter" href="{{ rtrim(url()->current(), '/') . '/'}}">Clear filter</a>
    </div>
@endsection
