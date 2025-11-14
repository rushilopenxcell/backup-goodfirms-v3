@section('clientFilterInput')
    <div class="filter-input client-type-filter" filter-param="service_client_type">
        <?php
        $selectedClientType = \App\Support\ServiceFilters::getOptimizeSelectedFilters('client_type',true);
        $selectionLabel = '';

        if( sizeof( $selectedClientType ) == 1 )
            $selectionLabel = array_values($selectedClientType)[0];
        else if( sizeof( $selectedClientType ) > 1 )
            $selectionLabel = sizeof( $selectedClientType ) . ' Selections';
        ?>
        <button type="button" class="filter-selection {{ ( !empty( $selectedClientType ) ) ? 'selected' : '' }}">Client Type
            <span class="filter-selected">{{ $selectionLabel }}</span>
            <svg width="10px" height="6px" viewBox="0 0 10 6" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><path d="M1.073.25L-.018 1.341l4.586 4.586 4.586-4.586L8.063.25 4.568 3.745z" fill="#C5A063"/></svg>
        </button>
        <ul>
            <?php
            $clientTypeList = \App\Support\ServiceFilters::getAllowedServiceFilters('client_type');
            $counter = 0;

            foreach( $clientTypeList as $index => $clientType ) {

                $checked = ( in_array( $index, $selectedClientType ) ) ? 'checked' : '';
                ?>
            <li>
                <label class="{{ $checked }}" data-label="client_type-{{ $counter }}">
                    <input lab-index="client_type-{{ $counter }}"
                           name="client_type[{{ $counter }}]"
                           {{ $checked }}
                           type="checkbox"
                           data_name="{{ $index }}"
                           value="{{ $index }}">{{ $clientType }}
                </label>
            </li>
                <?php
                $counter = $counter + 1;
            }
            ?>
        </ul>
    </div>
@endsection
