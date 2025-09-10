@section('profile-sections-review-analytics-reviews-filter')
    <div class="profile-reviews-facets d-flex align-items-center justify-content-between">
        <div class="profile-header-review d-flex align-items-center justify-content-start gap-10">
            <div class="entity-review-wrapper d-flex align-items-center gap-10">
                    <span class="review-rating d-flex">
                        {!! Number::format($software->average, 1) !!}
                    </span>
                <span class="rating-star-container-base">
                        <span class="rating-star-container"
                              style="width:{{ ($software->average * 100) / 5 }}%"></span>
                    </span>
                <span class="bar"></span>
                <span class="review-count">
                        <span itemprop="reviewCount">{{ $software->total_reviews }}</span> {{ Str::plural('Review', $software->total_reviews) }}
                    </span>
            </div>
        </div>
        <div class="profile-reviews-facets-list d-flex gap-30">
            <div class="reviews-filter-input review_sort_by d-flex flex-center gap-10">
                <label class="reviews-filter-input-label">Sort By:</label>
                <div class="reviews-filter-select" id="sortSelectBox"
                     data-query="{{ json_encode(request()->query->all(), JSON_THROW_ON_ERROR) }}">
                    <button type="button"
                            class="filter-selection d-flex align-items-center justify-content-between">
                        <span class="filter-selected">Most Recent</span>
                    </button>
                    <ul>
                        <li data-sort="relevance" id="sortByRelevance"
                            class="{{ request()->query->has('sort_by') && request()->query('sort_by') === "relevance" ? "checked" : "" }}">
                            Relevance
                        </li>
                        <li data-sort="most_recent" id="sortByMostRecent"
                            class="{{ request()->query->has('sort_by') ? "" : "checked" }} {{ request()->query('sort_by') === "most_recent" ? "checked" : "" }}">
                            Most Recent
                        </li>
                        <li data-sort="rating_desc" id="sortByRatingDesc"
                            class="{{ request()->query->has('sort_by') && request()->query('sort_by') === "rating_desc" ? "checked" : "" }}">
                            Rating: high to low
                        </li>
                        <li data-sort="rating_asc" id="sortByRatingAsc"
                            class="{{ request()->query->has('sort_by') && request()->query('sort_by') === "rating_asc" ? "checked" : "" }}">
                            Rating: low to high
                        </li>
                    </ul>
                </div>
            </div>
            <a href="{{ $software->write_review }}" class="write-review-btn d-flex flex-center">Write a Review</a>
        </div>
    </div>
@endsection
