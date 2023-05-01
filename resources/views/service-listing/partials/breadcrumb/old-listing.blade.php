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
            @php
                $ptype = !empty($ptype) ? $ptype : '';
                $slug = !empty($slug) ? $slug : '';
                $child_slug = !empty($child_slug) ? $child_slug : '';
                $position = 3;
            @endphp
            @if( !empty($slug) )
                <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                    <a href="{{ url('directory/' . $parent_type . '/' . $ptype) }}">
                        <span>{{ ucwords(str_replace('-', ' ', $ptype)) }}</span>
                    </a>
                    <meta itemprop="item" content="{{ url('directory/' . $parent_type . '/' . $ptype) }}" />
                    <meta itemprop="name" content="{{ ucwords(str_replace('-', ' ', $ptype)) }}" />
                    <meta itemprop="position" content="2" />
                </li>

                @if( !empty($child_slug) )
                    <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                        <a href="{{ url('directory/' . $secondlevel_parent_section . '/' . $ptype . '/' . $slug) }}">
                            <span>{{ str_replace('-', ' ', $slug) }}</span>
                        </a>
                        <meta itemprop="item" content="{{ url('directory/' . $secondlevel_parent_section . '/' . $ptype . '/' . $slug) }}" />
                        <meta itemprop="name" content="{{ str_replace('-', ' ', $slug) }}" />
                        <meta itemprop="position" content="3" />
                    </li>
                    @php
                        $position = 4;
                    @endphp
                @endif

                @if (!empty($child_slug))

                    @php
                        $ftitle = str_replace('-', ' ', $child_slug);
                    @endphp

                    @if ($ftitle == 'kiev')
                        @php
                            $ftitle = 'kyiv';
                        @endphp
                    @endif
                    @php
                        $lastTitle = $ftitle;
                    @endphp

                @elseif ($type == 'country')
                    @php
                        if(country_code_to_country( $country_slug ))
                            $lastTitle = country_code_to_country( $country_slug );
                        else
                            $lastTitle = str_replace( '-', ' ', $country_slug );
                    @endphp
                @else
                    @if ($slug == 'kiev')
                        @php
                            $slug = 'kyiv';
                        @endphp
                    @endif
                    @php
                        $lastTitle = ucwords(str_replace('-', ' ', $slug));
                    @endphp
                @endif

                <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                    <span>{{ $lastTitle }}</span>
                    <meta itemprop="item" content="{{ url()->current() }}" />
                    <meta itemprop="name" content="{{ $lastTitle }}" />
                    <meta itemprop="position" content="{{ $position }}" />
                </li>
            @else
                <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                    <span itemprop="name">
                        @php
                            $lasttitle = str_replace('-', ' ', $ptype)
                        @endphp
                        {{ !empty($slug) ? " > " . country_code_to_country($slug) : '' }}
                        @php
                            $lasttitle = ucwords($lasttitle);
                        @endphp
                        {{ $lasttitle }}
                    </span>
                    <meta itemprop="item" content="{{ url()->current() }}" />
                    <meta itemprop="position" content="2" />
                </li>
            @endif

            <li class="last_update">
                <div>{!! $total_firms !!}&nbsp;&nbsp;|&nbsp;&nbsp;Last updated: {{ Carbon::parse(isset($companiesList['last_update']) ? $companiesList['last_update'] : now())->format('M j, Y') }}</div>
            </li>
        </ul>
    </div>
@endsection
