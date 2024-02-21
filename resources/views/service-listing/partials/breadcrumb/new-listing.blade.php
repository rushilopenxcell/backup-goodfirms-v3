<?php

use Carbon\Carbon;

    $total_firms = (isset($companiesList) && isset($companiesList['total'])) ? $companiesList['total'] : 0;
    $total_firms = $total_firms ? '<strong>' . $total_firms . '</strong> Companies' : "No company available";
?>
@section('breadcrumb')
    <div class="breadcrumb">
        <ul itemscope itemtype="https://schema.org/BreadcrumbList">
            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                <a href="{{ url('/') }}"><span>Home</span></a>
                <meta itemprop="item" content="{{ url('/') }}" />
                <meta itemprop="name" content="Home" />
                <meta itemprop="position" content="1" />
            </li>
            @foreach($menu->breadcrumbs as $breadcrumb)
                @if(!empty(trim($breadcrumb->title)))
                    @if(!empty($breadcrumb->url) && !$loop->last)
                        <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                            <a href="{{ url($breadcrumb->url) }}">
                                <span>{{ trim($breadcrumb->title) }}</span>
                            </a>
                            <meta itemprop="item" content="{{ url($breadcrumb->url) }}" />
                            <meta itemprop="name" content="{{ trim($breadcrumb->title) }}" />
                            <meta itemprop="position" content="{{ $loop->iteration + 1 }}" />
                        </li>
                    @else
                        <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                            <span>{{ trim($breadcrumb->title) }}</span>
                            <meta itemprop="item" content="{{ url()->current() }}" />
                            <meta itemprop="name" content="{{ trim($breadcrumb->title) }}" />
                            <meta itemprop="position" content="{{ $loop->iteration + 1 }}" />
                        </li>
                    @endif
                @endif
            @endforeach
            <li class="last_update">
                <div>{!! $total_firms !!}&nbsp;&nbsp;|&nbsp;&nbsp;Last updated: {{ Carbon::parse(isset($companiesList['last_update']) ? $companiesList['last_update'] : now())->format('M j, Y') }}</div>
            </li>
        </ul>
    </div>
@endsection
