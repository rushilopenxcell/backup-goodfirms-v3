<meta itemprop="name" content="{{ $company->company_name }}"/>
<meta itemprop="url" content="{{ $company->profile_url }}"/>
<div class="firm-header-wrapper">
    <a class="firm-logo {!! ($company->sponsor_type > 0) ? 'visit-website js-no-modal-overlay' : 'visit-profile js-modal-overlay-open' !!}" href="{{ ($company->sponsor_type > 0) ? $company->sponsor_profile_url : $company->profile_url }}" target="_blank" {!! ($company->sponsor_type > 0) ? 'rel="nofollow"' : '' !!}>
        @if($loop->iteration <= 1)
            <img property="image" alt="{{ $company->company_name }}" src="{{ $company->company_pic }}" width="55" height="55" fetchpriority="high"/>
        @else
            <img property="image" alt="{{ $company->company_name }}" data-src="{{ $company->company_pic }}" loading="lazy" class="lazy" width="55" height="55"/>
        @endif
    </a>
    <!-- if no review and no verified tag then add class name-center in H3 to display name in center-->
    <h3 class="{{ ($company->total_reviews > 0) ? '' : 'name-center' }}">
        <a class="{{ ($company->sponsor_type > 0) ? 'visit-website js-no-modal-overlay' : 'visit-profile js-modal-overlay-open' }}" href="{{ ($company->sponsor_type > 0) ? $company->sponsor_profile_url : $company->profile_url }}" target="_blank" {!! ($company->sponsor_type > 0) ? 'rel="nofollow"' : '' !!}>
            {{ $company->company_name }}
        </a>
    </h3>
    @if ($company->total_reviews > 0)
        <div class="firm-rating">
            <span class="rating-number">{!! \Illuminate\Support\Number::format($company->final_average_rating, 1) !!}</span>
            <span class="rating-star-container-base">
                <span class="rating-star-container" style="width: {{ ($company->final_average_rating * 100) / 5 }}%"></span>
            </span>
            <span class="bar"></span>
            <a href="{{ ($menu['category_id'] === 6) ? 'javascript:' : $company->profile_url . '#reviews' }}" {{ ($menu['category_id'] === 6) ? '' : 'target="_blank" class=visit-profile' }}>
                {{ $company->total_reviews }} {{ \Illuminate\Support\Str::plural('Review', $company->total_reviews) }}</a>
            <span class="bar"></span>
        </div>
        <span class="verified-tag">Verified</span>
    @endif
</div>
