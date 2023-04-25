<div class="firm-header">
    <meta itemprop="name" content="{{ $company['company_name'] }}" />
    <meta itemprop="url" content="{{ route('company.profile', ['slug' => $company['slug']]) }}" />
    <?php
        if ($company['sponsor_type'] > 0)
            $companyWebsite = sponsor_company_url($company['id'], $focus_id, $parent_focus_id, $sponsorCompanyUrls, $company['website']);
        else
            $companyWebsite = route('company.profile', ['slug' => $company['slug']]);
    ?>
    <div class="firm-header-wrapper">
    <a class="firm-logo {!! ($company['sponsor_type'] > 0) ? 'visit-website' : 'visit-profile' !!}" href="{{ $companyWebsite }}" target="_blank" {!! ($company['sponsor_type'] > 0) ? 'rel="nofollow"' : '' !!}>
        @if($counterno <= 2)
            <img alt="{{ $company['company_name'] }}" src="{{ $company['company_pic'] }}" width="65px" height="65px"/>
        @else
            <img alt="{{ $company['company_name'] }}" class="lazy" data-src="{{ $company['company_pic'] }}" width="65px" height="65px"/>
        @endif
    </a>
    <h3>
        @if($company['sponsor_type'] > 0)
            <a class="visit-website" href="{{ $companyWebsite }}" target="_blank" rel="nofollow">{{ $company['company_name'] }}</a>
        @else
            <a class="visit-profile" href="{{ $companyWebsite }}" target="_blank">{{ $company['company_name'] }}</a>
        @endif
    </h3>
    <div class="tagline">{{ $company['tagline'] }}</div>
    <?php
        $review_counter = (isset($company['total_reviews']) && !empty($company['total_reviews'])) ? $company['total_reviews'] : 0;
        $average_rating = number_format($company['final_average_rating'], 1, '.', '');
        $fraction = ($average_rating * 100) / 5;

        if($review_counter > 0) {
            ?>
                <div class="review-link-wrapper">
                    <a href="{{ route('company.profile', ['slug' => $company['slug']]) }}#reviews" target="_blank" title="Review count of {{ $company['company_name'] }}" class="visit-profile">
                        <span class="star-container">
                            <span class="profile-star"></span>
                            <span class="fstar" style="width: {{ $fraction }}%"></span>
                        </span>
                        <span class="review-rating">{{ $average_rating }}<span class="review-count">{{ $review_counter }} {{ \Illuminate\Support\Str::plural('Review', $review_counter) }}</span></span>
                    </a>
                </div>
            <?php
        }
    ?>
    </div>
    <a class="visit-website web-url list-blue-link" href="{{ ($company['sponsor_type'] > 0) ? $companyWebsite : $company['website'] }}" target="_blank" rel="nofollow">Visit website</a>
</div>
