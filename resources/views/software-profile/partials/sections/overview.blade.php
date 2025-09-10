@include('software-profile.partials.sections.overview.summary')
@include('software-profile.partials.sections.overview.keyDetails')
@section('profile-sections-overview')
    <section id="overview" class="profile-overview-section">
        <div class="container">
            <div class="profile-overview-key-wrap border-lite-radius">
                @yield('profile-sections-overview-summary')
                @yield('profile-sections-overview-key-detail')
            </div>
        </div>
    </section>
@endsection
