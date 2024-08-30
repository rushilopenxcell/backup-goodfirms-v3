<div class="software-firm-service-wrapper">
    <div class="firm-entry-level-pricing software-firm-service">
        <span class="service-label">Entry Level Price</span>
        <div class="firm-entry-level-pricing-answer">
            @if($software->pricing_plan === "free")
                {{ "Free version" }}
            @else
                @if(isset($software->package['1']['price']))
                    {{ "$" . $software->package['1']['price'] . " " . \Illuminate\Support\Facades\Lang::get( 'listing.software_pricing.' . $software->package['1']['units'])}}
                @else
                    {{ "Contact vendor" }}
                @endif
            @endif
        </div>
    </div>
    <div class="firm-trial software-firm-service">
        <span class="service-label">Free Trial</span>
        <div class="firm-trial-answer">
            @if($software->pricing_plan === 'free')
                Available
            @else
                @if($software->trial === 'yes')
                    @php
                        $software_trial_period = $software->trial_period;
                    @endphp
                    @if(!isset(config('global.trial_period_duration', [])[$software->trial_period]))
                        @if($software->trial_period > 30)
                            @php $software_trial_period = '30plus'; @endphp
                        @else
                            @php $software_trial_period = 'available'; @endphp
                        @endif
                    @endif
                    {{ config('global.trial_period_duration.' . $software_trial_period, '') }}
                @else
                    N/A
                @endif
            @endif
        </div>
    </div>
    <div class="firm-category-focus software-firm-service">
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
    <div class="addToCompareContainer software-firm-service">
        <label for="add-to-compare-{{ $software->slug }}">
            <input name="addToCompare[{{ $software->_id }}]" type="checkbox" id="add-to-compare-{{ $software->slug }}"
                   aria-label="add-to-compare-{{ $software->slug }}" value="true">
        </label>
    </div>
    <button type="button" class="software-more-info list-show-more" data-view-more="View More +"
            data-view-less="View Less -" aria-label="more-software-info"></button>
</div>
