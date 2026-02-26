@section('serviceProvider')
    @if(!empty($homeList['categoryProviderList']))
    <section class="service-provider-category" role="region" aria-labelledby="main-category-heading">
        <div class="container">
            <section class="service-provider-segment" aria-labelledby="service-provider-category-heading" role="group">
                <div class="provider-by-category-header">
                    <h2>Find the top-rated companies in every service category</h2>
                    <p class="shortlist-text">Goodfirms helps you connect with top-ranked companies backed by trusted research and verified reviews.</p>
                </div>
                <div class="provider-by-category-all-list">
                    <ul class="category-all-list">
                        @foreach (config('global.static_categories_url') as $categorySlug => $category)
                            <li class="{{ $categorySlug === "app-development" ? 'active' : '' }}">
                                <div class="show-providers" id="{{ $categorySlug }}"></div>
                            </li>
                        @endforeach
                    </ul>
                    <div class="provider-all-list">
                        
                        {{dd($homeList['companyLocationUrl'])}}
                        @foreach ($homeList['categoryProviderList'] as $categorySlug => $companies)
                            <div class="provider {{ $categorySlug }} {{ $categorySlug === "app-development" ? 'active' : '' }}">
                                <ul class="provider-list">
                                    @foreach ($companies as $companyKey => $company)
                                        <li class="firm-provider-section">
                                            <div class="firm-provider">
                                                <div class="provider-logo">
                                                    <img loading="lazy" alt="{{ $company['company_name'] }}" src="{{ $company['listing_logo'] }}"  />
                                                </div>
                                                <div class="provider-info">
                                                    <h3>
                                                        @if(!empty($company['sponsor_type']) && $company['sponsor_type'] > 0)
                                                            @if(!empty($homeList['companyLocationUrl']['companyFociZero'][$categorySlug][$company['id']]) && $categorySlug != 'seo-agencies')
                                                                <a title="{{ $company['company_name'] }}" class="home-company-sponsor" target="_blank" rel="nofollow" href="{{ $homeList['companyLocationUrl']['companyFociZero'][$categorySlug][$company['id']] }}">{{ $company['company_name'] }}</a>
                                                            @elseif(!empty($homeList['companyLocationUrl']['companyFoci'][$categorySlug][$company['id']]) && $categorySlug == 'seo-agencies')
                                                                <a title="{{ $company['company_name'] }}" class="home-company-sponsor" target="_blank" rel="nofollow" href="{{ $homeList['companyLocationUrl']['companyFoci'][$categorySlug][$company['id']] }}">{{ $company['company_name'] }}</a>
                                                            @else
                                                                <a title="{{ $company['company_name'] }}" class="home-company-sponsor no-location" target="_blank" rel="nofollow" href="{{$company['website']}}">{{ $company['company_name'] }}</a>
                                                            @endif
                                                        @else
                                                            <a title="{{ $company['company_name'] }}" class="home-company-profile" target="_blank" href="{{ $company['profile_url'] }}">{{ $company['company_name'] }}</a>
                                                        @endif
                                                    </h3>
                                                    <div class="review-wrapper">
                                                        <span class="rating-star-container-base">
                                                            <span class="rating-star-container" style="width: {{ ($company['final_average_rating'] * 100) / 5 }}%"></span>
                                                        </span>
                                                        <span class="review-rating">{{ number_format($company['final_average_rating'], 1, '.', '') }}</span>
                                                        <a class="review-count home-company-review-profile" target="_blank" title="{{ $company['company_name'] }}" href="{{ $company['profile_url'] }}#reviews">
                                                            {{ $company['total_reviews'] }} {{ \Illuminate\Support\Str::plural('Review', $company['total_reviews']) }}
                                                        </a>
                                                    </div>

                                                </div>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                                <a href="{{ url(config('global.static_categories_url')[$categorySlug]['url']) }}" class="view-all-services link-button" title="Explore all services">View all {{ config('global.static_categories_url')[$categorySlug]['name'] }} firms</a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        </div>
    </section>
    @endif
@endsection
