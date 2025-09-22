@php
    use Illuminate\Support\Number;
    use Illuminate\Support\Str;
@endphp
<meta itemprop="name" content="{{ $company->company_name }}"/>
<meta itemprop="url" content="{{ $company->profile_url }}"/>


<div class="firm-header-wrapper">
    @if($company->sponsor_type > 0)
        <a class="firm-logo visit-website js-no-modal-overlay" href="{{ $company->sponsor_profile_url }}"
           target="_blank" rel="nofollow" title="See {{ $company->company_name }} Website"
           aria-label="See {{ $company->company_name }} Website">
            @if($loop->iteration <= 1)
                <img property="image" itemprop="image" alt="{{ $company->company_name }}" src="{{ $company->company_pic }}" width="60"
                     height="60" fetchpriority="high"/>
            @else
                <img property="image" itemprop="image" alt="{{ $company->company_name }}" src="{{ $company->company_pic }}"
                     loading="lazy"  width="60" height="60"/>
            @endif
        </a>
        <div class="firm-name-rating">
            <h3 class="{{ ($company->total_reviews > 0 || $company->total_portfolio > 0) ? 'firm-name' : 'firm-name name-center' }}">
                <a class="visit-website js-no-modal-overlay" href="{{ $company->sponsor_profile_url }}" target="_blank"
                   rel="nofollow" title="See {{ $company->company_name }} Website">
                    {{ $company->company_name }}
                </a>
            </h3>
    @else
        <a class="firm-logo visit-profile js-modal-overlay-open" href="{{ $company->profile_url }}" target="_blank"
           title="See {{ $company->company_name }} Profile" aria-label="See {{ $company->company_name }} Profile">
            @if($loop->iteration <= 1)
                <img property="image" itemprop="image" alt="{{ $company->company_name }}" src="{{ $company->company_pic }}" width="60"
                     height="60" fetchpriority="high"/>
            @else
                <img property="image" itemprop="image" alt="{{ $company->company_name }}" src="{{ $company->company_pic }}"
                     loading="lazy"  width="60" height="60"/>
            @endif
        </a>
        <div class="firm-name-rating">
            <h3 class="{{ ($company->total_reviews > 0 || $company->total_portfolio > 0) ? 'firm-name' : 'firm-name name-center' }}">
                <a class="visit-profile js-modal-overlay-open" href="{{ $company->profile_url }}" target="_blank"
                   title="See {{ $company->company_name }} Profile">
                    {{ $company->company_name }}
                </a>
            </h3>
    @endif

        @if ($company->total_reviews > 0)
            <div class="firm-rating js-modal-reviews" itemprop="aggregateRating" itemscope itemtype="https://schema.org/AggregateRating">
                <span class="rating-number" itemprop="ratingValue">{!! Number::format($company->final_average_rating, 1) !!}</span>
                <meta itemprop="bestRating" content="5"/>
                <meta itemprop="worstRating" content="1"/>
                <meta itemprop="reviewCount" content="{{ $company->total_reviews }}"/>
                <span class="rating-star-container-base"><span class="rating-star-container"style="width: {{ ($company->final_average_rating * 100) / 5 }}%"></span></span>
                <span class="bar"></span>
                <a href="{{ (in_array($menu['category_id'], config('global.listing_popup_categories', []), true)) ? 'javascript:' : $company->profile_url . '#review_analytics' }}"
                   {!! (in_array($menu['category_id'], config('global.listing_popup_categories', []), true)) ? 'class="js-modal-overlay-open"' : 'target="_blank" class="visit-profile"' !!} title="See {{ $company->company_name }} Reviews" aria-label="See {{ $company->company_name }} Reviews">{{ $company->total_reviews }} {{ Str::plural('Review', $company->total_reviews) }}</a>
                @if($company->total_portfolio > 0 && !in_array($menu['category_id'], config('global.listing_new_design', []), true))
                <span class="bar"></span>
                <a href="{{ (in_array($menu['category_id'], config('global.listing_popup_categories', []), true)) ? 'javascript:' : $company->profile_url . '#portfolio' }}"
                   {!! (in_array($menu['category_id'], config('global.listing_popup_categories', []), true)) ? 'class="js-modal-overlay-open"' : 'target="_blank" class="visit-profile"' !!} title="See {{ $company->company_name }} Portfolios" aria-label="See {{ $company->company_name }} Portfolios">{{ $company->total_portfolio }} {{ Str::plural('Portfolio', $company->total_portfolio) }}</a>
                @endif
            </div>
        @elseif($company->total_portfolio > 0 && !in_array($menu['category_id'], config('global.listing_new_design', []), true))
             <div class="firm-rating js-modal-reviews">
                <a href="{{ (in_array($menu['category_id'], config('global.listing_popup_categories', []), true)) ? 'javascript:' : $company->profile_url . '#portfolio' }}"
                   {!! (in_array($menu['category_id'], config('global.listing_popup_categories', []), true)) ? 'class="js-modal-overlay-open"' : 'target="_blank" class="visit-profile"' !!} title="See {{ $company->company_name }} Portfolios" aria-label="See {{ $company->company_name }} Portfolios">{{ $company->total_portfolio }} {{ Str::plural('Portfolio', $company->total_portfolio) }}</a>
             </div>
        @endif
    </div>
</div>
