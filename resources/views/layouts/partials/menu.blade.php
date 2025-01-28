@section('menu')
    <div class="menu-insights-wrapper">
        <div class="container">
            <div class="flex space-between menu-container align-center">
                <nav class="menu-wrapper">
                    <ul class="navbar-nav flex space-between align-center">

                        @if(isset($isEnableCategoryMenu) && $isEnableCategoryMenu === true)

                            @if(isset($menu) && !in_array($menu['id'],[829,831,830]) )
                                @include('layouts.partials.category-menu')
                                @yield('category-menu')
                            @endif
                        @endif
                        @if(isset($isEnableServiceCategoryMenu) && $isEnableServiceCategoryMenu === true)
                            <li class="navbar-nav-li">
                                <button type="button" class="navbar-nav-button">Find Services</button>
                                <div class="allMenu">
                                    @include('layouts.partials.service-menu')
                                </div>
                            </li>
                        @else
                            <li class="navbar-nav-li" data-list="menu_list">
                                <button type="button" class="menu-request navbar-nav-button" data-request="/menu?v=main&t=service">Find Services</button>
                                <div class="allMenu"></div>
                            </li>
                        @endif
                        @if(isset($isEnableSoftwareCategoryMenu) && $isEnableSoftwareCategoryMenu === true)
                            <li class="navbar-nav-li">
                                <button type="button" class="navbar-nav-button">Find Software</button>
                                <div class="allMenu softwareMenu">
                                    @include('layouts.partials.software-menu')
                                </div>
                            </li>
                        @else
                            <li class="navbar-nav-li" data-list="menu_list">
                                <button type="button" class="menu-request navbar-nav-button" data-request="/menu?v=main&t=software">Find Software</button>
                                <div class="allMenu softwareMenu"></div>
                            </li>
                        @endif
                    </ul>
                </nav>
                <div class="insights-blog-wrapper flex space-between align-center">
                    @if(isGuestOrUserLoggedIn())
                        <a class="write-review-link hyperlink" href="{{ route('writeReview') }}">Write a Review</a>
                    @endif
                    <a class="insights-link" href="{{ route('research') }}">Insights</a>
                    <a class="blogs-link" href="{{ route('blog') }}">Blogs</a>
                </div>
            </div>
        </div>
    </div>
@endsection

