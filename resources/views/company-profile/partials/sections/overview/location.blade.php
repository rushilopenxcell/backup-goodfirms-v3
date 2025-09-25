@php
    use Illuminate\Support\Str;
@endphp

@section('profile-sections-overview-location')
    @if($company->locations->isNotEmpty())
        <div class="profile-locations-wrap flex-column align-items-start gap-15 box-padding single-location">
            @foreach($company->locations as $location)
                <div class="profile-location flex-column gap-15" itemprop="address" itemscope="" itemtype="https://schema.org/PostalAddress">
                    <div class="profile-location-country d-flex align-items-center gap-10">
                        <span class="country-flag d-flex align-items-center">
                            <img src="https://assets.goodfirms.co/countires/{{ $location->country_name }}.svg" class="flag-icon" loading="lazy" alt="{{ country_code_to_country($location->country_name) }}" onerror="this.parentNode.style.display='none'" />
                        </span>
                        <span class="country-name">{{ country_code_to_country($location->country_name) }}</span>
                        <meta itemprop="addressCountry" content="{{$location->country_name}}">
                    </div>
                    <div class="profile-location-address">
                        @php
                            $street = Str::endsWith($location->street, ',') ? Str::replaceLast(',', '', $location->street) : $location->street;
                        @endphp
                        @if(!empty($street))
                            <span itemprop="streetAddress">{{ $street }}</span>,
                        @endif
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

            @if($company->locations->count() > 1)
                <button type="button" class="location-btn" aria-label="Show All Location"></button>
            @endif
        </div>
    @endif
@endsection
