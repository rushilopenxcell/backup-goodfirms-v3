@include('company-profile.partials.sections.overview')
@include('company-profile.partials.sections.service-focus')

@section('profile-sections')
    @yield('profile-sections-overview')

    
    @if($company->choice_reason_1 || $company->choice_reason_2  || $company->choice_reason_3)
        @include('company-profile.partials.sections.why')
        @yield('profile-sections-why')
    @endif

    @if($featuredCompany)
        @include('company-profile.partials.sections.featured-company')
        @yield('profile-sections-featured-company')
    @endif

    @if($featuredReview)
        @include('company-profile.partials.sections.featured-review')
        @yield('profile-sections-featured-review')
    @endif

    @yield('profile-sections-service-focus')

    @if(!empty($companyAiTools) && count($companyAiTools) > 0)
        @include('company-profile.partials.sections.company-aitools')
        @yield('profile-sections-company-aitools')
    @endif
    @if($company->is_review_tab_enable)
        @include('company-profile.partials.sections.review-analytics')
        @yield('profile-sections-review-analytics')
    @else
        @include('company-profile.partials.sections.review-analytics.review.empty-review')
        @yield('profile-sections-review-empty')
    @endif

    @if($company->is_portfolio_tab_enable)
        @include('company-profile.partials.sections.portfolio-analytics')
        @yield('profile-sections-portfolio-analytics')
    @endif

    @if(!empty($company->interview))
        @include('company-profile.partials.sections.interview')
        @yield('profile-sections-interview')
    @endif

    @if($company->resources->isNotEmpty())
        @include('company-profile.partials.sections.resources')
        @yield('profile-sections-resources')
    @endif

    @if(!$company->is_claimed)
        @include('company-profile.partials.sections.not-claimed-profile')
        @yield('company-profile.partials.sections.not-claimed-profile')
    @endif
@endsection
