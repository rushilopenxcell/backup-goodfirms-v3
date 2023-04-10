@if(isset($softwareMenus) && $softwareMenus->isNotEmpty())
    <?xml version="1.0" encoding="UTF-8"?>
    <urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
        @foreach ($softwareMenus as $softwareMenu)
            <url>
                <loc>{{ route('software.listing', ['slug' => $softwareMenu->slug]) . '/' }}</loc>
                <lastmod>{{ \Carbon\Carbon::now()->format('Y-m-d\TH:i:s\Z') }}</lastmod>
                <changefreq>daily</changefreq>
                <priority>0.8</priority>
            </url>
        @endforeach
    </urlset>
@endif
