@section('footer')
    <footer id="website-footer">
        <div class="footer-info">
            <div class="container">
                <div class="section-footer">
                    <div class="goodfirms-address">
                        <div class="goodfirms-logo">
                            <a href="{{ route('home') }}" aria-label="goodfirms footer logo">
                                <img alt="Goodfirms" src="https://assets.goodfirms.co/static/goodfirms.svg" loading="lazy" width="190" height="37">
                            </a>
                        </div>
                        <div class="goodfirms_office_address">
                            304 S. Jones Blvd #520<br>Las Vegas, NV 89107<br>United States
                        </div>
                        <div class="footer-social">
                            <a title="Linkedin" target="_blank" rel="nofollow noopener" href="https://www.linkedin.com/company/goodfirms">
                                <img alt="Goodfirms Linkedin" src="https://assets.goodfirms.co/static/social-in.svg" loading="lazy" width="25" height="25">
                            </a>
                            <a title="Facebook" rel="nofollow noopener" href="https://www.facebook.com/goodfirms" target="_blank">
                                <img alt="Goodfirms Facebook" src="https://assets.goodfirms.co/static/social-fb.svg" loading="lazy" width="25" height="25">
                            </a>
                            <a title="Twitter" rel="nofollow noopener" href="https://x.com/GoodFirms" target="_blank">
                                <img alt="Goodfirms Twitter" src="https://assets.goodfirms.co/static/social-x.svg" loading="lazy" width="25" height="25">
                            </a>
                            <a title="Instagram" rel="nofollow noopener" href="https://www.instagram.com/goodfirms_/" target="_blank">
                                <img alt="Goodfirms Instagram" src="https://assets.goodfirms.co/static/insta.svg" loading="lazy" width="25" height="25">
                            </a>
                            <a title="Youtube" rel="nofollow noopener" href="https://www.youtube.com/@GoodFirms" target="_blank">
                                <img alt="Goodfirms Youtube" src="https://assets.goodfirms.co/static/social-yt.svg" loading="lazy" width="25" height="25">
                            </a>
                        </div>
                        <div class="privacy flex gap-15">
                            <a href="{{ route('static.privacy') }}">Privacy</a><a href="{{ route('static.terms') }}">Terms of use</a>
                        </div>
                    </div>
                    <div class="footer-lists">
                        <div class="list-title">About</div>
                        <ul class="no-padding">
                            <li><a href="{{ route('static.why-goodfirms') }}">Why Goodfirms</a></li>
                            <li><a href="{{ route('help-center') }}">Contact Us</a></li>
                            <li><a href="{{ route('glossary') }}" target="_blank">Glossary</a></li>
                            <li><a href="{{ route('blog') }}">Blogs</a></li>
                            <li><a class="help-center-link" target="_blank" href="https://help.goodfirms.co/">Help Center</a></li>
                            <li><a href="{{ route('pressRelease') }}">Press Releases</a></li>
                        </ul>
                    </div>
                    <div class="footer-lists">
                        <div class="list-title">For User</div>
                        <ul class="no-padding">
                            <li><a href="{{ route('static.research-methodology') }}">Research Methodology</a></li>
                            <li><a href="{{ route('serviceDirectory') }}">Find Services</a></li>
                            <li><a href="{{ route('softwareDirectory') }}">Find Software</a></li>
                            <li><a href="{{ route('research') }}">Insights</a></li>
                            @if(isGuestOrUserLoggedIn())
                                <li><a class="footer-write-review" href="{{ route('writeReview') }}">Write a Review</a></li>
                            @endif
                            <li><a href="{{ route('companyRecommendation') }}">Post a Project</a></li>
                        </ul>
                    </div>
                    <div class="footer-lists">
                        <div class="list-title">For Business</div>
                        <ul class="no-padding">
                            @php
                                $userSignupUrl = get_user_signup_url();
                                $userLoginUrl = get_user_login_url();
                            @endphp
                            <li><a href="{{ route('static.get-listed') }}">Get Listed</a></li>
                            <li><a href="{{ $userLoginUrl }}" class="{{ ($userLoginUrl === 'javascript:;') ? 'reviewer-logged-in-error' : '' }}">Vendor Login</a></li>
                            <li><a href="{{ route('static.vendors') }}">Why Get Listed?</a></li>
                            <li><a href="{{ route('static.goodfirms-pro') }}">Buy Goodfirms <span class="pro">Pro</span></a></li>
                            <li><a href="{{ route('static.sponsors') }}">Sponsorship Pricing</a></li>
                        </ul>
                    </div>

                </div>
            </div>
        </div>
        <div class="footer-copyright flex align-center justify-center">Copyright © Goodfirms {{ date('Y') }} | All rights reserved</div>
    </footer>
    <div class="backdrop-transparent hide"></div>
@endsection
