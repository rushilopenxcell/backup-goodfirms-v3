@section('rateFilterInput')
    <div class="filter-input rate-filter" filter-param="service_rates">
        @php
            $selectionLabel = '';
            $counter = 0;
            $selectedRates = \App\Support\ServiceFilters::getOptimizeSelectedFilters('rate');
            $rateList = \App\Support\ServiceFilters::getAllowedServiceFilters('rate');

            if( sizeof( $selectedRates ) == 1 )
                $selectionLabel = array_values($selectedRates)[0];
            else if( sizeof( $selectedRates ) > 1 )
                $selectionLabel = sizeof( $selectedRates ) . ' Selections';
        @endphp
        <button type="button" class="filter-selection {{ ( !empty( $selectedRates ) ) ? 'selected' : '' }}">Hourly Rate
            <span class="filter-selected">{{ $selectionLabel }}</span>
            <svg width="10px" height="6px" viewBox="0 0 10 6" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                <path d="M1.073.25L-.018 1.341l4.586 4.586 4.586-4.586L8.063.25 4.568 3.745z" fill="#3a7af3"/>
            </svg>
        </button>
        <ul>
            @foreach( $rateList as $index => $rate )

                @php($checked = ( in_array( $rate, $selectedRates ) ) ? 'checked' : '')
                    <li>
                        <label class="{{ $checked }}" data-label="HourlyRate-{{ $counter }}">
                            <input lab-index="HourlyRate-{{ $counter }}"
                                   name="rate[{{ $counter }}]"
                                   {{ $checked }}
                                   type="checkbox"
                                   data_name="{{ $rate }}"
                                   value="{{ urlencode( $rate ) }}">{{ $rate }}
                        </label>
                    </li>
                @php($counter = $counter + 1)

            @endforeach
        </ul>
    </div>
@endsection
