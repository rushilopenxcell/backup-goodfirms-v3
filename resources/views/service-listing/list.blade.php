@php
    $pageNo = ( !empty($companiesList) && isset($companiesList['current_page']) ) ? $companiesList['current_page'] : 0;
    $sponsorEnd = 0;
@endphp

@include('service-listing.partials.list.header')

@section('serviceList')
    <section id="service-providers" class="firms-wrapper" >
        <div class="container">
            @yield('serviceListHeader')
            <div class="directory-list">
                @if( isset( $menu['subtitle_text'] ) )
                    <h2>{{ $menu['subtitle_text'] }}</h2>
                @elseif( isset( $menu['h2'] ) )
                    <h2>{{ $menu['h2'] }}</h2>
                @endif
                @if(isset($companiesList) && !empty($companiesList['data']))
                    <ul class="firm-directory-list" >
                        @foreach ($companiesList['data'] as $company)

                            @if(isset($companiesList['isSponsorCompanyExists']) && $companiesList['isSponsorCompanyExists'])
                                @if ((!$loop->last && !$loop->first) && $company->sponsor_type <= 0 && (($pageNo === 1 && $sponsorEnd === 0) && request()->query('sort_by') != '1' ))
                                    <li class="call-to-action-banner">
                                        <div class="cta-wrapper firm-wrapper">
                                            <div class="cta-information">
                                                <h4>Want experts to shortlist the right partners for you?</h4>
                                                <p>Our experts review your needs and recommend trusted companies tailored to your project.</p>
                                            </div>
                                            <a href="{{ route('companyRecommendation') }}" class="cta-link">Request a Shortlist</a>
                                        </div>
                                    </li>
                                    @php
                                        /* @var $sponsorEnd */
                                        $sponsorEnd++
                                    @endphp
                                @endif
                            @endif

                            @include('service-listing.partials.list.firm-detail', ['company' => $company])
                        @endforeach
                    </ul>

                    @include('service-listing.partials.bottom-cta')
                    @include('service-listing.partials.pagination')
                    @include('service-listing.partials.why-trust-goodfirms')
                    @yield('bottomCTA')
                    @yield('serviceListingPagination')
                    @yield('whyTrust')

                @else
                    @include('service-listing.partials.list.empty')
                    @yield('serviceEmptyList')
                @endif
            </div>
        </div>
    </section>
@endsection
