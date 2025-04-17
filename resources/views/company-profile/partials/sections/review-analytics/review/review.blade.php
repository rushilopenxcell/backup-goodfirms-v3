@php
    use Carbon\Carbon;
@endphp

@if(isset($review))
    <article id="review-{{ $review->id }}" class="{{ ($enableFeaturedTag) ? 'profile-review featured-review border-lite-radius' : 'profile-review border-lite-radius' }}" itemprop="review"
             itemscope="" itemtype="https://schema.org/Review">
        <div class="profile-review-header flex-column gap-15">
            @if($enableFeaturedTag || $review->verified)
                <div class="profile-review-badge-wrap d-flex flex-wrap align-items-center justify-content-start gap-15">
                    @if($enableFeaturedTag)
                        <span class="featured-reviewed-badge d-flex flex-center gap-10">Featured Review</span>
                    @endif
                    @if($review->verified)
                        <span class="review-verified d-flex flex-center gap-10">Verified via email/call</span>
                    @endif
                </div>
            @endif
            <div class="profile-review-reviewer d-flex align-items-start justify-content-between gap-15">
                <div class="profile-review-reviewer-details d-flex align-items-center justify-content-between gap-20">
                    <div class="reviewer-image d-flex flex-center">
                        @if( $review->hidden_identity <= 2 )
                            <img alt="{{ $review->client_name ?? "" }}" src="" data-src="{{ $review->client_img }}"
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
                        <meta itemprop="datePublished"
                              content="{{ Carbon::parse($review->publish_date)->format('d-m-Y') }}">
                    </div>
                </div>
                @if($company->is_pro_member)
                <button type="button" class="profile-review-share-btn d-flex align-items-center gap-10"
                        data-title="{{ addslashes($review->conclusion) .  " - Reviewed by " . addslashes($review->hidden_identity <= 2?  $review->client_name : 'Anonymous') . " for " . $company->company_name }}"
                        data-url="{{ route('company.profile', ['slug' => $company->slug]) . '#review-' . $review->id }}"
                        aria-label="Sharing Review Modal"></button>
                @endif
            </div>
            @if($enableFeaturedTag)
                <h2 class="review-title" itemprop="name">{!! $review->conclusion !!}</h2>
            @else
                <h3 class="review-title" itemprop="name">{!! $review->conclusion !!}</h3>
            @endif
        </div>
        <div class="review-details">
            <div class="review-details-info-rating-wrapper d-flex flex-wrap">
                <div class="review-info-wrapper flex-column gap-20">
                    <div class="review-summary" itemprop="description">
                        @if($review->youtube_video_id)
                            <div class="youtube-player" data-id="{{ $review->youtube_video_id }}"></div>
                        @elseif($review->video)
                            <video class="video-player" title="{{ 'Video review by ' . addslashes($review->hidden_identity <= 2?  $review->client_name : 'Anonymous') . " for " . $company->company_name }} company" poster="https://goodfirms-reviews.s3.amazonaws.com/videos/video-thumb-image.png" src="{{ env('AWS_REVIEW_VIDEO_URL') . $review->video }}"
                                   controls="controls"
                                   playsinline="playsinline"></video>
                        @endif
                        {!! $review->new === 0 ? nl2br($review->project_summary) : nl2br($review->feedback_summary) !!}
                    </div>
                    <div class="project-all-information gap-15">
                        @if($review->project_name && $review->project_name !== $review->conclusion)
                            <div class="project-info flex-column gap-8">
                                <h4>What was the project name that you have worked with {{ $company->company_name }}?</h4>
                                <p>{{ $review->project_name }}</p>
                            </div>
                        @endif
                        @if(isset($review->categories) && count($review->categories))
                            <div class="project-info flex-column gap-8">
                                <h4>What service was provided as part of the project?</h4>
                                <p>{{ implode(', ', $review->categories->pluck('name')->toArray()) }}</p>
                            </div>
                        @endif
                        @if($review->new !== 0 && $review->project_summary)
                            <div class="project-info flex-column gap-8">
                                <h4>Describe your project in brief</h4>
                                <p>{!! nl2br($review->project_summary) !!}</p>
                            </div>
                        @endif
                        @if($review->strength)
                            <div class="project-info flex-column gap-8">
                                <h4>What is it about the company that you appreciate the most?</h4>
                                @php
                                    try {
                                        $strengths = json_decode($review->strength, true, 512, JSON_THROW_ON_ERROR);
                                    } catch(JsonException) {
                                        $strengths = [];
                                    }
                                @endphp
                                @if(!empty($strengths) && is_array($strengths))
                                    @foreach($strengths as $strength)
                                        <p>{{ strip_tags($strength) }}</p>
                                    @endforeach
                                @else
                                    <p>{{ strip_tags($review->strength) }}</p>
                                @endif
                            </div>
                        @endif
                        @if($review->weakness)
                            <div class="project-info flex-column gap-8">
                                <h4>What was it about the company that you didn't like which they should do better?</h4>
                                @php
                                    try {
                                        $weaknesses = json_decode($review->weakness, true, 512, JSON_THROW_ON_ERROR);
                                    } catch(JsonException) {
                                        $weaknesses = [];
                                    }
                                @endphp
                                @if(!empty($weaknesses) && is_array($weaknesses))
                                    @foreach($weaknesses as $weakness)
                                        <p>{{ strip_tags($weakness) }}</p>
                                    @endforeach
                                @else
                                    <p>{{ strip_tags($review->weakness) }}</p>
                                @endif
                            </div>
                        @endif
                    </div>
                    @php
                        $showFullReview = false;

                        $hasQuestionSection = ($review->project_name && $review->project_name !== $review->conclusion) ||
                                              (isset($review->categories) && count($review->categories)) ||
                                              ($review->new !== 0 && $review->project_summary) || $review->strength || $review->weakness ;
                        $summary = $review->new === 0 ? strip_tags($review->project_summary) : strip_tags($review->feedback_summary);

                        $hasLongSummary = strlen($summary) > 480;
                    @endphp

                    @if($hasQuestionSection || $hasLongSummary)
                        <button type="button" class="profile-review-show-more-btn d-flex flex-center gap-10" aria-label="Show Full Review"></button>
                    @endif
                </div>
                <div class="review-project-rating flex-column">
                    <div class="rating-breakdown flex-column gap-20">
                        <h4>Rating Breakdown</h4>
                        <ul class="review-rating-breakdown-list flex-column gap-15">
                            <li class="d-flex align-items-center justify-content-between">
                                <span>Quality</span>
                                <span class="rating-star-container-base">
                                    <span class="rating-star-container"
                                          style="width:{{ (100 * $review->quality) / 5 }}%"></span>
                                </span>
                            </li>
                            <li class="d-flex align-items-center justify-content-between">
                                <span>Schedule &amp; Timing</span>
                                <span class="rating-star-container-base">
                                    <span class="rating-star-container"
                                          style="width:{{ (100 * $review->ability) / 5 }}%"></span>
                                </span>
                            </li>
                            <li class="d-flex align-items-center justify-content-between">
                                <span>Communication</span>
                                <span class="rating-star-container-base">
                                    <span class="rating-star-container"
                                          style="width:{{ (100 * $review->reliability) / 5 }}%"></span>
                                </span>
                            </li>
                            <li class="d-flex align-items-center justify-content-between">
                                <span>Overall Rating</span>
                                <span class="rating-star-container-base">
                                    <span class="rating-star-container"
                                          style="width:{{ (100 * $review->overall) / 5 }}%"></span>
                                </span>
                            </li>
                        </ul>
                    </div>
                    @if(( $review->cost && $review->cost !== '-1' ) || (isset($review->project_status) && $review->project_name !== '' && ( $review->project_name !== $review->conclusion)) || $review->industry_id)
                        <div class="review-project-details gap-20">
                            <h4>Project Detail</h4>
                            <ul class="project-services-list flex-column gap-15">
                                @if($review->cost && $review->cost !== '-1' )
                                    <li class="d-flex align-items-center gap-10 custom_tooltip"
                                        data-content="<i>Project Cost</i>" data-tooltip-position=".icon-wrap">
                                        <span class="icon-wrap icon-cost d-flex align-items-center"></span>
                                        <span>{{ $review->cost }}</span>
                                    </li>
                                @endif

                                @if(isset($review->project_status) && $review->project_name !== '' && ( $review->project_name !== $review->conclusion))
                                    <li class="d-flex align-items-center gap-10 custom_tooltip"
                                        data-content="<i>Project Status</i>" data-tooltip-position=".icon-wrap">
                                        <span class="icon-wrap icon-status d-flex align-items-center"></span>
                                        <span>{{ $review->project_status === 0 ? "In Progress" : "Completed" }}</span>
                                    </li>
                                @endif

                                @if($review->industry_id > 0 && !empty($review->industry))
                                    <li class="d-flex align-items-center gap-10 custom_tooltip"
                                        data-content="<i>Project Industry</i>" data-tooltip-position=".icon-wrap">
                                        <span class="icon-wrap icon-industry d-flex align-items-center"></span>
                                        <span>{{ $review->industry->name }}</span>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    @endif
                </div>
            </div>

            @if($review->response)
                <div class="review-response d-flex flex-column gap-20">
                    <div class="response-label">Company Response</div>
                    <div class="response-company-wrapper d-flex gap-15">
                        <div class="response-company-image d-flex flex-center">
                            <img src="" data-src="{{ $company->company_pic }}" alt="{{$company->company_name}}"
                                 class="lazy">
                        </div>
                        <div class="response-company-info-wrapper">
                            <div class="company-name">{{ $company->company_name }}</div>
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
                <button type="button" class="profile-review-show-more-btn d-flex flex-center gap-10" aria-label="Show Full Review"></button>
            </div>
        </div>
    </article>
@endif
