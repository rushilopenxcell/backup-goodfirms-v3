<urlset xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9 http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd" xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">

    @if( isset($softwareMenus) )
        @foreach ($softwareMenus as $softwareMenu)

            <url>
                <loc>{{ route('software.listing', ['slug' => $softwareMenu->slug]) . '/' }}</loc>
                <lastmod>{{ \Carbon\Carbon::now()->format('Y-m-d') }}</lastmod>
                <changefreq>daily</changefreq>
                <priority>0.8</priority>
            </url>

        @endforeach
    @endif

</urlset>
