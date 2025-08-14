@php
    $pageNo = ( !empty($companiesList) && isset($companiesList['current_page']) ) ? $companiesList['current_page'] : 0;
    $sponsorEnd = 0;
@endphp

@include('service-old-design-listing.partials.list.header')

@section('serviceList')
    <section id="service-providers" class="firms-wrapper" itemprop="mainEntity" itemscope itemtype="https://schema.org/ItemList">
        <div class="container">
            @yield('serviceListHeader')
            <div class="directory-list">
                @if(isset($companiesList) && !empty($companiesList['data']))
                    <meta content="{{ $companiesList['total'] }}" itemprop="numberOfItems" />
                    <ul class="firm-directory-list">
                        @foreach ($companiesList['data'] as $company)

                            @if(isset($companiesList['isSponsorCompanyExists']) && $companiesList['isSponsorCompanyExists'])
                                @if ((!$loop->last && !$loop->first) && $company->sponsor_type <= 0 && (($pageNo === 1 && $sponsorEnd === 0) && request()->query('sort_by') != '1' ))
                                    <li class="call-to-action-banner">
                                        <div class="cta-wrapper firm-wrapper">
                                            <div class="cta-information">
                                                <h4>Need assistance in finding the best match for your requirements?</h4>
                                                <p>Let experts help you find the top industry players.</p>
                                            </div>
                                            <a href="{{ route('companyRecommendation') }}" class="cta-link">Get a Personalized Shortlist</a>
                                        </div>
                                    </li>
                                    @php
                                        /* @var $sponsorEnd */
                                        $sponsorEnd++
                                    @endphp
                                @endif
                            @endif

                            @include('service-old-design-listing.partials.list.firm-detail', ['company' => $company])
                        @endforeach
                    </ul>

                    @include('service-old-design-listing.partials.bottom-cta')
                    @include('service-old-design-listing.partials.pagination')
                    @include('service-old-design-listing.partials.why-trust-goodfirms')
                    @yield('bottomCTA')
                    @yield('serviceListingPagination')
                    @yield('whyTrust')
                @else
                    @include('service-old-design-listing.partials.list.empty')
                    @yield('serviceEmptyList')
                @endif
            </div>
        </div>
    </section>
@endsection
