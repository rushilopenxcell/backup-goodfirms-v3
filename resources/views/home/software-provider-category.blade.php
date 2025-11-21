@section('softwareProvider')
    @if(!empty($homeList['categoryHomeSoftwareList']))
    <section class="software-provider-category" aria-labelledby="main-software-heading">
        <div class="container">
            <section class="software-provider-segment" aria-labelledby="software-provider-category-heading" role="group">
                <div class="provider-by-category-header">
                    <h2>Most popular software solutions</h2>
                    <p>Browse from 30,000+ verified software backed by real user reviews, so you can find the perfect fit for your business without the guesswork.</p>
                </div>
                <div class="software-segment-listing">
                    @foreach ($homeList['categoryHomeSoftwareList'] as $softwareKey => $software)
                        @php
                            $review_counter = (!empty($software->total_reviews)) ? $software->total_reviews : 0;
                            $average_rating = number_format($software->average, 1, '.', '');
                            $fraction = ($average_rating * 100) / 5;
                        @endphp
                        <div class="software-segment-element">
                            <div class="firm-provider">
                                <div class="provider-logo">
                                    <img loading="lazy" alt="{{ $software->name }}" src="{{ $software->listing_logo }}"  />
                                </div>
                                <div class="provider-info">
                                    <h3 class="{{ ($review_counter > 0) ? 'firm-name' : 'firm-name name-center' }}">
                                        @if($software->is_featured === 2 || $software->is_sponsored === true)
                                            <a title="{{ $software->name }}" class="home-company-sponsor" target="_blank" rel="nofollow" href="{{ $software->website }}">{{ $software->name }}</a>
                                        @else
                                            <a title="{{ $software->name }}" class="home-company-profile" target="_blank" href="{{ route('software.profile', $software->slug) }}">{{ $software->name }}</a>
                                        @endif
                                    </h3>
                                    @if($review_counter > 0)
                                        <div class="review-wrapper">
                                            <span class="rating-star-container-base">
                                                <span class="rating-star-container" style="width: {{$fraction }}%"></span>
                                            </span>
                                            <span class="review-rating">{{ $average_rating }}</span>
                                            <a class="review-count home-company-review-profile" target="_blank" title="{{ $software->name }}" href="{{ route('software.profile', $software->slug) }}#reviews">
                                                {{ $review_counter }} {{ \Illuminate\Support\Str::plural('Review', $review_counter) }}
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="firm-services">
                                <div class="firm-trial software-firm-service">
                                    <span class="service-label">Free Trial</span>
                                    <div class="firm-trial-answer"><b>
                                            @if($software->pricing_plan === 'free')
                                                Available
                                            @else
                                                @if($software->trial === 'yes')
                                                    @php
                                                        $software_trial_period = $software->trial_period;
                                                    @endphp
                                                    @if(!isset(config('global.trial_period_duration', [])[$software->trial_period]))
                                                        @if($software->trial_period > 30)
                                                            @php $software_trial_period = '30plus'; @endphp
                                                        @else
                                                            @php $software_trial_period = 'available'; @endphp
                                                        @endif
                                                    @endif
                                                    {{ config('global.trial_period_duration.' . $software_trial_period, '') }}
                                                @else
                                                    N/A
                                                @endif
                                            @endif
                                        </b>
                                    </div>
                                </div>
                                <div class="firm-entry-level-pricing software-firm-service">
                                    <span class="service-label">Entry Level Price</span>
                                    <div class="firm-entry-level-pricing-answer"><b>
                                        @if($software->pricing_plan === "free")
                                            {{ "Free version" }}
                                        @else
                                            @if(isset($software->package['1']['price']))
                                                {{ "$" . $software->package['1']['price'] . " " . \Illuminate\Support\Facades\Lang::get( 'listing.software_pricing.' . $software->package['1']['units'])}}
                                            @else
                                                {{ "Contact vendor" }}
                                            @endif
                                        @endif
                                        </b>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <a href="{{route('softwareDirectory')}}" class="view-all-services link-button">Find your software</a>
            </section>
        </div>
    </section>
    @endif
@endsection
