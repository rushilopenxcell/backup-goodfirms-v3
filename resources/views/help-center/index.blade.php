@extends('layouts.default')

@include('help-center.partials.header')
@section('content')
    <main class="helpCenter">
        @yield('helpCenterHeader')
        <section class="contactFormWrapper">
            <div class="container">
                <div class="contactGroupWrap">
                    <div class="contactWrapList">
                        <div class="contact-plan">
                            <div class="contact-plan-box">
                                <div class="plan-name-box">
                                    <div class="plan-logo">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="none"><path d="M2.695 17.695a2.64 2.64 0 0 1 2.637 2.637v7.031A2.64 2.64 0 0 1 2.695 30H.879A.88.88 0 0 1 0 29.121V18.574a.88.88 0 0 1 .879-.879h1.816zm4.395.774c2.303-1.6 5.432-1.477 7.576.404a2.42 2.42 0 0 0 1.547.58h3.24a1.76 1.76 0 0 1 1.758 1.74v.017c0 .967-.791 1.758-1.758 1.758h-5.42a.87.87 0 1 0 0 1.758h6.879c.738 0 1.442-.299 1.934-.844l.123-.141 3.99-4.605c.635-.689 1.726-.742 2.373-.176a1.61 1.61 0 0 1 .404.44c.398.598.352 1.706-.264 2.514l-4.219 5.625A6.16 6.16 0 0 1 20.332 30h-7.898a20.29 20.29 0 0 1-5.344-.721v-10.81zM20.332 0C25.658 0 30 4.342 30 9.668c0 4.641-3.287 8.525-7.646 9.457-.615-.949-1.687-1.547-2.9-1.547h-3.129c-.181-.018-.274-.017-.439-.141-.879-.773-1.916-1.336-3.024-1.652-1.371-1.67-2.197-3.797-2.197-6.117C10.664 4.342 15.006 0 20.332 0zm0 3.516a.87.87 0 0 0-.879.879v1.055c-.053.018-.105.018-.141.035-.984.404-1.617 1.371-1.617 2.426 0 1.459 1.178 2.637 2.637 2.637a.87.87 0 0 1 .879.879c0 .369-.229.703-.58.826-.439.158-.967-.053-1.441-.615-.299-.369-.861-.422-1.23-.105s-.422.861-.105 1.23c.475.58 1.02.949 1.6 1.143v1.037a.87.87 0 1 0 1.758 0v-1.037h.018c1.037-.387 1.74-1.371 1.74-2.478 0-1.459-1.178-2.637-2.637-2.637a.87.87 0 0 1-.879-.879c0-.352.211-.668.545-.809.387-.176.861-.018 1.283.387.352.334.914.334 1.248-.018s.334-.914-.018-1.248c-.404-.387-.844-.615-1.301-.773V4.395a.87.87 0 0 0-.879-.879z" fill="#C5A063"/></svg>
                                        <h2>Sponsorship</h2>
                                    </div>
                                    <div class="plan-info">
                                        <p>Choose an appropriate sponsorship related query.</p>
                                    </div>
                                </div>
                                <div class="plan-type">
                                    <ul>
                                        <li>
                                            <a href="{{ route('help-center.view', ['contactSlug' => 'sponsorship-become-a-sponsor']) }}">Become a sponsor at Goodfirms</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('help-center.view', ['contactSlug' => 'sponsorship-cancellation-request']) }}">Cancel my sponsorship plan</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('help-center.view', ['contactSlug' => 'sponsorship-upgrade-request']) }}">Upgrade my existing sponsorship plan</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="contact-plan-box">
                                <div class="plan-name-box">
                                    <div class="plan-logo">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="27" height="30" fill="none" ><path d="M2.931 19.288c2.138 2.7 5.325 4.533 8.939 4.879l-2.674 5.348a.88.88 0 0 1-1.489.134l-2.561-3.414H.879a.88.88 0 0 1-.786-1.273l2.838-5.674zm23.211 5.674a.88.88 0 0 1-.786 1.273h-4.268l-2.561 3.414c-.166.223-.427.352-.702.352a.88.88 0 0 1-.787-.485l-2.673-5.348c3.615-.346 6.802-2.179 8.94-4.879l2.837 5.674zM13.117 0a11.25 11.25 0 0 1 11.234 11.234 11.25 11.25 0 0 1-11.234 11.234A11.25 11.25 0 0 1 1.883 11.234 11.25 11.25 0 0 1 13.117 0zm0 3.766a.88.88 0 0 0-.745.413l-2.027 3.239-3.707.928a.88.88 0 0 0-.461 1.417l2.454 2.93-.264 3.813a.88.88 0 0 0 1.205.876l3.545-1.429 3.545 1.429a.88.88 0 0 0 1.205-.876l-.264-3.812 2.455-2.93a.88.88 0 0 0-.461-1.417l-3.707-.928-2.028-3.239a.88.88 0 0 0-.745-.413zm1.471 4.886a.88.88 0 0 0 .532.386l2.689.673-1.78 2.125a.88.88 0 0 0-.203.625l.19 2.766-2.571-1.036a.88.88 0 0 0-.656 0l-2.571 1.036.191-2.766a.88.88 0 0 0-.203-.625L8.426 9.71l2.689-.673a.88.88 0 0 0 .531-.386l1.471-2.351 1.471 2.351z" fill="#C5A063"/></svg>
                                        <h2>Featured Partners</h2>
                                    </div>
                                    <div class="plan-info">
                                        <p>Choose an appropriate featured partnership related query.</p>
                                    </div>
                                </div>
                                <div class="plan-type">
                                    <ul>
                                        <li>
                                            <a href="{{ route('help-center.view', ['contactSlug' => 'featured-badge']) }}">Facing problem using Goodfirms Badge</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('help-center.view', ['contactSlug' => 'featured-goodbox']) }}">Facing problem using Goodfirms Widget</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('help-center.view', ['contactSlug' => 'request-custom-badge']) }}">Want custom badge for my company</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="contact-plan-box">
                                <div class="plan-name-box">
                                    <div class="plan-logo">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="none" ><path d="M15 0A15.02 15.02 0 0 0 0 15a15.02 15.02 0 0 0 15 15 15.02 15.02 0 0 0 15-15A15.02 15.02 0 0 0 15 0zm7.569 13.321l-2.964 2.889.7 4.079a1.13 1.13 0 0 1-1.115 1.322 1.13 1.13 0 0 1-.526-.13L15 19.556l-3.664 1.926a1.13 1.13 0 0 1-1.641-1.192l.7-4.079-2.964-2.889a1.13 1.13 0 0 1 .627-1.929l4.096-.595 1.832-3.712a1.13 1.13 0 0 1 2.029 0l1.832 3.712 4.096.595a1.13 1.13 0 0 1 .627 1.929z" fill="#C5A063"/></svg>
                                        <h2>Reviews</h2>
                                    </div>
                                    <div class="plan-info">
                                        <p>Choose an appropriate review related query.</p>
                                    </div>
                                </div>
                                <div class="plan-type">
                                    <ul>
                                        <li>
                                            <a href="{{ route('help-center.view', ['contactSlug' => 'reviews-activation-status']) }}">Know status of review that I have submitted</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('help-center.view', ['contactSlug' => 'reviews-edit-request']) }}">Make changes in review that I have submitted</a>
                                        </li>
                                        <li>
                                            <a href="/review">I want to submit a review</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="contact-plan-box">
                                <div class="plan-name-box">
                                    <div class="plan-logo">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="31" height="30" fill="#C5A063"><path fill-rule="evenodd" d="M22.645 1.51A1.51 1.51 0 0 0 20.795.039L2.68 4.22a1.51 1.51 0 0 0-1.17 1.471V28.49H.755c-.417 0-.755.338-.755.755s.338.755.755.755h1.507.003.003 6.79v-4.529a1.51 1.51 0 0 1 1.51-1.51h3.019a1.51 1.51 0 0 1 1.51 1.51v4.529h6.79.003.003.752V1.51zM6.793 8.864c-.417 0-.755.338-.755.755v1.51c0 .417.338.755.755.755h1.51c.417 0 .755-.338.755-.755v-1.51c0-.417-.338-.755-.755-.755h-1.51zm-.755 5.284c0-.417.338-.755.755-.755h1.51c.417 0 .755.338.755.755v1.51c0 .417-.338.755-.755.755h-1.51c-.417 0-.755-.338-.755-.755v-1.51zm.755 3.774c-.417 0-.755.338-.755.755v1.51c0 .417.338.755.755.755h1.51c.417 0 .755-.338.755-.755v-1.51c0-.417-.338-.755-.755-.755h-1.51zm3.774-8.303c0-.417.338-.755.755-.755h1.51c.417 0 .755.338.755.755v1.51c0 .417-.338.755-.755.755h-1.51c-.417 0-.755-.338-.755-.755v-1.51zm.755 3.774c-.417 0-.755.338-.755.755v1.51c0 .417.338.755.755.755h1.51c.417 0 .755-.338.755-.755v-1.51c0-.417-.338-.755-.755-.755h-1.51zm-.755 5.284c0-.417.338-.755.755-.755h1.51c.417 0 .755.338.755.755v1.51c0 .417-.338.755-.755.755h-1.51c-.417 0-.755-.338-.755-.755v-1.51zm5.284-9.813c-.417 0-.755.338-.755.755v1.51c0 .417.338.755.755.755h1.51c.417 0 .755-.338.755-.755v-1.51c0-.417-.338-.755-.755-.755h-1.51zm-.755 5.284c0-.417.338-.755.755-.755h1.51c.417 0 .755.338.755.755v1.51c0 .417-.338.755-.755.755h-1.51c-.417 0-.755-.338-.755-.755v-1.51zm.755 3.774c-.417 0-.755.338-.755.755v1.51c0 .417.338.755.755.755h1.51c.417 0 .755-.338.755-.755v-1.51c0-.417-.338-.755-.755-.755h-1.51z"/><path d="M24.154 5.379V30h3.772.002.002 1.508c.417 0 .755-.338.755-.755s-.338-.755-.755-.755h-.755V8.576a1.51 1.51 0 0 0-.834-1.35l-3.694-1.847zM13.588 30h-3.019v-4.529h3.019V30z"/></svg>
                                        <h2>Company</h2>
                                    </div>
                                    <div class="plan-info">
                                        <p>Choose an appropriate company listing related query.</p>
                                    </div>
                                </div>
                                <div class="plan-type">
                                    <ul>
                                        <li>
                                            <a href="{{ route('help-center.view', ['contactSlug' => 'listing-edit-profile']) }}">Make changes in my company profile</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('help-center.view', ['contactSlug' => 'change-company-services']) }}">Change Services & Offerings of my company</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('help-center.view', ['contactSlug' => 'listing-claim-profile']) }}">Claim ownership of an unclaimed company profile</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('help-center.view', ['contactSlug' => 'company-profile-access-request']) }}">Help accessing my company's Goodfirms profile</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('help-center.view', ['contactSlug' => 'listing-activation-status']) }}">Know activation status of company that I have registered</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('help-center.view', ['contactSlug' => 'listing-change-username']) }}">I want to change my login email</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="contact-plan-box">
                                <div class="plan-name-box">
                                    <div class="plan-logo">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="30" fill="none" ><path d="M22.301 28.125h3.074c.518 0 .938.419.938.938s-.419.938-.937.938H6.625c-.518 0-.937-.419-.937-.937s.419-.937.938-.937H9.7l.625-1.875h11.351l.625 1.875zm9.699-7.5v.938c0 1.551-1.324 2.813-2.875 2.813H2.813C1.262 24.375 0 23.113 0 21.563v-.937h32zM29.125 0C30.676 0 32 1.262 32 2.813V18.75h-5.687v-2.812c0-.518-.419-.937-.937-.937h-1.448c-.097-.273-.208-.54-.333-.803l1.024-1.025a.94.94 0 0 0 0-1.326l-2.651-2.651a.94.94 0 0 0-1.326 0l-1.025 1.025-.803-.334V8.438c0-.518-.419-.937-.937-.937h-3.75c-.518 0-.937.419-.937.938v1.448a8.4 8.4 0 0 0-.803.334l-1.025-1.025a.94.94 0 0 0-1.326 0l-2.651 2.651a.94.94 0 0 0 0 1.326l1.025 1.025c-.125.263-.237.53-.334.803H6.625c-.518 0-.937.419-.937.938v2.813H0V2.813C0 1.262 1.262 0 2.813 0h26.313zM16.938 10.578a.94.94 0 0 0 .703.908c.582.149 1.144.384 1.67.694.368.22.837.159 1.14-.145l.854-.852 1.326 1.325-.853.853a.94.94 0 0 0-.145 1.139c.311.527.544 1.09.693 1.671a.94.94 0 0 0 .908.703h1.203v1.875h-3.873c.063-.309.123-.619.123-.937 0-2.585-2.103-4.687-4.687-4.687s-4.687 2.103-4.687 4.688c0 .318.06.629.123.938H7.563v-1.875h1.203a.94.94 0 0 0 .908-.703c.149-.581.383-1.144.694-1.671a.94.94 0 0 0-.145-1.139l-.853-.853 1.325-1.325.853.852c.303.303.774.364 1.14.145.526-.31 1.088-.545 1.67-.694a.94.94 0 0 0 .703-.908V9.375h1.875v1.203zM16 15c1.551 0 2.813 1.262 2.813 2.813 0 .324-.075.637-.182.938h-5.262c-.107-.301-.182-.614-.182-.937C13.188 16.262 14.449 15 16 15zm9.375-11.25c-1.551 0-2.812 1.262-2.812 2.813s1.262 2.813 2.813 2.813 2.813-1.262 2.813-2.812-1.262-2.812-2.812-2.812zm0 1.875a.94.94 0 0 1 .938.938.94.94 0 0 1-.937.938.94.94 0 0 1-.937-.937.94.94 0 0 1 .938-.937z" fill="#C5A063"/></svg>
                                        <h2>Software</h2>
                                    </div>
                                    <div class="plan-info">
                                        <p>Choose an appropriate software listing related query.</p>
                                    </div>
                                </div>
                                <div class="plan-type">
                                    <ul>
                                        <li>
                                            <a href="{{ route('help-center.view', ['contactSlug' => 'software-edit-profile']) }}">Make changes in my software profile</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('help-center.view', ['contactSlug' => 'software-listing-claim-profile']) }}">Claim ownership of software profile</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('help-center.view', ['contactSlug' => 'software-listing-activation-status']) }}">Know activation status of software I that have registered</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('help-center.view', ['contactSlug' => 'software-listing-change-username']) }}">Want to change my login email</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="contactWrapForm">
                        <form method="POST" action="{{ route('help-center.save', ['contactSlug' => 'general-contact-form']) }}"
                              id="general-contact-form" class="general-contact-form"
                              name="general-contact-form">
                            @csrf
                            @method('POST')
                            <input name="type" type="hidden" value="general-contact-form">
                            <div class="margin-25">
                                <h2>Send Message</h2>
                                <p class="gray">Share a few details about your queries and we’ll get back to you soon.</p>
                            </div>
                            <div class="form-group">
                                <label for="fullName" class="required">Your full name</label>
                                <input type="text" class="form-control" autofocus id="fullName" maxlength="60" name="fullName" placeholder="Enter your full name" value="{{ old('fullName') }}">
                                @error('fullName')
                                <label for="fullName" class="error">{{ $message }}</label>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="email" class="required">Email address</label>
                                <input type="email" class="form-control" autofocus id="email" maxlength="60" name="email" placeholder="Enter your email address" value="{{ old('email') }}">
                                @error('email')
                                <label for="email" class="error">{{ $message }}</label>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="company" class="required">Enter company name</label>
                                <input type="text" class="form-control" autofocus id="company" maxlength="50" name="company" placeholder="Enter company name" value="{{ old('company') }}">
                                @error('company')
                                <label for="company" class="error">{{ $message }}</label>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="website" class="required">Website</label>
                                <input type="url" class="form-control" id="website" maxlength="60" name="website" placeholder="Enter website url. e.g. https://www.goodfirms.co" value="{{ old('website') }}">
                                @error('website')
                                <label for="website" class="error">{{ $message }}</label>
                                @enderror
                            </div>

                            <div class="form-group" >
                                <label for="country">Select country</label>
                                <select name="country" id="country">
                                    <option value="">Select country</option>
                                    @foreach($country_list  as $iso2 => $country)
                                        <option value="{{$iso2}}">{{$country}}</option>
                                    @endforeach
                                </select>
                                @error('country')
                                <label for="country" class="error country_error">{{ $message }}</label>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="phone">Phone number</label>
                                <input type="text" class="form-control" autofocus id="phone" maxlength="60" name="phone" placeholder="Enter your phone number. e.g. +1-202-555-0179" value="{{ old('phone') }}">
                                @error('phone')
                                <label for="phone" class="error">{{ $message }}</label>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="message" class="required">Message</label>
                                <textarea class="form-control" id="details" maxlength="1000" rows="4" name="message" placeholder="Type your message...">{{ old('message') }}</textarea>
                                @error('message')
                                <label for="message" class="error">{{ $message }}</label>
                                @enderror
                            </div>

                            <div class="submit-button-wrapper">
                                <input id="hiddenRecaptcha" name="hiddenRecaptcha" type="text" style="opacity: 0; position: absolute; top: 0; left: 0; height: 1px; width: 1px;"/>
                                <div id="gc_element" style="transform:scale(0.87);-webkit-transform:scale(0.87);transform-origin:0 0;-webkit-transform-origin:0 0;" data-callback="recaptchaCallback" data-expired-callback="recaptchaExpired"></div>
                                <button type="submit" class="submit-button link-button">Submit Request</button>
                            </div>
                            @error('hiddenRecaptcha')
                            <label for="hiddenRecaptcha" class="error">{{ $message }}</label>
                            @enderror
                        </form>
                    </div>
                </div>
                @if(!isUserLoggedIn())
                    <div class="grow-your-business">
                        <h3>Grow your business by registering with us.</h3>
                        <a class="get-listed" href="{{ get_user_signup_url() }}">Get Listed</a>
                    </div>
                @endif
            </div>
        </section>
    </main>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset_url('static/css/select2.min.css', true) }}" />
    <link rel="stylesheet" href="{{ url('static/css/contact.css') }}?v={{filemtime('static/css/contact.css')}}">
@endsection

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
    <script type="text/javascript" src="{{ asset_url('static/js/select2.min.js', true) }}"></script>
    <script type="text/javascript" src="{{ asset_url('static/js/jquery.validate.min.js', true) }}"></script>
    <script src="https://www.google.com/recaptcha/api.js?onload=recaptchaOnload&render=explicit"></script>
    <script src="https://cdn.brevo.com/js/sdk-loader.js" async></script>

    <script type="text/javascript">
        function recaptchaOnload() {
            grecaptcha.render('gc_element', {
                sitekey: '{{ env('G_SITE_KEY') }}'
            })
        }

        function recaptchaCallback() {
            $('#hiddenRecaptcha').val(grecaptcha.getResponse()).valid();
        }

        function recaptchaExpired() {
            let interval = setInterval(function() {
                grecaptcha.reset();
                $('#hiddenRecaptcha').val('').valid();
                clearInterval(interval);
            }, 100);
        }

        let brevoEmail = '';
        const urlParams = new URLSearchParams(window.location.search);
        brevoEmail = urlParams.get('email');

       $(document).ready(function () {

            $('#country').select2({});

            $.validator.addMethod('regex', function (value, element, regexp) {
                    if (regexp && regexp.constructor != RegExp)
                        regexp = new RegExp(regexp);
                    else if (regexp.global)
                        regexp.lastIndex = 0;

                    return this.optional(element) || regexp.test(value);
                }
            );

            $('#general-contact-form').validate({
                rules: {
                    fullName: {
                        required: true,
                        regex: /^[a-z ]+$/i,
                        maxlength: 60
                    },
                    email: {
                        required: true,
                        email: true,
                        regex: /^\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]+\b$/i,
                        maxlength: 60
                    },
                    website: {
                        required: true,
                        url: true,
                        maxlength: 60
                    },
                    phone: {
                        regex: /^[\.+)\-( ]*[0-9]{1,3}[\.+)\-( ]*[0-9]{1,4}[\.+)\-( ]*[0-9]{1,4}[\.+)\-( ]*[0-9]*$/i
                    },
                    company: {
                        required: true,
                        maxlength: 50,
                    },
                    message: {
                        required: true
                    },
                    hiddenRecaptcha: {
                        required: true,
                        minlength: '255'
                    }
                },
                errorPlacement: function (error, element) {
                    if (element.next('.select2-container').length)
                        error.insertAfter(element.next('.select2-container'));
                    else if (element.attr('id') == 'hiddenRecaptcha')
                        element.next().append(error);
                    else
                        error.insertAfter(element);
                },
                submitHandler: function(form) {

                    $.ajax({
                        url: "{{ url('/brevo/event') }}",
                        method: "POST",
                        dataType: "json",
                        headers: {
                            'X-CSRF-TOKEN': "{{ csrf_token() }}"
                        },
                        data: JSON.stringify({
                            event_name: 'contact_us_form_submission',
                            identifiers: {
                                email: brevoEmail
                            },
                            properties: {
                                page_url: window.location.href,
                            }
                        }),
                        contentType: "application/json",
                        processData: false,
                    });

                    setTimeout(function () {
                        form.submit();
                    }, 80);

                },
                messages: {
                    fullName: {
                        required: 'Please enter full name',
                        regex: 'Only characters and spaces allowed'
                    },
                    email: {
                        required: 'Please enter email',
                        email: 'Please enter valid email',
                        regex: 'Please enter valid email'
                    },
                    website: {
                        required: 'Please enter website',
                        url: 'Please enter a valid URL'
                    },
                    phone: {
                        regex: 'Please enter valid phone no'
                    },
                    company: {
                        required: 'Please enter company name'
                    },
                    message: {
                        required: 'Please enter message'
                    },
                    hiddenRecaptcha: 'Please confirm that you are not a robot.'
                }
            });
        });
    </script>
@endsection
