@include('layouts.partials.service-menu')
@include('layouts.partials.category-menu')
@include('layouts.partials.software-menu')
@section('menu')
    <div class="menu-insights-wrapper">
        <div class="container">
            <div class="flex space-between menu-container align-center">
                <nav class="menu-wrapper">
                    <ul class="navbar-nav flex space-between align-center">
                        <li class="navbar-nav-li">
                            <button type="button" class="navbar-nav-button">Mobile App Development</button>
                            @yield('category-menu')
                        </li>
                        <li class="navbar-nav-li">
                            <button type="button" class="navbar-nav-button">Find Services</button>
                            @yield('service-menu')
                        </li>
                        <li class="navbar-nav-li">
                            <button type="button" class="navbar-nav-button">Find Software</button>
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

