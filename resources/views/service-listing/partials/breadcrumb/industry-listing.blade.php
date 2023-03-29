<?php

use Carbon\Carbon;

    $total_firms = (isset($companiesList) && isset($companiesList['total'])) ? $companiesList['total'] : 0;
    $total_firms = $total_firms ? '<strong>' . $total_firms . '</strong> Companies' : "No company available";
    $parentMenuList = (isset($parentMenuList)) ? $parentMenuList : [];
    $menu = (isset($menu)) ? $menu : [];
    $parentMenu = [];

    foreach ($parentMenuList as $pMenu) {
        if ($pMenu['is_parent'] == 1)
            $parentMenu[$pMenu['category_id']] = $pMenu;
    }

    $tempMenu = $parentMenu[$menu['category_id']];
    $parentMenuName = $tempMenu['name'];

    if (in_array($tempMenu['category_id'], config('global.OLD_MENU_LONG_URL_CATEGORY_ID')))
        $url = url($tempMenu['tab'] . '/' . $tempMenu['section']['slug'] . '/' . $tempMenu['category_slug']);
    else
        $url = url($tempMenu['category_slug']);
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
            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                <a href="<?= $url ?>"><span>{{ $parentMenuName }}</span></a>
                <meta itemprop="item" content="{{ $url }}" />
                <meta itemprop="name" content="{{ $parentMenuName }}" />
                <meta itemprop="position" content="2" />
            </li>
            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                <span>{{ ucwords( $menu['name'] ) }}</span>
                <meta itemprop="item" content="{{ url()->current() }}" />
                <meta itemprop="name" content="{{ ucwords( $menu['name'] ) }}" />
                <meta itemprop="position" content="3" />
            </li>
            <?php
                if( $last_update ) {
                    ?>
                        <li class="last_update" >
                            <div>{!! $total_firms !!}&nbsp;&nbsp;|&nbsp;&nbsp;Last updated: {{ Carbon::parse($last_update)->format('M j, Y') }}</div>
                        </li>
                    <?php
                }
            ?>
        </ul>
    </div>
@endsection
