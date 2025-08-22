@section('serviceProvider')
    @if(!empty($homeList['categoryProviderList']))
    <section class="service-provider-category">
        <div class="container">
            <div class="provider-by-category-header">
                <h2>Discover leading companies in every category</h2>
                <p class="shortlist-text">Handpicked and highly rated by business leaders worldwide.</p>
                <a href="{{route('serviceDirectory')}}" class="view-all-services">Browse all services<svg xmlns="http://www.w3.org/2000/svg" width="27" height="26" fill="none"><rect x="1" y=".5" width="25" height="25" rx="5.5" stroke="#3a7af3"/><path d="M18.324 13.48c.234-.265.234-.695 0-.96l-3.818-4.321a.55.55 0 0 0-.848 0c-.234.265-.234.695 0 .96L17.051 13l-3.394 3.841c-.234.265-.234.695 0 .96a.55.55 0 0 0 .848 0l3.818-4.321zM9.1 12.321c-.331 0-.6.304-.6.679s.269.679.6.679v-1.358zm8.8 0H9.1v1.358h8.8v-1.358z" fill="#3a7af3"/></svg></a>
            </div>
            <div class="provider-by-category-all-list">
                <div class="provider-all-list">
                    @foreach ($homeList['categoryProviderList'] as $categorySlug => $companies)
                        <div class="provider {{ $categorySlug }} {{ $categorySlug === "app-development" ? 'active' : '' }}">
                            <div class="explore-page">
                                <span class="category-label">List of {{ config('global.static_categories_url')[$categorySlug]['name'] }} Companies</span>
                                <a href="{{ url(config('global.static_categories_url')[$categorySlug]['url']) }}" class="view-all-list">View All</a>
                            </div>
                            <ul class="provider-list">
                                @foreach ($companies as $companyKey => $company)
                                    <li class="firm-provider-section">
                                        <div class="firm-provider">
                                            <div class="provider-logo">
                                                <img property="image" loading="lazy" alt="{{ $company['company_name'] }}" data-src="{{ $company['listing_logo'] }}" class="lazy" width="65" height="65">
                                            </div>
                                            <div class="provider-info">
                                                <h3>
                                                    @if(!empty($company['sponsor_type']) && $company['sponsor_type']>0)
                                                        <a title="{{ $company['company_name'] }}" class="home-company-sponsor" target="_blank" rel="nofollow" href="{{ $company['website'] }}">{{ $company['company_name'] }}</a>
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
                        </div>
                    @endforeach
                </div>
                <div class="category-all-list">
                    <div class="select-category">
                        <span class="category-selected"></span>
                    </div>
                    <ul>
                        @foreach (config('global.static_categories_url') as $categorySlug => $category)
                            <li class="{{ $categorySlug === "app-development" ? 'active' : '' }}">
                                <div class="show-providers" id="{{ $categorySlug }}"></div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>
    @endif
@endsection
