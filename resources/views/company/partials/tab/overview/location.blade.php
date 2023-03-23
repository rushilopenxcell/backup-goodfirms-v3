@section('companyOverviewLocation')
    @if($company->locations)
        <div class="profile-locations short">
            <div class="location-header">
                <div class="location-title">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="15">
                        <path
                            d="M11.591 5.795C11.591 2.585 9.006 0 5.795 0S0 2.585 0 5.795 5.795 15 5.795 15s5.795-5.994 5.795-9.205zm-8.494-.114a2.72 2.72 0 0 1 2.699-2.699 2.7 2.7 0 0 1 2.699 2.699 2.7 2.7 0 0 1-2.699 2.699 2.72 2.72 0 0 1-2.699-2.699z"
                            fill="#ff7042"/>
                    </svg>
                    Locations
                </div>
                @if($company->locations()->count() > 1)
                    <button type="button" class="show-all-location">Show All</button>
                    <button type="button" class="show-less-location">Show Less</button>
                @endif
            </div>
            <div class="location-section">
                @foreach($company->locations as $location)
                    @if($location->country_name && $location->street)
                        <div class="profile-location" itemprop="address" itemscope=""
                             itemtype="https://schema.org/PostalAddress">
                            @if($location->country_name)
                                <div class="profile-location-country"
                                     itemprop="addressCountry">{{ country_code_to_country($location->country_name) }}</div>
                            @endif

                            @if($location->street)
                                <div class="profile-location-address">
                                    <span itemprop="streetAddress">{{ $location->street }}</span>,
                                    @if( $location->city || $location->city_id || $location->state || $location->state_id)
                                        @php
                                            $city = $location->getCityAndState();
                                        @endphp
                                        <span itemprop="addressLocality">{{ $city['city'] }}</span>,
                                        <span itemprop="addressRegion">{{ $city['state'] }}</span>
                                    @endif
                                    @if($location->postal_code)
                                        <span itemprop="postalCode">{{ $location->postal_code }}</span>
                                    @endif
                                </div>
                            @endif
                            @if($location->phone)
                                <div class="entity-telephone" itemprop="telephone">{{ $location->phone }}</div>
                            @endif
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    @endif
@endsection
