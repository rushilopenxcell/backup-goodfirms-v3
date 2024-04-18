@if( isset($review) && !empty($review))
        <div class="review-container" itemprop="review" itemscope="" itemtype="https://schema.org/Review">
            <div class="review-header">
                <div class="reviewer-image">
                    {{--<img alt="Lisa Bailey" class="lazy" data-src="{{ (!empty(rawurlencode( $review['client_img'] ))) ? config('global.S3_ASSETS_BASE_URL') . 'software/reviews/' . rawurlencode( $review['client_img'] ) : '' }}">--}}
                    @if($review->hidden_identity <= 2 && $review->client_img && $review->client_img !== 'default.jpg')
                        @php
                            if ($review->user_id)
                                $reviewerImage = asset_url('profile/thumb/' . rawurlencode( $review['client_img'] ), true);
                            else
                                $reviewerImage = asset_url('software/reviews/' . rawurlencode( $review['client_img'] ), true);
                        @endphp
                        <img alt="{{ $review->client_name ?? "" }}" class="lazy" data-src="{{ $reviewerImage }}" onerror="this.src='https://assets.goodfirms.co/assets/img/default-reviewer.svg';">
                    @else
                        <svg width="40px" height="40px" viewBox="0 0 40 40" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                            <path d="M23.33375,20.15875 C22.26625,20.15875 21.7525,20.75375 20,20.75375 C18.2475,20.75375 17.7375,20.15875 16.66625,20.15875 C13.9048263,20.15875 11.66625,22.3973263 11.66625,25.15875 L11.66625,26.11125 C11.6669394,27.0974829 12.4662671,27.8968106 13.4525,27.8975 L26.5475,27.8975 C27.5337329,27.8968106 28.3330606,27.0974829 28.33375,26.11125 L28.33375,25.15875 C28.33375,22.3973263 26.0951737,20.15875 23.33375,20.15875 L23.33375,20.15875 Z M26.5475,26.11125 L13.4525,26.11125 L13.4525,25.15875 C13.4525,23.3875 14.89625,21.945 16.66625,21.945 C17.21,21.945 18.09125,22.54 20,22.54 C21.92375,22.54 22.78625,21.945 23.33375,21.945 C25.105,21.945 26.5475,23.38875 26.5475,25.15875 L26.5475,26.11125 Z M20,19.56375 C22.957723,19.5609935 25.3547435,17.163973 25.3575,14.20625 C25.3547435,11.248527 22.957723,8.8515065 20,8.84875 C17.042277,8.8515065 14.6452565,11.248527 14.6425,14.20625 C14.6452565,17.163973 17.042277,19.5609935 20,19.56375 Z M20,10.635 C21.9675,10.635 23.57125,12.23875 23.57125,14.20625 C23.57125,16.17375 21.9675,17.7775 20,17.7775 C18.0325,17.7775 16.42875,16.17375 16.42875,14.20625 C16.42875,12.23875 18.0325,10.635 20,10.635 Z" id="Shape" fill="#7F8BA5" fill-rule="nonzero" opacity="0.5"></path>
                        </svg>
                    @endif
                </div>
                <div class="reviewer-info"  itemprop="author" itemscope itemtype="https://schema.org/Person">
                    @if($review['hidden_identity'])
                        @switch($review->hidden_identity)
                            @case(0)
                            @case(1)
                                <div class="reviewer-name"><span itemprop="name">{{ $review['client_name'] }}</span>{{ !empty($review['position']) ? ', ' . $review['position'] : '' }}{{ !empty($review['client_company_name'])  && !strripos($review['position'], ' at ') ? ' at ' . $review['client_company_name'] : '' }}</div>
                                @break
                            @case(2)
                                <div class="reviewer-name" itemprop="name">{{ $review['client_name'] }}</div>
                                @break
                            @case(3)
                                <div class="reviewer-name"><meta itemprop="name" content="Anonymous"/>{{ !empty($review['position']) ? $review['position'] : '' }}{{ !empty($review['client_company_name'])  && !strripos($review['position'], ' at ') ? ' at ' . $review['client_company_name'] : '' }}</div>
                                @break
                            @case(4)
                                <div class="reviewer-name" itemprop="name">Anonymous</div>
                                @break
                            @default
                                <div class="reviewer-name" itemprop="name">Anonymous</div>
                                @break
                        @endswitch
                    @else
                        @if($review['position'] && $review['client_company_name'] && $review['client_company_name'] != 'Anonymous' && $review['position'] != 'Anonymous')
                            <div class="reviewer-name"><span itemprop="name">{{ $review['client_name'] }}</span>, {{ $review['position'] . (!empty($review['client_company_name'])  && !strripos($review['position'], ' at ')) ?  " at " . $review['client_company_name'] : '' }}</div>
                        @else
                            <div class="reviewer-name" itemprop="name">{{ $review['client_name'] }}</div>
                        @endif
                    @endif
                    <div class="review-date">{{ \Carbon\Carbon::parse($review['publish_date'])->diffInYears() < 1 ? 'Posted ' . \Carbon\Carbon::parse($review['publish_date'])->diffForHumans() : 'Posted on ' . \Carbon\Carbon::parse($review['publish_date'])->format('M d, Y') }}</div>
                </div>
                <meta itemprop="datePublished" content="{{ \Carbon\Carbon::parse($review['publish_date'])->format('d-m-Y') }}">
            </div>
            <h2 itemprop="name"><?= addslashes($review['title']); ?></h2>
            <div class="review-details short">
                <div class="review-project-rating">
                    <div class="rating-breakdown">
                        <h3>Rating Breakdown</h3>
                        <ul class="review-rating-breakdown-list">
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
                            <li>
                                <span>Ease of Use</span>
                                <span class="rating-star-container-base"><span class="rating-star-container" style="width:<?= (isset($easeOfUse) ? $easeOfUse : 0)?>%"></span></span>
                            </li>
                            <li>
                                <span>Features</span>
                                <span class="rating-star-container-base"><span class="rating-star-container" style="width:<?= (isset($featuresFunctionality) ? $featuresFunctionality : 0)?>%"></span></span>
                            </li>
                            <li>
                                <span>Customer Support</span>
                                <span class="rating-star-container-base"><span class="rating-star-container" style="width:<?= (isset($customerSupport) ? $customerSupport : 0)?>%"></span></span>
                            </li>
                            <li>
                                <span>Overall Rating</span>
                                <span class="rating-star-container-base"><span class="rating-star-container" style="width:<?= (isset($overall) ? $overall : 0)?>%"></span></span>
                            </li>
                        </ul>
                    </div>
                    @if( (isset($review['integrate_software']) && !empty($review['integrate_software'])) || (isset($review['used_software']) && !empty($review['used_software'])))
                        <div class="review-project-details">

                        @if( isset($review['integrate_software']) && !empty($review['integrate_software']) )
                            <h3>Integrations</h3>
                            <div class="integrated-box">
                            @foreach($review['integrate_software'] as $key => $int_soft_id)
                                @if( empty($int_soft_id['future']) )
                                    @if(isset($softwareLists[$int_soft_id]) && !empty($softwareLists[$int_soft_id]))
                                        <div class="integration-software custom_tooltip" data-content="<i>{{ $softwareLists[$int_soft_id]['name'] }}</i>" data-tooltip-position=".icon-wrapper">
                                            @if($softwareLists[$int_soft_id]['is_active'] === true)
                                                <a class="icon-wrapper" href="{{url( 'software/' . $softwareLists[$int_soft_id]['slug'])}}">
                                                    <img data-src="{{ $softwareLists[$int_soft_id]['logo'] }}" class="lazy" alt="{{ $softwareLists[$int_soft_id]['name'] }}">
                                                </a>
                                            @else
                                                <span class="icon-wrapper">
                                                    <img data-src="{{ $softwareLists[$int_soft_id]['logo'] }}" class="lazy" alt="{{ $softwareLists[$int_soft_id]['name'] }}">
                                                </span>
                                            @endif
                                        </div>
                                    @endif
                                @endif
                            @endforeach
                        </div>
                        @endif

                        @if( isset($review['used_software']) && !empty($review['used_software']) )
                            <h3>Switched from</h3>
                            <div class="integrated-box">
                                @foreach($review['used_software'] as $key => $int_soft_id)
                                    @if( empty($int_soft_id['future']) )
                                        @if(isset($softwareLists[$int_soft_id]) && !empty($softwareLists[$int_soft_id]))
                                            <div class="integration-software custom_tooltip" data-content="<i>{{ $softwareLists[$int_soft_id]['name'] }}</i>" data-tooltip-position=".icon-wrapper">
                                                @if($softwareLists[$int_soft_id]['is_active'] === true)
                                                    <a class="icon-wrapper" href="{{url( 'software/' . $softwareLists[$int_soft_id]['slug'])}}">
                                                        <img data-src="{{ $softwareLists[$int_soft_id]['logo'] }}" class="lazy" alt="{{ $softwareLists[$int_soft_id]['name'] }}">
                                                    </a>
                                                @else
                                                    <span class="icon-wrapper">
                                                        <img data-src="{{ $softwareLists[$int_soft_id]['logo'] }}" class="lazy" alt="{{ $softwareLists[$int_soft_id]['name'] }}">
                                                    </span>
                                                @endif
                                            </div>
                                        @endif
                                    @endif
                                @endforeach
                            </div>
                        @endif

                    </div>
                    @endif
                    @php
                        $img = $review->client_img;
                        if( $review->user_id > 0 ) {

                            $image = !empty( $img ) ? $img : 'default.jpg';
                            $src = asset_url('reviewers/' . rawurlencode( $image ), true); //TODO:
                        } else {

                            if( isset( $img ) && ( $img != 'default.jpg' ) )
                                $src = asset_url('software/reviews/' . rawurlencode( $img ), true);
                            else
                                $src = asset_url('profile/thumb/' . rawurlencode( 'default.jpg' ), true);
                        }

                        if( $review->summary )
                            $description = nl2br( $review->summary );
                        else
                            $description = '';

                        $description = preg_replace( '/\r\n|\r|\n/', '<br/>', $description );
                        $description = strip_tags( $description );

                        preg_match( '/(?:\w+(?:\W+|$)){0,40}/', $description, $matches );
                        $temp = $matches[0] . '...';
                    @endphp

                    <div class="review-share">
                        <h3>Share it on</h3>
                        <div class="social-share-wrapper" data-title="{{ addslashes($review['title']) .  " - Reviewed by " . addslashes($review->hidden_identity <= 2?  $review->client_name : 'Anonymous') . " for " . $software['name'] }}" data-url="{{ 'https://www.goodfirms.co/software/' . $software['slug'] }}" data-img="{{ $src }}" data-desc="{{ $temp }}">
                            <button type="button" id="fbShareBtn" class="facebook-share-btn custom_tooltip" data-content="<i>Facebook</i>"></button>
                            <button type="button" id="lnShareBtn" class="linkedin-share-btn custom_tooltip" data-content="<i>Linkedin</i>"></button>
                            <a rel="nofollow reference external" class="twitter-share-btn custom_tooltip" data-content="<i>Twitter</i>" href="https://twitter.com/intent/tweet?url={{ route('software.profile', ['slug' => $software['slug']]) }}&text={{ urlencode( addslashes( $review['title'] ) ) }} - Reviewed by {{ $review->hidden_identity <= 2?  $review->client_name : 'Anonymous' }}"></a>
                        </div>
                    </div>
                </div>
                <div class="review-info-wrapper">
                    <div class="review-summary">
                        @if( isset($review['youtube_video_id']) && !empty($review['youtube_video_id']) )
                            <div class="youtube-player" data-id="{{ $review['youtube_video_id'] }}"></div>
                        @elseif( isset($review['video'] ) && !empty($review['video']) )
                            <video class="video-player" src="{{ env('AWS_REVIEW_VIDEO_URL') . $review['video'] }}" controls="true" playsinline="playsinline"></video>
                        @else
                            <h3>Review Summary</h3>
                            <div class="summary" itemprop="description">
                                <?= $review['summary'] ?>
                            </div>
                        @endif
                    </div>
                    <div class="project-all-information">

                        @if(!empty($review['features']) && !empty($review['features']['category']) && is_array($review['features']['category']))
                            <div class="project-info">
                                <h3>Which features have you used in {{ $software->name }}?</h3>
                                @php
                                    $featuresUsed = '';
                                    $count = 0;
                                @endphp
                                @foreach($review['features']['category'] as $key => $category)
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

                        @if((isset($review['use_in_time']) &&  !empty($review['use_in_time'])) && (isset($review['use_time_format']) &&  !empty($review['use_time_format'])))
                            @php $useTimeFormat = config('global.use_time_format') @endphp
                            <div class="project-info">
                                <h3>How long have you used {{ $software->name }}?</h3>
                                <p><?= $review['use_in_time']." ".$useTimeFormat[$review['use_time_format']]; ?></p>
                            </div>
                        @endif

                        @if( isset($review['frequent_use']) &&  !empty($review['frequent_use']) )
                            @php $frequentUse = config('global.frequent_use') @endphp
                            <div class="project-info">
                                <h3>How frequently you use {{ $software->name }}?</h3>
                                <p><?= $frequentUse[$review['frequent_use']]; ?></p>
                            </div>
                        @endif

                        @if( isset($review['software_pricing']) &&  !empty($review['software_pricing']) )
                            <div class="project-info">
                                <h3>How do you find pricing of {{ $software->name }}?</h3>
                                <p>{{ $review['software_pricing'] }}</p>
                            </div>
                        @endif

                        @if( isset($review['strength']) && !empty($review['strength']) )
                            <div class="project-info">
                                <h3>What do you like the most about {{ $software->name }}?</h3>
                                @if(is_array($review['strength']))
                                    @foreach($review['strength'] as $strength)
                                        <p>{{ $strength }}</p>
                                    @endforeach
                                @else
                                    <p>{{ $review['strength'] }}</p>
                                @endif
                            </div>
                        @endif

                        @if( isset($review['weakness']) && !empty($review['weakness']) )
                        <div class="project-info">
                            <h3>What do you like the least about {{ $software->name }}?</h3>
                            @if(is_array($review['weakness']))
                                @foreach($review['weakness'] as $weakness)
                                    <p>{{ $weakness }}</p>
                                @endforeach
                            @else
                                <p>{{ $review['weakness'] }}</p>
                            @endif
                        </div>
                        @endif
                    </div>
                    <button type="button" class="show-full-review">Show full review</button>
                    <button type="button" class="hide-full-review">Hide full review</button>
                </div>
                @if(isset($review['response']) && !empty($review['response']))
                    <div class="review-response">
                    <div class="response-label">Software Response</div>
                    <div class="response-company-wrapper">
                        <div class="response-company-image">
                            <img src="{{ $software->logo }}"
                                  alt="{{$software->name}}">
                        </div>
                        <div class="response-company-info-wrapper">
                            <div class="company-name">{{$software->name}}</div>
                            <p class="company-response"><?= $review['response'] ?></p>
                        </div>
                    </div>
                    <div class="response-date">
                            {{ \Carbon\Carbon::parse($review['response_date'])->diffInYears() < 1 ? 'Posted ' . \Carbon\Carbon::parse($review['response_date'])->diffForHumans() : 'Posted on ' . \Carbon\Carbon::parse($review['response_date'])->format('M d, Y') }}
                    </div>
                </div>
                @endif
            </div>
        </div>
@endif
