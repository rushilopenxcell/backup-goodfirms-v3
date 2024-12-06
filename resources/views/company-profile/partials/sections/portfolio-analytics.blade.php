@section('profile-sections-portfolio-analytics')
    <section id="portfolio" class="profile-portfolio-analytics-section">
        <div class="container">
            <div class="profile-portfolio-analytics-section-wrap flex-column gap-30 border-lite-radius box-padding">
                <h2 class="profile-portfolio-analytics-title box-main-title">Client Portfolio of {{ $company->company_name }}<button type="button" class="collapse" aria-label="Portfolio section accordion"></button></h2>
                @if(($projectAnalytics = $company->portfolio->get('projectAnalytics', [])) && !empty($projectAnalytics))
                    @include('company-profile.partials.sections.portfolio-analytics.analytics')
                    @yield('profile-sections-portfolio-analytics-analytics')
                @endif

                @if($company->new_key_clients->isNotEmpty())
                    @include('company-profile.partials.sections.portfolio-analytics.key-clients')
                    @yield('profile-sections-portfolio-analytics-key-client')
                @endif

                @include('company-profile.partials.sections.portfolio-analytics.portfolios')
                @yield('profile-sections-portfolio-analytics-portfolios')
            </div>
        </div>
    </section>
@endsection
