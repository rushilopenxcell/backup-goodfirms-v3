<div class="firm-services ">
    <div class="firm-pricing custom_tooltip" data-content="<i>{{ isset($software->pricing_plan) && $software->pricing_plan == 'price' && $software->priceby? \Illuminate\Support\Facades\Lang::get('listing.price_by.' . $software->priceby) : 'Rate'}}</i>" data-tooltip-position=".icon-wrapper">
        <div class="icon-wrapper"><i class="price-icon"></i></div>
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
    <div class="firm-founded custom_tooltip" data-content="<i>Free Trial</i>" data-tooltip-position=".icon-wrapper">
        <div class="icon-wrapper"><i class="founded-icon"></i></div>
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
    <div class="firm-focus custom_tooltip" data-content="<i>Category Focus</i>" data-tooltip-position=".icon-wrapper">
        <div class="icon-wrapper"><i class="focus-icon"></i></div>
        <div class="focus-percentage-wrapper">
            <div class="focus-percentage">
                @if(isset($software->category_focus))
                    @foreach($software->category_focus as $software_id_key => $category_focus)
                        @if($softwareCategory->_id == $software_id_key)
                            <span>{{ (int)$category_focus }}%</span>Focus
                            @break;
                        @endif
                    @endforeach
                @else
                    @if( !empty( $software->categories ) )
                        <span>{{ (int) ( 100 / count($software->categories)) }}%</span>Focus
                    @else
                        <span>{{ 100 }}%</span>Focus
                    @endif
                @endif
            </div>
            <div class="category-focus">
                {{ $softwareCategory->name }}
            </div>
        </div>
    </div>
    <div class="addToCompareContainer">
        <label><input name="addToCompare[{{ $software->_id }}]" type="checkbox" value="true">Add to Compare</label>
    </div>
</div>
