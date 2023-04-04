<urlset xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9 http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd" xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{{ url('/') }}</loc>
        <changefreq>{{ $siteSettings['changefreq'] }}</changefreq>
        <priority>{{ $siteSettings['priority'] }}</priority>
    </url>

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
