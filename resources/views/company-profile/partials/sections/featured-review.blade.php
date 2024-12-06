@section('profile-sections-featured-review')
    @if($featuredReview)
        <section id="featured-review" class="featured-review-wrapper">
            <div class="container">
                @include('company-profile.partials.sections.review-analytics.review.review', ['review' => $featuredReview, 'enableFeaturedTag' => true])
            </div>
        </section>
    @endif
@endsection
