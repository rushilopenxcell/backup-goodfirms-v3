<urlset xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9 http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd" xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{{ url('/') }}</loc>
        <changefreq>{{ $siteSettings['changefreq'] }}</changefreq>
        <priority>{{ $siteSettings['priority'] }}</priority>
    </url>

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

</urlset>
