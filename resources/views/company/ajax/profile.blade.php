<div class="firm-layer">
    <div class="firm-layer-header">
        <div class="firm-layer-header-left">
            <a class="firm-logo {!! ($company->sponsor_type > 0) ? 'profile-logo visit-website' : 'profile-logo visit-profile' !!}" href="{{ ($company->sponsor_type > 0) ? (!empty($company->website) && empty(parse_url($company->website, PHP_URL_QUERY))) ? $company->website . '?utm_source=GoodFirms&utm_medium=referral' : $company->website : route('company.profile', ['slug' => $company->slug]) }}" target="_blank" {!! ($company->sponsor_type > 0) ? 'rel="nofollow"' : '' !!}>
                <img alt="{{ $company->company_name }}" src="{{ $company->company_pic }}" width="65" height="65">
            </a>
            <h3 class="custom_tooltip" data-content="<i>{{ $company->company_name }}</i>">
                <a class="{!! ($company->sponsor_type > 0) ? 'visit-website' : 'visit-profile' !!}" href="{{ ($company->sponsor_type > 0) ? (!empty($company->website) && empty(parse_url($company->website, PHP_URL_QUERY))) ? $company->website . '?utm_source=GoodFirms&utm_medium=referral' : $company->website : route('company.profile', ['slug' => $company->slug]) }}" target="_blank" {!! ($company->sponsor_type > 0) ? 'rel="nofollow"' : '' !!}>{{ $company->company_name }}</a>
            </h3>
            <p class="profile-tagline">{{ $company->tagline }}</p>
            @if($company->total_reviews > 0)
                <div class="review-link-wrapper">
                    <a href="{{ route('company.profile', ['slug' => $company->slug]) }}#reviews" target="_blank" title="Review count of {{ $company->company_name }}" class="visit-profile">
                        <span class="rating-star-container-base">
                            <span class="rating-star-container" style="width:{{ (number_format(!is_null($company->average_review) ? $company->final_average_rating : 0, 1, '.', '') * 100) / 5 }}%"></span>
                        </span>
                        <span class="review-rating">{{ number_format(!is_null($company->average_review) ? $company->final_average_rating : 0, 1, '.', '') }}</span>
                        <span class="review-count"><span>{{ $company->total_reviews }}</span> {{ \Illuminate\Support\Str::plural('Review', $company->total_reviews) }}</span>
                    </a>
                </div>
            @endif
        </div>
        <div class="firm-layer-header-right">
            <a href="{{ ($company->sponsor_type > 0 && (!empty($company->website) && empty(parse_url($company->website, PHP_URL_QUERY)))) ? $company->website . '?utm_source=GoodFirms&utm_medium=referral' : $company->website }}" class="visit-website blue-link" target="_blank" rel="nofollow">Visit website</a>
            <a href="{{ route('company.profile', ['slug' => $company->slug]) }}" class="transBG-link" target="_blank">View Full Profile</a>
        </div>
    </div>
    <div class="firm-layer-tab-location">
        <div class="firm-layer-tab">
            <div class="profile-tab-container">
                <ul class="firm-layer-nav-tabs">
                    <li class="overview-tab active">
                        <button class="tabLinks" data-tab="overview">Overview</button>
                    </li>
                    <li class="reviews-tab">
                        <button class="tabLinks" data-tab="reviews">Reviews</button>
                    </li>
                    <li class="portfolio-tab">
                        <button class="tabLinks" data-tab="portfolio">Portfolio</button>
                    </li>
                </ul>
            </div>
            <section id="overview" class="active firm-layer-section focus-wrapper">
                <button type="button" class="collapse">Overview</button>
                <div class="container">
                    <div class="overview-wrapper">
                        <div class="profile-summary">
                            {!! $company->company_summary !!}
                            @if((strlen(strip_tags( $company->company_summary )) > 480))
                                <a class="profile-link" href="{{ route('company.profile', ['slug' => $company->slug]) }}" target="_blank" title="read more about {{ $company->company_name }}">read more about {{ $company->company_name }}</a>
                            @endif
                        </div>
                        <div class="focus-container">
                            @if((isset($serviceFoci) && $serviceFoci->isNotEmpty()))
                                <div class="service-wrapper">
                                    <h3>Service Focus</h3>
                                    <ul class="services-list">
                                        @foreach($serviceFoci as $serviceFocus)
                                            <li>{{ $serviceFocus->category->name }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            @if($foci->isNotEmpty())
                                <div class="expertise-area-container">
                                    <h3>{{ $company->company_name }} Area of Expertise</h3>
                                    <div class="expertise-container">
                                        @foreach($foci as $category => $focus)
                                            <div class="expertise-wrapper">
                                                <h4>{{ $category }}</h4>
                                                <ul class="expertise-list">
                                                    @foreach($focus as $focusName)
                                                        <li>{{ $focusName }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </section>
            <section id="reviews" class="firm-layer-section all-reviews-wrapper">
                <button type="button" class="collapse">Reviews</button>
                @if($reviews->count())
                    <div class="container">
                        <div class="all-reviews-container">
                            @foreach($reviews as $review)
                                <div class="review-container">
                                    <div class="review-header">
                                        <div class="reviewer-image">
                                            @if( $review->hidden_identity <= 2 )
                                                <img alt="{{ $review->client_name ?? "" }}" src="{{ $review->client_img }}" onerror="this.src='https://assets.goodfirms.co/assets/img/default-reviewer.svg';">
                                            @else
                                                <svg width="40px" height="40px" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                                    <path d="M23.33375,20.15875 C22.26625,20.15875 21.7525,20.75375 20,20.75375 C18.2475,20.75375 17.7375,20.15875 16.66625,20.15875 C13.9048263,20.15875 11.66625,22.3973263 11.66625,25.15875 L11.66625,26.11125 C11.6669394,27.0974829 12.4662671,27.8968106 13.4525,27.8975 L26.5475,27.8975 C27.5337329,27.8968106 28.3330606,27.0974829 28.33375,26.11125 L28.33375,25.15875 C28.33375,22.3973263 26.0951737,20.15875 23.33375,20.15875 L23.33375,20.15875 Z M26.5475,26.11125 L13.4525,26.11125 L13.4525,25.15875 C13.4525,23.3875 14.89625,21.945 16.66625,21.945 C17.21,21.945 18.09125,22.54 20,22.54 C21.92375,22.54 22.78625,21.945 23.33375,21.945 C25.105,21.945 26.5475,23.38875 26.5475,25.15875 L26.5475,26.11125 Z M20,19.56375 C22.957723,19.5609935 25.3547435,17.163973 25.3575,14.20625 C25.3547435,11.248527 22.957723,8.8515065 20,8.84875 C17.042277,8.8515065 14.6452565,11.248527 14.6425,14.20625 C14.6452565,17.163973 17.042277,19.5609935 20,19.56375 Z M20,10.635 C21.9675,10.635 23.57125,12.23875 23.57125,14.20625 C23.57125,16.17375 21.9675,17.7775 20,17.7775 C18.0325,17.7775 16.42875,16.17375 16.42875,14.20625 C16.42875,12.23875 18.0325,10.635 20,10.635 Z" id="Shape" fill="#7F8BA5" fill-rule="nonzero" opacity="0.5"></path>
                                                </svg>
                                           @endif
                                        </div>
                                        <div class="firm-layer-reviewer-info">
                                            @switch($review->hidden_identity)
                                                @case(0)
                                                @case(1)
                                                    <div class="reviewer-name"><span>{{ $review->client_name }}</span>{{ !empty($review->position) ? ', ' . $review->position : '' }}{{ !empty($review->client_company_name) ? ' at ' . $review->client_company_name : '' }}</div>
                                                    @break
                                                @case(2)
                                                    <div class="reviewer-name">{{ $review->client_name }}</div>
                                                    @break
                                                @case(3)
                                                    <div class="reviewer-name">{{ !empty($review->position) ? $review->position : '' }}{{ !empty($review->client_company_name) ? ' at ' . $review->client_company_name : '' }}</div>
                                                    @break
                                                @case(4)
                                                    <div class="reviewer-name">Anonymous</div>
                                                    @break
                                                @default
                                                    <div class="reviewer-name">Anonymous</div>
                                                    @break
                                            @endswitch
                                            <div class="review-date">{{ \Carbon\Carbon::parse($review->publish_date)->diffInYears() < 1 ? 'Posted ' . \Carbon\Carbon::parse($review->publish_date)->diffForHumans() : 'Posted on ' . \Carbon\Carbon::parse($review->publish_date)->format('M d, Y') }}</div>
                                        </div>
                                    </div>
                                    <h2>{!! $review->conclusion !!}</h2>
                                    <div class="review-details short">
                                        <div class="review-project-rating">
                                            <div class="rating-breakdown">
                                                <h3>Rating Breakdown</h3>
                                                <ul class="review-rating-breakdown-list">
                                                    <li>
                                                        <span>Quality</span>
                                                        <span class="rating-star-container-base">
                                                            <span class="rating-star-container" style="width:{{ (100*$review->quality)/5 }}%"></span>
                                                        </span>
                                                    </li>
                                                    <li>
                                                        <span>Schedule & Timing</span>
                                                        <span class="rating-star-container-base">
                                                            <span class="rating-star-container" style="width:{{ (100*$review->ability)/5 }}%"></span>
                                                        </span>
                                                    </li>
                                                    <li>
                                                        <span>Communication</span>
                                                        <span class="rating-star-container-base">
                                                            <span class="rating-star-container" style="width:{{ (100*$review->reliability)/5 }}%"></span>
                                                        </span>
                                                    </li>
                                                    <li>
                                                        <span>Overall Rating</span>
                                                        <span class="rating-star-container-base">
                                                            <span class="rating-star-container" style="width:{{ (100*$review->overall)/5 }}%"></span>
                                                        </span>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="review-info-wrapper">
                                            <div class="review-summary">
                                                <h3>Review Summary</h3>
                                                <div class="summary">
                                                    @if($review->youtube_video_id)
                                                        <div class="video-container">
                                                            <iframe src="https://www.youtube.com/embed/{{ $review->youtube_video_id }}?enablejsapi=1&amp;autoplay=0&amp;version=3&amp;playerapiid=ytplayer" frameborder="0" modestbranding="0" controls="0" class="mediaytid" allowfullscreen="1" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture"></iframe>
                                                        </div>
                                                    @elseif($review->video)
                                                        <div class="video-container">
                                                            <video class="video-player" src="{{ env('AWS_REVIEW_VIDEO_URL') . $review->video }}" controls="controls" playsinline="playsinline"></video>
                                                        </div>
                                                    @endif
                                                    {!! $review->new == 0 ? nl2br($review->project_summary) : nl2br($review->feedback_summary) !!}
                                                </div>
                                            </div>
                                            <a href="{{ route('company.profile', ['slug' => $company->slug]) }}#reviews" target="_blank" class="btn-link down-arrow fit-width">Show full review</a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <a href="{{ route('company.profile', ['slug' => $company->slug]) }}#reviews" target="_blank" class="arrow-link down-arrow fit-width show-full-profile">Show all reviews</a>
                    </div>
                @else
                    <div class="container">
                        <div class="nodata-section">
                            <svg xmlns="http://www.w3.org/2000/svg" width="64" height="53" fill="none"><g clip-path="url(#A)"><path d="M55.401 0h-46.8c-4.3 0-7.8 3.5-7.8 7.8v24.8c0 4.3 3.5 7.8 7.8 7.8h5.6v10.9c0 1.2 1.4 1.8 2.3 1l13.6-11.9h25.3c4.3 0 7.8-3.5 7.8-7.8V7.8c0-4.3-3.5-7.8-7.8-7.8z" fill="#eef5fc"></path><path fill-rule="evenodd" d="M38.501 15.8l-3.9-.6c-.2 0-.3-.1-.4-.3l-1.8-3.6c-.2-.4-.7-.4-.9 0l-1.7 3.7c-.1.1-.2.2-.4.3l-3.9.6c-.4.1-.6.6-.3.8l2.8 2.8c.1.1.2.3.1.4l-.7 3.9c-.1.4.4.7.7.5l3.5-1.9c.1-.1.3-.1.5 0l3.5 1.9c.4.2.8-.1.7-.5l-.5-4c0-.2 0-.3.1-.4l2.8-2.8c.4-.3.2-.7-.2-.8zm-17.1 5.8l-3-.4c-.1 0-.2-.1-.3-.2l-1.3-2.7c-.1-.3-.5-.3-.7 0l-1.3 2.7h0c-.1.1-.2.2-.3.2l-3 .4c-.3 0-.4.4-.2.6l2.1 2.1c.1.1.1.2.1.3l-.5 3c-.1.3.3.5.5.4l2.7-1.4c.1-.1.2-.1.3 0l2.7 1.4c.3.1.6-.1.5-.4l-.5-3c0-.1 0-.2.1-.3l2.1-2.1c.4-.2.3-.6 0-.6zm31 0c.3 0 .4.4.2.6l-2.3 2.1c-.1.1-.1.2-.1.3l.5 3c.1.3-.2.5-.5.4l-2.7-1.4c-.1-.1-.2-.1-.3 0l-2.7 1.4c-.2.1-.6-.1-.5-.4l.5-3c0-.1 0-.2-.1-.3l-2.1-2.1c-.2-.2-.1-.6.2-.6l3-.4c.1 0 .2-.1.3-.2l1.3-2.7c.2-.3.6-.3.7 0l1.3 2.7c.1.1.2.2.3.2l3 .4z" fill="#7f8ba5"></path></g><defs><clipPath id="A"><path fill="#fff" transform="translate(.801)" d="M0 0h62.4v52.7H0z"></path></clipPath></defs></svg>
                            <h3>No Reviews</h3>
                            <p>You don’t have any reviews available on your profile</p>
                            @if(isUserLoggedIn())
                                <a href="{{ route('company.review.add', ['companyId' => $company->id]) }}" target="_blank" class="btn-link">Be the first one to review</a>
                            @else
                                <a href="{{ route('writeReview', ['id' => $company->id]) }}" target="_blank" class="btn-link">Be the first one to review</a>
                            @endif
                        </div>
                    </div>
                @endif
            </section>
            <section id="portfolio" class="firm-layer-section portfolio-wrapper">
                <button type="button" class="collapse">Portfolio</button>
                <div class="container">
                    @if((isset($keyClients) && $keyClients->isNotEmpty()) || (isset($companyPortfolio) && $companyPortfolio->isNotEmpty()))
                        @if(isset($keyClients) && $keyClients->isNotEmpty())
                            <div class="key-client-list-section">
                                <h4>Key Clients</h4>
                                <ul>
                                    @foreach($keyClients as $keyClient)
                                        <li>{{ $keyClient }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        @if(isset($companyPortfolio) && $companyPortfolio->isNotEmpty())
                            <div class="portfolio-list short">
                                <div class="portfolio-cards-section">
                                    @foreach($companyPortfolio->take(9) as $key => $portfolio)
                                        <div class="portfolio-card">
                                            <div class="portfolio-image-wrapper">
                                                <img alt="{{ $portfolio->title }}" class="lazy" data-src="{{ asset_url($portfolio->company_profile_id . '/thumb/' . $portfolio->thumbnail, true)  }}"/>
                                                <div class="portfolio-image-overlay">
                                                    <a href="{{ route('company.profile', ['slug' => $company->slug]) }}#portfolio" target="_blank" >View Portfolio</a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                @if($companyPortfolio->count() > 9)
                                    <a href="{{ route('company.profile', ['slug' => $company->slug]) }}#portfolio" target="_blank" class="arrow-link down-arrow fit-width show-full-profile">Show all portfolios</a>
                                @endif
                            </div>
                        @else
                            <div class="nodata-section">
                                <svg xmlns="http://www.w3.org/2000/svg" width="62" height="49" fill="none"><path d="M59.306 16.174h-5.391v-5.391a4.04 4.04 0 0 0-1.183-2.861 4.04 4.04 0 0 0-2.861-1.183H29.316a4.04 4.04 0 0 1-3.14-1.496l-2.642-3.248A5.37 5.37 0 0 0 21.67.524 5.37 5.37 0 0 0 19.355 0H4.044a4.04 4.04 0 0 0-1.548.306A4.04 4.04 0 0 0 .306 2.495 4.04 4.04 0 0 0 0 4.044V43.9a4.54 4.54 0 0 0 .35 1.769 4.54 4.54 0 0 0 1.011 1.493 4.54 4.54 0 0 0 3.262 1.361h45.369a4.64 4.64 0 0 0 4.448-3.329l7.454-25.569a2.7 2.7 0 0 0-.434-2.371 2.7 2.7 0 0 0-2.154-1.08z" fill="#7f8ba5"></path><path d="M59.306 16.174H20.991c-1 0-1.974.325-2.774.925s-1.384 1.444-1.664 2.404L9.059 45.195a4.62 4.62 0 0 1-4.436 3.327h45.374c1.001 0 1.974-.324 2.775-.925s1.384-1.444 1.664-2.405l7.458-25.569c.117-.402.139-.825.064-1.237s-.245-.8-.496-1.135-.577-.607-.951-.794-.787-.285-1.206-.285z" fill="#dbe8f5"></path></svg>
                                <h3>No Portfolios</h3>
                                <p>You don’t have any portfolio available on your profile</p>
                            </div>
                        @endif
                    @else
                        <div class="nodata-section">
                            <svg xmlns="http://www.w3.org/2000/svg" width="62" height="49" fill="none"><path d="M59.306 16.174h-5.391v-5.391a4.04 4.04 0 0 0-1.183-2.861 4.04 4.04 0 0 0-2.861-1.183H29.316a4.04 4.04 0 0 1-3.14-1.496l-2.642-3.248A5.37 5.37 0 0 0 21.67.524 5.37 5.37 0 0 0 19.355 0H4.044a4.04 4.04 0 0 0-1.548.306A4.04 4.04 0 0 0 .306 2.495 4.04 4.04 0 0 0 0 4.044V43.9a4.54 4.54 0 0 0 .35 1.769 4.54 4.54 0 0 0 1.011 1.493 4.54 4.54 0 0 0 3.262 1.361h45.369a4.64 4.64 0 0 0 4.448-3.329l7.454-25.569a2.7 2.7 0 0 0-.434-2.371 2.7 2.7 0 0 0-2.154-1.08z" fill="#7f8ba5"></path><path d="M59.306 16.174H20.991c-1 0-1.974.325-2.774.925s-1.384 1.444-1.664 2.404L9.059 45.195a4.62 4.62 0 0 1-4.436 3.327h45.374c1.001 0 1.974-.324 2.775-.925s1.384-1.444 1.664-2.405l7.458-25.569c.117-.402.139-.825.064-1.237s-.245-.8-.496-1.135-.577-.607-.951-.794-.787-.285-1.206-.285z" fill="#dbe8f5"></path></svg>
                            <h3>No Portfolios</h3>
                            <p>You don’t have any portfolio available on your profile</p>
                        </div>
                    @endif
                </div>
            </section>
        </div>
        <div class="firm-location-tab">
            <div class="firm-services">
                @if(!empty($company->hourly_rate))
                    <div class="firm-pricing custom_tooltip" data-content="<i>Hourly Rate</i>" data-tooltip-position=".icon-wrapper">
                        <div class="icon-wrapper"><i class="price-icon"></i></div>
                        <span>{!! ($company->hourly_rate !== 'NA') ? $company->hourly_rate . '/hr' : $company->hourly_rate !!}</span>
                    </div>
                @endif
                @if(!empty($company->total_employees))
                    <div class="firm-employees custom_tooltip" data-content="<i>Employees</i>" data-tooltip-position=".icon-wrapper">
                        <div class="icon-wrapper"><i class="employee-icon"></i></div>
                        <span>{{ $company->total_employees }}</span>
                    </div>
                @endif
                @if(!empty($company->founded_year))
                    <div class="firm-founded custom_tooltip" data-content="<i>Founded</i>" data-tooltip-position=".icon-wrapper">
                        <div class="icon-wrapper"><i class="founded-icon"></i></div>
                        <span>{{ $company->founded_year }}</span>
                    </div>
                @endif
            </div>
            @if(!$locations->isEmpty())
                <div class="profile-locations short">
                    <div class="location-header">
                        <div class="location-title">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="15">
                                <path d="M11.591 5.795C11.591 2.585 9.006 0 5.795 0S0 2.585 0 5.795 5.795 15 5.795 15s5.795-5.994 5.795-9.205zm-8.494-.114a2.72 2.72 0 0 1 2.699-2.699 2.7 2.7 0 0 1 2.699 2.699 2.7 2.7 0 0 1-2.699 2.699 2.72 2.72 0 0 1-2.699-2.699z" fill="#ff7042"></path>
                            </svg>
                            Locations
                        </div>
                        @if($locations->count() > 1)
                            <button type="button" class="show-all-location">Show All</button>
                            <button type="button" class="show-less-location">Show Less</button>
                        @endif
                    </div>
                    <div class="location-section">
                        @foreach($locations as $location)
                            <div class="profile-location">
                                <div class="profile-location-country">
                                    <img src="https://assets.goodfirms.co/countires/{{ $location->country_name }}.svg" alt="{{ country_code_to_country($location->country_name) }}">{{ country_code_to_country($location->country_name) }}
                                </div>
                                <div class="profile-location-address">
                                    <span>{{ $location->street }}</span>,
                                    @if(!empty($location->town->city))
                                        <span>{{ $location->town->city }}</span>,
                                    @endif
                                    @if(!empty($location->province->state))
                                        <span>{{ $location->province->state }}</span>
                                    @endif
                                    @if($location->postal_code)
                                        <span>{{ $location->postal_code }}</span>
                                    @endif
                                </div>
                                @if($location->phone)
                                    <div class="entity-telephone">{{ $location->phone }}</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
