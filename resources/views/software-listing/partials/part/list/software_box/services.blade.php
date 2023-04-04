<div class="firm-services ">
    <div class="firm-entry-level-pricing software-firm-service">
        <label class="service-label">Entry Level Price</label>
        <div class="firm-entry-level-pricing-answer">
            @if($software->pricing_plan == "free")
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
        <label class="service-label">Free Trial</label>
        <div class="firm-trial-answer">
            @if($software->pricing_plan == 'free')
                Available
            @else
                @if($software->trial == 'yes')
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
        <label class="service-label">Category Focus</label>
        <div class="focus-percentage">
                @if(isset($software->category_focus))
                    @foreach($software->category_focus as $software_id_key => $category_focus)
                        @if($softwareCategory->_id == $software_id_key)
                            <span>{{ (int)$category_focus }}%</span> in
                            @break;
                        @endif
                    @endforeach
                @else
                    @if( !empty( $software->categories ) )
                        <span>{{ (int) ( 100 / count($software->categories)) }}%</span> in
                    @else
                        <span>{{ 100 }}%</span> in
                    @endif
                @endif
                {{ $softwareCategory->name }}
            </div>
    </div>
    <div class="addToCompareContainer software-firm-service">
        <label><input name="addToCompare[{{ $software->_id }}]" type="checkbox" value="true">Add to Compare</label>
    </div>
</div>
