@php
    use Carbon\Carbon;
@endphp

@if(isset($review))
    <article id="review-{{ $review->id }}"
             class="{{ ($enableFeaturedTag) ? 'profile-review featured-review border-lite-radius' : 'profile-review border-lite-radius' }}"
             itemprop="review"
             itemscope="" itemtype="https://schema.org/Review">
        <div class="profile-review-header flex-column gap-15">
            <div class="profile-review-reviewer d-flex align-items-start justify-content-between gap-15">
                <div class="profile-review-reviewer-details d-flex align-items-center justify-content-between gap-20">
                    <meta itemprop="datePublished"
                          content="{{ Carbon::parse($review->publish_date)->format('d-m-Y') }}">
                    <div class="reviewer-image d-flex flex-center">
                        @if( $review->hidden_identity <= 2 )
                            <img alt="{{ $review->client_name ?? "" }}" src="" data-src="{{ $review->reviewerProfileImage }}"
                                 class="lazy"
                                 onerror="this.src='https://assets.goodfirms.co/assets/img/default-reviewer.svg';">
                        @else
                            <svg width="40px" height="40px" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg"
                                 xmlns:xlink="http://www.w3.org/1999/xlink">
                                <path
                                    d="M23.33375,20.15875 C22.26625,20.15875 21.7525,20.75375 20,20.75375 C18.2475,20.75375 17.7375,20.15875 16.66625,20.15875 C13.9048263,20.15875 11.66625,22.3973263 11.66625,25.15875 L11.66625,26.11125 C11.6669394,27.0974829 12.4662671,27.8968106 13.4525,27.8975 L26.5475,27.8975 C27.5337329,27.8968106 28.3330606,27.0974829 28.33375,26.11125 L28.33375,25.15875 C28.33375,22.3973263 26.0951737,20.15875 23.33375,20.15875 L23.33375,20.15875 Z M26.5475,26.11125 L13.4525,26.11125 L13.4525,25.15875 C13.4525,23.3875 14.89625,21.945 16.66625,21.945 C17.21,21.945 18.09125,22.54 20,22.54 C21.92375,22.54 22.78625,21.945 23.33375,21.945 C25.105,21.945 26.5475,23.38875 26.5475,25.15875 L26.5475,26.11125 Z M20,19.56375 C22.957723,19.5609935 25.3547435,17.163973 25.3575,14.20625 C25.3547435,11.248527 22.957723,8.8515065 20,8.84875 C17.042277,8.8515065 14.6452565,11.248527 14.6425,14.20625 C14.6452565,17.163973 17.042277,19.5609935 20,19.56375 Z M20,10.635 C21.9675,10.635 23.57125,12.23875 23.57125,14.20625 C23.57125,16.17375 21.9675,17.7775 20,17.7775 C18.0325,17.7775 16.42875,16.17375 16.42875,14.20625 C16.42875,12.23875 18.0325,10.635 20,10.635 Z"
                                    id="Shape" fill="#7F8BA5" fill-rule="nonzero" opacity="0.5"></path>
                            </svg>
                        @endif
                    </div>
                    <div class="reviewer-info flex-column gap-8" itemprop="author" itemscope=""
                         itemtype="https://schema.org/Person">
                        @switch($review->hidden_identity)
                            @case(0)
                            @case(1)
                                <div class="reviewer-name"><span
                                        itemprop="name">{{ $review->client_name }}</span>{{ !empty($review->position) ? ', ' . $review->position : '' }}{{ !empty($review->client_company_name) && !strripos($review->position, ' at ')? ' at ' . $review->client_company_name : '' }}
                                </div>
                                @break
                            @case(2)
                                <div class="reviewer-name" itemprop="name">{{ $review->client_name }}</div>
                                @break
                            @case(3)
                                <div class="reviewer-name">
                                    <meta itemprop="name"
                                          content="Anonymous"/>{{ !empty($review->position) ? $review->position : '' }}{{ !empty($review->client_company_name) && !strripos($review->position, ' at ') ? ' at ' . $review->client_company_name : '' }}
                                </div>
                                @break
                            @case(4)
                                <div class="reviewer-name" itemprop="name">Anonymous</div>
                                @break
                            @default
                                <div class="reviewer-name" itemprop="name">Anonymous</div>
                                @break
                        @endswitch
                        <div
                            class="review-date">{{ Carbon::parse($review->publish_date)->diffInYears() < 1 ? 'Posted ' . Carbon::parse($review->publish_date)->diffForHumans() : 'Posted on ' . Carbon::parse($review->publish_date)->format('M d, Y') }}</div>

                    </div>
                </div>

                <button type="button" class="profile-review-share-btn d-flex align-items-center gap-10"
                        data-title="{{ addslashes($review->title) .  " - Reviewed by " . addslashes($review->hidden_identity <= 2?  $review->client_name : 'Anonymous') . " for " . $software->name }}"
                        data-url="{{ route('software.profile', ['slug' => $software->slug]) . '#review-' . $review->id }}"
                        aria-label="Sharing Review Modal"></button>

            </div>
            @if($enableFeaturedTag)
                <h2 class="review-title" itemprop="name">{!! $review->title !!}</h2>
            @else
                <h3 class="review-title" itemprop="name">{!! $review->title !!}</h3>
            @endif
        </div>
        <div class="review-details">
            <div class="review-details-info-rating-wrapper d-flex flex-wrap">
                <div class="review-info-wrapper flex-column gap-20">
                    <div class="review-summary" itemprop="description" data-nosnippet>
                        @if($review->youtube_video_id)
                            <div class="youtube-player" data-id="{{ $review->youtube_video_id }}"></div>
                        @elseif($review->video)
                            <video class="video-player"
                                   title="{{ 'Video review by ' . addslashes($review->hidden_identity <= 2?  $review->client_name : 'Anonymous') . " for " . $software->name }} software"
                                   poster="https://goodfirms-reviews.s3.amazonaws.com/videos/video-thumb-image.png"
                                   src="{{ env('AWS_REVIEW_VIDEO_URL') . $review->video }}"
                                   controls="controls"
                                   playsinline="playsinline"></video>
                        @else
                            @if(!empty($review->summary))
                                {!! strip_tags($review->summary) !!}
                            @else
                                {{ $review->title }}
                            @endif
                        @endif
                    </div>
                    <div class="project-all-information gap-15">
                        @if(!empty($review->features) && !empty($review->features['category']) && is_array($review->features['category']))
                            <div class="project-info flex-column gap-8">
                                <h4>What was the project name that you have worked with {{ $software->name }}?</h4>
                                @php
                                    $featuresUsed = '';
                                    $count = 0;
                                @endphp
                                @foreach($review->features['category'] as $key => $category)
                                    @if($count >= 1)
                                        @php
                                            $featuresUsed .= " , ";
                                        @endphp
                                    @endif
                                    @php
                                        $featuresUsed .= $softwareCategories[$category];
                                        $count++;
                                    @endphp
                                @endforeach
                                <p>{{$featuresUsed}}</p>
                            </div>
                        @endif

                        @if((!empty($review['use_in_time'])) && !empty($review['use_time_format']))
                            @php $useTimeFormat = config('global.use_time_format') @endphp
                            <div class="project-info flex-column gap-8">
                                <h4>How long have you used {{ $software->name }}?</h4>
                                <p><?= $review->use_in_time." ".$useTimeFormat[$review->use_time_format]; ?></p>
                            </div>
                        @endif

                        @if(!empty($review->frequent_use))
                            @php $frequentUse = config('global.frequent_use') @endphp
                            <div class="project-info flex-column gap-8">
                                <h4>How frequently you use {{ $software->name }}?</h4>
                                <p><?= $frequentUse[$review->frequent_use]; ?></p>
                            </div>
                        @endif

                        @if(!empty($review['software_pricing']))
                            <div class="project-info flex-column gap-8">
                                <h4>How do you find pricing of {{ $software->name }}?</h4>
                                <p>{{ $review->software_pricing }}</p>
                            </div>
                        @endif

                        @if( !empty($review->strength) )
                            <div class="project-info flex-column gap-8">
                                <h4>What do you like the most about {{ $software->name }}?</h4>
                                @if(is_array($review->strength))
                                    @foreach($review->strength as $strength)
                                        <p>{{ $strength }}</p>
                                    @endforeach
                                @else
                                    <p>{{ $review->strength }}</p>
                                @endif
                            </div>
                        @endif

                            @if( !empty($review->weakness) )
                            <div class="project-info flex-column gap-8">
                                <h4>What do you like the least about {{ $software->name }}?</h4>
                                @if(is_array($review->weakness))
                                    @foreach($review->weakness as $weakness)
                                        <p>{{ $weakness }}</p>
                                    @endforeach
                                @else
                                    <p>{{$review->weakness }}</p>
                                @endif
                            </div>
                        @endif


                    </div>
                    @php
                        $showFullReview = false;

                        $hasQuestionSection = ( (!empty($review->features) && !empty($review->features['category']) && is_array($review->features['category'])) ||
                                               ((!empty($review['use_in_time'])) && !empty($review['use_time_format'])) ||
                                              !empty($review->frequent_use) ||
                                              !empty($review['software_pricing']) ||  !empty($review->strength) || !empty($review->weakness) );

                        $hasLongSummary = strlen(strip_tags($review['summary'])) > 480;

                    @endphp

                    @if($hasQuestionSection || $hasLongSummary)
                        <button type="button" class="profile-review-show-more-btn d-flex flex-center gap-10" aria-label="Show Full Review"></button>
                    @endif
                </div>
                <div class="review-project-rating flex-column">
                    <div class="rating-breakdown flex-column gap-20">
                        <h4>Rating Breakdown</h4>
                        @php
                            if ( empty($review['ease_of_use']) && empty($review['features_functionality']) && empty($review['customer_support']) ){
                                $easeOfUse              = ( (int) $review['overall'] * 100 ) / 5;
                                $featuresFunctionality  = ( (int) $review['overall'] * 100 ) / 5;
                                $customerSupport        = ( (int) $review['overall'] * 100 ) / 5;
                                $overall                = ( (int) $review['overall'] * 100 ) / 5;
                            } else {
                                $easeOfUse              = ( (int) $review['ease_of_use'] * 100 ) / 5;
                                $featuresFunctionality  = ( (int) $review['features_functionality'] * 100 ) / 5;
                                $customerSupport        = ( (int) $review['customer_support'] * 100 ) / 5;
                                $overall                = ( (int) $review['overall'] * 100 ) / 5;
                            }
                        @endphp
                        <ul class="review-rating-breakdown-list flex-column gap-15">
                            <li class="d-flex align-items-center justify-content-between">
                                <span>Ease of Use</span>
                                <span class="rating-star-container-base">
                                    <span class="rating-star-container"
                                          style="width:{{ $easeOfUse ?: 0 }}%"></span>
                                </span>
                            </li>
                            <li class="d-flex align-items-center justify-content-between">
                                <span>Features</span>
                                <span class="rating-star-container-base">
                                    <span class="rating-star-container"
                                          style="width:{{ $featuresFunctionality ?: 0 }}%"></span>
                                </span>
                            </li>
                            <li class="d-flex align-items-center justify-content-between">
                                <span>Customer Support</span>
                                <span class="rating-star-container-base">
                                    <span class="rating-star-container"
                                          style="width:{{ $customerSupport ?: 0 }}%"></span>
                                </span>
                            </li>
                            <li class="d-flex align-items-center justify-content-between">
                                <span>Overall Rating</span>
                                <span class="rating-star-container-base">
                                    <span class="rating-star-container"
                                          style="width:{{ $overall?:0 }}%"></span>
                                </span>
                            </li>
                        </ul>
                    </div>
                    @if(!empty($review->integrate_software) || !empty($review->used_software))
                        <div class="review-project-details gap-20">
                            @if(!empty($review->integrate_software))
                                <div class="flex-column gap-10">
                                    <h4>Integrations</h4>
                                    <div class="integrated-box">
                                        @foreach($review->integrate_software as $key => $int_soft_id)
                                            @if( empty($int_soft_id['future']) )
                                                @if(!empty($reviewsSoftwareIds[$int_soft_id]))
                                                    <div class="integration-software custom_tooltip" data-content="<i>{{ $reviewsSoftwareIds[$int_soft_id]['name'] }}</i>" data-tooltip-position=".icon-wrapper">
                                                        @if($reviewsSoftwareIds[$int_soft_id]['is_active'] === true)
                                                            <a class="icon-wrapper" href="{{url( 'software/' . $reviewsSoftwareIds[$int_soft_id]['slug'])}}">
                                                                <img data-src="{{ $reviewsSoftwareIds[$int_soft_id]['logo'] }}" class="lazy" alt="{{ $reviewsSoftwareIds[$int_soft_id]['name'] }}" />
                                                            </a>
                                                        @else
                                                            <span class="icon-wrapper">
                                                                <img data-src="{{ $reviewsSoftwareIds[$int_soft_id]['logo'] }}" class="lazy" alt="{{ $reviewsSoftwareIds[$int_soft_id]['name'] }}" />
                                                            </span>
                                                        @endif
                                                    </div>
                                                @endif
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                            @if(!empty($review['used_software']) )
                                <div class="flex-column gap-10">
                                    <h4>Switched from</h4>
                                    <div class="integrated-box">
                                    @foreach($review['used_software'] as $key => $int_soft_id)
                                        @if( empty($int_soft_id['future']) )
                                            @if(!empty($reviewsSoftwareIds[$int_soft_id]))
                                                <div class="integration-software custom_tooltip" data-content="<i>{{ $reviewsSoftwareIds[$int_soft_id]['name'] }}</i>" data-tooltip-position=".icon-wrapper">
                                                    @if($reviewsSoftwareIds[$int_soft_id]['is_active'] === true)
                                                        <a class="icon-wrapper" href="{{url( 'software/' . $reviewsSoftwareIds[$int_soft_id]['slug'])}}">
                                                            <img data-src="{{ $reviewsSoftwareIds[$int_soft_id]['logo'] }}" class="lazy" alt="{{ $reviewsSoftwareIds[$int_soft_id]['name'] }}" />
                                                        </a>
                                                    @else
                                                        <span class="icon-wrapper">
                                                            <img data-src="{{ $reviewsSoftwareIds[$int_soft_id]['logo'] }}" class="lazy" alt="{{ $reviewsSoftwareIds[$int_soft_id]['name'] }}" />
                                                        </span>
                                                    @endif
                                                </div>
                                            @endif
                                        @endif
                                    @endforeach
                                </div>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            @if($review->response)
                <div class="review-response d-flex flex-column gap-20">
                    <div class="response-label">Software Response</div>
                    <div class="response-company-wrapper d-flex gap-15">
                        <div class="response-company-image d-flex flex-center">
                            <img src="" data-src="{{ $software->logo }}" alt="{{$software->name}}"
                                 class="lazy">
                        </div>
                        <div class="response-company-info-wrapper">
                            <div class="company-name">{{ $software->name }}</div>
                            <p class="company-response">{{ $review->response }}</p>
                        </div>
                    </div>
                    @if($review->response_date)
                        <div
                            class="response-date">{{ Carbon::parse($review->response_date)->diffInYears() < 1 ? 'Posted ' . Carbon::parse($review->response_date)->diffForHumans() : 'Posted on ' . Carbon::parse($review->response_date)->format('M d, Y') }}</div>
                    @endif
                </div>
            @endif

            <div class="review-show-more-verify flex-center justify-content-between">
                <button type="button" class="profile-review-show-more-btn d-flex flex-center gap-10"
                        aria-label="Show Full Review"></button>
            </div>
        </div>
    </article>
@endif
