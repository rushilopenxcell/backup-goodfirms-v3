<urlset xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9 http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd" xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{{ url('/') }}</loc>
        <changefreq>{{ $siteSettings['changefreq'] }}</changefreq>
        <priority>{{ $siteSettings['priority'] }}</priority>
    </url>

    @if( isset($menus))
        @foreach ($menus as $menu)
            @php
                /**
                * @var $menu
                */
                    if (in_array($menu->focus_id, config('global.SEO_SHORT_MENU_URL_ID')) || in_array($menu->parent_focus_id, config('global.SEO_SHORT_MENU_URL_ID')))
                    {
                        $url = 'https://www.goodfirms.co';
                        if ($menu->tab == 'research')
                            $url = url('/' . $menu->tab);
                    }
                    else if (in_array($menu->category_id, config('global.OLD_MENU_LONG_URL_CATEGORY_ID')))
                    {
                        $url = url('/' . $menu->tab . '/' . $menu->section->slug . '/' . $menu->category_slug);
                    }
                    else
                    {
                        $url = url('/'. $menu->category_slug);
                        if ($menu->tab == 'research')
                            $url = url('/' . $menu->tab . '/' . $menu->category_slug);
                    }

                    if ($menu['is_child'])
                        $url .= '/' . $menu['parent_focus_slug'] . '/' . $menu['slug'];
                    else if (!$menu['is_parent'])
                        $url .= '/' . $menu['slug'];

                    $date = $menu['updated'];
            @endphp
    <url>
        <loc>{{ $url }}</loc>
        <lastmod>{{ \Carbon\Carbon::now()->format('Y-m-d') }}</lastmod>
        <changefreq>daily</changefreq>
        <priority>0.8</priority>
    </url>
        @endforeach
    @endif

</urlset>
