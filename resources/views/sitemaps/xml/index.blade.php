<?xml version="1.0" encoding="UTF-8"?>
<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9 http://www.sitemaps.org/schemas/sitemap/0.9/siteindex.xsd">
    @if(isset($serviceDirectorySitemaps) && !empty($serviceDirectorySitemaps))
        @for($index = 1; $index <= $serviceDirectorySitemaps; $index++)
            <sitemap>
                <loc>{{ route('serviceDirectorySitemap', ['page' => $index]) }}</loc>
            </sitemap>
        @endfor
    @endif

    @if(isset($serviceIndustrySitemaps) && !empty($serviceIndustrySitemaps))
        @for($index = 1; $index <= $serviceIndustrySitemaps; $index++)
            <sitemap>
                <loc>{{ route('serviceIndustrySitemap', ['page' => $index]) }}</loc>
            </sitemap>
        @endfor
    @endif

    @if(isset($softwareDirectorySitemaps) && !empty($softwareDirectorySitemaps))
        @for($index = 1; $index <= $softwareDirectorySitemaps; $index++)
            <sitemap>
                <loc>{{ route('softwareDirectorySitemap', ['page' => $index]) }}</loc>
            </sitemap>
        @endfor
    @endif

    @if(isset($serviceProfileSitemaps) && !empty($serviceProfileSitemaps))
        @for($index = 1; $index <= $serviceProfileSitemaps; $index++)
            <sitemap>
                <loc>{{ route('serviceProfileSitemap', ['page' => $index]) }}</loc>
            </sitemap>
        @endfor
    @endif

    @if(isset($softwareProfileSitemaps) && !empty($softwareProfileSitemaps))
        @for($index = 1; $index <= $softwareProfileSitemaps; $index++)
            <sitemap>
                <loc>{{ route('softwareProfileSitemap', ['page' => $index]) }}</loc>
            </sitemap>
        @endfor
    @endif

    @if(isset($blogSitemaps) && !empty($blogSitemaps))
        @for($index = 1; $index <= $blogSitemaps; $index++)
            <sitemap>
                <loc>{{ route('blogSitemap', ['page' => $index]) }}</loc>
            </sitemap>
        @endfor
    @endif

    @if(isset($resourceSitemaps) && !empty($resourceSitemaps))
        @for($index = 1; $index <= $resourceSitemaps; $index++)
            <sitemap>
                <loc>{{ route('researchSitemap', ['page' => $index]) }}</loc>
            </sitemap>
        @endfor
    @endif

    <sitemap>
        <loc>{{ route('standaloneSitemap') }}</loc>
    </sitemap>

</sitemapindex>
