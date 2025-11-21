@section('writeReview')
    @if(!empty($homeList['serviceLatestReview']))
    <section class="write-review" role="region" aria-labelledby="new-reviews-heading">
        <h2 id="new-reviews-heading">New reviews from verified customers</h2>
        <div class="new-review-list scrolling-container" role="feed">
            <div class="scrolling-content">@foreach ($homeList['serviceLatestReview'] as $lKey => $review)
                    <div class="review-block" role="article">
                        <div class="review-block-header">
                            <div class="review-img">
                                <img  alt="{{ $review['company']['company_name'] }}" src="{{ $review['company']['listing_logo'] }}"
                                     loading="lazy" width="44" height="44"/>
                            </div>
                            <h3>
                                <a href="{{ $review['company']['profile_url'] }}" title="See {{ $review['company']['company_name'] }} Profile Page">
                                    {{  $review['company']['company_name'] }}
                                </a>
                            </h3>
                        </div>
                        <div class="review-conclusion">
                            {!! $review['conclusion'] !!}
                        </div>
                        <div class="reviewer-details">
                            <div class="review-img">
                                @if( $review['hidden_identity'] <= 2 )
                                    <img alt="{{ $review['client_name'] ?? "" }}" src="" loading="lazy" data-src="{{ $review['client_img'] }}"
                                         class="lazy"
                                         onerror="this.src='https://assets.goodfirms.co/assets/img/default-reviewer.svg';">
                                @else
                                    <svg width="40px" height="40px" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg"
                                         xmlns:xlink="http://www.w3.org/1999/xlink">
                                        <path
                                            d="M23.33375,20.15875 C22.26625,20.15875 21.7525,20.75375 20,20.75375 C18.2475,20.75375 17.7375,20.15875 16.66625,20.15875 C13.9048263,20.15875 11.66625,22.3973263 11.66625,25.15875 L11.66625,26.11125 C11.6669394,27.0974829 12.4662671,27.8968106 13.4525,27.8975 L26.5475,27.8975 C27.5337329,27.8968106 28.3330606,27.0974829 28.33375,26.11125 L28.33375,25.15875 C28.33375,22.3973263 26.0951737,20.15875 23.33375,20.15875 L23.33375,20.15875 Z M26.5475,26.11125 L13.4525,26.11125 L13.4525,25.15875 C13.4525,23.3875 14.89625,21.945 16.66625,21.945 C17.21,21.945 18.09125,22.54 20,22.54 C21.92375,22.54 22.78625,21.945 23.33375,21.945 C25.105,21.945 26.5475,23.38875 26.5475,25.15875 L26.5475,26.11125 Z M20,19.56375 C22.957723,19.5609935 25.3547435,17.163973 25.3575,14.20625 C25.3547435,11.248527 22.957723,8.8515065 20,8.84875 C17.042277,8.8515065 14.6452565,11.248527 14.6425,14.20625 C14.6452565,17.163973 17.042277,19.5609935 20,19.56375 Z M20,10.635 C21.9675,10.635 23.57125,12.23875 23.57125,14.20625 C23.57125,16.17375 21.9675,17.7775 20,17.7775 C18.0325,17.7775 16.42875,16.17375 16.42875,14.20625 C16.42875,12.23875 18.0325,10.635 20,10.635 Z"
                                            id="Shape" fill="#7F8BA5" fill-rule="nonzero" opacity="0.5"></path>
                                    </svg>
                                @endif
                            </div>
                            <div class="reviewer-name-wrap">
                                <div class="reviewer-info">
                                    @switch($review['hidden_identity'])
                                        @case(0)
                                        @case(1)
                                            <div class="reviewer-name"><span>{{ $review['client_name'] }}</span>{{ !empty($review['position']) ? ', ' . $review['position'] : '' }}{{ !empty($review['client_company_name']) && !strripos($review['position'], ' at ')? ' at ' . $review['client_company_name'] : '' }}
                                            </div>
                                            @break
                                        @case(2)
                                            <div class="reviewer-name">{{ $review['client_name'] }}</div>
                                            @break
                                        @case(3)
                                            <div class="reviewer-name">
                                                {{ !empty($review['position']) ? $review['position'] : '' }}{{ !empty($review['client_company_name']) && !strripos($review['position'], ' at ') ? ' at ' . $review['client_company_name'] : '' }}
                                            </div>
                                            @break
                                        @case(4)
                                            <div class="reviewer-name" >Anonymous</div>
                                            @break
                                        @default
                                            <div class="reviewer-name" >Anonymous</div>
                                            @break
                                    @endswitch

                                </div>
                                <div class="review-wrapper">
                                    <span class="rating-star-container-base">
                                        <span class="rating-star-container" style="width:{{ (100 * $review['overall']) / 5 }}%"></span>
                                    </span>
                                    <span class="review-rating">{{ number_format($review['overall'], 1, '.', '') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <a href="{{ route('writeReview') }}" class="link-button review-link">Write a review</a>
    </section>
    @push('inline_js')
        const scrollingContainer = document.querySelector('.scrolling-container');
        const scrollingContent = document.querySelector('.scrolling-content');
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
