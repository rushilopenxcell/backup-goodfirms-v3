@if(isset($serviceMenus) && $serviceMenus->isNotEmpty())
    <?xml version="1.0" encoding="UTF-8"?>
    <urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
        @foreach ($serviceMenus as $menu)
            @php
                if(!empty($menu->url) && $menu->tab === 'directory') {
                    $url = url($menu->url);
                    //$url = route('serviceListing', ['url' => ltrim(str_replace('agency/', '', $menu->url), '/')]);
                } else {
                    if (in_array($menu->focus_id, config('global.SEO_SHORT_MENU_URL_ID')) || in_array($menu->parent_focus_id, config('global.SEO_SHORT_MENU_URL_ID'))) {
                        $url = request()->getSchemeAndHttpHost();
                        if ($menu->tab == 'research')
                            $url = url('/' . $menu->tab);
                    } else if (in_array($menu->category_id, config('global.OLD_MENU_LONG_URL_CATEGORY_ID')))
                        $url = url('/' . $menu->tab . '/' . $menu->section->slug . '/' . $menu->category_slug);
                    else {
                        $url = url('/'. $menu->category_slug);
                        if ($menu->tab == 'research')
                            $url = url('/' . $menu->tab . '/' . $menu->category_slug);
                    }

                    if ($menu['is_child'])
                        $url .= '/' . $menu['parent_focus_slug'] . '/' . $menu['slug'];
                    else if (!$menu['is_parent'])
                        $url .= '/' . $menu['slug'];

                    $date = $menu['updated'];
                }
            @endphp
            <url>
                <loc>{{ $url }}</loc>
                <lastmod>{{ \Carbon\Carbon::now()->format('Y-m-d\TH:i:s\Z') }}</lastmod>
                <changefreq>daily</changefreq>
                <priority>0.9</priority>
            </url>
        @endforeach
    </urlset>
@endif
