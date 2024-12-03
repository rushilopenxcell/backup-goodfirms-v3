@include('company-profile.partials.sections.overview')
@include('company-profile.partials.sections.service-focus')

@section('profile-sections')
    @yield('profile-sections-overview')
    @yield('profile-sections-service-focus')

    @if($company->is_review_tab_enable)
        @include('company-profile.partials.sections.review-analytics')
        @yield('profile-sections-review-analytics')
    @endif

    @if($company->is_portfolio_tab_enable)
        @include('company-profile.partials.sections.portfolio-analytics')
        @yield('profile-sections-portfolio-analytics')
    @endif

    @if(!empty($company->interview))
        @include('company-profile.partials.sections.interview')
        @yield('profile-sections-interview')
    @endif

    @if($company->resources->isNotEmpty())
        @include('company-profile.partials.sections.resources')
        @yield('profile-sections-resources')
    @endif

    <section id="notClaimed" class="notClaimed-wrapper">
        <div class="container">
            <div class="claim-profile-wrapper flex-column gap-20" id="claimed-form-wrapper">
                <div class="section-title box-title">This profile is not claimed</div>
                <div class="claim-profile-section flex-column gap-20">
                    <p>Do you own or represent this business? Enter your business email to claim your GoodFirms profile.</p>
                    <button type="button" class="claim-profile-btn d-flex align-items-center">Request Claim</button>
                </div>
                <div class="errorMsg hide d-flex align-items-center">dfsa</div>
                <div class="claim-profile-form">
                    <form action="" id="RequestClaimForm" class="request-claim-form" method="post" accept-charset="utf-8" novalidate="novalidate">
                        @csrf
                        @method('POST')
                        <input type="hidden" name="request_id" value="{{ $company->id }}">
                        <input type="hidden" name="type" value="service">
                        <div class="form-group-2">
                            <div class="form-group">
                                <label for="first-name" class="required">First Name</label>
                                <input type="text" class="form-control" id="first-name" name="firstname" maxlength="50" placeholder="Enter First Name">
                            </div>
                            <div class="form-group">
                                <label for="last-name" class="required">Last Name</label>
                                <input type="text" class="form-control" id="last-name" name="lastname" maxlength="50" placeholder="Enter last name">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="email" class="required">Email address</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Enter email address">
                        </div>
                        <button type="submit" class="request-claim-btn">Request Claim</button>
                    </form>
                </div>
            </div>
            <div class="claim-profile-wrapper" id="claimed-message">
                <div class="claimed-thanks-message d-flex gap-20">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40"><path d="M20 0c11.046 0 20 8.954 20 20s-8.954 20-20 20S0 31.046 0 20 8.954 0 20 0zm0 3C10.611 3 3 10.611 3 20s7.611 17 17 17 17-7.611 17-17S29.389 3 20 3zm7.855 11.854l.107.097a1.5 1.5 0 0 1 0 2.121l-8.802 8.802a1.5 1.5 0 0 1-2.121 0l-4.152-4.152a1.5 1.5 0 0 1 2.121-2.121l3.091 3.091 7.741-7.741a1.5 1.5 0 0 1 2.014-.097z" fill="#2ecc71"/></svg>
                    <div class="thanks-claimed flex-column gap-10 ">
                        <div class="box-title">Thank you for claimed</div>
                        <div class="claim-profile-section">
                            <p>You have successfully submit request your claim</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
