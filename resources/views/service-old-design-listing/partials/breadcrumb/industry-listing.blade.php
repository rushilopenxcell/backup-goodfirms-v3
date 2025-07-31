<?php

use Carbon\Carbon;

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
        <ul itemprop="breadcrumb" itemscope itemtype="https://schema.org/BreadcrumbList">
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
        </ul>
    </div>
@endsection
