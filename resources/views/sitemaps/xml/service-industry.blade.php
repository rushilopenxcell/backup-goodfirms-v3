@if(isset($industryMenus) && $industryMenus->isNotEmpty())
    <?xml version="1.0" encoding="UTF-8"?>
    <urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
        @foreach ($industryMenus as $menu)
            <url>
                @if(!empty($menu->url))
                    <loc>{{ url($menu->url) }}</loc>
                @else
                    <loc>{{ route('service.listing.industry', ['categorySlug' => $menu->category_slug, 'industrySlug' => $menu->slug]) }}</loc>
                @endif
                <lastmod>{{ \Carbon\Carbon::now()->format('Y-m-d\TH:i:s\Z') }}</lastmod>
                <changefreq>daily</changefreq>
                <priority>0.9</priority>
            </url>
        @endforeach
    </urlset>
@endif
