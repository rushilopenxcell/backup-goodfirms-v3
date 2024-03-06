@section('companyTab')
    <div class="profile-tab-wrapper" id="profile-tab-wrapper">
        <div class="container">
            <div class="profile-tab-container">
                <div class="profile-logo">
                    <img data-src="{{ $company->company_pic }}" itemprop="image"
                         class="lazy"
                         alt="{{ $company->company_name }}">
                </div>
                <ul class="nav nav-tabs">
                    <li class="overview-tab active">
                        <a href="#overview">Overview</a>
                    </li>

                    @if((isset($serviceFoci) && $serviceFoci->isNotEmpty()) || (isset($clientFocus) && $clientFocus->isNotEmpty()) || (isset($industryFoci) && $industryFoci->isNotEmpty()))
                        <li class="focus-tab">
                            <a href="#focus">Focus</a>
                        </li>
                    @endif

                    @isset($interview)
                        <li class="interview-tab">
                            <a href="#interview">Interview</a>
                        </li>
                    @endisset

                    @if((isset($keyClients) && $keyClients->isNotEmpty()) || (isset($companyPortfolio) && $companyPortfolio->isNotEmpty()))
                        <li class="portfolio-tab">
                            <a href="#portfolio">Portfolio</a>
                        </li>
                    @endif

                    <li class="reviews-tab">
                        <a href="#reviews">Reviews</a>
                    </li>
                </ul>
                <a href="{{ ($company->sponsor_type > 0 && (!empty($company->website) && empty(parse_url($company->website, PHP_URL_QUERY)))) ? $company->website . '?utm_source=GoodFirms&utm_medium=referral' : $company->website }}"
                   class="visit-website blue-link"
                   target="_blank"
                   rel="nofollow">Visit website
                </a>
            </div>
        </div>
    </div>
@endsection
