<div class="firm-header">
    <meta itemprop="name" content="{{ $company->company_name }}"/>
    <meta itemprop="url" content="{{ $company->profile_url }}"/>
    <div class="firm-header-wrapper">
        <a class="firm-logo {!! ($company->sponsor_type > 0) ? 'visit-website js-no-modal-overlay' : 'visit-profile js-modal-overlay-open' !!}" href="{{ $company->sponsor_profile_url }}" target="_blank" {!! ($company->sponsor_type > 0) ? 'rel="nofollow"' : '' !!}>

            @if($loop->iteration <= 1)
                <img property="image" alt="{{ $company->company_name }}" src="{{ $company->company_pic }}" width="65" height="65" fetchpriority="high"/>
            @else
                <img property="image" alt="{{ $company->company_name }}" data-src="{{ $company->company_pic }}" loading="lazy" class="lazy" width="65" height="65"/>
            @endif
        </a>
        <h3>
            <a class="{{ ($company->sponsor_type > 0) ? 'visit-website js-no-modal-overlay' : 'visit-profile js-modal-overlay-open' }}" href="{{ $company->sponsor_profile_url }}" target="_blank" {!! ($company->sponsor_type > 0) ? 'rel="nofollow"' : '' !!}>
                {{ $company->company_name }}
            </a>
        </h3>
        <div class="tagline">{{ $company->tagline }}</div>
        @if ($company->total_reviews > 0)
            <div class="review-link-wrapper">
                <a href="{{ ($menu['category_id'] === 6) ? 'javascript:' : $company->profile_url . '#reviews' }}" {{ ($menu['category_id'] === 6) ? '' : 'target="_blank"' }} title="Review count of {{ $company->company_name }}" class="visit-profile js-modal-overlay-open js-modal-reviews">
                    <span class="rating-star-container-base">
                        <span class="rating-star-container"  style="width: {{ ($company->final_average_rating * 100) / 5 }}%"></span>
                    </span>
                    <span class="review-rating">
                        {{ $company->final_average_rating }}
                        <span class="review-count">
                            {{ $company->total_reviews }} {{ \Illuminate\Support\Str::plural('Review', $company->total_reviews) }}
                        </span>
                    </span>
                </a>
            </div>
        @endif
    </div>
    <a class="visit-website web-url list-blue-link js-no-modal-overlay" href="{{ ($company->sponsor_type > 0) ? $company->sponsor_profile_url : $company->website }}" target="_blank" rel="nofollow">Visit website</a>
</div>
