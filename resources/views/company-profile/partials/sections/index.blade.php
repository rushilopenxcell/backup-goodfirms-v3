@include('company-profile.partials.sections.overview')
@include('company-profile.partials.sections.service-focus')

@section('profile-sections')
    @yield('profile-sections-overview')
    @yield('profile-sections-service-focus')

    @if($company->is_review_tab_enable)
        @include('company-profile.partials.sections.review-analytics')
        @yield('profile-sections-review-analytics')
    @else
        <section id="review_analytics" class="profile-review-analytics-section">
            <div class="container">
                <div class="profile-review-analytics-section-wrap flex-column gap-30 border-lite-radius box-padding">
                    <h3 class="profile-review-analytics-title box-main-title">Review Analytics of {{ $company->company_name }}<button type="button" class="collapse"></button></h3>
                    <div class="empty-review-wrap flex-column align-items-center gap-30">
                        <div class="empty-review-icon">
                            <img src="data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iVVRGLTgiPz4KPHN2ZyB3aWR0aD0iMTYycHgiIGhlaWdodD0iMTQ3cHgiIHZpZXdCb3g9IjAgMCAxNjIgMTQ3IiB2ZXJzaW9uPSIxLjEiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgeG1sbnM6eGxpbms9Imh0dHA6Ly93d3cudzMub3JnLzE5OTkveGxpbmsiPgogICAgPHBhdGggZD0iTTE0NC43ODY3NTgsMCBDMTU0LjE2OTg1OCwwIDE2MS44MjQyNjUsNy41NzM3NDI5MyAxNjEuOTk3MDE3LDE2Ljk0ODQ3ODcgTDE2MiwxNy4yNzI0NTA1IEwxNjIsOTMuMzk1NTAxMyBDMTYyLDEwMi44MTIxMDIgMTU0LjQ1MjIxOSwxMTAuNDkxNjQgMTQ1LjEwOTYxOSwxMTAuNjY0OTU5IEwxNDQuNzg2NzU4LDExMC42Njc5NTIgTDc3LjI1OTk3OTQsMTEwLjY2Nzk1MiBMNDMuMzM5MDA0NCwxNDUuMjk5NjY4IEM0Mi40MTA3OTcsMTQ2LjI0ODQzMSA0MS4xNjAwMDM4LDE0Ni43NTMxOTcgMzkuODg1NzI3LDE0Ni43NTMxOTcgQzM5LjI2ODk4MTksMTQ2Ljc1MzE5NyAzOC42NDcyOTMsMTQ2LjYzNDEzNyAzOC4wNTQwMzEzLDE0Ni4zOTEwNTUgQzM2LjMwNDY2OTksMTQ1LjY3MzE2MyAzNS4xMzkyMzY0LDE0NC4wMDI0MDYgMzUuMDUyMTc1NSwxNDIuMTIxOTAyIEwzNS4wNDY5MzYsMTQxLjg5NTI4MiBMMzUuMDQ2OTM2LDExMC42Njc5NTIgTDE3LjIxMzI0MTcsMTEwLjY2Nzk1MiBDNy44MzAxNDE3NiwxMTAuNjY3OTUyIDAuMTc1NzM0OTgzLDEwMy4wOTU0MjEgMC4wMDI5ODI4NTMyMSw5My43MTk1MTQ0IEwwLDkzLjM5NTUwMTMgTDAsMTcuMjcyNDUwNSBDMCw3Ljg1NzA3NTI5IDcuNTQ3NzgwNjQsMC4xNzYzMzk0NjMgMTYuODkwMzgwNCwwLjAwMjk5MzExMzQgTDE3LjIxMzI0MTcsMCBMMTQ0Ljc4Njc1OCwwIFogTTQwLjY1ODIwNCw0Ni45ODkyMDA5IEM0MC4yMjk0NTE0LDQ2Ljk4OTIwMDkgMzkuODM0MTUwNCw0Ny4yMTEzNDMxIDM5LjYwNTc0MzEsNDcuNTcxNTEyMSBMMzkuNTM1OTcxNyw0Ny42OTY1NjUyIEwzNS45NjA4NjM1LDU1LjA0MjI1ODUgTDI3Ljk2NjA3MzYsNTYuMjE5OTU4MyBMMjcuODI3MjEzLDU2LjI0ODYxMzcgQzI3LjQxODc5MTEsNTYuMzU3NjE3OCAyNy4wODgyNjExLDU2LjY3MDE2MDggMjYuOTU1ODA1OCw1Ny4wODM1NjU0IEMyNi44MjMzNTA1LDU3LjQ5NzA0NjIgMjYuOTA5NTE0MSw1Ny45NDY4NDI1IDI3LjE3Njc2OTYsNTguMjc4NDE0MyBMMjcuMjcyNTEwNCw1OC4zODQzNDc2IEwzMy4wNTc1NDI5LDY0LjEwMTI5MjggTDMxLjY5MTM1NzgsNzIuMTc1MzI5NCBMMzEuNjc1MzI4LDcyLjMxODEwMzMgQzMxLjY1MTM2NTksNzIuNzQ1NjYxMSAzMS44NDIzNTk5LDczLjE2MDg4NTMgMzIuMTg5MTkxNSw3My40MTYzODkyIEMzMi40MDcxOTcxLDczLjU3NzAzMDcgMzIuNjY1NDE2NSw3My42NTg3NDczIDMyLjkyNDg4NzQsNzMuNjU4NzQ3MyBDMzMuMDc0MjUsNzMuNjU4NzQ3MyAzMy4yMjQwODE5LDczLjYzMTY3MjMgMzMuMzY2OTIxMyw3My41NzY5NTE0IEwzMy41MDcxNTM0LDczLjUxMjk5NCBMNDAuNjU4MTIwNiw2OS43MDEzMzA3IEw0Ny44MDkwMDQ0LDczLjUxMjk5NCBMNDcuOTUwMTQ3OCw3My41NzcwOTQyIEM0OC4wOTM5Njg3LDczLjYzMTcxOTkgNDguMjQ0OTExMyw3My42NTgxNzYzIDQ4LjM5NDc3NDUsNzMuNjU4NzQ3MyBDNDkuMDg1MTY3Myw3My42NTc3MzIyIDQ5LjY0NDQ4OTcsNzMuMDkwMDMwNSA0OS42NDQ0ODk3LDcyLjM4OTg1NjUgTDQ5LjYzNjUwMTIsNzIuMjQ1NyBMNDguMjU4NzgxNyw2NC4xMDEzNzczIEw1NC4wNDM4MTQyLDU4LjM4NDM0NzYgTDU0LjEzOTU3NzcsNTguMjc4NDE0NSBDNTQuNDA2ODk0MSw1Ny45NDY4NDM0IDU0LjQ5MzA1NzYsNTcuNDk3MDU0NiA1NC4zNjA2MDIzLDU3LjA4MzY1IEM1NC4yMjgwNzE5LDU2LjY3MDE2OTIgNTMuODk3NjAyLDU2LjM1NzYxODYgNTMuNDg5MTkyOSw1Ni4yNDg2NzU0IEw1My4zNTAzMzQ1LDU2LjIyMDA0MjkgTDQ1LjM1NTc5NDksNTUuMDQyMzQzMSBMNDEuNzgwNDM2NCw0Ny42OTY1NjUyIEw0MS43MTA2NDI0LDQ3LjU3MTUxMjEgQzQxLjQ4MjE3NTEsNDcuMjExMzQzIDQxLjA4Njg4MTYsNDYuOTg5MjAwOSA0MC42NTgyMDQsNDYuOTg5MjAwOSBaIE0xMjEuNjU4MjA0LDQ2Ljk4OTIwMDkgQzEyMS4yMjk0NTEsNDYuOTg5MjAwOSAxMjAuODM0MTUxLDQ3LjIxMTM0MzEgMTIwLjYwNTc0Myw0Ny41NzE1MTIxIEwxMjAuNTM1OTcyLDQ3LjY5NjU2NTIgTDExNi45NjA4NjMsNTUuMDQyMjU4NSBMMTA4Ljk2NjA3NCw1Ni4yMTk5NTgzIEwxMDguODI3MjEzLDU2LjI0ODYxMzcgQzEwOC40MTg3OTEsNTYuMzU3NjE3OCAxMDguMDg4MjYxLDU2LjY3MDE2MDggMTA3Ljk1NTgwNiw1Ny4wODM1NjU0IEMxMDcuODIzMzUsNTcuNDk3MDQ2MiAxMDcuOTA5NTE0LDU3Ljk0Njg0MjUgMTA4LjE3Njc2OSw1OC4yNzg0MTQzIEwxMDguMjcyNTEsNTguMzg0MzQ3NiBMMTE0LjA1NzU0Myw2NC4xMDEyOTI4IEwxMTIuNjkxMzU4LDcyLjE3NTMyOTQgTDExMi42NzUzMjgsNzIuMzE4MTAzMyBDMTEyLjY1MTM2Niw3Mi43NDU2NjExIDExMi44NDIzNiw3My4xNjA4ODUzIDExMy4xODkxOTIsNzMuNDE2Mzg5MiBDMTEzLjQwNzE5Nyw3My41NzcwMzA3IDExMy42NjU0MTcsNzMuNjU4NzQ3MyAxMTMuOTI0ODg3LDczLjY1ODc0NzMgQzExNC4wNzQyNSw3My42NTg3NDczIDExNC4yMjQwODIsNzMuNjMxNjcyMyAxMTQuMzY2OTIxLDczLjU3Njk1MTQgTDExNC41MDcxNTMsNzMuNTEyOTk0IEwxMjEuNjU4MTIxLDY5LjcwMTMzMDcgTDEyOC44MDkwMDQsNzMuNTEyOTk0IEwxMjguOTUwMTQ4LDczLjU3NzA5NDIgQzEyOS4wOTM5NjksNzMuNjMxNzE5OSAxMjkuMjQ0OTExLDczLjY1ODE3NjMgMTI5LjM5NDc3NSw3My42NTg3NDczIEMxMzAuMDg1MTY3LDczLjY1NzczMjIgMTMwLjY0NDQ5LDczLjA5MDAzMDUgMTMwLjY0NDQ5LDcyLjM4OTg1NjUgTDEzMC42MzY1MDEsNzIuMjQ1NyBMMTI5LjI1ODc4Miw2NC4xMDEzNzczIEwxMzUuMDQzODE0LDU4LjM4NDM0NzYgTDEzNS4xMzk1NzgsNTguMjc4NDE0NSBDMTM1LjQwNjg5NCw1Ny45NDY4NDM0IDEzNS40OTMwNTgsNTcuNDk3MDU0NiAxMzUuMzYwNjAyLDU3LjA4MzY1IEMxMzUuMjI4MDcyLDU2LjY3MDE2OTIgMTM0Ljg5NzYwMiw1Ni4zNTc2MTg2IDEzNC40ODkxOTIsNTYuMjQ4Njc1NCBMMTM0LjM1MDMzNCw1Ni4yMjAwNDI5IEwxMjYuMzU1Nzk1LDU1LjA0MjM0MzEgTDEyMi43ODA0MzYsNDcuNjk2NTY1MiBMMTIyLjcxMDY0Miw0Ny41NzE1MTIxIEMxMjIuNDgyMTc1LDQ3LjIxMTM0MyAxMjIuMDg2ODgyLDQ2Ljk4OTIwMDkgMTIxLjY1ODIwNCw0Ni45ODkyMDA5IFogTTgxLjE1ODIwNDMsMjcuOTM5NTI0OCBDODAuNTc2OTMwNSwyNy45Mzk1MjQ4IDgwLjA0MjE3MSwyOC4yNDU1MzQ1IDc5Ljc0NDIzNCwyOC43Mzg3MTA2IEw3OS42NzQ3OTM3LDI4Ljg2NTgzNTIgTDc0Ljk0OTA3NiwzOC40ODUxOTU2IEw2NC4zODEyNTAzLDQwLjAyNzQyMTUgTDY0LjIzOTQyNzYsNDAuMDU0NDk0MSBDNjMuNjgwNDA4Niw0MC4xODY3ODc4IDYzLjIyNTQxMjgsNDAuNjAzMDkxMiA2My4wNDU4Mzg4LDQxLjE1ODMzNTUgQzYyLjg2NzUxMTksNDEuNzA5ODI1NSA2Mi45ODg5NjYsNDIuMzEwNjQ5NCA2My4zNTc3ODk0LDQyLjc0Njk4MDQgTDYzLjQ2NDQ3MTQsNDIuODYxNzQwOCBMNzEuMTExMzUzNCw1MC4zNDgyMTY2IEw2OS4zMDU0NzY2LDYwLjkyMTM1OTggTDY5LjI4NjM0MDMsNjEuMDc3MjA0OCBDNjkuMjQzMzMzOSw2MS42NDgwMTIzIDY5LjQ5NjU4NzEsNjIuMjA1NzcyNyA2OS45NjM1MzI2LDYyLjU0NjU1NzEgQzcwLjI1MTcwMDksNjIuNzU2OTIxMSA3MC41OTMwMjU0LDYyLjg2MzkzMDkgNzAuOTM2MDA0Miw2Mi44NjM5MzA5IEM3MS4xNDY1OTk3LDYyLjg2MzkzMDkgNzEuMzU3OTAxMSw2Mi44MjM1OTA2IDcxLjU1NzkzNzgsNjIuNzQyMDAyNiBMNzEuNzA1NjY2MSw2Mi42NzMwNjM1IEw4MS4xNTgwOTQxLDU3LjY4MTU5OTcgTDkwLjYxMDQxMTcsNjIuNjczMDYzNSBMOTAuNzU5MDg3Niw2Mi43NDIyMDQ3IEM5MC45NjA0Nzk0LDYyLjgyMzc2NzkgOTEuMTczNDA0Miw2Mi44NjMxMzMzIDkxLjM4NDcwNTUsNjIuODYzOTMwOSBDOTIuMjk3MjkzNyw2Mi44NjI2MDE2IDkzLjAzNjYyNzksNjIuMTE5MTgyNiA5My4wMzY2Mjc5LDYxLjIwMjI4ODIgQzkzLjAzNjYyNzksNjEuMTE3MjEyMSA5My4wMzAyNTYsNjEuMDMzNTYzOCA5My4wMTc5Njk4LDYwLjk1MTkwMTIgTDkxLjIwNDk0NSw1MC4zNDgzMjc0IEw5OC44NTE4MjcsNDIuODYxNzQwOCBMOTguOTU4NTM0Myw0Mi43NDY5ODA1IEM5OS4zMjc0NDI3LDQyLjMxMDY1MDEgOTkuNDQ4ODk2Nyw0MS43MDk4MzQ3IDk5LjI3MDU2OTgsNDEuMTU4NDQ2MyBDOTkuMDkwODk0MSw0MC42MDMwOTk4IDk4LjYzNTk4NDQsNDAuMTg2Nzg4NSA5OC4wNzY5NzkzLDQwLjA1NDU4MTMgTDk3LjkzNTE1ODQsNDAuMDI3NTMyMyBMODcuMzY3NjYzNSwzOC40ODUzMDYzIEw4Mi42NDE2MTUsMjguODY1ODM1MiBMODIuNTcyMTUxMiwyOC43Mzg3MTA3IEM4Mi4yNzQxMjgsMjguMjQ1NTM0NSA4MS43MzkzNzY0LDI3LjkzOTUyNDggODEuMTU4MjA0MywyNy45Mzk1MjQ4IFoiIGZpbGw9IiM3NTc5ODIiIG9wYWNpdHk9IjAuMDk3NDY4IiBmaWxsLXJ1bGU9Im5vbnplcm8iPjwvcGF0aD4KPC9zdmc+" alt="No Review">
                        </div>
                        <div class="empty-review-message box-title">No reviews submitted yet.</div>
                        <a class="empty-review-link" href="http://goodfirms.local/review/66040">Be the first one to review</a>
                    </div>
                </div>
            </div>
        </section>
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
