<div class="firm-layer">
    <div class="firm-layer-weblinks">
        <button type="button" class="model-close"><svg xmlns="http://www.w3.org/2000/svg" width="10" height="11" fill="none"><path d="M7.477 2.428l-.952-.952-4 4 4 4 .952-.952-3.048-3.048 3.048-3.048z" fill="#000000"/></svg> Back to company listing</button>
        <div class="firm-layer-header-right">
            <a href="{{ route('company.profile', ['slug' => $company->slug]) }}" class="transBG-link" target="_blank">View Profile</a>
            <a href="{{ ($company->sponsor_type > 0 && (!empty($company->website) && empty(parse_url($company->website, PHP_URL_QUERY)))) ? $company->website . '?utm_source=GoodFirms&utm_medium=referral' : $company->website }}" class="visit-website blue-link" target="_blank" rel="nofollow">Visit Website</a>
        </div>
    </div>
    <div class="firm-layer-header">
        <a class="{!! ($company->sponsor_type > 0) ? 'profile-logo visit-website' : 'profile-logo visit-profile' !!}" href="{{ ($company->sponsor_type > 0) ? (!empty($company->website) && empty(parse_url($company->website, PHP_URL_QUERY))) ? $company->website . '?utm_source=GoodFirms&utm_medium=referral' : $company->website : route('company.profile', ['slug' => $company->slug]) }}" target="_blank" {!! ($company->sponsor_type > 0) ? 'rel="nofollow"' : '' !!}>
            <img alt="{{ $company->company_name }}" src="{{ $company->company_pic }}" width="65" height="65">
        </a>
        <h3 class="{{ ($company->total_reviews > 0) ? '' : 'firm-layer-name-center' }}">
            <a class="{!! ($company->sponsor_type > 0) ? 'visit-website' : 'visit-profile' !!}" href="{{ ($company->sponsor_type > 0) ? (!empty($company->website) && empty(parse_url($company->website, PHP_URL_QUERY))) ? $company->website . '?utm_source=GoodFirms&utm_medium=referral' : $company->website : route('company.profile', ['slug' => $company->slug]) }}" target="_blank" {!! ($company->sponsor_type > 0) ? 'rel="nofollow"' : '' !!}>{{ $company->company_name }}</a>
        </h3>

        @if ($company->total_reviews > 0)
            <div class="firm-rating">
                <span class="rating-number">{{ number_format(!is_null($company->average_review) ? $company->final_average_rating : 0, 1, '.', '') }}</span>
                <span class="rating-star-container-base"><span class="rating-star-container"  style="width:{{ (number_format(!is_null($company->average_review) ? $company->final_average_rating : 0, 1, '.', '') * 100) / 5 }}%"></span></span>
                <a href="{{ route('company.profile', ['slug' => $company->slug]) }}#reviews" target="_blank" title="Review count of {{ $company->company_name }}" class="visit-profile">({{ $company->total_reviews }} {{ \Illuminate\Support\Str::plural('Review', $company->total_reviews) }})</a><span class="bar"></span>
            </div><span class="verified-tag">Verified</span>@endif
    </div>
    <div class="firm-layer-tab">
        <div class="firm-layer-nav-tabs-wrapper">
            <button type="button" class="tab-left tab-controls"><svg xmlns="http://www.w3.org/2000/svg" width="8" height="14" fill="none"><path d="M7.922 2.124L6.399.602l-6.4 6.4 6.4 6.4 1.523-1.523-4.877-4.877 4.877-4.877z" fill="#3a7af3"/></svg></button>
            <ul class="firm-layer-nav-tabs">
            <li class="service-tab active tab">
                <button class="tabLinks" data-tab="service">Services</button>
            </li>
            @if($reviews->count())
            <li class="reviews-tab tab">
                <button class="tabLinks" data-tab="reviews">Review Analytics</button>
            </li>
            @endif
            @if(isset($companyPortfolio) && $companyPortfolio->isNotEmpty())
            <li class="project-tab tab">
                <button class="tabLinks" data-tab="project">Project Analytics</button>
            </li>
            <li class="portfolio-tab tab">
                <button class="tabLinks" data-tab="portfolio">Portfolios</button>
            </li>
            @endif
            <li class="overview-tab tab">
                <button class="tabLinks" data-tab="overview">Overview</button>
            </li>
        </ul>
            <button type="button" class="tab-right tab-controls"><svg xmlns="http://www.w3.org/2000/svg" width="8" height="14" fill="none"><path d="M.078 11.876l1.523 1.523 6.4-6.4-6.4-6.4L.078 2.121l4.877 4.877-4.877 4.877z" fill="#3a7af3"/></svg></button>
        </div>

        <section id="service" class="active firm-layer-section service-wrapper">
            <div class="section-description">Service Focus of Wheeler and Morris Business Management Consulting</div>
            <div class="service-list-graph-wrapper">
                <div class="service-list-wrapper">
                    <button type="button" class="service-selection-btn"><span class="selection-label">Mobile App Development</span><svg xmlns="http://www.w3.org/2000/svg" width="10" height="11" fill="none"><path d="M1.928 3.023l-.952.952 4 4 4-4-.952-.952-3.048 3.048-3.048-3.048z" fill="#3a7af3"/></svg></button>
                    <div class="services-list-scroll">
                        <ul class="services-list">
                            @php
                                $index = 0;
                            @endphp
                            @foreach($serviceFoci as $serviceFocus)
                                <li><button type="button" data-target="categoryChart{{ $serviceFocus->category->id }}" class="{{ $index==0?'active':''}} service-tab-btn ">{{ $serviceFocus->category->name }}</button></li>
                                @php
                                    $index++;
                                @endphp
                            @endforeach
                        </ul>
                    </div>
                </div>
                <div class="focus-list-wrapper">
                    @php
                        $index = 0;
                        $focusLists = json_decode($categoryFocus,true);
                    @endphp
                    @foreach($serviceFoci as $serviceFocus)
                        <div class="focus-graph-wrapper {{ $index==0?'active':''}}">
                            <h4>Focus of {{ $serviceFocus->category->name }}</h4>
                            <div class="focus-graph-container">
                                <div class="focus-graph" id="categoryChart{{ $serviceFocus->category->id }}" style="width:455px;margin:0">
                                    <div class="no-focus-data">
                                        <p>{{ $company->company_name }} is specialised in {{ $serviceFocus->category->name }} services and have proven track record for the same.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @php
                            $index++;
                        @endphp
                    @endforeach
                </div>
            </div>


            @if(!$companyClient->isEmpty() || !$companyIndustries->isEmpty())
                @php
                    $bothGraphAvail = '';
                    if((!$companyClient->isEmpty() && $companyIndustries->isEmpty()) || ($companyClient->isEmpty() && !$companyIndustries->isEmpty()))
                        $bothGraphAvail = 'single';
                @endphp

                <div class="industry-client-graph-wrapper {{$bothGraphAvail}}">
                    @if(!$companyIndustries->isEmpty())
                        <div class="single-graph-wrapper">
                            <h4>Industry Focus of {{ $company->company_name }}</h4>
                            <div id="industry-focus-chart-container" >

                            </div>
                        </div>
                    @endif

                    @if(!$companyClient->isEmpty())
                        <div class="single-graph-wrapper">
                            <h4>Client Focus of {{ $company->company_name }}</h4>
                            <div id="client-focus-chart-container">

                            </div>
                        </div>
                    @endif

                    @if($bothGraphAvail == 'single')
                        <div class="no-focus-data">
                            <p>{{ $company->company_name }} is specialised in {{ $serviceFocus->category->name }} services and have proven track record for the same.</p>
                        </div>
                    @endif
                </div>
            @else
                <div class="industry-client-graph-wrapper">
                    <div class="no-focus-data">
                        <p>{{ $company->company_name }} is specialised in {{ $serviceFocus->category->name }} services and have proven track record for the same.</p>
                    </div>
                </div>
            @endif
        </section>
        @if($reviews->count())
            <section id="reviews" class="firm-layer-section all-reviews-wrapper">
                <div class="section-description">{{ $company->company_name }} has {{ $company->total_reviews==1?$company->total_reviews.' review' : $company->total_reviews.' reviews' }}  and {{ number_format(!is_null($company->average_review) ? $company->final_average_rating : 0, 1, '.', '') }} ratings</div>
                @if($reviews->count()>=3)
                    <div class="user-says-container">
                        <h5>What User‘s Say</h5>
                        <div class="user-says-wrapper">
                            @foreach($reviews as $review)
                                <div class="user-conclusion-wrapper">
                                    <div class="quote">"{!! $review->conclusion !!}"</div>
                                    <div class="user-information">
                                        <div class="reviewer-image">
                                            @if( $review->hidden_identity <= 2 )
                                                <img alt="{{ $review->client_name ?? "" }}" src="{{ $review->client_img }}" onerror="this.src='https://assets.goodfirms.co/assets/img/default-reviewer.svg';">
                                            @else
                                                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="12" fill="none"><path opacity=".5" d="M7.001 7.095c-.64 0-.949.357-2 .357s-1.358-.357-2-.357a3 3 0 0 0-3 3v.572a1.07 1.07 0 0 0 1.072 1.072h7.857a1.07 1.07 0 0 0 1.072-1.072v-.572a3 3 0 0 0-3-3zm1.928 3.572H1.072v-.572A1.93 1.93 0 0 1 3 8.166c.326 0 .855.357 2 .357 1.154 0 1.672-.357 2-.357a1.93 1.93 0 0 1 1.928 1.928v.572zM5 6.738c.852-.001 1.669-.34 2.272-.942a3.22 3.22 0 0 0 .942-2.272A3.22 3.22 0 0 0 5 .309a3.22 3.22 0 0 0-2.272.942c-.603.603-.942 1.42-.942 2.272s.34 1.669.942 2.272 1.42.942 2.272.942zM5 1.38c1.18 0 2.143.962 2.143 2.143S6.181 5.666 5 5.666s-2.143-.962-2.143-2.143S3.82 1.38 5 1.38z" fill="#7f8ba5"/></svg>
                                            @endif
                                        </div>
                                        @switch($review->hidden_identity)
                                            @case(0)
                                            @case(1)
                                                <div class="user-name">{{ $review->client_name }} {{ !empty($review->position) ? ', ' . $review->position : '' }}{{ !empty($review->client_company_name) ? ' at ' . $review->client_company_name : '' }} <span class="custom_tooltip" data-content="<i>Verified</i>"><i class="icon-verified"></i></span></div>
                                                @break
                                            @case(2)
                                                <div class="user-name">{{ $review->client_name }} <span class="custom_tooltip" data-content="<i>Verified</i>"><i class="icon-verified"></i></span></div>
                                                @break
                                            @case(3)
                                                <div class="user-name">{{ !empty($review->position) ? $review->position : '' }}{{ !empty($review->client_company_name) ? ' at ' . $review->client_company_name : '' }} <span class="custom_tooltip" data-content="<i>Verified</i>"><i class="icon-verified"></i></span></div>
                                                @break
                                            @case(4)
                                                <div class="user-name">Anonymous <span class="custom_tooltip" data-content="<i>Verified</i>"><i class="icon-verified"></i></span></div>
                                                @break
                                            @default
                                                <div class="user-name">Anonymous <span class="custom_tooltip" data-content="<i>Verified</i>"><i class="icon-verified"></i></span></div>
                                                @break
                                        @endswitch
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="ratings-breakdown-container">
                        <h5>Ratings Breakdown</h5>
                        <div class="ratings-breakdown-wrapper">
                            <div class="quality-rating breakdown-wrapper">
                                <div>{{ number_format($ratingBreakdown['qualityRating'], 1, '.', '') }}% - Quality</div>
                                <div class="breakdown-chart"><span class="breakdown-percentage" style="width:{{ number_format($ratingBreakdown['qualityRating'], 1, '.', '') }}%"></span></div>
                                <p>The challenge was to create an infrastructure of public and dedicated nodes, as well as develop a conductor for the data.</p>
                            </div>
                            <div class="schedule-rating breakdown-wrapper">
                                <div>{{ number_format($ratingBreakdown['timingRating'], 1, '.', '') }}% - Schedule & Timing</div>
                                <div class="breakdown-chart"><span class="breakdown-percentage" style="width:{{ number_format($ratingBreakdown['timingRating'], 1, '.', '') }}%"></span></div>
                                <p>All agreed together with the team. We used Telegram and meetings in Zoom for communication.</p>
                            </div>
                            <div class="communication-rating breakdown-wrapper">
                                <div>{{ number_format($ratingBreakdown['communicationRating'], 1, '.', '') }}% - Communication</div>
                                <div class="breakdown-chart"><span class="breakdown-percentage" style="width:{{ number_format($ratingBreakdown['communicationRating'], 1, '.', '') }}%"></span></div>
                                <p>The team has excellent knowledge and vast experience in blockchain development, which was a pleasant surprise.</p>
                            </div>
                            <div class="overall-rating breakdown-wrapper">
                                <div>{{ number_format($ratingBreakdown['overallsRating'], 1, '.', '') }}% - Overall Rating</div>
                                <div class="breakdown-chart"><span class="breakdown-percentage" style="width:{{ number_format($ratingBreakdown['overallsRating'], 1, '.', '') }}%"></span></div>
                                <p>The guys are very professional and talented, and every stage of development is thought to the smallest detail.</p>
                            </div>
                        </div>
                    </div>
                    <div class="strength-weakness-reviews-container">
                        <div class="strength-containers">
                            <h5>What User’s Like The Most</h5>
                            <ul class="strength-weakness-wrapper">
                                @php $count = 1; @endphp
                                @foreach($strengthWeaknessReviews as $review)
                                    @if($review->strength)
                                        @if($count >= 4)
                                            @break
                                        @endif
                                    <li>
                                        @if(json_decode($review->strength,true) && is_array(json_decode($review->strength,true)))
                                            @foreach(json_decode($review->strength,true) as $strength)
                                                {{ strip_tags($strength) }}
                                            @endforeach
                                        @else
                                            {{ strip_tags($review->strength) }}
                                        @endif
                                    </li>
                                            @php $count++; @endphp
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                        <div class="weakness-containers">
                            <h5>What User’s Like The Least</h5>
                            <ul class="strength-weakness-wrapper">
                                @php $count = 1; @endphp
                                @foreach($strengthWeaknessReviews as $review)
                                    @if($review->weakness)
                                        @if($count >= 4)
                                            @break
                                        @endif
                                        <li>
                                            @if(json_decode($review->weakness,true) && is_array(json_decode($review->strength,true)))
                                                @foreach(json_decode($review->weakness,true) as $weakness)
                                                    {{ strip_tags($weakness) }}
                                                @endforeach
                                            @else
                                                {{ strip_tags($review->weakness) }}
                                            @endif
                                        </li>
                                        @php $count++; @endphp
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif
                <div class="all-reviews-container">
                    <h5>Detailed Reviews of {{ $company->company_name }}</h5>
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
                    <a href="{{ route('company.profile', ['slug' => $company->slug]) }}#reviews" target="_blank" class="btn-link show-full-profile">{{ $company->total_reviews > 5? 'View more reviews' : 'View more'}}</a>
                </div>
            </section>
        @endif
        @if(isset($companyPortfolio) && $companyPortfolio->isNotEmpty())
            <section id="project" class="firm-layer-section project-wrapper">
            <div class="section-description">{{ $company->company_name }} has {{$companyPortfolio->count()}} project submitted.</div>
            <div class="project-time-line-wrapper">
                <div class="project-chart-container">
                    <h5>Project Industry</h5>
                    <div id="project-industry-chart-container"></div>
                    <div class="project-wrapper-description">"I was pleasantly surprised by their work style. Nowadays it's rare to meet such competent and pleasant specialists in terms."</div>
                </div>
                <div class="project-chart-container">
                    <h5>Project Cost</h5>
                    <div id="project-cost-chart-container"></div>
                    <div class="project-wrapper-description">"I was pleasantly surprised by their work style. Nowadays it's rare to meet such competent and pleasant specialists in terms."</div>
                </div>
                <div class="project-chart-container">
                    <h5>Project Timeline</h5>
                    <div id="project-timeline-chart-container"></div>
                    <div class="project-wrapper-description">"I was pleasantly surprised by their work style. Nowadays it's rare to meet such competent and pleasant specialists in terms."</div>
                </div>
            </div>
            <span class="product-info-note"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none"><path d="M.5 7a6.5 6.5 0 1 1 13 0 6.5 6.5 0 1 1-13 0z" stroke="#7f8ba5"/><path d="M7 3.5c.483 0 .875.392.875.875S7.483 5.25 7 5.25s-.875-.391-.875-.875S6.516 3.5 7 3.5zm1.094 7H7 5.906c-.361 0-.656-.293-.656-.656s.294-.656.656-.656h.438v-1.75h-.219c-.362 0-.656-.294-.656-.656a.66.66 0 0 1 .656-.656H7c.362 0 .656.294.656.656v2.406h.438c.362 0 .656.294.656.656s-.293.656-.656.656z" fill="#7f8ba5"/></svg>This information is based on data submitted on GoodFirms.</span>
        </section>
            <section id="portfolio" class="firm-layer-section portfolio-wrapper">
                <div class="section-description">
                    @if(isset($keyClients) && $keyClients->isNotEmpty())
                        {{ $company->company_name }} has  {{$keyClients->count()}} key clients and {{$companyPortfolio->count()}} portfolios
                    @else
                        {{ $company->company_name }} has {{$companyPortfolio->count()}} portfolios
                    @endif
                </div>

                @if(isset($keyClients) && $keyClients->isNotEmpty())
                    <div class="key-client-list-section">
                        <h5>Key Clients</h5>
                        <ul>
                            @foreach($keyClients as $keyClient)
                                <li>{{ $keyClient }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="portfolio-list short">
                    <h5>Porffolios</h5>
                    <div class="portfolio-cards-section">
                        @foreach($companyPortfolio->take(12) as $key => $portfolio)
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
                    @if($companyPortfolio->count() > 12)
                        <a href="{{ route('company.profile', ['slug' => $company->slug]) }}#portfolio" target="_blank" class="btn-link show-full-profile">Show all portfolios</a>
                    @endif
                </div>
            </section>
        @endif
        <section id="overview" class="firm-layer-section overview-wrapper">
            <div class="profile-summary">
                {!! $company->company_summary !!}
                @if((strlen(strip_tags( $company->company_summary )) > 480))
                    <a class="profile-link" href="{{ route('company.profile', ['slug' => $company->slug]) }}" target="_blank" title="read more about {{ $company->company_name }}">Read more</a>
                @endif
            </div>
            <div class="firm-layer-services">
                @if(!empty($company->hourly_rate))
                    <div class="firm-pricing custom_tooltip" data-content="<i>Hourly Rate</i>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none"><path d="M9 0l.28.005A9.01 9.01 0 0 1 18 9a9.01 9.01 0 0 1-9 9 9.01 9.01 0 0 1-9-9 9.01 9.01 0 0 1 2.64-6.36A9.01 9.01 0 0 1 9 0zm0 1.126l-.27.005C4.512 1.272 1.126 4.748 1.126 9a7.89 7.89 0 0 0 7.876 7.876c4.343 0 7.876-3.533 7.876-7.874A7.89 7.89 0 0 0 9 1.126zM8.992 3.6a.4.4 0 0 1 .4.4v.43c1.229.104 2.116.756 2.404 1.716a.48.48 0 0 1-.073.426.48.48 0 0 1-.386.194h-.049c-.217 0-.401-.148-.463-.356-.17-.563-.702-.967-1.433-1.057v2.915l.512.125c1.472.394 2.146 1.121 2.146 2.312 0 1.412-.978 2.306-2.658 2.443v.406a.4.4 0 0 1-.4.4.4.4 0 0 1-.4-.4v-.4c-1.324-.097-2.267-.743-2.568-1.698a.52.52 0 0 1 .494-.674c.228 0 .424.15.496.366.198.593.758.982 1.577 1.081V9.131L8.114 9C6.833 8.66 6.13 7.873 6.13 6.776c0-1.3.942-2.194 2.461-2.342v-.436a.4.4 0 0 1 .4-.4l.001.001zm.4 5.692v2.957c1.037-.054 1.627-.584 1.627-1.46 0-.793-.506-1.258-1.627-1.496zm-.799-3.94c-.834.048-1.436.62-1.436 1.364 0 .703.494 1.18 1.436 1.376V5.352z" fill="#7f8ba5"/></svg>
                        <span>{!! ($company->hourly_rate !== 'NA') ? $company->hourly_rate . '/hr' : $company->hourly_rate !!}</span>
                    </div>
                @endif
                @if(!empty($company->total_employees))
                    <div class="firm-employees custom_tooltip" data-content="<i>Employees</i>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="15" fill="none"><path d="M9.72 9.175H3.945c-.934.001-1.83.372-2.49 1.033S.423 11.764.422 12.698v1.444c0 .168.067.33.186.449s.281.186.449.186h11.551c.168 0 .33-.067.449-.186s.186-.281.186-.449v-1.444c-.001-.934-.372-1.829-1.033-2.49s-1.556-1.032-2.49-1.033zm0 1.271l.161.005c.568.041 1.099.296 1.487.713s.604.965.604 1.534v.808H1.692v-.808c.001-.597.238-1.169.661-1.591s.995-.66 1.592-.661H9.72zM6.833.512c-.934.001-1.83.372-2.49 1.033S3.311 3.1 3.31 4.034s.372 1.83 1.033 2.49 1.556 1.032 2.49 1.033 1.83-.372 2.49-1.033 1.032-1.556 1.033-2.49-.372-1.83-1.033-2.49S7.767.513 6.833.512zm0 1.271c.597.001 1.169.238 1.592.661s.66.995.661 1.592-.238 1.169-.661 1.592-.995.66-1.592.661-1.169-.238-1.592-.661-.66-.995-.661-1.592.238-1.169.661-1.592.995-.66 1.592-.661zm7.326 7.962c.021-.081.057-.157.107-.223s.113-.123.185-.165.151-.07.234-.082.167-.007.248.014c.756.196 1.425.637 1.903 1.254s.738 1.375.739 2.156v1.444c0 .168-.067.33-.186.449s-.281.186-.449.186-.33-.067-.449-.186-.186-.281-.186-.449v-1.443c-.001-1.026-.696-1.923-1.689-2.179-.081-.021-.157-.057-.223-.108s-.123-.113-.165-.185-.07-.151-.082-.234-.007-.167.014-.248v-.001zm-2.889-8.661c.042-.163.147-.303.292-.389s.318-.11.481-.069c.756.196 1.426.637 1.904 1.255s.737 1.377.737 2.158-.259 1.54-.737 2.158-1.148 1.059-1.904 1.255c-.162.037-.331.009-.473-.077s-.244-.224-.285-.385-.018-.331.065-.474.218-.249.377-.295c.996-.255 1.694-1.153 1.694-2.182a2.25 2.25 0 0 0-1.694-2.182c-.163-.042-.303-.147-.389-.292s-.111-.318-.069-.481v-.001z" fill="#7f8ba5"/></svg>
                        <span>{{ $company->total_employees }}</span>
                    </div>
                @endif
                @if(!empty($company->founded_year))
                    <div class="firm-founded custom_tooltip" data-content="<i>Founded</i>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none"><path d="M11.25 0a.47.47 0 0 1 .469.469v.938h2.032A1.25 1.25 0 0 1 15 2.656V13.75A1.25 1.25 0 0 1 13.75 15H1.25A1.25 1.25 0 0 1 0 13.75V2.656a1.25 1.25 0 0 1 1.25-1.25h2.031V.469A.47.47 0 0 1 3.75 0a.47.47 0 0 1 .469.469v.938h2.813V.469a.47.47 0 0 1 .137-.331A.47.47 0 0 1 7.5 0a.47.47 0 0 1 .469.469v.938h2.813V.469a.47.47 0 0 1 .137-.331A.47.47 0 0 1 11.25 0zM3.281 2.344H1.25c-.173 0-.313.14-.313.312V13.75c0 .172.14.313.313.313h12.5c.172 0 .312-.14.312-.313V2.656c0-.172-.14-.312-.312-.312h-2.032v.938a.47.47 0 0 1-.469.469.47.47 0 0 1-.469-.469v-.937H7.969v.938a.47.47 0 0 1-.469.469.47.47 0 0 1-.469-.469v-.937H4.219v.938a.47.47 0 0 1-.469.469.47.47 0 0 1-.469-.469v-.937-.003zm1.875 7.969v1.406H3.281v-1.406h1.875zm3.281 0v1.406H6.563v-1.406h1.874zm3.281 0v1.406H9.844v-1.406h1.874zM5.156 7.969v1.406H3.281V7.969h1.875zm3.281 0v1.406H6.563V7.969h1.874zm3.281 0v1.406H9.844V7.969h1.874zM5.156 5.625v1.406H3.281V5.625h1.875zm3.281 0v1.406H6.563V5.625h1.874zm3.281 0v1.406H9.844V5.625h1.874z" fill="#7f8ba5"/></svg>
                        <span>{{ $company->founded_year }}</span>
                    </div>
                @endif
            </div>
            <div class="firm-layer-top-rating">
               <h5>Top ratings</h5>
                <div class="top-rating-wrapper">
                    <a class="rating-link" href="http://goodfirms.local/ecommerce-development-companies">
                        Top Web Development Companies in New York in 2024
                    </a>
                    <a class="rating-link" href="http://goodfirms.local/ecommerce-development-companies">
                        Top E-commerce Development Companies in United State in 2024
                    </a>
                    <a class="rating-link" href="http://goodfirms.local/ecommerce-development-companies">
                        Top Mobile App Development Companies in 2024
                    </a>
                    <a class="rating-link" href="http://goodfirms.local/ecommerce-development-companies">
                        Top Custom Software Development Companies in 2024
                    </a>
                    <a class="rating-link" href="http://goodfirms.local/ecommerce-development-companies">
                        Top Web Development Companies in New York in 2024
                    </a>
                    <a class="rating-link" href="http://goodfirms.local/ecommerce-development-companies">
                        Top Web Development Companies in New York in 2024
                    </a>
                    <a class="rating-link" href="http://goodfirms.local/ecommerce-development-companies">
                        Top Web Development Companies in New York in 2024
                    </a>
                </div>
            </div>
            <div class="firm-location-tab">
                @if(!$locations->isEmpty())
                    <div class="profile-locations">
                        <div class="location-header">
                            <div class="location-title">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="15">
                                    <path d="M11.591 5.795C11.591 2.585 9.006 0 5.795 0S0 2.585 0 5.795 5.795 15 5.795 15s5.795-5.994 5.795-9.205zm-8.494-.114a2.72 2.72 0 0 1 2.699-2.699 2.7 2.7 0 0 1 2.699 2.699 2.7 2.7 0 0 1-2.699 2.699 2.72 2.72 0 0 1-2.699-2.699z" fill="#ff7042"></path>
                                </svg>
                                Locations
                            </div>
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
                                <div class="profile-location">
                                    <div class="profile-location-country">
                                        <img src="https://assets.goodfirms.co/countires/in.svg" alt="India">India
                                    </div>
                                    <div class="profile-location-address">
                                        <span>404, Global Foyer (4th Floor),  Sector 43, Golf Course Road,  Gurugram, Haryana </span>,
                                        <span>Gurugram</span>,
                                        <span>Haryana</span>
                                        <span>122002</span>
                                    </div>
                                    <div class="entity-telephone">+91-124-4424654 / 55</div>
                                </div>
                        </div>
                    </div>
                @endif
            </div>
            <div class="firm-layer-certificate">
                <h5>Certifications</h5>
                <div class="certifications-section">
                    <div class="entity-certificate">
                        <img alt="ISO 9001:2015" class="entity-certificate-img" data-src="http://assets.goodfirms.co/certificates/iso_9001_2015.jpg" src="http://assets.goodfirms.co/certificates/iso_9001_2015.jpg">
                    </div>
                    <div class="entity-certificate">
                        <img alt="ISO 27001" class="entity-certificate-img" data-src="http://assets.goodfirms.co/certificates/iso_27001.jpg" src="http://assets.goodfirms.co/certificates/iso_27001.jpg">
                    </div>
                    <div class="entity-certificate">
                        <img alt="CMMI Level 3" class="entity-certificate-img" data-src="http://assets.goodfirms.co/certificates/cmmi_level_3.jpg" src="http://assets.goodfirms.co/certificates/cmmi_level_3.jpg">
                    </div>
                    <div class="entity-certificate">
                        <img alt="Great Place To Work" class="entity-certificate-img" data-src="http://assets.goodfirms.co/certificates/great-place-to-work.png" src="http://assets.goodfirms.co/certificates/great-place-to-work.png">
                    </div>
                </div>
            </div>
            <div class="firm-layer-social-profile">
                @if($company->linkedin)
                    <a href="{{ $company->linkedin }}" class="custom_tooltip" data-content="<i>Linkedin</i>" rel="nofollow">

                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none"><path fill-rule="evenodd" d="M7.195 5.466a1.7 1.7 0 0 0-.486-1.207 1.7 1.7 0 0 0-1.198-.51 1.72 1.72 0 0 0-1.717 1.692 1.71 1.71 0 0 0 1.672 1.71c.964.007 1.723-.733 1.729-1.685zm-.383 6.609l-.001-3.69c0-.368-.138-.503-.508-.505a262.24 262.24 0 0 0-1.621 0c-.35.001-.502.152-.502.497v7.36c0 .35.162.511.514.512h1.562c.421 0 .556-.136.556-.564v-3.612m3.866-3.203c-.017-.04-.026-.052-.026-.064l-.005-.488c-.009-.307-.14-.436-.446-.437H8.482c-.336.001-.473.136-.473.473v7.419c0 .327.15.473.481.474h1.621c.405 0 .527-.12.527-.519l.003-3.788c.003-.482.108-.943.382-1.35.302-.448.734-.618 1.264-.569.547.05.926.339 1.062.859a5.35 5.35 0 0 1 .158 1.249l.006 3.651c0 .323.139.461.465.462h1.758c.331-.001.479-.147.478-.477l-.01-4.1c-.005-.624-.052-1.247-.225-1.853-.298-1.046-.924-1.765-2.026-1.983a4.18 4.18 0 0 0-1.875.049 2.33 2.33 0 0 0-1.291.857l-.109.135zM0 17.656V2.343c.012-.022.031-.042.035-.065C.307.891 1.383.001 2.789 0h14.494a2.71 2.71 0 0 1 1.924.792 2.71 2.71 0 0 1 .796 1.922v14.569c0 1.167-.734 2.19-1.84 2.568-.177.06-.361.099-.542.148H2.383c-.036-.013-.072-.03-.109-.037-1.115-.22-1.834-.881-2.179-1.957L0 17.656z" fill="#0a66c2"/></svg>
                    </a>
                @endif
                @if($company->facebook)
                    <a href="{{ $company->facebook }}" class="custom_tooltip" data-content="<i>Facebook</i>" rel="nofollow">

                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none"><path fill-rule="evenodd" d="M0 17.423V2.58c.012-.03.031-.058.036-.089C.278 1.038 1.467.005 2.922.004h14.163a2.91 2.91 0 0 1 2.916 2.916l-.004 14.16c-.003 1.209-.595 2.092-1.671 2.632-.279.14-.6.195-.902.289h-5.079v-7.072h2.966l.587-3.522h-3.542V7.029h3.53V3.525c-1.245 0-2.477-.052-3.704.012-1.962.101-3.347 1.621-3.354 3.586v2.07.229H6.494v3.512H8.83v7.067H2.579c-.029-.012-.058-.03-.088-.036a2.84 2.84 0 0 1-2.217-1.677c-.127-.272-.184-.576-.273-.866" fill="#4267b2"/></svg>
                    </a>
                @endif
                @if($company->twitter)
                    <a href="{{ $company->twitter }}" class="custom_tooltip" data-content="<i>Twitter</i>" rel="nofollow">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none"><path fill-rule="evenodd" d="M17 0a3 3 0 0 1 3 3v14a3 3 0 0 1-3 3H3a3 3 0 0 1-3-3V3a3 3 0 0 1 3-3h14zm-5.858 9.193L15.609 4H14.55l-3.879 4.509L7.573 4H4l4.685 6.818L4 16.264h1.059l4.096-4.762 3.272 4.762H16l-4.859-7.071h.001zm-1.45 1.685l-.475-.679L5.44 4.797h1.626l3.048 4.36.475.679 3.962 5.667h-1.626l-3.233-4.625z" fill="#00174a"/></svg>
                    </a>
                @endif
            </div>
        </section>
    </div>
</div>
<script type="text/javascript">
    $(function () {
        let allCategoryFocy = JSON.parse('<?php echo $categoryFocus; ?>');
        function focusChart() {
            $.each(allCategoryFocy, function (categoryId, categoryFocus) {
                // let categoryFocusValue = Object.assign({}, categoryFocus);
                $('#categoryChart' + categoryId).highcharts({
                    chart: {
                        height: 310,
                        style: {
                            fontFamily: 'Roboto,sans-serif'
                        }
                    },
                    title: {
                        text: ''
                    },
                    tooltip: {
                        formatter: function () {
                            return '<b>' + this.point.name + '</b>';
                        }
                    },
                    plotOptions: {
                        pie: {
                            showInLegend: true,
                            allowPointSelect: true,
                            size: 230,
                            innerSize: '60%',
                            cursor: 'pointer',
                            data: categoryFocus,
                            borderWidth: 0,
                            borderRadius: 0
                        }
                    },
                    series: [{
                        type: 'pie',
                        dataLabels: {
                            enabled: false,
                        }
                    }],
                    legend: {
                        itemStyle: {
                            color: '#7F8BA5',
                            fontWeight: 'normal',
                            fontSize: '15px',
                            textOverflow: "unset",
                            lineHeight:22
                        },
                        width: 220,
                        x: -15,
                        layout: 'vertical',
                        verticalAlign: 'middle',
                        adjustChartSize: true,
                        align: 'left',
                        backgroundColor: '#fff',
                        itemMarginBottom: 10,
                        symbolHeight: 12,
                        symbolWidth: 12,
                        symbolRadius: 6,
                        maxHeight: 310,
                    },
                    credits: {
                        enabled: false
                    },
                    responsive: {
                        rules: [
                            {
                                condition: {
                                    maxWidth: 809
                                },
                                chartOptions: {
                                    legend: {
                                        x: -15,
                                        layout: 'vertical',
                                        verticalAlign: 'middle',
                                        adjustChartSize: true,
                                        align: 'left',
                                        maxHeight: 310,
                                        width: 300,
                                    },

                                }
                            },
                            {
                                condition: {
                                    maxWidth: 500
                                },
                                chartOptions: {
                                    legend: {
                                        width:250,
                                    },

                                }
                            },
                            {
                                condition: {
                                    maxWidth: 455
                                },
                                chartOptions: {
                                    legend: {
                                        width:200,
                                    },

                                }
                            },
                            {
                            condition: {
                                maxWidth: 454
                            },
                            chartOptions: {
                                chart: {
                                    height: 380,
                                },
                                legend: {
                                    align: 'center',
                                    verticalAlign: 'bottom',
                                    layout: 'horizontal',
                                    x: 0,
                                    maxHeight: 110,
                                    width: 300,
                                },
                            }
                        },
                            {
                                condition: {
                                    maxWidth: 310
                                },
                                chartOptions: {
                                    legend: {
                                        maxHeight: 110,
                                        width:250,
                                    },

                                }
                            }]
                    },
                });
            });
        }
        focusChart();
        window.addEventListener('resize', function(event) {
            focusChart();
        }, true);

        /* Client Chart Starts */
        $('#client-focus-chart-container').highcharts({
            chart: {
                height: 310,
                style: {
                    fontFamily: 'Roboto,sans-serif'
                }
            },
            title: {
                text: ''
            },
            tooltip: {
                formatter: function() {
                    return '<b>'+this.point.name+'</b>'  ;
                }
            },
            plotOptions: {
                pie: {
                    center: ['50%','100px'],
                    showInLegend: true,
                    allowPointSelect: true,
                    size: '230',
                    innerSize: '60%',
                    cursor: 'pointer',
                    data: <?php echo $companyClient ?>,
                    borderWidth: 0,
                    borderRadius:0
                }
            },
            series: [{
                type: 'pie',
                dataLabels: {
                    enabled: false,
                }
            }],
            legend: {
                itemStyle: {
                    color: '#7F8BA5',
                    fontWeight: 'normal',
                    fontSize:'15px',
                    borderRadius:5,
                    textOverflow: "unset",
                    lineHeight:22
                },
                itemMarginBottom: 10,
                maxHeight:110,
                symbolHeight: 12,
                symbolWidth: 12,
                symbolRadius: 6,
                width: 220,
            },
            credits: {
                enabled: false
            },
            responsive: {
                rules: [{
                    condition: {
                        maxWidth: 809
                    },
                    chartOptions: {
                        legend: {
                            x: -15,
                            layout: 'vertical',
                            verticalAlign: 'middle',
                            adjustChartSize: true,
                            align: 'left',
                            maxHeight: 310,
                            width: 300,
                        },

                    }
                },
                {
                    condition: {
                        maxWidth: 500
                    },
                    chartOptions: {
                        chart: {
                            height: 420,
                        },
                        legend: {
                            align: 'center',
                            verticalAlign: 'bottom',
                            layout: 'horizontal',
                            x: 0,
                            maxHeight: 150,
                            width:300,
                        },

                    }
                },
                    {
                        condition: {
                            maxWidth: 310
                        },
                        chartOptions: {
                            legend: {
                                maxHeight: 110,
                                width:250,
                            },

                        }
                    }]
            },
        });
        /* Client Chart Ends */
        /* Platform Chart Starts */
        $('#industry-focus-chart-container').highcharts({
            chart: {
                height: 310,
                style: {
                    fontFamily: 'Roboto,sans-serif'
                }
            },
            title: {
                text: ''
            },
            tooltip: {
                formatter: function() {
                    return '<b>'+this.point.name+'</b>'  ;
                }
            },
            plotOptions: {
                pie: {
                    center: ['50%','100px'],
                    showInLegend: true,
                    allowPointSelect: true,
                    size: '230',
                    innerSize: '60%',
                    cursor: 'pointer',
                    data: <?php echo $companyIndustries ?>,
                    borderWidth: 0,
                    borderRadius:0
                }
            },
            series: [{
                type: 'pie',
                dataLabels: {
                    enabled: false,
                }
            }],
            legend: {
                itemStyle: {
                    color: '#7F8BA5',
                    fontWeight: 'normal',
                    fontSize:'15px',
                    textOverflow: "unset",
                    lineHeight:22
                },
                symbolHeight: 12,
                symbolWidth: 12,
                symbolRadius: 6,
                maxHeight: 110,
                itemMarginBottom: 10,
                width: 220,
            },
            credits: {
                enabled: false
            },
            responsive: {
                rules: [{
                    condition: {
                        maxWidth: 809
                    },
                    chartOptions: {
                        legend: {
                            x: -15,
                            layout: 'vertical',
                            verticalAlign: 'middle',
                            adjustChartSize: true,
                            align: 'left',
                            maxHeight: 310,
                            width: 300,
                        },
                    }
                },
                    {
                        condition: {
                            maxWidth: 500
                        },
                        chartOptions: {
                            chart: {
                                height: 420,
                            },
                            legend: {
                                align: 'center',
                                verticalAlign: 'bottom',
                                layout: 'horizontal',
                                x: 0,
                                maxHeight: 150,
                                width:300,
                            },

                        }
                    },
                    {
                        condition: {
                            maxWidth: 310
                        },
                        chartOptions: {
                            legend: {
                                maxHeight: 110,
                                width:250,
                            },

                        }
                    }]
            },
         });
        /* Industry Chart Ends */
        let projectHeight = 0;
        let projectIndustry = '<?php echo count($projectAnalytics["industry"]) ?>';
        let projectIndustryLength = projectIndustry * 30;
        if(projectIndustry > 4)
            projectIndustryLength = 120

        let projectCost = '<?php echo count($projectAnalytics["cost"]) ?>';
        let projectCostLength = projectCost * 30;
        if(projectCost > 4)
            projectCostLength = 120

        let projectTimeLine = '<?php echo count($projectAnalytics["timeline"]) ?>';
        let projectTimeLineLength = projectTimeLine * 30;
        if(projectTimeLine > 4)
            projectTimeLineLength = 120

        if(projectTimeLineLength== 120 || projectIndustryLength==120 || projectCostLength==120)
            projectHeight = 120;
        else if((projectIndustryLength >= projectCostLength) && (projectIndustryLength>=projectTimeLineLength))
            projectHeight = projectIndustryLength;
        else if((projectCostLength>=projectIndustryLength) && (projectCostLength>=projectTimeLineLength))
            projectHeight = projectCostLength;
        else if((projectTimeLineLength>=projectIndustryLength) && (projectTimeLineLength>=projectCostLength))
            projectHeight = projectTimeLineLength;

        $('#project-industry-chart-container').highcharts({
            chart: {
                height: projectHeight + 300,
                style: {
                    fontFamily: 'Roboto,sans-serif'
                }
            },
            title: {
                text: ''
            },
            tooltip: {
                formatter: function() {
                    return '<b>'+this.point.name+'</b>'  ;
                }
            },
            plotOptions: {
                pie: {
                    center: ['50%','100px'],
                    showInLegend: true,
                    allowPointSelect: true,
                    size: '230',
                    innerSize: '60%',
                    cursor: 'pointer',
                    data: <?php echo json_encode($projectAnalytics['industry'],JSON_NUMERIC_CHECK) ?>,
                    borderWidth: 0,
                    borderRadius:0,
                }
            },
            series: [{
                type: 'pie',
                dataLabels: {
                    enabled: false,
                }
            }],
            legend: {
                itemStyle: {
                    color: '#7F8BA5',
                    fontWeight: 'normal',
                    fontSize:'15px',
                },
                symbolHeight: 12,
                symbolWidth: 12,
                symbolRadius: 6,
                maxHeight: 135,
                itemMarginBottom: 10,
            },
            credits: {
                enabled: false
            },
            responsive: {
                rules: [{
                    condition: {
                        maxWidth: 809
                    },
                    chartOptions: {
                        chart: {
                            height:'auto',
                        }
                    }
                }]
            },
        });
        $('#project-cost-chart-container').highcharts({
            chart: {
                height: projectHeight + 300,
                style: {
                    fontFamily: 'Roboto,sans-serif'
                }
            },
            title: {
                text: ''
            },
            tooltip: {
                formatter: function() {
                    return '<b>'+this.point.name+'</b>'  ;
                }
            },
            plotOptions: {
                pie: {
                    center: ['50%','100px'],
                    showInLegend: true,
                    allowPointSelect: true,
                    size: '230',
                    innerSize: '60%',
                    cursor: 'pointer',
                    data: <?php echo json_encode($projectAnalytics['cost'],JSON_NUMERIC_CHECK) ?>,
                    borderWidth: 0,
                    borderRadius:0,
                    marginBottom:'auto'
                }
            },
            series: [{
                type: 'pie',
                dataLabels: {
                    enabled: false,
                }
            }],
            legend: {
                itemStyle: {
                    color: '#7F8BA5',
                    fontWeight: 'normal',
                    fontSize:'15px',
                },
                symbolHeight: 12,
                symbolWidth: 12,
                symbolRadius: 6,
                maxHeight: 135,
                itemMarginBottom: 10,
            },
            credits: {
                enabled: false
            },
            responsive: {
                rules: [{
                    condition: {
                        maxWidth: 809
                    },
                    chartOptions: {
                        chart: {
                            height:'auto',
                        }
                    }
                }]
            },
        });
        $('#project-timeline-chart-container').highcharts({
            chart: {
                height: projectHeight + 300,
                style: {
                    fontFamily: 'Roboto,sans-serif'
                }
            },
            title: {
                text: ''
            },
            tooltip: {
                formatter: function() {
                    return '<b>'+this.point.name+'</b>'  ;
                }
            },
            plotOptions: {
                pie: {
                    center: ['50%','100px'],
                    showInLegend: true,
                    allowPointSelect: true,
                    size: '230',
                    innerSize: '60%',
                    cursor: 'pointer',
                    data: <?php echo json_encode($projectAnalytics['timeline'],JSON_NUMERIC_CHECK) ?>,
                    borderWidth: 0,
                    borderRadius:0
                }
            },
            series: [{
                type: 'pie',
                dataLabels: {
                    enabled: false,
                }
            }],
            legend: {
                itemStyle: {
                    color: '#7F8BA5',
                    fontWeight: 'normal',
                    fontSize:'15px',
                },
                symbolHeight: 12,
                symbolWidth: 12,
                symbolRadius: 6,
                maxHeight: 135,
                itemMarginBottom: 10,
            },
            credits: {
                enabled: false
            },
            responsive: {
                rules: [{
                    condition: {
                        maxWidth: 809
                    },
                    chartOptions: {
                        chart: {
                            height:'auto',
                        }
                    }
                }]
            },
        });
    });
</script>
