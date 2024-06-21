<div class="section-description">
    @if($company->total_reviews <= 1)
        {{ $company->company_name }} has 1 review and {{ \Illuminate\Support\Number::format($company->final_average_rating, 1) }} ratings
    @else
        {{ $company->company_name }} has {{ $company->total_reviews }} reviews and {{ \Illuminate\Support\Number::format($company->final_average_rating, 1) }} ratings
    @endif
</div>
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
                                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="12" fill="none">
                                    <path opacity=".5" d="M7.001 7.095c-.64 0-.949.357-2 .357s-1.358-.357-2-.357a3 3 0 0 0-3 3v.572a1.07 1.07 0 0 0 1.072 1.072h7.857a1.07 1.07 0 0 0 1.072-1.072v-.572a3 3 0 0 0-3-3zm1.928 3.572H1.072v-.572A1.93 1.93 0 0 1 3 8.166c.326 0 .855.357 2 .357 1.154 0 1.672-.357 2-.357a1.93 1.93 0 0 1 1.928 1.928v.572zM5 6.738c.852-.001 1.669-.34 2.272-.942a3.22 3.22 0 0 0 .942-2.272A3.22 3.22 0 0 0 5 .309a3.22 3.22 0 0 0-2.272.942c-.603.603-.942 1.42-.942 2.272s.34 1.669.942 2.272 1.42.942 2.272.942zM5 1.38c1.18 0 2.143.962 2.143 2.143S6.181 5.666 5 5.666s-2.143-.962-2.143-2.143S3.82 1.38 5 1.38z" fill="#7f8ba5"/>
                                </svg>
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
