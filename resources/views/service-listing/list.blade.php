@php
    $pageno = ( !empty($companiesList) && isset($companiesList['current_page']) ) ? $companiesList['current_page'] : 0;
    $limitno = ( !empty($companiesList) && isset($companiesList['per_page']) ) ? $companiesList['per_page'] : 0;
    $counterno = ($pageno * $limitno) - $limitno + 1;
    $sponsoerEnd = 0;
@endphp

@include('service-listing.partials.list.header')

@section('serviceList')
    <section id="service-providers" class="firms-wrapper" itemscope itemtype="https://schema.org/ItemList">
        <div class="container">
            @yield('serviceListHeader')
            <div class="directory-list" >
                @if(isset($companiesList) && (isset($companiesList['data']) && !empty($companiesList['data'])))
                    <link itemprop="itemListOrder" href="https://schema.org/ItemListOrderDescending" />
                    <meta content="<?= $companiesList['total'] ?>" itemprop="numberOfItems" />
                    <ul class="firm-directory-list">
                        @foreach ($companiesList['data'] as $company)

                            @include('service-listing.partials.list.firm-detail', ['company' => $company])
                            @if($isSponsorCompanyExists)
                                @if (!$loop->last && ($company['sponsor_type'] <= 0 && ( $pageno == 1 && $sponsoerEnd == 0 ) && request()->query('sort_by') != '1' ))
                                    <li class="call-to-action-banner">
                                        <div class="cta-wrapper firm-wrapper">
                                            <div class="cta-information">
                                                <h4>Need help with finding the right partner?</h4>
                                                <p>Get a hand-picked list of best-fit companies for your project.</p>
                                            </div>
                                            <a href="{{ route('companyRecommendation') }}" class="cta-link">Get a Personalized Shortlist</a>
                                        </div>
                                    </li>
                                    @php($sponsoerEnd++)
                                @endif
                            @endif

                            @php($counterno++)

                        @endforeach
                    </ul>

                    @include('service-listing.partials.bottom-cta')
                    @include('service-listing.partials.pagination')

                    @yield('bottomCTA')
                    @yield('serviceListingPagination')

                @else
                    @include('service-listing.partials.list.empty')
                    @yield('serviceEmptyList')
                @endif
            </div>
        </div>
    </section>
@endsection
