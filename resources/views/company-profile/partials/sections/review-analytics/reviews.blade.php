@include('company-profile.partials.sections.review-analytics.review.filter')

@section('profile-sections-review-analytics-reviews')
    <div id="reviews_list" class="profile-review-section-wrap flex-column gap-20">
        <h2 @class([
            'profile-review-list-title box-title',
            'accordion-title' => ($company->total_reviews < 3)
        ])>Detailed Reviews of {{ $company->company_name }}</h2>
        @yield('profile-sections-review-analytics-reviews-filter')
        <div class="profile-reviews-list flex-column gap-20">
            @foreach($nonFeaturedReviews as $review)
                @include('company-profile.partials.sections.review-analytics.review.review', ['review' => $review, 'enableFeaturedTag' => false])
            @endforeach
            {{ $nonFeaturedReviews->withQueryString()->links('company.pagination', ['onEachSide' => 2]) }}
        </div>
    </div>
@endsection

@if(request()->ajax())
    @yield('profile-sections-review-analytics-reviews')
@endif
