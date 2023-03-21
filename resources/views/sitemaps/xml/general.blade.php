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

    @if (isset($industryMenus))
        {{ "industry menus" }}
        @foreach ($industryMenus as $industryMenu)
            @php
                /**
                 * @var $industryMenu
                 */
                    $url = url('/' . $industryMenu->category_slug . '/' . $industryMenu->slug);
                    $date = $industryMenu->updated;
            @endphp
            <url>
                <loc>{{ $url }}</loc>
                <lastmod>{{ \Carbon\Carbon::now()->format('Y-m-d') }}</lastmod>
                <changefreq>daily</changefreq>
                <priority>0.8</priority>
            </url>
        @endforeach
    @endif

    @if (isset($blogs))
        {{ "blogs" }}
        @foreach ($blogs as $blog)
            @php
                /**
                 * @var $blog
                 * @var $softwareCategorySlug
                 */
                    $url = url('/blog/' . $blog->slug);
                    if($blog->software_category_id)
                        $url = url('/' . $softwareCategorySlug[$blog->software_category_id] . '/blog/' . $blog->slug);

                    $date = $blog->updated
            @endphp
            <url>
                <loc>{{ $url }}</loc>
                <lastmod>{{ \Carbon\Carbon::make($date)->format('Y-m-d') }}</lastmod>
                <changefreq>weekly</changefreq>
            </url>
        @endforeach
    @endif

    @if (isset($static_urls))
        {{ "static urls" }}
        @foreach ($staticUrls as $staticUrl)
            @php
                /**
                 * @var $staticUrl
                 */
                    $url = url('/' . $staticUrl->url);
                    $date = $staticUrl->updated;
            @endphp
            <url>
                <loc>{{ $url }}</loc>
                <lastmod>{{ \Carbon\Carbon::now()->format('Y-m-d') }}</lastmod>
                <changefreq>weekly</changefreq>
                <priority>0.8</priority>
            </url>
        @endforeach
    @endif

    @if (isset($resources))
        {{ "resources" }}
        @foreach ($resources as $resource)
            @php
                /**
                 * @var $resource
                 */
                    $url = url('/resources/' . $resource->slug);
                    $date = $resource->updated;
            @endphp
            <url>
                <loc>{{ $url }}</loc>
                <lastmod>{{ \Carbon\Carbon::make($date)->format('Y-m-d') }}</lastmod>
                <changefreq>weekly</changefreq>
                <priority>0.8</priority>
            </url>
        @endforeach
    @endif
</urlset>
