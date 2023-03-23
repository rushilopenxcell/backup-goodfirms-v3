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

                    @if((!$serviceFoci->isEmpty()) || ((!empty($clientFocus) && ( $clientFocus->enterprise > 0 || $clientFocus->midmarket > 0 || $clientFocus->small > 0 ) ) || !$industryFoci->isEmpty()))
                        <li class="focus-tab">
                            <a href="#focus">Focus</a>
                        </li>
                    @endif

                    @if($interview)
                        <li class="interview-tab">
                            <a href="#interview">Interview</a>
                        </li>
                    @endif

                    @if($companyPortfolios)
                        <li class="portfolio-tab">
                            <a href="#portfolio">Portfolio</a>
                        </li>
                    @endif

                    <li class="reviews-tab">
                        <a href="#reviews">Reviews</a>
                    </li>
                </ul>
                <a href="{{ $company->website }}"
                   class="visit-website blue-link"
                   target="_blank"
                   rel="nofollow">Visit website
                </a>
            </div>
        </div>
    </div>
@endsection
