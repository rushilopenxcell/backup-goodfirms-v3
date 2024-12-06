@section('profile-sections-review-analytics-analytics')
    <div class="profile-review-analytics-wrap flex-column gap-30">
        <div class="profile-review-metrics-section-wrap justify-content-start gap-10">
            <div class="profile-review-metrics-wrap">
                <dl>
                    <dd class="review-metrics-accent">{{ $company->total_reviews }}</dd>
                    <dt class="review-metrics-title">Total Reviews</dt>
                </dl>
            </div>
            <div class="profile-review-metrics-wrap">
                <dl>
                    <dd class="review-metrics-accent">{!! Number::format($company->final_average_rating, 1) !!}/5</dd>
                    <dt class="review-metrics-title">Overall Rating</dt>
                </dl>
            </div>
            <div class="profile-review-metrics-wrap">
                <dl>
                    <dd class="review-metrics-accent">{{ $company->latest_review_count }}</dd>
                    <dt class="review-metrics-title">Recent Reviews</dt>
                </dl>
            </div>
        </div>
        <div class="profile-review-user-says-section-wrap flex-column gap-20">
            <h4 class="review-analytics-subtitle box-title box-sub-title">What User‘s Say</h4>
            <div class="profile-review-user-says-wrap flex-column gap-15">
                <div class="user-conclusion-wrap flex-column gap-5">
                    <q>They were very autonomous, proactive, professional, and always open to help.</q>
                    <div class="user-information d-flex align-items-center gap-10">
                        <div class="reviewer-image d-flex flex-center">
                            <img alt="Baptiste Caruana" src="https://assets.goodfirms.co/assets/img/default-reviewer.svg" onerror="this.src='https://assets.goodfirms.co/assets/img/default-reviewer.svg';">
                        </div>
                        <div class="user-name">Baptiste Caruana , Product Manager & Engineering Manager at Ada Support
                            <span class="custom_tooltip" data-content="<i>Verified</i>"><i class="icon-verified"></i></span></div>
                    </div>
                </div>
                <div class="user-conclusion-wrap flex-column gap-5">
                    <q>Instinctools was available almost all the time when we needed it.</q>
                    <div class="user-information d-flex align-items-center gap-10">
                        <div class="reviewer-image d-flex flex-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="12" fill="none">
                                <path opacity=".5" d="M7.001 7.095c-.64 0-.949.357-2 .357s-1.358-.357-2-.357a3 3 0 0 0-3 3v.572a1.07 1.07 0 0 0 1.072 1.072h7.857a1.07 1.07 0 0 0 1.072-1.072v-.572a3 3 0 0 0-3-3zm1.928 3.572H1.072v-.572A1.93 1.93 0 0 1 3 8.166c.326 0 .855.357 2 .357 1.154 0 1.672-.357 2-.357a1.93 1.93 0 0 1 1.928 1.928v.572zM5 6.738c.852-.001 1.669-.34 2.272-.942a3.22 3.22 0 0 0 .942-2.272A3.22 3.22 0 0 0 5 .309a3.22 3.22 0 0 0-2.272.942c-.603.603-.942 1.42-.942 2.272s.34 1.669.942 2.272 1.42.942 2.272.942zM5 1.38c1.18 0 2.143.962 2.143 2.143S6.181 5.666 5 5.666s-2.143-.962-2.143-2.143S3.82 1.38 5 1.38z" fill="#7f8ba5"></path>
                            </svg>
                        </div>
                        <div class="user-name">Anonymous <span class="custom_tooltip" data-content="<i>Verified</i>"><i class="icon-verified"></i></span></div>
                    </div>
                </div>
                <div class="user-conclusion-wrap flex-column gap-5">
                    <q>I was pleasantly surprised that there was no need for hand-holding and project management from our side.</q>
                    <div class="user-information d-flex align-items-center gap-10">
                        <div class="reviewer-image d-flex flex-center">
                            <img alt="Nick Slavsky" src="https://assets.goodfirms.co/assets/img/default-reviewer.svg" onerror="this.src='https://assets.goodfirms.co/assets/img/default-reviewer.svg';">
                        </div>
                        <div class="user-name">Nick Slavsky , Engineering Manager at Ada Support
                            <span class="custom_tooltip" data-content="<i>Verified</i>"><i class="icon-verified"></i></span></div>
                    </div>
                </div>
                <div class="user-conclusion-wrap flex-column gap-5">
                    <q>I’m super pleased. Their work is reliable and functional. They take pride in being strong technologists.</q>
                    <div class="user-information d-flex align-items-center gap-10">
                        <div class="reviewer-image d-flex flex-center">
                            <img alt="Dimitri Popolov" src="https://assets.goodfirms.co/assets/img/default-reviewer.svg" onerror="this.src='https://assets.goodfirms.co/assets/img/default-reviewer.svg';">
                        </div>
                        <div class="user-name">Dimitri Popolov , Tech Lead at CANet
                            <span class="custom_tooltip" data-content="<i>Verified</i>"><i class="icon-verified"></i></span></div>
                    </div>
                </div>
                <div class="user-conclusion-wrap flex-column gap-5">
                    <q>We were impressed with how everything is organized and communicated, the affordable costs, skills, reliability and availability.</q>
                    <div class="user-information d-flex align-items-center gap-10">
                        <div class="reviewer-image d-flex flex-center">
                            <img alt="Thomas Imboden" src="https://assets.goodfirms.co/assets/img/default-reviewer.svg" onerror="this.src='https://assets.goodfirms.co/assets/img/default-reviewer.svg';">
                        </div>
                        <div class="user-name">Thomas Imboden , Head of Web Office at Non-profit
                            <span class="custom_tooltip" data-content="<i>Verified</i>"><i class="icon-verified"></i></span></div>
                    </div>
                </div>
            </div>
        </div>
        @if($company->review_strength_weakness->isNotEmpty())
            <div class="profile-review-strength-weakness-section-wrap {{ ($company->review_strength_weakness->count() === 1) ? 'single-block' : '' }}">
                @if(($strengths = $company->review_strength_weakness->get('strength', collect())) && $strengths->isNotEmpty())
                    <div class="strength-containers flex-column gap-15">
                        <h4 class="review-analytics-subtitle box-title box-sub-title">What User’s Like The Most</h4>
                        <ul class="strength-weakness-wrapper flex-column gap-10">
                            @foreach($strengths as $strength)
                                <li>{{ $strength }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @if(($weaknesses = $company->review_strength_weakness->get('weakness', collect())) && $weaknesses->isNotEmpty())
                    <div class="weakness-containers flex-column gap-15">
                        <h4 class="review-analytics-subtitle box-title box-sub-title">What User’s Like The Least</h4>
                        <ul class="strength-weakness-wrapper flex-column gap-10">
                            @foreach($weaknesses as $weakness)
                                <li>{{ $weakness }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endif
    </div>
@endsection
