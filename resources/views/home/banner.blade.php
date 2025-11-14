@include('home.shortlist')
@section('banner')
    <section class="banner searchbar">
        <div class="container">
            <div class="headline-searchbar-wrapper">
                <h1>Trusted B2B Reviews For <span>Top Software Development Companies</span></h1>
                <p>At Goodfirms, we connect you with proven, independently rated companies. Access {{config("global.review_count","")}} verified reviews and detailed business profiles to help you choose the right partner, every time.</p>
                <form class="banner-search-form" method="GET">
                    <div class="service-search-wrapper">
                        <input type="search" autocomplete="off" placeholder="What are you looking for?" name="query" value="" class="live-category-search">
                        <button type="button" class="category-action-button" tabindex="-1" aria-label="Reset Category"></button>
                        <div class="category-results searched-item-results hide"></div>
                    </div>
                    <div class="location-search-wrapper">
                        <input type="search" autocomplete="off" placeholder="Location" name="query" value="" class="live-location-search">
                        <button type="button" class="location-action-button" tabindex="-1" aria-label="Reset Location"></button>
                        <div class="location-results searched-item-results hide"></div>
                    </div>
                    <button type="button" class="banner-search-action" aria-label="Find Companies"></button>
                </form>
            </div>
            @yield('shortlist')
        </div>
    </section>
@endsection
