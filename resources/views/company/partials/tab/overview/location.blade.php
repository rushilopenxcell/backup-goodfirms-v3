@section('companyOverviewLocation')
    @if(!$locations->isEmpty())
        <div class="profile-locations short">
            <div class="location-header">
                <div class="location-title">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="15">
                        <path
                            d="M11.591 5.795C11.591 2.585 9.006 0 5.795 0S0 2.585 0 5.795 5.795 15 5.795 15s5.795-5.994 5.795-9.205zm-8.494-.114a2.72 2.72 0 0 1 2.699-2.699 2.7 2.7 0 0 1 2.699 2.699 2.7 2.7 0 0 1-2.699 2.699 2.72 2.72 0 0 1-2.699-2.699z"
                            fill="#C5A063"/>
                    </svg>
                    Locations
                </div>
                @if($locations->count() > 1)
                    <button type="button" class="show-all-location">Show All</button>
                    <button type="button" class="show-less-location">Show Less</button>
                @endif
            </div>
            <div class="location-section">
                @foreach($locations as $location)
                    <div class="profile-location" itemprop="address" itemscope=""
                         itemtype="https://schema.org/PostalAddress">
                        <div class="profile-location-country" itemprop="addressCountry">
                            {{ country_code_to_country($location->country_name) }}
                        </div>

                        <div class="profile-location-address">
                            <span itemprop="streetAddress">{{ $location->street }}</span>,
                            @if(!empty($location->town->city))
                                <span itemprop="addressLocality">{{ $location->town->city }}</span>,
                            @endif

                            @if(!empty($location->province->state))
                                <span itemprop="addressLocality">{{ $location->province->state }}</span>
                            @endif

                            @if($location->postal_code)
                                <span itemprop="postalCode">{{ $location->postal_code }}</span>
                            @endif
                        </div>

                        @if($location->phone)
                            <div class="entity-telephone" itemprop="telephone">{{ $location->phone }}</div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif
@endsection
