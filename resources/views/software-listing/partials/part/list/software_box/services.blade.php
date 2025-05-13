<section class="software-firm-service-wrapper">
    <div class="firm-category-focus">
        @php
            $focusPercentage = 0;
            if(isset($software->category_focus))
            {
                foreach($software->category_focus as $software_id_key => $category_focus)
                {
                    if(isset($softwareCategory) && $softwareCategory->_id === $software_id_key)
                    {
                        $focusPercentage = (int)$category_focus;
                        break;
                    }
               }
            }
            else
            {
                if( !empty( $software->categories ) )
                    $focusPercentage = (int) ( 100 / count($software->categories));
                else
                    $focusPercentage = 100;

            }
        @endphp
        <div class="firm-focus-chart"><span class="firm-focus-item" style="width:{{$focusPercentage}}%"></span></div>
        <div class="focus-percentage">
            {{ $focusPercentage }}% in {{ $softwareCategory->name }}
        </div>
    </div>
    <div class="addToCompareContainer">
        <label for="add-to-compare-{{ $software->slug }}">
            <input name="addToCompare[{{ $software->_id }}]" type="checkbox" id="add-to-compare-{{ $software->slug }}"
                   aria-label="add-to-compare-{{ $software->slug }}" value="true">
        </label>
    </div>
    <button type="button" class="software-more-info list-show-more" data-more="View More" data-less="View Less" aria-label="more-software-info"></button>
</section>
