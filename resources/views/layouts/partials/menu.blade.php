@include('layouts.partials.service-menu')
@include('layouts.partials.software-menu')
@section('menu')
    <div class="menu-insights-wrapper">
        <div class="container">
            <div class="flex space-between menu-container align-center">
                <nav class="menu-wrapper">
                    <ul class="navbar-nav flex space-between align-center">
                        <li class="navbar-nav-li">
                            <button type="button" class="navbar-nav-button">Find Services
                                <svg width="10px" height="6px" viewBox="0 0 10 6" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                    <path d="M1.073.25L-.018 1.341l4.586 4.586 4.586-4.586L8.063.25 4.568 3.745z" fill="#3a7af3"/>
                                </svg>
                            </button>
                            @yield('service-menu')
                        </li>
                        <li class="navbar-nav-li">
                            <button type="button" class="navbar-nav-button">Find Software
                                <svg width="10px" height="6px" viewBox="0 0 10 6" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                    <path d="M1.073.25L-.018 1.341l4.586 4.586 4.586-4.586L8.063.25 4.568 3.745z" fill="#3a7af3"/>
                                </svg>
                            </button>
                            @yield('software-menu')
                        </li>
                    </ul>
                </nav>
                <div class="insights-blog-wrapper flex space-between align-center">
                    @if(isGuestOrReviewerLoggedIn())
                        <a class="write-review-link hyperlink" href="{{ route('writeReview') }}">Write a Review</a>
                    @endif
                    <a class="insights-link" href="{{ route('research') }}">Insights</a>
                    <a class="blogs-link" href="{{ route('blog') }}">Blogs</a>
                    <div class="shortlists-wrapper flex align-center justify-center">
                        <a class="shortlists-link" href="{{url('/shortlists')}}">
                            <svg width="13px" height="16px" viewBox="0 0 13 16" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><g id="Design" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><g id="Homepage" transform="translate(-1511.000000, -88.000000)" fill="#FF7042" fill-rule="nonzero"><g id="Group-16" transform="translate(1501.000000, 80.000000)"><path d="M21.4228856,24 C21.3186425,24 21.2162396,23.9725328 21.1259701,23.920398 L16.0099502,20.9866667 L10.8939303,23.920398 C10.7092533,24.0262653 10.4821772,24.0257921 10.297943,23.9191561 C10.1137087,23.81252 10.00019,23.6158547 10,23.4029851 L10,8.59701493 C10,8.26729269 10.2672927,8 10.5970149,8 L21.4228856,8 C21.7526078,8 22.0199005,8.26729269 22.0199005,8.59701493 L22.0199005,23.4029851 C22.0199005,23.7327073 21.7526078,24 21.4228856,24 Z" id="menu-ic-saved"></path></g></g></g></svg>
                            <span class="shortlists-count">0</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

