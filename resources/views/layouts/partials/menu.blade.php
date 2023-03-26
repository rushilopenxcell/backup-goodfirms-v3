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
                </div>
            </div>
        </div>
    </div>
@endsection

