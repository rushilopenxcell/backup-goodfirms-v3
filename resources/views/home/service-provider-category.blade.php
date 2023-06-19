@section('serviceProvider')
    <section class="service-provider-category">
        <div class="container">
            <div class="providerByCategoryHeader">
                <h2>Choose from leading companies across top service categories</h2>
                <p class="shortlist-text">We feature top companies offering popular services to ensure you find the right partner for every project.</p>
            </div>
            <div class="providerByCategoryAllList">
                <div class="CategoryAllList">
                    <button type="button" value="Click me"  class="select-category">
                        <span class="category-selected">Mobile App Development</span>
                    </button>
                    <ul>
                        @foreach (config('global.static_categories_url') as $categorySlug => $category)
                            <li class="{{$categorySlug=="app-development"?'active':''}}">
                                <button type="button" class="show-providers" id="{{$categorySlug}}">{{$category['name']}}</button>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="providerAllList">
                    @foreach ($categoryProviderList as $categorySlug => $companies)
                        <div class="provider {{$categorySlug}} {{$categorySlug=="app-development"?'active':''}}">
                            <div class="explore-page">
                                <span class="category-label">{{config('global.static_categories_url')[$categorySlug]['name']}}</span>
                                <a href="{{ url(config('global.static_categories_url')[$categorySlug]['url']) }}" class="view-all-list">View all</a>
                            </div>
                            <div class="provider-list">
                                @foreach ($companies as $companyKey => $company)
                                    <div class="firm-provider-section">
                                        <a class="profile-url" href="{{ $company['profile_url'] }}#reviews"></a>
                                        <div class="firm-provider">
                                            <div class="provider-logo">
                                                <img alt="{{ $company['company_name'] }}" src="{{ $company['listing_logo'] }}" width="65px" height="65px">
                                            </div>
                                            <div class="provider-info">
                                                <h3>{{ $company['company_name'] }}</h3>
                                                <div class="review-wrapper">
                                                    <span class="star-container">
                                                        <span class="profile-star"></span>
                                                        <span class="fstar" style="width: {{ ($company['final_average_rating'] * 100) / 5 }}%"></span>
                                                    </span>
                                                    <span class="review-rating">{{ number_format($company['final_average_rating'], 1, '.', '') }}</span>
                                                </div>
                                                <div class="review-count">{{ $company['total_reviews'] }} {{ \Illuminate\Support\Str::plural('Review', $company['total_reviews']) }}</div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
