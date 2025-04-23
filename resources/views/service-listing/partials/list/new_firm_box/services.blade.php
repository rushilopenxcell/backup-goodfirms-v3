@php
    use Illuminate\Support\Str;
    use Illuminate\Support\Number;
@endphp

@if (in_array($menu['category_id'], config('global.NEW_DESIGN_CATEGORY_ID', []), true))
    <section class="firm-information-wrapper {{ $company->total_reviews === 0 ? 'no-review-wrap' : '' }}">
@else
    <div class="firm-information-wrapper {{ $company->total_reviews === 0 ? 'no-review-wrap' : '' }}">
@endif
    <div class="firm-information">
        <div class="firm-services">
            @if(!empty($company->hourly_rate))
                <div class="firm-pricing custom_tooltip" data-content="<i>Hourly Rate</i>"
                     data-tooltip-position=".icon-wrapper">
                    <div class="icon-wrapper"><i class="price-icon"></i></div>
                    <span>{!! $company->hourly_rate !!}</span>
                </div>
            @endif
            @if(!empty($company->total_employees))
                <div class="firm-employees custom_tooltip" data-content="<i>Employees</i>"
                     data-tooltip-position=".icon-wrapper">
                    <div class="icon-wrapper"><i class="employee-icon"></i></div>
                    <span>{{ $company->total_employees }}</span>
                </div>
            @endif
            @if(!empty($company->founded_year))
                <div class="firm-founded custom_tooltip" data-content="<i>Founded</i>"
                     data-tooltip-position=".icon-wrapper">
                    <div class="icon-wrapper"><i class="founded-icon"></i></div>
                    <span>{{ $company->founded_year }}</span>
                </div>
            @endif
            @if(!empty($company->location))
                <div class="firm-location custom_tooltip" data-content="<i>Location</i>"
                     data-tooltip-position=".icon-wrapper">
                    <div class="icon-wrapper"><i class="location-icon"></i></div>
                    <span>{{ $company->location }}</span>
                </div>
            @endif
        </div>
        @if(!is_listing_tab_enable($menu, $company))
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
        @else
            @if(!empty($companyServiceFocus = get_visible_services($company->service_focus)))
                <div class="firm-focus-area">
                    @foreach($companyServiceFocus as $serviceFocus)
                        @php
                            $percentage = ($company->sponsor_type > 0) ? (($serviceFocus['percentage'] < 30) ? $serviceFocus['percentage'] + 20 : $serviceFocus['percentage']) : $serviceFocus['percentage'];
                        @endphp
                        <div class="firm-focus-area-wrapper">
                            <div class="firm-focus-chart">
                                <span class="firm-focus-item" style="width:{{ $percentage }}%"></span>
                            </div>
                            <div class="firm-focus-item-name"><span>{{ $percentage }}%</span> {{ str_contains($serviceFocus['name'],'Services')?$serviceFocus['name']:$serviceFocus['name']." Services" }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        @endif
    </div>
    @if(!empty($company->review_summary))
        <div class="review-highlight-information {{ !is_listing_tab_enable($menu, $company) ? "m-hidden" : "" }}">
            <div class="review-summary-wrapper"><strong>Review Summary</strong> -
                <span class="review-highlight">
                    @if($company->total_reviews <= 1)
                        {{ $company->company_name }} has 1 review
                        and {{ Number::format($company->final_average_rating, 1) }} ratings
                    @else
                        {{ $company->company_name }} has {{$company->total_reviews}} reviews
                        and {{ Number::format($company->final_average_rating, 1) }} ratings
                    @endif
                </span>
            </div>
            <div class="review-summary-text">
                @if(Str::wordCount(($summary = preg_replace('#<a.*?>([^>]*)</a>#i', '$1', $company->review_summary))) > config('global.new_listing_software_review_description_length', 35))
                    @php
                        $shortSummary = Str::words($summary, config('global.new_listing_software_review_description_length', 35), '');
                        $remainingSummary = Str::substr($summary, Str::length($shortSummary));
                    @endphp
                    {!! $shortSummary !!}
                    <span class="more-summary-text">
                        {!! $remainingSummary !!}
                    </span>
                    <button class="read-more-summary" title="Read full review summary of {{ $company->company_name }}"
                            aria-label="Read full review summary of {{ $company->company_name }}">...read more
                    </button>
                @else
                    {!! $summary !!}
                @endif
            </div>
        </div>
    @elseif($company->total_reviews > 0)
        <div class="review-highlight-information {{ !is_listing_tab_enable($menu, $company) ? "m-hidden" : "" }}">
            @if (in_array($menu['category_id'], config('global.NEW_DESIGN_CATEGORY_ID', []), true))
                <h4>What users sre saying:</h4>
            @else
                <div class="review-highlight-wrapper"><strong>Verified Review</strong> -
                    <span class="review-highlight">
                    @if($company->total_reviews <= 1)
                            {{ $company->company_name }} has 1 review
                            and {{ Number::format($company->final_average_rating, 1) }} ratings
                        @else
                            {{ $company->company_name }} has {{$company->total_reviews}} reviews
                            and {{ Number::format($company->final_average_rating, 1) }} ratings
                        @endif
                </span>
                </div>
            @endif


            <div class="review-highlight-text">
                @if(isset($company->review['conclusion']))
                    <span class="review-highlight-rating">
                        {{ $company->review['overall'] ? Number::format($company->review['overall'], 1) : '0' }}
                    </span>
                    - <q>{{ $company->review['conclusion'] }}</q>
                    <span class="review-provider">
                        reviewed by: {{ $company->review['title'] }}
                        <span class="custom_tooltip" data-content="<i>Verified</i>">
                            <i class="icon-verified"></i>
                        </span>
                    </span>
                @endif
            </div>
        </div>
    @endif
    @if ($company->total_reviews > 0 || !empty($company->review_summary))
        @if(!is_listing_tab_enable($menu, $company))
            <button class="review-more-btn" data-view-more="View More +" data-view-less="View Less -" aria-label="View More Info"></button>
        @else
            <button class="firm-less-more-button m-show-review-highlight" data-view-more="View More +" data-view-less="View Less -" aria-label="View More Info"></button>
        @endif
    @else
        @if(is_listing_tab_enable($menu, $company))
            <button class="firm-less-more-button m-show-review-highlight" data-view-more="View More +" data-view-less="View Less -" aria-label="View More Info"></button>
        @endif
    @endif
@if (in_array($menu['category_id'], config('global.NEW_DESIGN_CATEGORY_ID', []), true))
    </section>
@else
    </div>
@endif

