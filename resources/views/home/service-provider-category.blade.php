@section('serviceProvider')
    <section class="service-provider-category">
        <div class="container">
            <div class="provider-by-category-header">
                <h2>Choose from leading companies across top service categories</h2>
                <p class="shortlist-text">We feature top companies offering popular services to ensure you find the right partner for every project.</p>
            </div>
            <div class="provider-by-category-all-list">
                <div class="provider-all-list">
                    @foreach ($categoryProviderList as $categorySlug => $companies)
                        <div class="provider {{$categorySlug}} {{$categorySlug=="app-development"?'active':''}}">
                            <div class="explore-page">
                                <span class="category-label">{{config('global.static_categories_url')[$categorySlug]['name']}}</span>
                                <a href="{{ url(config('global.static_categories_url')[$categorySlug]['url']) }}" class="view-all-list">View all</a>
                            </div>
                            <ul class="provider-list">
                                @foreach ($companies as $companyKey => $company)
                                    <li class="firm-provider-section">
                                        <div class="firm-provider">
                                            <div class="provider-logo">
                                                <img alt="{{ $company['company_name'] }}" data-src="{{ $company['listing_logo'] }}" loading="lazy"  class="lazy" width="65px" height="65px">
                                            </div>
                                            <div class="provider-info">
                                                <h3>
                                                    <a title="{{ $company['company_name'] }}" href="{{ $company['profile_url'] }}">
                                                        {{ $company['company_name'] }}
                                                    </a>
                                                </h3>
                                                <div class="review-wrapper">
                                                    <span class="star-container">
                                                        <span class="profile-star"></span>
                                                        <span class="fstar" style="width: {{ ($company['final_average_rating'] * 100) / 5 }}%"></span>
                                                    </span>
                                                    <span class="review-rating">{{ number_format($company['final_average_rating'], 1, '.', '') }}</span>
                                                </div>
                                                <a class="review-count" title="{{ $company['company_name'] }}" href="{{ $company['profile_url'] }}#reviews">
                                                    {{ $company['total_reviews'] }} {{ \Illuminate\Support\Str::plural('Review', $company['total_reviews']) }}
                                                </a>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
                <div class="Category-all-list">
                    <button type="button" value="Click me"  class="select-category">
                        <span class="category-selected"></span>
                    </button>
                    <ul>
                        @foreach (config('global.static_categories_url') as $categorySlug => $category)
                            <li class="{{$categorySlug=="app-development"?'active':''}}">
                                <div class="show-providers" id="{{$categorySlug}}"></div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>
@endsection
