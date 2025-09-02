@php
    use App\Http\Middleware\CheckSSO;
@endphp
@section('menu')
    <div class="menu-insights-wrapper">
        <div class="container">
            <div class="flex space-between menu-container align-center">
                <nav class="menu-wrapper">
                    <ul class="navbar-nav flex space-between align-center">

                        @if(isset($isEnableCategoryMenu) && $isEnableCategoryMenu === true)
                                @include('layouts.partials.category-menu')
                                @yield('category-menu')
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
                            @if(!CheckSSO::checkAnyGuardLogin())
                                <li class="navbar-nav-li get-started-li"><a class="get-started link-button" href="{{ route('static.get-listed') }}">Get Started</a></li>
                            @endif
                    </ul>
                </nav>
            </div>
        </div>
    </div>
@endsection

