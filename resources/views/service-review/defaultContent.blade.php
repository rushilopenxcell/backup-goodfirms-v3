@section('defaultContent')
    <section class="write-review-section">
        <div class="container">
            <div class="write-review-wrapper">
                <h1>Write a Review</h1>
                <p>Your review will help other buyers to choose best service providers for their business.</p>
                <div class="write-review-by-type">
                    <div class="telephonic-review-wrapper">
                        <h3>Telephonic Review</h3>
                        <div class="telephonic-review-information">
                            <p>Share your review over a quick phone call, and we'll write it up for you.</p>
                            <a class="schedule-call-link link-button" rel="nofollow" href="https://calendly.com/shirley-goodfirms">Schedule a Call</a>
                        </div>
                    </div>
                    <div class="social-review-wrapper">
                        <h3>Submit Online</h3>
                        <div class="social-review-information">
                            @if(!\App\Http\Middleware\CheckSSO::checkAnyGuardLogin() || empty(auth()->user()->email_verified_at))
                                <div class="signin_social">
                                    <p>Sign in to share your experience of working with any company/software.</p>
                                    <div class="linkedin_btn">
                                        <a href="{{ env('ACCOUNT_DOMAIN_URL', 'http://account.goodfirms.local/') . 'reviewers/systemauth' . '?next=' . urlencode($next) }}">
                                            <div class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="18" fill="none"><path d="M19.984 12.756v4.541c0 .639 0 .639-.729.639h-2.803c-.673 0-.682-.009-.682-.605v-5.676c0-.446-.009-.9-.14-1.337-.215-.748-.729-1.236-1.457-1.303-.944-.084-1.85-.034-2.42.816-.346.521-.458 1.102-.467 1.69l-.009 5.802c0 .597-.009.605-.682.605-1 0-1.99-.008-2.99.009-.392.008-.551-.101-.551-.479V6.365c0-.345.131-.479.514-.471h3.036c.346 0 .523.118.505.446s0 .664 0 1.009c.215-.042.243-.185.327-.277 1.626-1.825 5.484-1.984 7.259-.277.757.723 1.037 1.648 1.196 2.598.177 1.127.084 2.245.093 3.363zM4.559 17.414c0 .395-.14.547-.589.538-1.046-.025-2.083-.017-3.13 0-.383.008-.514-.126-.514-.462V6.399c0-.345.149-.479.523-.479h3.223c.402 0 .486.185.486.505v5.541 5.449zm.29-15.236c0 1.211-1.102 2.211-2.42 2.203S-.018 3.347 0 2.178C.019.959 1.084 0 2.439 0c1.364-.008 2.41.942 2.41 2.178z" fill="currentcolor"></path></svg>
                                            </div>
                                            <div class="txt">Sign in with LinkedIn</div>
                                        </a>
                                    </div>
                                    <div class="google_btn">
                                        <a href="{{ env('ACCOUNT_DOMAIN_URL', 'http://account.goodfirms.local/') . 'reviewers/systemauth/google' . '?next=' . urlencode($next) }}">
                                            <div class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"><path d="M10 8v4h5.658c-.826 2.328-3.05 4-5.658 4a6.01 6.01 0 0 1-6-6 6.01 6.01 0 0 1 6-6 5.91 5.91 0 0 1 3.886 1.448l2.628-3.016A9.91 9.91 0 0 0 10 0C4.486 0 0 4.486 0 10s4.486 10 10 10 10-4.486 10-10V8H10z" fill="#fff"></path></svg>
                                            </div>
                                            <div class="txt">
                                                Sign in with Google
                                            </div>
                                        </a>
                                    </div>
                                    <div class="sign_in_sign_up_btn">
                                        @if(Auth::check())
                                            @php $endpointUrl = "users/verifyemail?next=".urlencode($next); $buttonText = 'Email verify first';@endphp

                                        @else
                                            @php $endpointUrl = "users/login?next=".urlencode($next);$buttonText = 'Sign in with Email'; @endphp
                                        @endif
                                        <a href="{{ env('ACCOUNT_DOMAIN_URL', 'http://account.goodfirms.local/') . $endpointUrl }}">
                                            <div class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none"><path fill="#fff" fill-rule="evenodd" d="m1.606 3.363 6.011 5.826c1.311 1.268 3.454 1.27 4.766 0l6.01-5.826a.13.13 0 0 0-.018-.203 3.86 3.86 0 0 0-2.162-.66H3.787c-.803 0-1.55.246-2.162.66a.13.13 0 0 0-.019.203M0 6.17c0-.613.157-1.191.433-1.7a.14.14 0 0 1 .218-.032l5.934 5.75c1.88 1.824 4.95 1.826 6.83 0l5.934-5.75a.14.14 0 0 1 .218.033c.276.508.433 1.086.433 1.699v7.66c0 2.025-1.7 3.67-3.787 3.67H3.787C1.7 17.5 0 15.855 0 13.83z" clip-rule="evenodd"/></svg>
                                            </div>
                                            <div class="txt">
                                                {{$buttonText}}
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <div class="signin_bottom_txt">
                                    <p>By signing in you agree to our <a href="{{ route('static.terms') }}">Terms of Use</a> and <a href="{{ route('static.privacy') }}">Privacy Policy.</a></p>
                                </div>
                            @else
                                <div class="write-review-link-box">
                                    <p>Share your experience of working with any company/software.</p>
                                    <button type="button" class="go-to-review">
                                        Write a Review
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
