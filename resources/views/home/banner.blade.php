@include('home.shortlist')
@section('banner')
    <section class="banner searchbar">
        <div class="container">
            <div class="headline-searchbar-wrapper">
                <h1>Trusted B2B reviews for <span>finding the best software & IT partners</span></h1>
                <p>Goodfirms is a trusted B2B review and rating platform that helps you explore top-rated companies and software worldwide, compare {{config("global.review_count","")}} verified client reviews, and access in-depth insights to guide your B2B buying decisions in one place.</p>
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
