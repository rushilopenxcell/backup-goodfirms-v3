<?php

use App\Support\SoftwareFilters;

/**
 * @var SoftwareCategory $softwareCategory
 */
?>

@section('featureFilterInput')
    <div class="filter-input popular-features">
        <?php
        $selectionLabel = '';
        $selectedFeatures = SoftwareFilters::getOptimizeSelectedFilters('features', $softwareCategory->slug);
        //dd($selectedFeatures);

        if (sizeof($selectedFeatures) == 1)
            $selectionLabel = array_values($selectedFeatures)[0];
        else if (sizeof($selectedFeatures) > 1)
            $selectionLabel = sizeof($selectedFeatures) . ' Selections';
        ?>
        <label class="filterLabel">Popular Features</label>

        <ul>
            <?php
            $featuresList = \App\Support\SoftwareFilters::getAllowedSoftwareFilters('features', $softwareCategory->slug);
            $counter = 0;

            foreach ($featuresList as $index => $feature) {

                $checked = (in_array($feature, $selectedFeatures)) ? 'checked' : '';
                ?>
            <li class="{{(count( $featuresList)>5 && $counter>4)?'more hide':''}}">
                <label class="{{ $checked }}" for="features-{{ $counter }}">
                    <input id="features-{{ $counter }}"
                           name="features[{{ $counter }}]"
                           {{ $checked }}
                           type="checkbox"
                           data_name="{{ $feature }}"
                           value="{{ urlencode( $index ) }}">{{ $feature }}
                </label>
            </li>
                <?php
                $counter = $counter + 1;
            }
            ?>
        </ul>
        @if(count( $featuresList)>5)
            <button type="button" aria-label="View all filter option" class="filterToggle">View all</button>
        @endif
    </div>
@endsection
