@include('software-profile.partials.sections.review-analytics.reviews')

@section('profile-sections-review-analytics')
    <section id="reviews" @class([
        'profile-review-analytics-section',
        'only-review' => ($software->total_reviews < 3)
    ])>
        <div class="container">
            <div class="profile-review-analytics-section-wrap flex-column gap-30 border-lite-radius box-padding">
                @if($software->total_reviews >= 3)
                    <h2 class="profile-review-analytics-title box-main-title accordion-title">{{ $software->name }} Reviews</h2>
                    @include('software-profile.partials.sections.review-analytics.analytics')
                    @yield('profile-sections-review-analytics-analytics')
                @endif
                @yield('profile-sections-review-analytics-reviews')
            </div>
        </div>
    </section>
@endsection
