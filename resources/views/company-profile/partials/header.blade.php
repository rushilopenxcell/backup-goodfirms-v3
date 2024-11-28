@php
    use Illuminate\Support\Str;
    use Illuminate\Support\Number;
@endphp

@section('profile-header')
    <section id="header" class="profile-header-section">
        <div class="container">
            <div class="profile-header-wrap gap-20">
                <div class="profile-header-details-wrap gap-20">
                    <div class="profile-header-info gap-20">
                        <div class="profile-header-logo d-flex flex-center">
                            <img src="{{ $company->company_pic }}" alt="{{ $company->company_name }}" property="image"
                                 fetchpriority="high"/>
                            <meta itemprop="image" content="{{ $company->company_pic }}"/>
                        </div>
                        <div class="profile-header-data gap-10">
                            <h1 class="profile-header-title" itemprop="name">{{ $company->company_name }}</h1>
                            @if ($company->total_reviews > 0)
                                <div class="profile-header-review d-flex align-items-center justify-content-start gap-10">
                                    <div class="entity-review-wrapper d-flex align-items-center gap-10" itemprop="AggregateRating" itemscope=""
                                         itemtype="https://schema.org/AggregateRating">
                                        <meta itemprop="worstRating" content="0.5">
                                        <meta itemprop="bestRating" content="5">
                                        <span class="review-rating d-flex" itemprop="ratingValue">
                                            {!! Number::format($company->final_average_rating, 1) !!}
                                        </span>
                                        <span class="rating-star-container-base">
                                            <span class="rating-star-container"
                                                  style="width:{{ ($company->final_average_rating * 100) / 5 }}%"></span>
                                        </span>
                                        <span class="bar"></span>
                                        <span class="review-count">
                                            <span itemprop="reviewCount">{{ $company->total_reviews }}</span> {{ Str::plural('Review', $company->total_reviews) }}
                                        </span>
                                    </div>
                                    @if($company->is_verified)
                                        <span class="bar"></span>
                                        <span class="verified-profile d-inline-flex align-items-center justify-content-start gap-10">Verified</span>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="profile-header-actions">
                        <a href="{{ $company->website }}"
                           class="visit-website-btn d-flex flex-center gap-10" target="_blank" rel="nofollow">Visit website</a>
                    </div>
                </div>
                <div class="profile-header-buttons-wrap gap-20 justify-content-between">
                    <a href="{{ $company->write_review }}" class="write-review-btn">Write a Review</a>

                    @if($company->is_claimed)
                        <span class="claimed-profile d-flex align-items-center gap-10">Claimed Profile</span>
                    @else
                        <span class="unclaimed-profile d-flex align-items-center gap-10">Unclaimed Profile</span>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
