@include('company-profile.partials.sections.focus.service')
@include('company-profile.partials.sections.focus.industry')
@include('company-profile.partials.sections.focus.client')

@section('profile-sections-service-focus')
    @if($company->service_focus->isNotEmpty() || $company->industry_focus->isNotEmpty() || $company->client_focus->isNotEmpty())
        <section id="focus_area" class="profile-focus-section">
            <div class="container">
                <div class="profile-focus-wrap border-lite-radius">
                    @yield('profile-sections-focus-service')
                    @yield('profile-sections-focus-industry')
                    @yield('profile-sections-focus-client')
                </div>
            </div>
        </section>
    @endif
@endsection
