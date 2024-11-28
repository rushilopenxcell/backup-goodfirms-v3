@include('company-profile.partials.sections.overview.summary')
@include('company-profile.partials.sections.overview.location')
@include('company-profile.partials.sections.overview.details')

@section('profile-sections-overview')
    <section id="overview" class="profile-overview-section">
        <div class="container">
            <div class="profile-overview-wrap border-lite-radius">
                @yield('profile-sections-overview-summary')
                @yield('profile-sections-overview-location')
                @yield('profile-sections-overview-details')
            </div>
        </div>
    </section>
@endsection
