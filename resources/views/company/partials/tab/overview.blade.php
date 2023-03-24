@include('company.partials.tab.overview.summary')
@include('company.partials.tab.overview.service')
@include('company.partials.tab.overview.location')
@include('company.partials.tab.overview.featured-review')

@section('companyTabOverview')
    <section id="overview" class="profile-overview-wrapper">
        <div class="container">
            <div class="profile-overview-container">
                <div class="profile-overview">
                    @yield('companyOverviewSummary')
                </div>
                <div class="profile-services">
                    @yield('companyOverviewService')
                </div>
                @yield('companyOverviewLocation')
            </div>
        </div>
    </section>
    @yield('companyOverviewFeaturedReview')
@endsection
