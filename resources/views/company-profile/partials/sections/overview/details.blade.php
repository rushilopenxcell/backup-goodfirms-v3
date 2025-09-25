@section('profile-sections-overview-details')
    <div class="profile-overview-details-wrap flex-column gap-20 box-padding">
        <div class="profile-pricing d-flex align-items-center justify-content-start custom_tooltip" data-content="<i>Hourly Rate</i>">
            <span>{{ $company->hourly_rate !== 'NA'? $company->hourly_rate . '/hr' : $company->hourly_rate }}</span>
            <meta itemprop="priceRange" content="{{ str_replace('/hr','', $company->hourly_rate) }}">
        </div>
        @if($company->total_employees)
            <div class="profile-employees d-flex align-items-center justify-content-start custom_tooltip" data-content="<i>Employees</i>">
                <span>{{ $company->total_employees }}</span>
            </div>
        @endif
        @if($company->founded_year)
            <div class="profile-founded d-flex align-items-center justify-content-start custom_tooltip" data-content="<i>Founded</i>">
                <span>{{ $company->founded_year }}</span>
            </div>
        @endif
    </div>
@endsection
