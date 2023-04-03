<urlset xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9 http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd" xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @foreach($companyProfiles as $companyProfile)
        <url>
            <loc>{{ url('/company/' . $companyProfile->slug) }}</loc>
            <lastmod>{{ $companyProfile->updated->format('Y-m-d') }}</lastmod>
            <changefreq>weekly</changefreq>
        </url>
    @endforeach
</urlset>
