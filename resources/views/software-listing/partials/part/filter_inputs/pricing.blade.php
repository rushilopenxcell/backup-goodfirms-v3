@section('pricingFilterInput')
    <div class="filter-input pricing-model">
        <?php
            $selectionLabel = '';
            $selectedPricing = \App\Support\SoftwareFilters::getOptimizeSelectedFilters('pricing');

            if( sizeof( $selectedPricing ) == 1 )
                $selectionLabel = array_values($selectedPricing)[0];
            else if( sizeof( $selectedPricing ) > 1 )
                $selectionLabel = sizeof( $selectedPricing ) . ' Selections';
        ?>
        <button type="button" class="filter-selection {{ ( !empty( $selectedPricing ) ) ? 'selected' : '' }}">Pricing Model
            <span class="filter-selected">{{ $selectionLabel }}</span>
            <svg width="10px" height="6px" viewBox="0 0 10 6" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                <path d="M1.073.25L-.018 1.341l4.586 4.586 4.586-4.586L8.063.25 4.568 3.745z" fill="#3a7af3"/>
            </svg>
        </button>
        <ul>
            <?php
                $pricingList = \App\Support\SoftwareFilters::getAllowedSoftwareFilters('pricing');
                $counter = 0;

                foreach ($pricingList as $index => $price) {

                    $checked = ( in_array( $price, $selectedPricing ) ) ? 'checked' : '';
                    ?>
                        <li>
                            <label class="{{ $checked }}" for="pricing-{{ $counter }}">
                                <input id="pricing-{{ $counter }}"
                                       name="pricing[{{ $counter }}]"
                                       {{ $checked }}
                                       type="checkbox"
                                       data_name="{{ $price }}"
                                       value="{{ urlencode( $price ) }}">{{ $price }}
                            </label>
                        </li>
                    <?php
                    $counter = $counter + 1;
                }
            ?>
        </ul>
    </div>
@endsection
