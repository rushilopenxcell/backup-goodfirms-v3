@section('newCompanies')
    @if(!empty($homeList['getLatestCompanies']))
        <section class="new-companies">
                <h2>Our Newly Enrolled Companies</h2>
                <div class="new-company-list scrolling-container">
                    <div class="scrolling-content">
                    @foreach ($homeList['getLatestCompanies'] as $cKey => $company)
                            <div class="new-firm">
                                <div class="new-firm-header">
                                    <div class="firm-img">
                                        <img property="image" alt="{{ $company['company_name'] }}" src="" data-src="{{ $company['listing_logo'] }}"
                                             loading="lazy" class="lazy" width="44" height="44"/>
                                    </div>
                                    <h3 class="custom_tooltip" data-content="<i>{{$company['company_name']}}</i>">
                                        <a href="{{ $company['profile_url'] }}"  title="See {{ $company['company_name'] }} Profile Page">
                                            {{ $company['company_name'] }}
                                        </a>
                                    </h3>
                                </div>
                                <p class="tagline">{{ $company['tagline'] }}</p>
                                <div class="firm-services">
                                    <div class="firm-pricing custom_tooltip" data-content="<i>Hourly Rate</i>" data-tooltip-position=".icon-wrapper">
                                        <div class="icon-wrapper"><i class="price-icon"></i></div>
                                        <span>{{ $company['hourly_rate']==='NA'?'NA':$company['hourly_rate'].'/hr' }}</span>
                                    </div>
                                    <div class="firm-employees custom_tooltip" data-content="<i>Employees</i>" data-tooltip-position=".icon-wrapper">
                                        <div class="icon-wrapper"><i class="employee-icon"></i></div>
                                        <span>{{ $company['total_employees'] }}</span>
                                    </div>
                                    <div class="firm-founded custom_tooltip" data-content="<i>Founded</i>" data-tooltip-position=".icon-wrapper">
                                        <div class="icon-wrapper"><i class="founded-icon"></i></div>
                                        <span>{{ $company['founded_year'] }}</span>
                                    </div>
                                    @if(!empty($company['country']))
                                    <div class="firm-location custom_tooltip" data-content="<i>Location</i>" data-tooltip-position=".icon-wrapper">
                                        <div class="icon-wrapper"><i class="location-icon"></i></div>
                                        <span>{{ $company['country'] }}</span>
                                    </div>
                                    @endif
                                </div>
                            </div>
                    @endforeach
                    </div>
                </div>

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
