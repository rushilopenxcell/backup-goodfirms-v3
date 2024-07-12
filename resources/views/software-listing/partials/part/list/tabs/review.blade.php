<div class="review-insights list-tab-content">
    <button class="m-list-tab-head review-insights-tab" data-tab="review-insights">Reviews</button>
    <div class="list-tab-container">
        <div class="what-user-say-container">
            <h4>What User‘s Say</h4>
            <div class="user-says-wrapper">
                @foreach($reviews->take(3) as $review)
                    <div class="user-quote-wrapper">
                        <q class="quote">{{ $review->title }}</q>
                        <div class="user-name">{{ $review->reviewer_info }}
                            <span class="custom_tooltip" data-content="<i>Verified</i>">
                                <i class="icon-verified"></i>
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="review-summary-container">
            <h4>REVIEW SUMMARY</h4>
            @php
                $review = $reviews->first();
            @endphp
            <blockquote class="review-summary-text">
                {!! substr(preg_replace('#<a.*?>([^>]*)</a>#i', '$1', $review->summary), 0, 230) !!}
                <span class="more-summary-text">
                    {!! substr(preg_replace('#<a.*?>([^>]*)</a>#i', '$1', $review->summary), 230) !!}
                </span>
                <button class="read-more-summary" title="Read full review of {{ $software->name }}" aria-label="Read full review">... Read full review</button>
            </blockquote>
            <div class="user-information" data-id="{{ $review->id }}">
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
    </div>
</div>
