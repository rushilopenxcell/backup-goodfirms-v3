@include('software-profile.partials.sections.review-analytics.review.filter')

@section('profile-sections-review-analytics-reviews')
    <div id="reviews_list" class="profile-review-section-wrap flex-column gap-20">
        <h2 @class([
            'profile-review-list-title box-title',
            'accordion-title' => ($software->total_reviews < 3)
        ])>{{ $software->name }} Reviews</h2>
        @yield('profile-sections-review-analytics-reviews-filter')
        <div class="profile-reviews-list flex-column gap-20">
            @foreach($reviews as $review)
                @include('software-profile.partials.sections.review-analytics.review.review', ['review' => $review, 'enableFeaturedTag' => false])
            @endforeach
            {{ $reviews->withQueryString()->links('company.pagination', ['onEachSide' => 2]) }}
        </div>
    </div>
@endsection

@if(request()->ajax())
    @yield('profile-sections-review-analytics-reviews')
@endif
