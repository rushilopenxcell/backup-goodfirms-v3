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

            if( sizeof( $selectedFeatures ) == 1 )
                $selectionLabel = array_values($selectedFeatures)[0];
            else if( sizeof( $selectedFeatures ) > 1 )
                $selectionLabel = sizeof( $selectedFeatures ) . ' Selections';
        ?>
        <button type="button" class="filter-selection {{ ( !empty( $selectedFeatures ) ) ? 'selected' : '' }}">Popular Features
            <span class="filter-selected">{{ $selectionLabel }}</span>
            <svg width="10px" height="6px" viewBox="0 0 10 6" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                <path d="M1.073.25L-.018 1.341l4.586 4.586 4.586-4.586L8.063.25 4.568 3.745z" fill="#3a7af3"/>
            </svg>
        </button>
        <ul>
            <?php
                $featuresList = \App\Support\SoftwareFilters::getAllowedSoftwareFilters('features', $softwareCategory->slug);
                $counter = 0;

                foreach( $featuresList as $index => $feature ) {

                    $checked = ( in_array( $feature, $selectedFeatures ) ) ? 'checked' : '';
                    ?>
                        <li>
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
    </div>
@endsection
