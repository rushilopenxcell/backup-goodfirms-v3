    <div class="theme-bg">
        <div class="container">
            <div class="view-page-main padding padding-top-30 overflow relative">
                <style type="text/css">
                    .simple-sitemap-page{padding:0;margin:0}ul.simple-sitemap-page li{border-bottom:1px solid #eee}ul.simple-sitemap-page li a{padding:10px 0;display:block;word-break:break-all}
                </style>
                <div class="explore-page">
                    <ul class="simple-sitemap-page">
                        <li><a href="{{ url('/') }}">{{ url('/') }}</a></li>

                        @if (isset($menus))
                            @foreach ($menus as $menu)

                                @php
                                    /**
                                    * @var $menu
                                    */
                                        if (in_array($menu->focus_id, config('global.SEO_SHORT_MENU_URL_ID')) || in_array($menu->parent_focus_id, config('global.SEO_SHORT_MENU_URL_ID')))
                                        {
                                            $url = 'https://www.goodfirms.co';
                                            if ($menu->tab == 'research')
                                                $url = url('/' . $menu->tab);
                                        }
                                        else if (in_array($menu->category_id, config('global.OLD_MENU_LONG_URL_CATEGORY_ID')))
                                        {
                                            $url = url('/' . $menu->tab . '/' . $menu->section->slug . '/' . $menu->category_slug);
                                        }
                                        else
                                        {
                                            $url = url('/'. $menu->category_slug);
                                            if ($menu->tab == 'research')
                                                $url = url('/' . $menu->tab . '/' . $menu->category_slug);
                                        }

                                        if ($menu['is_child'])
                                            $url .= '/' . $menu['parent_focus_slug'] . '/' . $menu['slug'];
                                        else if (!$menu['is_parent'])
                                            $url .= '/' . $menu['slug'];

                                        $date = $menu['updated'];
                                @endphp

                                <li>
                                    <a href="{{ $url }}">
                                        {{ $url }}
                                    </a>
                                </li>

                            @endforeach
                        @endif

                        @if (isset($companyProfiles))
                            @foreach($companyProfiles as $company)
                                <li>
                                    <a href="{{ url('/company/'. $company->slug) }}">
                                        {{ url('/company/'. $company->slug) }}
                                    </a>
                                </li>
                            @endforeach
                        @endif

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

                                @endphp
                                <li>
                                    <a href="{{ $url }}">
                                        {{ $url }}
                                    </a>
                                </li>
                            @endforeach
                        @endif

                        @if (isset($static_urls))
                            {{ "static urls" }}
                            @foreach ($staticUrls as $staticUrl)
                                @php
                                    /**
                                     * @var $staticUrl
                                     */
                                        $url = url('/' . $staticUrl->url);
                                        $date = $staticUrl->updated;
                                @endphp
                                <li>
                                    <a href="{{ $url }}">
                                        {{ $url }}
                                    </a>
                                </li>
                            @endforeach
                        @endif

                        @if (isset($softwares))
                            {{ "softwares" }}
                            @foreach ($softwares as $software)
                                @php
                                    /**
                                     * @var $software
                                     */
                                        $url = url('/software/' . $software->slug);
                                        $date = $software->updated;
                                @endphp
                                <li>
                                    <a href="{{ $url }}">
                                        {{ $url }}
                                    </a>
                                </li>
                            @endforeach
                        @endif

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
                                <li>
                                    <a href="{{ $url }}">
                                        {{ $url }}
                                    </a>
                                </li>
                            @endforeach
                        @endif

                        @if (isset($industryMenus))
                            {{ "industry menus" }}
                            @foreach ($industryMenus as $industryMenu)
                                @php
                                    /**
                                     * @var $industryMenu
                                     */
                                        $url = url('/' . $industryMenu->category_slug . '/' . $industryMenu->slug);
                                        $date = $industryMenu->updated;
                                @endphp
                                <li>
                                    <a href="{{ $url }}">
                                        {{ $url }}
                                    </a>
                                </li>
                            @endforeach
                        @endif

                        @if (isset($softwareMenus))
                            {{ "softwareMenu" }}
                            @foreach ($softwareMenus as $softwareMenu)
                                @php
                                    /**
                                     * @var $softwareMenu
                                     */
                                        $url = url('/' . $softwareMenu->slug . '/');
                                        $date = $softwareMenu->updated;
                                @endphp
                                <li>
                                    <a href="{{ $url }}">
                                        {{ $url }}
                                    </a>
                                </li>
                            @endforeach
                        @endif

                    </ul>
                </div>
            </div>
        </div>
    </div>
