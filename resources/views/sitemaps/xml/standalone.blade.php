<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
    <url>
        <loc>{{ route('home') }}</loc>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
    </url>
    @if (isset($staticUrls) && !empty($staticUrls))
        @foreach ($staticUrls as $staticUrl)
            <url>
                <loc>{{ (isset($staticUrl['slug']) && !empty($staticUrl['slug'])) ? route($staticUrl['name'], ['slug' => $staticUrl['slug']]) : route($staticUrl['name']) }}</loc>
                <lastmod>{{ \Carbon\Carbon::now()->format('Y-m-d\TH:i:s\Z') }}</lastmod>
            </url>
        @endforeach
    @endif
</urlset>
