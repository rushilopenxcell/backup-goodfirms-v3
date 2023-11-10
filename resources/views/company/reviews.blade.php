{{--@include('company.review')--}}
{{--this 1 shortreview is for demo--}}
@section('reviews')
    <section id="reviews" class="all-reviews-wrapper">
        <div class="container">
            <h2>{{ $company->company_name }} Reviews <button type="button" class="collapse"></button></h2>
            <div class="reviews-filter-section">
                @php
                    $final_average_rating = !is_null($company->average_review) ? $company->final_average_rating : 0;
                    $companyAverage = number_format($final_average_rating, 1, '.', '');
                @endphp
                <div class="reviews-star-wrapper">
                    <span class="rating-star-container-base">
                        <span class="rating-star-container" style="width:{{($companyAverage*100)/5}}%"></span>
                    </span>
                    <span class="review-rating">{{ $companyAverage}}</span>
                    <span class="review-count">{{ $company->total_reviews }} Reviews</span>
                </div>
                <div class="review-filter-category-wrapper">
                    <div class="reviews-filter-input review_filter">
                        <label class="reviews-filter-input-label">Services:</label>
                        <div class="reviews-filter-select" id="servicesSelectBox"
                             data-query="{{ json_encode(request()->query->all()) }}">
                            <button type="button" class="filter-selection "><span class="filter-selected"></span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="6">
                                    <path fill="#3A7AF3" fill-rule="nonzero"
                                          d="M1.073.25-.018 1.341l4.586 4.586 4.586-4.586L8.063.25 4.568 3.745z"/>
                                </svg>
                            </button>
                            <ul>
                                <li class="{{ request()->query->has('filter_by_service') ? "" : "checked" }}" disabled>All
                                    Services
                                </li>
                                @foreach($userFoci as $userFocus)
                                    @if($userFocus->category->reviews()->where('publish_status', 1)->where('company_profile_id', $company->id)->exists())
                                        <li data-filter="{{ $userFocus->category->id }}"
                                            class="{{ request()->query->has('filter_by_service') && request()->query('filter_by_service') == $userFocus->category->id ? "checked" : "" }}">{{ $userFocus->category->name }}</li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <div class="reviews-filter-input review_sort_by">
                        <label class="reviews-filter-input-label">Sort By:</label>
                        <div class="reviews-filter-select" id="sortSelectBox"
                             data-query="{{ json_encode(request()->query->all()) }}">
                            <button type="button" class="filter-selection "><span class="filter-selected"></span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="6">
                                    <path fill="#3A7AF3" fill-rule="nonzero"
                                          d="M1.073.25-.018 1.341l4.586 4.586 4.586-4.586L8.063.25 4.568 3.745z"/>
                                </svg>
                            </button>
                            <ul>
                                <li data-sort="relevance" id="sortByRelevance"
                                    class="{{ request()->query->has('sort_by') && request()->query('sort_by') == "relevance" ? "checked" : "" }}">
                                    Relevance
                                </li>
                                <li data-sort="most_recent" id="sortByMostRecent"
                                    class="{{ request()->query->has('sort_by') ? "" : "checked" }} {{ request()->query('sort_by') == "most_recent" ? "checked" : "" }}">
                                    Most Recent
                                </li>
                                <li data-sort="rating_desc" id="sortByRatingDesc"
                                    class="{{ request()->query->has('sort_by') && request()->query('sort_by') == "rating_desc" ? "checked" : "" }}">
                                    Rating: high to low
                                </li>
                                <li data-sort="rating_asc" id="sortByRatingAsc"
                                    class="{{ request()->query->has('sort_by') && request()->query('sort_by') == "rating_asc" ? "checked" : "" }}">
                                    Rating: low to high
                                </li>
                            </ul>
                        </div>
                    </div>
                    @if(isUserLoggedIn())
                        <a href="{{ route('company.review.add', ['companyId' => $company->id]) }}"
                           class="write-review blue-link">Write a Review</a>
                    @else
                        <a href="{{ route('writeReview', ['id' => $company->id]) }}"
                           class="write-review blue-link">Write a Review</a>
                    @endif
                </div>
            </div>
            <div class="all-reviews-container">
                @foreach($nonFeaturedReviews as $review)
                    @include('company.review', ['review' => $review])
                @endforeach
                {{ $nonFeaturedReviews->withQueryString()->links('company.pagination', ['onEachSide' => 2]) }}
            </div>
        </div>
    </section>
@endsection
@if(request()->ajax())
    @yield('reviews')
@endif
