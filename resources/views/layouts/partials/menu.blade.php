@php
    use App\Http\Middleware\CheckSSO;
@endphp
@section('menu')
    <div class="menu-insights-wrapper">
        <div class="container">
            <div class="flex space-between menu-container align-center">
                <nav class="menu-wrapper">
                    <ul class="navbar-nav flex align-center">

                        @if(isset($isEnableCategoryMenu) && $isEnableCategoryMenu === true)
                                @include('layouts.partials.category-menu')
                                @yield('category-menu')
                        @endif
                        @if(isset($isEnableServiceCategoryMenu) && $isEnableServiceCategoryMenu === true)
                            <li class="navbar-nav-li">
                                <button type="button" class="navbar-nav-button">Find By Services</button>
                                <div class="allMenu fullWidthMenu">
                                    @include('layouts.partials.service-menu')
                                </div>
                            </li>
                        @else
                            <li class="navbar-nav-li" data-list="menu_list">
                                <button type="button" class="menu-request navbar-nav-button" data-request="/menu?v=main&t=service">Find By Services</button>
                                <div class="allMenu fullWidthMenu"></div>
                            </li>
                        @endif
{{--                        @if(isset($isEnableSoftwareCategoryMenu) && $isEnableSoftwareCategoryMenu === true)--}}
{{--                            <li class="navbar-nav-li">--}}
{{--                                <button type="button" class="navbar-nav-button">Find Software</button>--}}
{{--                                <div class="allMenu softwareMenu">--}}
{{--                                    @include('layouts.partials.software-menu')--}}
{{--                                </div>--}}
{{--                            </li>--}}
{{--                        @else--}}
{{--                            <li class="navbar-nav-li" data-list="menu_list">--}}
{{--                                <button type="button" class="menu-request navbar-nav-button" data-request="/menu?v=main&t=software">Find Software</button>--}}
{{--                                <div class="allMenu softwareMenu"></div>--}}
{{--                            </li>--}}
{{--                        @endif--}}

                            <li class="navbar-nav-li">
                                <button type="button" class="navbar-nav-button">Find By Solutions</button>
                                <div class="allMenu fullWidthMenu">
                                    @include('layouts.partials.solutions-menu')
                                </div>
                            </li>
                            <li class="navbar-nav-li">
                                <button type="button" class="navbar-nav-button">Resources</button>
                                <div class="allMenu otherMenu">
                                    <ul class="left-submenu category-menu-list">
                                        <li class="category-menu"><a class="category-menu-title" href="{{ route('research') }}">Insights</a></li>
                                        <li class="category-menu"><a class="category-menu-title" href="{{ route('blog') }}">Blogs</a></li>
                                        <li class="category-menu"><a class="category-menu-title" href="{{ route('podcast') }}">Podcast</a></li>
                                        <li class="category-menu"><a class="category-menu-title" href="{{ route('pressRelease') }}">Press Releases</a></li>
                                    </ul>
                                </div>
                            </li>
                    </ul>
                    <ul class="mobile-bottom-menu {{!CheckSSO::checkAnyGuardLogin()?'mbm-full':'mbm-half'}}">
                        <li  class="navbar-nav-li write-review-li"><a class="header-write-review" href="{{ route('writeReview') }}">Write a Review</a></li>
                        <li  class="navbar-nav-li write-review-li"><a class="header-write-review" href="{{ route('companyRecommendation') }}">Post a Project</a></li>
                        @if(!CheckSSO::checkAnyGuardLogin())
                            <li class="navbar-nav-li get-started-li"> <a class="singIn gold-ghost-link ghost-link" href="{{ config('global.USER_LOGIN_URL', 'http://account.goodfirms.local/users/login')}}">Sign In</a></li>@endif
                    </ul>
                </nav>
            </div>
        </div>
    </div>
@endsection

