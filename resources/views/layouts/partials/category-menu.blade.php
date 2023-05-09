@section('category-menu')
    <div class="allMenu ">
        <ul class="left-submenu category-menu-list" id="service-category-menu">
            <li class="category-menu">
                <button type="button" name="Platforms" class="service-title">Platforms</button>
                <div class="mega-sub-menu">
                    <ul>
                        <li><a href="{{url('directory/platform/app-development/iphone')}}">iPhone</a></li>
                        <li><a href="{{url('directory/platform/app-development/android')}}">Android</a></li>
                        <li><a href="{{url('directory/platform/app-development/ipad')}}">iPad</a></li>
                        <li><a href="{{url('directory/platform/app-development/windows')}}">Windows</a></li>
                        <li><a href="{{url('directory/platform/app-development/blackberry')}}">Blackberry</a></li>
                        <li><a href="{{url('directory/platform/app-development/wearable')}}">Wearable</a></li>
                        <li><a href="{{url('directory/platform/app-development/hybrid')}}">Hybrid</a></li>
                    </ul>
                </div>
            </li>
            <li class="category-menu">
                <button type="button" name="Countries" class="service-title">Countries</button>
                <div class="mega-sub-menu">
                    <ul>
                        <li><a href="{{url('directory/country/app-development/in')}}">India</a></li>
                        <li><a href="{{url('directory/country/app-development/us')}}">United States</a></li>
                        <li><a href="{{url('directory/country/app-development/gb')}}">United Kingdom</a></li>
                        <li><a href="{{url('directory/country/app-development/au')}}">Australia</a></li>
                        <li><a href="{{url('directory/country/app-development/ca')}}">Canada</a></li>
                        <li><a href="{{url('directory/country/app-development/ua')}}">Ukraine</a></li>
                        <li><a href="{{url('directory/country/app-development/by')}}">Belarus</a></li>
                        <li><a href="{{url('directory/country/app-development/ru')}}">Russia</a></li>
                        <li><a href="{{url('directory/country/app-development/ru')}}">Russia</a></li>
                        <li class="browse-all-menu-link"><a href="{{route('serviceDirectory')}}#app-development&countries">Browse all countries</a></li>
                    </ul>
                </div>
            </li>
            <li class="category-menu">
                <button type="button" name="States" class="service-title">States</button>
                <div class="mega-sub-menu">
                    <ul>
                        <li><a href="{{url('directory/state/app-development/washington')}}">Washington</a></li>
                        <li><a href="{{url('directory/state/app-development/texas')}}">Texas</a></li>
                        <li><a href="{{url('directory/state/app-development/ohio')}}">Ohio</a></li>
                        <li><a href="{{url('directory/state/app-development/new-york')}}">New York</a></li>
                        <li><a href="{{url('directory/state/app-development/illinois')}}">Illinois</a></li>
                        <li><a href="{{url('directory/state/app-development/georgia')}}">Georgia</a></li>
                        <li><a href="{{url('directory/state/app-development/florida')}}">Florida</a></li>
                        <li><a href="{{url('directory/state/app-development/california')}}">California</a></li>
                        <li><a href="{{url('directory/state/app-development/california')}}">California</a></li>
                        <li class="browse-all-menu-link"><a href="{{route('serviceDirectory')}}#app-development&states">Browse all states</a></li>
                    </ul>
                </div>
            </li>
            <li class="category-menu">
                <button type="button" name="Cities" class="service-title">Cities</button>
                <div class="mega-sub-menu">
                    <ul>
                        <li><a href="{{url('directory/city/app-development/los-angeles')}}">Los Angeles</a></li>
                        <li><a href="{{url('directory/city/app-development/san-francisco')}}">San Francisco</a></li>
                        <li><a href="{{url('directory/city/app-development/boston')}}">Boston</a></li>
                        <li><a href="{{url('directory/city/app-development/atlanta')}}">Atlanta</a></li>
                        <li><a href="{{url('directory/city/app-development/chicago')}}">Chicago</a></li>
                        <li><a href="{{url('directory/city/app-development/seattle')}}">Seattle</a></li>
                        <li><a href="{{url('directory/city/app-development/austin')}}">Austin</a></li>
                        <li><a href="{{url('directory/city/app-development/houston')}}">Houston</a></li>
                        <li><a href="{{url('directory/city/app-development/houston')}}">Houston</a></li>
                        <li class="browse-all-menu-link"><a href="{{route('serviceDirectory')}}#app-development&cities">Browse all cities</a></li>
                    </ul>
                </div>
            </li>
            <li class="category-menu">
                <button type="button" name="Industries" class="service-title">Industries</button>
                <div class="mega-sub-menu">
                    <ul>
                        <li><a href="{{url('app-development/education')}}">Education</a></li>
                        <li><a href="{{url('app-development/social')}}">Social</a></li>
                        <li><a href="{{url('app-development/financial')}}">Financial</a></li>
                        <li><a href="{{url('app-development/startups')}}">Startups</a></li>
                        <li><a href="{{url('app-development/enterprise')}}">Enterprise</a></li>
                        <li><a href="{{url('app-development/ecommerce')}}">E-commerce</a></li>
                        <li><a href="{{url('app-development/business-intelligence')}}">Business Intelligence</a></li>
                        <li><a href="{{url('app-development/real-estate')}}">Real Estate</a></li>
                        <li><a href="{{url('app-development/real-estate')}}">Real Estate</a></li>
                        <li class="browse-all-menu-link"><a href="{{route('serviceDirectory')}}#app-development&industries">Browse all industries</a></li>
                    </ul>
                </div>
            </li>

        </ul>
    </div>
@endsection
