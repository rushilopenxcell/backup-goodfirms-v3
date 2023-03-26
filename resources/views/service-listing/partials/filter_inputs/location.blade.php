@section('locationFilterInput')
    @if ($type != 'country' && $type != 'state' && $type != 'city')
        <div class="filter-input location-filter" filter-param="service_locations">
            <?php
                $selectedLocations = \App\Support\ServiceFilters::getOptimizeSelectedFilters('locations');
                $selectionLabel = '';

                if( sizeof( $selectedLocations ) == 1 )
                    $selectionLabel = array_values($selectedLocations)[0];
                else if( sizeof( $selectedLocations ) > 1 )
                    $selectionLabel = sizeof( $selectedLocations ) . ' Selections';
            ?>
            <button type="button" class="filter-selection {{ ( !empty( $selectedLocations ) ) ? 'selected' : '' }}">Locations
                <span class="filter-selected">{{ $selectionLabel }}</span>
                <svg width="10px" height="6px" viewBox="0 0 10 6" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                    <path d="M1.073.25L-.018 1.341l4.586 4.586 4.586-4.586L8.063.25 4.568 3.745z" fill="#3a7af3"/>
                </svg>
            </button>
            <ul class="filter-input-ul">
                <li>
                    <input type="text"
                           class="location-filter"
                           placeholder="Search"
                           autocomplete="off"
                           value=""
                           onkeyup="inlineFilter(this)"
                           spellcheck="false">
                </li>
                <?php
                    $locations = \App\Support\ServiceFilters::getAllowedServiceFilters('locations');
                    $counter = 0;

                    foreach( $locations as $index => $location ) {

                        $checked = ( in_array( $location, $selectedLocations ) ) ? 'checked' : '';
                        ?>
                            <li class="{{ $checked }}">
                                <label class="{{ $checked }}" data-label="location-{{ $counter }}">
                                    <input lab-index="location-{{ $counter }}"
                                           name="locations[{{ $counter }}]"
                                           {{ $checked }}
                                           type="checkbox"
                                           data_name="{{ $location }}"
                                           value="{{ urlencode( $index ) }}">{{ $location }}
                                </label>
                            </li>
                        <?php
                        $counter = $counter + 1;
                    }
                ?>
            </ul>
        </div>
    @endif
@endsection
