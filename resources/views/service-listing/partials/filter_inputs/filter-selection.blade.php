@section('selectedFilters')

    @if ($type !== 'country' && $type !== 'state' && $type !== 'city')
        @php
            $selectedFilters = \App\Support\ServiceFilters::getSelectedFilters();
            $totalSelectedFilters = \App\Support\ServiceFilters::getTotalSelectedFilters($selectedFilters);
            $counter = 0;
        @endphp
    @else
        @php
            $selectedFilters = \App\Support\ServiceFilters::getSelectedFilters(null, ['locations']);
            $totalSelectedFilters = \App\Support\ServiceFilters::getTotalSelectedFilters($selectedFilters);
            $counter = 0;
        @endphp
    @endif

    <div class="filter-selection-results-clear {{ ($totalSelectedFilters <= 0) ? 'hide' : '' }}">
        <div class="filter-selection-results">
            @foreach( $selectedFilters as $index => $filters )

                @if(is_array($filters))

                    @foreach( $filters as $key => $filter )

                        @foreach( $filter as $filterValue )

                            <div class="selected-input {{ ($counter >= 4) ? 'hide' : '' }}"
                                 data-url="{{ \App\Support\ServiceFilters::generateFilterUrl($index, $key) }}">
                                <label>{!! config('global.allowed_service_filters_labels.' . $index, '') !!}</label>
                                <span>{!! $filterValue !!}</span>
                                <button type="button" class="remove-input"></button>
                            </div>

                            @php(++$counter)

                        @endforeach

                    @endforeach

                @endif

            @endforeach

            @if($totalSelectedFilters > 4)
                <div class="more-inputs show-less"><span>+{{ $totalSelectedFilters - 4 }}</span> more</div>
            @endif
        </div>
        <a class="web-reset-filter" href="{{url()->current()}}">Clear All</a>
    </div>
@endsection
