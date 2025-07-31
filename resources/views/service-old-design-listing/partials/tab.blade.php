<?php

use Carbon\Carbon;

    $total_firms = (isset($companiesList['total'])) ? $companiesList['total'] : 0;
    $total_firms = $total_firms ? '<strong>' . $total_firms . '</strong> Companies' : "No company available";
?>
@section('serviceTab')
    <div class="page-header-meta">
        <div class="last_update">
            {!! $total_firms !!}&nbsp;&nbsp;|&nbsp;&nbsp;Rankings updated: {{ Carbon::parse(isset($companiesList['last_update']) ? $companiesList['last_update'] : now())->format('M j, Y') }}
        </div>
        @if(!empty($menu->tab_url))
            <div class="listing-tabs">
                <a href="{{ url($menu->tab_url) }}">Leaders Matrix</a>
            </div>
        @else
            @if(isset($listingType) && $listingType === 'oldListing')
                @include('service-old-design-listing.partials.tab.old-tab')
                @yield('tab')
            @elseif(isset($listingType) && $listingType === 'seoListing')
                @include('service-old-design-listing.partials.tab.seo-tab')
                @yield('tab')
            @elseif(isset($listingType) && $listingType === 'industryListing')
            @else
                @include('service-old-design-listing.partials.tab.old-tab')
                @yield('tab')
            @endif
        @endif
    </div>
@endsection
