<urlset xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9 http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd" xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{{ url('/') }}</loc>
        <changefreq>{{ $siteSettings['changefreq'] }}</changefreq>
        <priority>{{ $siteSettings['priority'] }}</priority>
    </url>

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

</urlset>
