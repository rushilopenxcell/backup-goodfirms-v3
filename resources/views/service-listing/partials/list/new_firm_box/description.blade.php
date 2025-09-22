<div class="firm-content {{in_array($menu['category_id'], config('global.listing_new_design', []), true)?'content-custom':''}}">
    @if(!in_array($menu['category_id'], config('global.listing_tagline_categories', []), true) && !in_array($menu['focus_id'], config('global.listing_tagline_focus', []), true) && !in_array($menu['parent_focus_id'], config('global.listing_tagline_focus', []), true))
        <div class="tagline">{{ $company->tagline }}</div>
    @endif
    <p class="firm-short-description" itemprop="description">{!! $company->description !!}</p>
    @if(!in_array($menu['category_id'], config('global.listing_new_design', []), true))
        @if (is_array($company->service_focus) && !empty($company->service_focus))
            <div class="firm-focus-area">
                @foreach($company->service_focus as $serviceFocus)
                    @php
                        $percentage = 0;
                    @endphp

                    @if($company->sponsor_type > 0)
                        @if(array_key_exists('percentage', $serviceFocus) && $serviceFocus['percentage'] < 30)
                            @php
                                $percentage = $serviceFocus['percentage'] + 20;
                            @endphp
                        @elseif(array_key_exists('percentage', $serviceFocus))
                            @php
                                $percentage = $serviceFocus['percentage'];
                            @endphp
                        @endif
                    @elseif(array_key_exists('percentage', $serviceFocus))
                        @php
                            $percentage = $serviceFocus['percentage'];
                        @endphp
                    @endif

                    @if($percentage > 0)
                        <div class="firm-focus-area-wrapper">
                            <div class="firm-focus-chart">
                                <span class="firm-focus-item" style="width:{{ $percentage }}%"></span>
                            </div>
                            <div class="firm-focus-item-name"><span>{{ $percentage }}%</span> {{ str_contains($serviceFocus['name'],'Services')?$serviceFocus['name']:$serviceFocus['name']." Services" }}
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        @endif
    @endif
</div>

