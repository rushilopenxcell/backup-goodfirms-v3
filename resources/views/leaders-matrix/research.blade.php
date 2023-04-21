@include('leaders-matrix.partials.research.header')

@section('research')

    @yield('researchHeader')

    <section class="leaders-matrix-research-wrapper">
        <div class="container">
            <div class="leaders-matrix-research-container">
                <h2 itemprop="alternativeHeadline">{{ !empty($menu['subtitle_text']) ? $menu['subtitle_text'] : 'Goodfirms Rank for Top App Development Companies' }}</h2>
                <div class="research-service-type">
                    <div class="research-service research-reviews">Reviews</div>
                    <div class="research-service research-portfolio">Portfolio</div>
                    <div class="research-service research-penetration">Market Penetration</div>
                    <div class="research-service research-experience">Experience</div>
                    @if(isset($serviceTypes) && count($serviceTypes) == 2)
                        <div class="research-service research-development">{{ $serviceTypes[0]->name }}</div>
                        <div class="research-service research-design">{{ $serviceTypes[1]->name }}</div>
                    @endif
                </div>
                <ul class="firm-research-list">
                    @if(isset($companyList))
                        @foreach($companyList as $key => $companyResearchRank)
                            @php
                                $company = $companyResearchRank->company_profile;
                            @endphp
                            <li class="firm-provider" id="{{ $company->slug }}">
                                <div class="firm-wrapper" entity-name="{{ $company->name }}" entity-id="{{ $company->id }}">
                                    <div class="firm-header">
                                        <div class="firm-header-wrapper">
                                            <div class="firm-logo">
                                                <img class="lazy" data-src="{{ $company->listing_logo }}" alt="{{ $company->company_name }}">
                                            </div>
                                            <h3>
                                                <span class="position">{{ $key+1 }}.</span>
                                                <a class="visit-profile" href="{{ route('company.profile', $company->slug) }}" target="_blank">{{ $company->company_name }}</a>
                                            </h3>
                                            <div class="tagline">{{ $company->tagline }}</div>
                                            <div class="review-link-wrapper">
                                                <a target="_blank" href="{{ route('company.profile', $company->slug) }}#reviews" title="Review count of {{ $company->company_name }}" class="visit-profile">
                                                    <span class="star-container">
                                                        <span class="profile-star"></span>
                                                        <span class="fstar" style="width:{{ (number_format($company->final_average_rating, 1, '.', '')*100)/5 }}%"></span>
                                                    </span>
                                                    <span class="review-rating">
                                                        {{ number_format($company->final_average_rating, 1, '.', '') }}
                                                        <span class="review-count">{{ $company->total_reviews }} {{ \Illuminate\Support\Str::plural('Review', $company->total_reviews) }}</span>
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                        <a class="visit-website web-url list-blue-link" rel="nofollow" target="_blank" href="{{ $company->website }}">Visit website</a>
                                    </div>
                                    <div class="firm-services-container">
                                        <div class="firm-pricing">
                                            <span>Hourly Rate:</span> {{ $company->hourly_rate }}
                                        </div>
                                        <div class="firm-employees">
                                            <span>Employee:</span> {{ $company->total_employees }}
                                        </div>
                                        <div class="firm-location">
                                            <span>Location:</span>
                                            @php
                                                if( !empty( $companiesLocations[ $company->id ] ) ) {

                                                    $index = 1;
                                                    foreach( $companiesLocations[ $company->id ] as $location ) {

                                                        if( $location['country_name'] && $index <= 2 ) {

                                                            if( $index == 2 )
                                                                echo ", ";

                                                            echo country_code_to_country( $location['country_name'] );
                                                            $index++;
                                                        }
                                                    }
                                                }
                                            @endphp
                                        </div>
                                    </div>
                                    <div class="research-data">
                                        @php
                                            $baseWidth = 1.66; //16.6/10 (averageReview total value)

                                            $references = number_format( $companyResearchRank->avg_references, 2, '.', '' );
                                            $portfolio = number_format( $companyResearchRank->avg_portfolio, 2, '.', '' );
                                            $penetration = number_format( $companyResearchRank->avg_market_penetration, 2, '.', '' );
                                            $experience = number_format( $companyResearchRank->avg_experience, 2, '.', '' );
                                            $development = number_format( $companyResearchRank->development, 2, '.', '' );
                                            $design = number_format( $companyResearchRank->design, 2, '.', '' );

                                            $referencesWidth = number_format( $references * $baseWidth, 2, '.', '' );
                                            $portfolioWidth = number_format( $portfolio * $baseWidth, 2, '.', '' );
                                            $penetrationWidth = number_format( $penetration * $baseWidth, 2, '.', '' );
                                            $experienceWidth = number_format( $experience * $baseWidth, 2, '.', '' );
                                            $developmentWidth = number_format( $development * $baseWidth, 2, '.', '' );
                                            $designWidth = number_format( $design * $baseWidth, 2, '.', '' );
                                            $total = round( $references + $portfolio + $penetration + $experience + $development + $design );
                                        @endphp
                                        <div class="total-research-point">{{$total}}/60</div>
                                        <div class="elaborate-research-point">
                                            <div class="research-reviews" style="width:{{ $referencesWidth }}%">{{ $references }}</div>
                                            <div class="research-portfolio" style="width:{{ $portfolioWidth }}%">{{ $portfolio }}</div>
                                            <div class="research-penetration" style="width:{{ $penetrationWidth }}%">{{ $penetration }}</div>
                                            <div class="research-experience" style="width:{{ $experienceWidth }}%">{{ $experience }}</div>
                                            @if($developmentWidth > 0)
                                                <div class="research-development" style="width:{{ $developmentWidth }}%">{{ $development }}</div>
                                            @endif
                                            @if($designWidth > 0)
                                                <div class="research-design" style="width:{{ $designWidth }}%">{{ $design }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    @endif
                </ul>
                <div class="research-limitation-block">
                    <h2>Limitations of Research:</h2>
                    <div>
                        The rankings and reviews displayed here are solely based on the information we have been
                        provided by the companies and also based on the information gathered from across the web.
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
