<div class="firm-header">
    <meta itemprop="name" content="{{ $software->name }}"/>
    <meta itemprop="url" content="{{ route('software.profile', $software->slug) }}"/>
    <div class="firm-header-wrapper">
    @if($software->is_featured == 2 || $software->is_sponsored == true)
        <a class="visit-website firm-logo" rel="nofollow"
           href="{{ (isset($software->softwareUrl)) ? (!empty($software->softwareUrl->getUrlForCategory($softwareCategory->slug))) ? $software->softwareUrl->getUrlForCategory($softwareCategory->slug) : $software->website : $software->website }}"
           target="_blank">
            <img data-src="{{ $software->listing_logo }}" class="lazy" alt="{{ $software->name }}" width="65px" height="65px">
        </a>
    @else
        <a class="visit-profile firm-logo" href="{{ route('software.profile', $software->slug) }}" target="_blank">
            <img data-src="{{ $software->listing_logo }}" class="lazy" alt="{{ $software->name }}" width="65px" height="65px">
        </a>
    @endif
    <h3>
        @if($software->is_featured == 2 || $software->is_sponsored == true)
            <a class="visit-website" rel="nofollow"
               href="{{ (isset($software->softwareUrl)) ? (!empty($software->softwareUrl->getUrlForCategory($softwareCategory->slug))) ? $software->softwareUrl->getUrlForCategory($softwareCategory->slug) : $software->website : $software->website }}"
               target="_blank">{{ $software->name }}</a>
        @else
            <a class="visit-profile" href="{{ route('software.profile', $software->slug) }}"
               target="_blank">{{ $software->name }}</a>
        @endif
    </h3>
    <div class="tagline">{{ $software->tagline }}</div>
    @php
        $review_counter = (isset($software->total_reviews) && !empty($software->total_reviews)) ? $software->total_reviews : 0;
        $average_rating = number_format($software->average, 1, '.', '');
        $fraction = ($average_rating * 100) / 5;
    @endphp
    @if($review_counter > 0)
        <div class="review-link-wrapper">
            <a target="_blank" href="{{ route('software.profile', $software->slug) }}#reviews"
               title="Review count of {{ $software->name }}" class="review-visit-profile">
                <span class="star-container">
                    <span class="profile-star"></span>
                    <span class="fstar" style="width:{{ $fraction }}%"></span>
                </span>
                <span class="review-rating">{{ $average_rating }}<span
                        class="review-count">{{ $review_counter }} {{ \Illuminate\Support\Str::plural('Review', $review_counter) }}</span></span>
            </a>
        </div>
    @endif
    </div>
    @if($software->is_featured == 2 || $software->is_sponsored == true)
        <a target="_blank" class="visit-website web-url list-blue-link" rel="nofollow" href="{{ (isset($software->softwareUrl)) ? (!empty($software->softwareUrl->getUrlForCategory($softwareCategory->slug))) ? $software->softwareUrl->getUrlForCategory($softwareCategory->slug) : $software->website : $software->website }}">Visit
            website</a>
    @else
        <a target="_blank" class="visit-website web-url list-blue-link" rel="nofollow" href="{{ $software->website }}">Visit
            website</a>
    @endif
</div>
