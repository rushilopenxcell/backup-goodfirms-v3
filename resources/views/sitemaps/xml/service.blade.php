@if(isset($companies) && $companies->isNotEmpty())
    <?xml version="1.0" encoding="UTF-8"?>
    <urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
        @foreach($companies as $company)
            <url>
                <loc>{{ route('company.profile', ['slug' => $company->slug]) }}</loc>
                <lastmod>{{ $company->updated->format('Y-m-d\TH:i:s\Z') }}</lastmod>
                <changefreq>weekly</changefreq>
                <priority>0.7</priority>
            </url>
        @endforeach
    </urlset>
@endif
