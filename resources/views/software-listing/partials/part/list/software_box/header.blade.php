<meta itemprop="name" content="{{ $software->name }}"/>
<meta itemprop="url" content="{{ route('software.profile', $software->slug) }}"/>
<meta itemprop="logo" content="{{ $software->listing_logo }}"/>
<header class="firm-header-wrapper">
    @php
        $review_counter = (!empty($software->total_reviews)) ? $software->total_reviews : 0;
        $average_rating = number_format($software->average, 1, '.', '');
        $fraction = ($average_rating * 100) / 5;
    @endphp

    @if($software->is_featured === 2 || $software->is_sponsored === true)
        <a class="visit-website firm-logo" rel="nofollow" target="_blank" title="See {{ $software->name }} Website" aria-label="See {{ $software->name }} Website"
           href="{{ !empty($software->landing_page_url[$softwareCategory->_id])? $software->landing_page_url[$softwareCategory->_id] : $software->website }}">
            <img data-src="{{ $software->listing_logo }}" class="lazy" src="" loading="lazy" alt="{{ $software->name }}" width="60" height="60">
        </a>
    <div class="firm-name-rating">
        <h3 class="{{ ($review_counter > 0) ? 'firm-name' : 'firm-name name-center' }}">
            <a class="visit-website" rel="nofollow" href="{{ !empty($software->landing_page_url[$softwareCategory->_id])? $software->landing_page_url[$softwareCategory->_id] : $software->website }}" target="_blank" title="See {{ $software->name }} Website">{{ $software->name }}</a>
        </h3>
    @else
        <a class="visit-profile firm-logo" href="{{ route('software.profile', $software->slug) }}" target="_blank" title="See {{ $software->name }} Website" aria-label="See {{ $software->name }} Website" >
            <img data-src="{{ $software->listing_logo }}" src=""  class="lazy" loading="lazy" alt="{{ $software->name }}" width="60" height="60">
        </a>
        <div class="firm-name-rating">
            <h3 class="{{ ($review_counter > 0) ? 'firm-name' : 'firm-name name-center' }}">
                <a class="visit-profile" href="{{ route('software.profile', $software->slug) }}" target="_blank">{{ $software->name }}</a>
            </h3>
    @endif

    @if($review_counter > 0)
        <div class="firm-rating" itemprop="aggregateRating" itemscope itemtype="https://schema.org/AggregateRating">
            <span class="rating-number" itemprop="ratingValue">{{ $average_rating }}</span>
            <meta itemprop="bestRating" content="5" />
            <meta itemprop="worstRating" content="1" />
            <meta itemprop="reviewCount" content="{{ $review_counter }}" />
            <span class="rating-star-container-base">
                <span class="rating-star-container" style="width:{{ $fraction }}%"></span>
            </span>
            <span class="bar"></span>
            <a href="{{ route('software.profile', $software->slug) }}#reviews" class="review-visit-profile" target="_blank" title="Review count of {{ $software->name }}" aria-label="See {{ $software->name }} Reviews">{{ $review_counter }} {{ \Illuminate\Support\Str::plural('Review', $review_counter) }}</a>
            @if($software->is_verified)
                <span class="bar"></span>
                <span class="verified-tag">Verified</span>
            @endif
        </div>
    @endif
    </div>
</header>
