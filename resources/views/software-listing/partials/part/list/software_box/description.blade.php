@php
    use App\Models\Software;
    use Illuminate\Support\Str;
    use App\Models\SoftwareCategory;

    /**
    * @var SoftwareCategory $softwareCategory
    * @var Software[] $software
    */
@endphp
<section class="firm-content-services">
    <section class="firm-content">
        <p class="firm-short-description">
            @if(isset($software->category_summary[$softwareCategory->id]) && !empty($software->category_summary[$softwareCategory->id]))
                @php
                    $description = strip_tags($software->category_summary[$softwareCategory->id]);
                @endphp
            @else
                @php
                    $description = strip_tags($software->summary);
                @endphp
            @endif

            @if(Str::wordCount($description) > config('global.new_listing_software_description_length', 32))
                {!! Str::words($description, config('global.new_listing_software_description_length', 32), ' ... <a class="profile-link" href="' . route('software.profile', ['slug' => $software->slug]) . '" target="_blank" title="read more about ' . $software->name . '" aria-label="read more about ' . $software->name . '">read more about ' . $software->name . '</a>') !!}
            @else
                {!! $description !!}
            @endif
        </p>
    </section>
    @php
        $review_counter = (!empty($software->total_reviews)) ? $software->total_reviews : 0;
        $average_rating = number_format($software->average, 1, '.', '');
        $fraction = ($average_rating * 100) / 5;
        $reviews = $softwareReviews->get($software->id, collect());

    @endphp

    @if($review_counter === 1 && isset($software->review['title']))
        <section class="latest-review-highlight">
            <h4>What users say</h4>
            <div class="review-highlight-text">
                <q class="blockquote-review-highlight">{{$software->review['title']}}</q>
                <span class="reviewer-info">
                @php
                    if(isset($software->review['hidden_identity'])) {
                        $reviewerInfo = match ($software->review['hidden_identity']) {
                            0, 1, '0', '1' => $software->review['client_name'] . ((!empty($software->review['position']) ? ', ' . $software->review['position'] : '') . (!empty($software->review['client_company_name']) && !strripos($software->review['position'], ' at ') ? ' at ' . $software->review['client_company_name'] : '')),
                            2, '2' => $software->review['client_name'],
                            3, '3' => (!empty($software->review['position']) ? $software->review['position'] : '') . (!empty($software->review['client_company_name']) && !strripos($software->review['position'], ' at ') ? ' at ' . $software->review['client_company_name'] : ''),
                            default => 'Anonymous',
                        };
                    } else {
                        $reviewerInfo = $software->review['client_name'] . ((!empty($software->review['position']) ? ', ' . $software->review['position'] : '') . (!empty($software->review['client_company_name']) && !strripos($software->review['position'], ' at ') ? ' at ' . $software->review['client_company_name'] : ''));
                    }
                @endphp
                reviewed by: {{ $reviewerInfo }}
                <span class="custom_tooltip" data-content="<i>Verified</i>">
                    <i class="icon-verified"></i>
                </span>
            </span>
            </div>
        </section>
    @elseif($review_counter > 1 && !empty($reviews->get(1)->title))
        <section class="latest-review-highlight">
            <h4>What users say</h4>
            <div class="review-highlight-text">
                <q class="blockquote-review-highlight">{{$reviews->get(1)->title}}</q>
                <span class="reviewer-info">
                reviewed by: {{ $reviews->get(1)->reviewer_info }}
                <span class="custom_tooltip" data-content="<i>Verified</i>">
                    <i class="icon-verified"></i>
                </span>
            </span>
            </div>
        </section>
    @endif
    <section class="firm-services">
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

        @if (!empty($software->pricing_plan))
            <div class="firm-price-type software-firm-service">
                <span class="service-label">Pricing Type</span>
                <div class="firm-trial-answer">{{ config('global.pricing_type')[$software->pricing_plan] }}</div>
            </div>
        @endif
    </section>
</section>

