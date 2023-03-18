{{--@include('software.review')--}}
{{--this 1 shortreview is for demo--}}
{{--@include('software.shortreview')--}}
@section('reviews')
    <section id="reviews" class="all-reviews-wrapper">
        <div class="container">
            <h2>Reviews
                <button type="button" class="collapse"></button>
            </h2>
            <div class="reviews-filter-section">
                @php $softwareAverage = number_format($software->average, 1, '.', ''); @endphp
                <div class="reviews-star-wrapper">
                    <span class="star-container"><span class="rating-star"></span><span class="filled-star"
                                                                                        style="width:{{($softwareAverage*100)/5}}%"></span></span>
                    <span class="review-rating">{{ $softwareAverage }}</span>
                    <span class="review-count">{{ $software->total_reviews }} Reviews</span>
                </div>
                <div class="reviews-filter-input review_sort_by">
                    <label class="reviews-filter-input-label">Sort By:</label>
                    <div class="reviews-filter-select" id="sortSelectBox"
                         data-query="{{ json_encode(request()->query->all()) }}">
                        <button type="button" class="filter-selection"><span class="filter-selected"></span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="6">
                                <path fill="#3A7AF3" fill-rule="nonzero"
                                      d="M1.073.25-.018 1.341l4.586 4.586 4.586-4.586L8.063.25 4.568 3.745z"/>
                            </svg>
                        </button>
                        <ul>
                            <li data-sort="relevance" id="sortByRelevance"
                                class="{{ request()->query->has('sort_by') ? "" : "checked" }} {{ request()->query('sort_by') == "relevance" ? "checked" : "" }}">
                                Relevance
                            </li>
                            <li data-sort="most_recent" id="sortByMostRecent"
                                class="{{ request()->query->has('sort_by') && request()->query('sort_by') == "most_recent" ? "checked" : "" }}">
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
                @if(isGuestOrReviewerLoggedIn())
                    <a href="{{ route('software.reviewForm', ['softwareId' => $software['_id'] ]) }}"
                       class="write-review blue-link">Write a Review</a>
                @endif
            </div>
            <div class="all-reviews-container">
                @foreach($reviews as $review)
                    @if(isset($review->is_featured) && $review->is_featured == 1)
                        @continue
                    @endif
                    @include('software.review', ['review' => $review])
                @endforeach
                {{ $reviews->withQueryString()->links('software.pagination', ['onEachSide' => 2]) }}
            </div>
        </div>
    </section>
@endsection
@if(request()->ajax())
    @yield('reviews')
@endif
