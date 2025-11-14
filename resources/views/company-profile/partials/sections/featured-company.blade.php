@section('profile-sections-featured-company')
    @if($featuredCompany)
        <section id="featured-companies" class="featured-company-wrapper">
            <div class="container">
                <div class="featured-companies-wrap">
                    <div class="featured-companies-head">
                        <h3>Featured Companies</h3>
                        @if(isUserLoggedIn())
                        <span class="remove-ad">To remove this ad, upgrade to <a href="{{ route('static.goodfirms-pro') }}">Goodfirms <span class="pro">Pro</span></a></span>
                        @endif
                    </div>
{{--                    <div class="featured-companies">--}}
                    <div class="featured-companies-container">
                        <div class="featured-companies-inner-wrap">
                        @foreach($featuredCompany as $fCompany)
                            <div class="featured-company" entity-name="{{ $fCompany['company_name'] }}" entity-id="{{ $fCompany['id'] }}">
                                <div class="company-logo-name">
                                    <div class="company-logo">
                                        <img loading="lazy" alt="{{ $fCompany['company_name'] }}" data-src="{{ $fCompany['listing_logo'] }}" class="lazy" width="38" height="38" src="">
                                    </div>
                                    <h4><a href="{{ $fCompany['profile_url'] }}" target="_blank" class="featured-visit-profile-name" title="See {{ $fCompany['company_name'] }} Reviews">{{ $fCompany['company_name'] }}</a></h4>
                                </div>
                                @if ($fCompany['total_reviews'] > 0)
                                    <div class="review-wrapper">
                                        <span class="review-rating">{{ number_format($fCompany['final_average_rating'], 1, '.', '') }}</span>
                                        <span class="rating-star-container-base"><span class="rating-star-container" style="width: {{ ($fCompany['final_average_rating'] * 100) / 5 }}%"></span></span>
                                        <span class="bar"></span>
                                        <a href="{{ $fCompany['profile_url'] }}" target="_blank" class="featured-visit-profile" title="See {{ $fCompany['company_name'] }} Reviews">{{ $fCompany['total_reviews'] }} {{ Str::plural('Review', $fCompany['total_reviews']) }}</a>
                                    </div>
                                @endif
                                <a class="featured-visit-website" href="{{ $fCompany['website'] }}" target="_blank" rel="nofollow" title="See {{ $fCompany['company_name'] }} Website">Visit Website</a>
                            </div>
                        @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @push('inline_js')
            const scrollingContainer = document.querySelector('.featured-companies-container');
            const scrollingContent = document.querySelector('.featured-companies-inner-wrap');
            let position = 0;
            let speed = 0.5; // Decreased speed (adjust as needed)
            let paused = false;
            let contentWidth = scrollingContent.scrollWidth;
            let itemWidth = scrollingContent.children[0].offsetWidth + 20;

            function scrollContent() {
            if (!paused) {
            position -= speed;

            if (position <= -itemWidth) {
            requestAnimationFrame(() => {
            const firstChild = scrollingContent.firstElementChild;
            scrollingContent.appendChild(firstChild);
            position += itemWidth;
            contentWidth = scrollingContent.scrollWidth;
            });
            }

            scrollingContent.style.transform = `translateX(${position}px)`;
            }
            requestAnimationFrame(scrollContent);
            }

            scrollContent();

            scrollingContainer.addEventListener('mouseover', () => {
            paused = true;
            });

            scrollingContainer.addEventListener('mouseout', () => {
            paused = false;
            });

            window.addEventListener('resize', () => {
            contentWidth = scrollingContent.scrollWidth;
            itemWidth = scrollingContent.children[0].offsetWidth + 20;
            });
        @endpush
    @endif
@endsection
