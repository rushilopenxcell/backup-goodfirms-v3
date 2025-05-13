@php
    use Illuminate\Support\Str;
@endphp
<details class="review-insights list-tab-content">
    <summary class="m-list-tab-head review-insights-tab" data-tab="review-insights"><h4>Reviews</h4></summary>
    <div class="list-tab-container">
        <div class="what-user-say-container">
            <h5 class="heading">What User‘s Say</h5>
            <div class="user-says-wrapper">
                @foreach($reviews->take(4) as $reviewKey => $review)
                    @if($reviewKey !== 1)
                    <div class="user-quote-wrapper">
                        <q class="quote">{{ $review->title }}</q>
                        <div class="user-name">{{ $review->reviewer_info }}
                            <span class="custom_tooltip" data-content="<i>Verified</i>">
                                <i class="icon-verified"></i>
                            </span>
                        </div>
                    </div>
                    @endif
                @endforeach
            </div>
        </div>
        @if(!empty($review = $reviews->first()))
            <div class="review-summary-container">
                <h5 class="heading">Review Summary</h5>
                <blockquote class="review-summary-text">
                    @if(Str::wordCount(($summary = preg_replace('#<a.*?>([^>]*)</a>#i', '$1', $review->summary))) > config('global.new_listing_software_review_description_length', 35))
                        @php
                            $shortSummary = Str::words($summary, config('global.new_listing_software_review_description_length', 35), '');
                            $remainingSummary = Str::substr($summary, Str::length($shortSummary));
                        @endphp
                        {!! $shortSummary !!}
                        <span class="more-summary-text">
                            {!! $remainingSummary !!}
                        </span>
                        <button class="read-more-summary" title="Read full review of {{ $software->name }}" aria-label="Read full review">...Read full review</button>
                    @else
                        {!! $summary !!}
                    @endif
                </blockquote>
                <div class="user-information">
                    <div class="user-image">
                        <img alt="{{ $review->reviewer_name }}"
                             src="{{ $review->reviewer_profile_image }}"
                             loading="lazy"
                             width="22"
                             height="22"
                             @if($review->reviewer_profile_image !== asset_url('assets/img/default-reviewer.svg'))
                                onerror="this.src='{{ asset_url('assets/img/default-reviewer.svg') }}';"
                             @endif
                        >
                    </div>
                    <div class="user-name">{{ $review->reviewer_info }}
                        <span class="custom_tooltip" data-content="<i>Verified</i>">
                            <i class="icon-verified"></i>
                        </span>
                    </div>
                </div>
            </div>
        @endif
    </div>
</details>
