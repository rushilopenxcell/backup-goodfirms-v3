<div class="firm-header">
    <meta itemprop="name" content="{{ $company->company_name }}"/>
    <meta itemprop="url" content="{{ $company->profile_url }}"/>
    <div class="firm-header-wrapper">
        @if($company->sponsor_type == 0 && $menu['category_id'] == 1)
            <a class="firm-logo popup-profile" href="javascript:;">
        @else
            <a class="firm-logo {!! ($company->sponsor_type > 0) ? 'visit-website' : 'visit-profile' !!}" href="{{ $company->sponsor_profile_url }}" target="_blank" {!! ($company->sponsor_type > 0) ? 'rel="nofollow"' : '' !!}>
        @endif

            @if($loop->iteration <= 1)
                <img property="image" alt="{{ $company->company_name }}" src="{{ $company->company_pic }}" width="65" height="65"/>
            @else
                <img property="image" alt="{{ $company->company_name }}" data-src="{{ $company->company_pic }}" loading="lazy" class="lazy" width="65" height="65"/>
            @endif
        </a>
        <h3>
            @if($company->sponsor_type == 0 && $menu['category_id'] == 1)
                <a class="popup-profile" href="javascript:;">
            @else
                <a class="{{ ($company->sponsor_type > 0) ? 'visit-website' : 'visit-profile' }}" href="{{ $company->sponsor_profile_url }}" target="_blank" {!! ($company->sponsor_type > 0) ? 'rel="nofollow"' : '' !!}>
            @endif
                {{ $company->company_name }}
            </a>
        </h3>
        <div class="tagline">{{ $company->tagline }}</div>
        @if ($company->total_reviews > 0)
            <div class="review-link-wrapper">
{{--                @if($company->sponsor_type == 0 && $menu['category_id'] == 1)--}}
                    <a href="javascript:;" title="Review count of {{ $company->company_name }}" class="popup-profile-review">
{{--                @else--}}
{{--                    <a href="{{ $company->profile_url }}#reviews" target="_blank" title="Review count of {{ $company->company_name }}" class="visit-profile">--}}
{{--                @endif--}}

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
    <a class="visit-website web-url list-blue-link" href="{{ ($company->sponsor_type > 0) ? $company->sponsor_profile_url : $company->website }}" target="_blank" rel="nofollow">Visit website</a>
</div>
