@php
    use Illuminate\Support\Str;
@endphp

@section('profile-navigation')
    <div class="profile-navigation-section">
        <div class="container">
            <div class="profile-navigation-wrap d-flex flex-center">
                <div class="profile-header-logo">
                    <img src="{{ $company->company_pic }}" alt="{{ $company->company_name }}" loading="lazy"/>
                </div>
                <nav class="profile-navigation d-flex flex-center" id="profile_navigation">
                    <a class="navigation-item active" href="#overview" title="Navigation Overview">Overview</a>
                    <a class="navigation-item" href="#focus_area" title="Navigation Focus">Focus Area</a>
                    @if($company->is_review_tab_enable)
                        <a class="navigation-item" href="#review_analytics"
                           title="Navigation Review"> {{ Str::plural('Review', $company->total_reviews) }}</a>
                    @endif

                    @if($company->is_portfolio_tab_enable)
                        <a class="navigation-item" href="#portfolio" title="Navigation Portfolio">Portfolio</a>
                    @endif

                    @if(!empty($company->interview))
                        <a class="navigation-item" href="#interview" title="Navigation Interview">Interview</a>
                    @endif
                </nav>
                <div class="profile-navigation-actions">
                    <a href="{{ $company->website }}" class="visit-website-btn d-flex flex-center gap-10"
                       target="_blank" rel="nofollow">Visit website</a>
                </div>
            </div>
        </div>
    </div>
@endsection
