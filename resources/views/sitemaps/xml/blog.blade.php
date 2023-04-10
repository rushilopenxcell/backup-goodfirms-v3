@if(isset($blogs) && $blogs->isNotEmpty())
    <?xml version="1.0" encoding="UTF-8"?>
    <urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
        @foreach ($blogs as $blog)
            <url>
                <loc>{{ (isset($blog->softwareCategory) && !empty($blog->softwareCategory)) ? route('blog.view.software', ['categorySlug' => $blog->softwareCategory->slug, 'slug' => $blog->slug]) :  route('blog.view', ['slug' => $blog->slug]) }}</loc>
                <lastmod>{{ \Carbon\Carbon::now()->format('Y-m-d\TH:i:s\Z') }}</lastmod>
                <changefreq>weekly</changefreq>
                <priority>0.7</priority>
            </url>
        @endforeach
    </urlset>
@endif
