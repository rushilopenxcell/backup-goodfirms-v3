@if(isset($review))
    <div class="review-container" itemprop="review" itemscope="" itemtype="https://schema.org/Review" >
        <div class="review-header">
            <div class="reviewer-image">
                @if( $review->hidden_identity <= 2 )
                    <img alt="{{ $review->client_name ?? "" }}" data-src="{{ $review->client_img }}" class="lazy" onerror="this.src='https://assets.goodfirms.co/assets/img/default-reviewer.svg';">
                @else
                    <svg width="40px" height="40px" viewBox="0 0 40 40" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                        <path d="M23.33375,20.15875 C22.26625,20.15875 21.7525,20.75375 20,20.75375 C18.2475,20.75375 17.7375,20.15875 16.66625,20.15875 C13.9048263,20.15875 11.66625,22.3973263 11.66625,25.15875 L11.66625,26.11125 C11.6669394,27.0974829 12.4662671,27.8968106 13.4525,27.8975 L26.5475,27.8975 C27.5337329,27.8968106 28.3330606,27.0974829 28.33375,26.11125 L28.33375,25.15875 C28.33375,22.3973263 26.0951737,20.15875 23.33375,20.15875 L23.33375,20.15875 Z M26.5475,26.11125 L13.4525,26.11125 L13.4525,25.15875 C13.4525,23.3875 14.89625,21.945 16.66625,21.945 C17.21,21.945 18.09125,22.54 20,22.54 C21.92375,22.54 22.78625,21.945 23.33375,21.945 C25.105,21.945 26.5475,23.38875 26.5475,25.15875 L26.5475,26.11125 Z M20,19.56375 C22.957723,19.5609935 25.3547435,17.163973 25.3575,14.20625 C25.3547435,11.248527 22.957723,8.8515065 20,8.84875 C17.042277,8.8515065 14.6452565,11.248527 14.6425,14.20625 C14.6452565,17.163973 17.042277,19.5609935 20,19.56375 Z M20,10.635 C21.9675,10.635 23.57125,12.23875 23.57125,14.20625 C23.57125,16.17375 21.9675,17.7775 20,17.7775 C18.0325,17.7775 16.42875,16.17375 16.42875,14.20625 C16.42875,12.23875 18.0325,10.635 20,10.635 Z" id="Shape" fill="#7F8BA5" fill-rule="nonzero" opacity="0.5"></path>
                    </svg>
                @endif
            </div>
            <div class="reviewer-info" itemprop="author" itemscope itemtype="https://schema.org/Person">
                {{-- @if($review->position && $review->client_company_name && $review->client_company_name != 'Anonymous' && $review->position != 'Anonymous') --}}
                @switch($review->hidden_identity)
                    @case(0)
                    @case(1)
                        <div class="reviewer-name"><span itemprop="name">{{ $review->client_name }}</span>{{ !empty($review->position) ? ', ' . $review->position : '' }}{{ !empty($review->client_company_name) ? ' at ' . $review->client_company_name : '' }}</div>
                        @break
                    @case(2)
                        <div class="reviewer-name" itemprop="name">{{ $review->client_name }}</div>
                        @break
                    @case(3)
                        <div class="reviewer-name"><meta itemprop="name" content="Anonymous"/>{{ !empty($review->position) ? $review->position : '' }}{{ !empty($review->client_company_name) ? ' at ' . $review->client_company_name : '' }}</div>
                        @break
                    @case(4)
                        <div class="reviewer-name" itemprop="name">Anonymous</div>
                        @break
                    @default
                        <div class="reviewer-name" itemprop="name">Anonymous</div>
                        @break
                @endswitch

                <div class="review-date">{{ \Carbon\Carbon::parse($review->publish_date)->diffInYears() < 1 ? 'Posted ' . \Carbon\Carbon::parse($review->publish_date)->diffForHumans() : 'Posted on ' . \Carbon\Carbon::parse($review->publish_date)->format('M d, Y') }}</div>
            </div>
            <meta itemprop="datePublished" content="{{ \Carbon\Carbon::parse($review->publish_date)->format('d-m-Y') }}">
        </div>
        <h2 itemprop="name">{!! $review->conclusion !!}</h2>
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
                @if(( $review->cost && $review->cost != '-1' ) || isset($review->project_status) && $review->project_name != '' && ( $review->project_name != $review->conclusion) || $review->industry_id)
                    <div class="review-project-details">
                        <h3>Project Detail</h3>
                        <div class="project-services">
                            @if($review->cost && $review->cost != '-1' )
                                <div class="project-pricing custom_tooltip" data-content="<i>Project cost</i>"
                                     data-tooltip-position=".icon-wrapper">
                                    <div class="icon-wrapper"><i class="cost-icon"></i></div>
                                    <span>{{ $review->cost }}</span>
                                </div>
                            @endif

                            @if(isset($review->project_status) && $review->project_name != '' && ( $review->project_name != $review->conclusion))
                                <div class="project-status custom_tooltip"
                                     data-content="<i>Project status</i>"
                                     data-tooltip-position=".icon-wrapper">
                                    <div class="icon-wrapper">
                                        <i class="status-icon"></i>
                                    </div>
                                    <span>{{ $review->project_status == 0 ? "In Progress" : "Completed" }}</span>
                                </div>
                            @endif

                            @if($review->industry_id > 0 && (isset($review->industry) && !empty($review->industry)))
                                <div class="project-industry custom_tooltip" data-content="<i>Project Industry</i>"
                                     data-tooltip-position=".icon-wrapper">
                                    <div class="icon-wrapper">
                                        <i class="industry-icon"></i>
                                    </div>
                                    <span>{{ $review->industry->name }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                @php
                    if( $review->user_id > 0 ) {
                        $img = $review->client_img;
                        $image = !empty( $img ) ? $img : 'default.jpg';
                        $src = asset_url('reviewers/' . rawurlencode( $image ), true); //TODO:
                    } else {

                        if( isset( $img ) && ( $img != 'default.jpg' ) )
                            $src = asset_url('software/reviews/' . rawurlencode( $img ), true);
                        else
                            $src = asset_url('profile/thumb/' . rawurlencode( 'default.jpg' ), true);
                    }
                    if( $review->project_summary )
                        $description = nl2br( $review->project_summary );
                    else
                        $description = nl2br( $review->feedback_summary );

                    $description = preg_replace( '/\r\n|\r|\n/', '<br/>', $description );
                    $description = strip_tags( $description );

                    preg_match( '/(?:\w+(?:\W+|$)){0,40}/', $description, $matches );
                    $temp = $matches[0] . '...';
                @endphp
                <div class="review-share">
                    <h3>Share it on</h3>
                    <div class="social-share-wrapper"
                         data-title="{{ addslashes($review->conclusion) .  " - Reviewed by " . addslashes($review->hidden_identity <= 2?  $review->client_name : 'Anonymous') . " for " . $company->company_name }}"
                         data-url="{{ 'https://www.goodfirms.co/company/' . $company->slug }}"
                         data-img="{{ $src }}"
                         data-desc="{{ $temp }}">
                        <button type="button" id="fbShareBtn" class="facebook-share-btn custom_tooltip" data-content="<i>Facebook</i>"></button>
                        <button type="button" id="lnShareBtn" class="linkedin-share-btn custom_tooltip" data-content="<i>Linkedin</i>"></button>
                        <a rel="nofollow reference external" class="twitter-share-btn custom_tooltip" data-content="<i>Twitter</i>"
                           href="https://twitter.com/intent/tweet?url={{ route('company.profile', ['slug' => $company->slug]) }}&text={{ urlencode( addslashes( $review->conclusion ) ) }} - Reviewed by {{ $review->hidden_identity <= 2?  $review->client_name : 'Anonymous' }}"></a>
                    </div>
                </div>
            </div>
            <div class="review-info-wrapper">
                <div class="review-summary">
                    <h3>Review Summary</h3>
                    <div class="summary" itemprop="description">
                        @if($review->youtube_video_id)
                            <div class="youtube-player" data-id="{{ $review->youtube_video_id }}"></div>
                        @elseif($review->video)
                            <video class="video-player" src="{{ env('AWS_REVIEW_VIDEO_URL') . $review->video }}" controls="true"
                                   playsinline="playsinline"></video>
                        @endif
                        {!! $review->new == 0? nl2br($review->project_summary) : nl2br($review->feedback_summary) !!}
                    </div>
                </div>
                <div class="project-all-information">
                    @if($review->project_name && $review->project_name != $review->conclusion)
                        <div class="project-info">
                            <h3>What was the project name that you have worked with {{ $company->company_name }}?</h3>
                            <p>{{ $review->project_name }}</p>
                        </div>
                    @endif
                    @if($review->categories()->exists())
                        <div class="project-info">
                            <h3>What service was provided as part of the project?</h3>
                            <p>{{ implode(', ', $review->categories()->pluck('name')->toArray()) }}</p>
                        </div>
                    @endif
                    @if($review->project_summary)
                        <div class="project-info">
                            <h3>Describe your project in brief</h3>
                            <p>{{ $review->project_summary }}</p>
                        </div>
                    @endif
                    @if($review->strength)
                        <div class="project-info">
                            <h3>What is it about the company that you appreciate the most?</h3>
                            @if(json_decode($review->strength) && is_array(json_decode($review->strength)))
                                @foreach(json_decode($review->strength) as $strength)
                                    <p>{{ $strength }}</p>
                                @endforeach
                            @else
                                <p>{{ $review->strength }}</p>
                            @endif
                        </div>
                    @endif
                    @if($review->weakness)
                        <div class="project-info">
                            <h3>What was it about the company that you didn't like which they should do better?</h3>
                            @if(json_decode($review->weakness) && is_array(json_decode($review->strength)))
                                @foreach(json_decode($review->weakness) as $weakness)
                                    <p>{{ $weakness }}</p>
                                @endforeach
                            @else
                                <p>{{ $review->weakness }}</p>
                            @endif
                        </div>
                    @endif
                </div>
                <button type="button" class="show-full-review">Show full review</button>
                <button type="button" class="hide-full-review">Hide full review</button>
            </div>
            @if($review->response)
                <div class="review-response">
                    <div class="response-label">Company Response</div>
                    <div class="response-company-wrapper">
                        <div class="response-company-image">
                            <img data-src="{{ $company->company_pic }}" class="lazy"
                                 alt="{{$company->company_name}}">
                        </div>
                        <div class="response-company-info-wrapper">
                            <div class="company-name">{{ $company->company_name }}</div>
                            <p class="company-response">{{ $review->response }}</p>
                        </div>
                    </div>
                    @if($review->response_date)
                    <div
                        class="response-date">{{ \Carbon\Carbon::parse($review->response_date)->diffInYears() < 1 ? 'Posted ' . \Carbon\Carbon::parse($review->response_date)->diffForHumans() : 'Posted on ' . \Carbon\Carbon::parse($review->response_date)->format('M d, Y') }}</div>
                    @endif
                </div>
            @endif
        </div>
    </div>
@endif
