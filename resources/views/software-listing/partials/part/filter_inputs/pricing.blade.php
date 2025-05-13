@section('pricingFilterInput')
    <div class="filter-input pricing-model">
        <?php
        $selectionLabel = '';
        $selectedPricing = \App\Support\SoftwareFilters::getOptimizeSelectedFilters('pricing');

        if (sizeof($selectedPricing) == 1)
            $selectionLabel = array_values($selectedPricing)[0];
        else if (sizeof($selectedPricing) > 1)
            $selectionLabel = sizeof($selectedPricing) . ' Selections';
        ?>
        <label class="filterLabel">Pricing Model</label>
        <ul>
            <?php
            $pricingList = \App\Support\SoftwareFilters::getAllowedSoftwareFilters('pricing');
            $counter = 0;

            foreach ($pricingList as $index => $price) {

                $checked = (in_array($price, $selectedPricing, true)) ? 'checked' : '';
                ?>
            <li>
                <label class="{{ $checked }}" for="pricing-{{ $counter }}">
                    <input id="pricing-{{ $counter }}" name="pricing[{{ $counter }}]" {{ $checked }} type="checkbox" data_name="{{ $price }}" value="{{ urlencode( $price ) }}">{{ $price }}
                </label>
            </li>
                <?php
                ++$counter;
            }
            ?>
        </ul>
    </div>
@endsection
