<?php

use Carbon\Carbon;

?>
@section('softwareBreadcrumb')
    <div class="breadcrumb">
        <ul itemscope itemtype="https://schema.org/BreadcrumbList">
            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                <a href="{{ url('/') }}"><span>Home</span></a>
                <meta itemprop="item" content="{{ url('/') }}" />
                <meta itemprop="name" content="Home" />
                <meta itemprop="position" content="1" />
            </li>
            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                {{ $softwareCategory->name }}
                <meta itemprop="item" content="{{ url()->current() }}" />
                <meta itemprop="name" content="{{ $softwareCategory->name }}" />
                <meta itemprop="position" content="2" />
            </li>
            <li class="last_update">
                {!! trans_choice('listing.total_software', $softwares->total(), ['total' => $softwares->total()]) !!}
                &nbsp;&nbsp;|&nbsp;&nbsp;{!! __('listing.last_updated', ['date' => Carbon::parse($last_update)->format('M j, Y')]) !!}
            </li>
        </ul>
    </div>
@endsection
