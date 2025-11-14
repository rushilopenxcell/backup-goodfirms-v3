<?php
use Carbon\Carbon;
$total_firms = $companiesList['total'] ?? 0;
$totalFirms = $total_firms ? '<strong>' . $total_firms . '</strong> Companies' : "No company available";
?>
@section('introduction')
    <div class="page-introduction">
        @if ($menu['heading_description'])
            @php
                $description = strip_tags($menu['heading_description']);
                $description = nl2br($description);
            @endphp
            <div @class(['page-intro-text', 'head-content-more' => (strlen($description) > 650),'m-head-content-more' => (strlen($description) > 145)])>
                @else
                    <div class="page-intro-text">
                        @endif

                        @if( !empty( trim( $menu['heading_text'] ) ))
                            <h1>{{ trim( $menu['heading_text'] ) }}</h1>
                        @endif
                        @php $lastUpdated = $companiesList['last_update'] ?? now(); @endphp
                        @if ($menu['heading_description'])
                            <div @class(['introduction-text', 'mini-content' => (strlen($description) > 650)])>{!! $menu['heading_description'] !!}</div>
                            @if(strlen($description) > 145)
                                <button type="button" class="read-more-intro" aria-label="Toggle expanded description"
                                        aria-expanded="false">Read more
                                </button>
                            @endif
                        @endif
                        <div class="disclaimer">Goodfirms follows a total trust approach to verify reviews and evaluate companies—helping you make the right choice every time. Select placements go for our sponsors. <a href="#why-trust">[How Goodfirms ensures trust]</a></div>
                        <div class="firms-navbar">
                            <div class="firms_count_update"><span content="{{$total_firms}}" class="total-firms">{!! $totalFirms !!}</span><span>|</span><span class="last_update">Rankings updated: {{ Carbon::parse($companiesList['last_update'] ?? now())->format('M j, Y') }}</span></div>
                            @if(!empty($menu->tab_url))
                                <div class="listing-tabs">
                                    <a href="{{ url($menu->tab_url) }}">Leaders Matrix</a>
                                </div>
                            @else
                                @if(isset($listingType) && $listingType === 'oldListing')
                                    @include('service-listing.partials.tab.old-tab')
                                    @yield('tab')
                                @elseif(isset($listingType) && $listingType === 'seoListing')
                                    @include('service-listing.partials.tab.seo-tab')
                                    @yield('tab')
                                @elseif(isset($listingType) && $listingType === 'industryListing')
                                @else
                                    @include('service-listing.partials.tab.old-tab')
                                    @yield('tab')
                                @endif
                            @endif
                        </div>
                    </div>
            </div>
@endsection
