@section('serviceList')
    <section class="service-directory-list">
        <div class="container">
            <div class="explore-page">
                <div class="explore-menu-wrapper">
                    <div class="explore-menu-header">Categories</div>
                    <div class="explore-menus">
                        <ul>
                            @foreach($parentMenuList as $key => $menu)
                                @if($menu['is_parent'] === 1)
                                    @php
                                        if(array_key_exists('url', $menu) && !empty($menu['url'])) {
                                            $parentMenuLink = url($menu['url']);
                                        } else {
                                            $parentMenuLink = url($menu['category_slug']);
                                            if (in_array($menu['category_id'], \Illuminate\Support\Facades\Config::get('global.OLD_MENU_LONG_URL_CATEGORY_ID'), true))
                                                $parentMenuLink = url($menu['tab'] . '/' . $menu['section']['slug'] . '/' . $menu['category_slug']);
                                        }
                                    @endphp
                                    @if(isset($sectionMenuList[$menu['category_id']]))
                                        @if($menu['category_slug'] !== 'mobile-app-design-companies')
                                            <li class="{{ $key === 0? "active" : "" }}"
                                                id="{{ $menu['category_slug'] }}-parent"
                                                data-testId="{{ $menu['category_id'] }}">
                                                <a class="explore-title" data-id="{{ $menu['category_slug'] }}"
                                                   d-href="{{ $parentMenuLink }}">{{ $menu['name'] }}</a>
                                            </li>
                                        @endif
                                    @else
                                        <li class="{{ $key === 0 ? "active" : "" }}"
                                            id="{{ $menu['category_slug'] }}-parent"
                                            data-testId="{{ $menu['category_id'] }}">
                                            <a class="explore-title" target="_blank"
                                               href="{{ $parentMenuLink }}">{{ $menu['name'] }}</a>
                                        </li>
                                    @endif
                                @else
                                    <li class="{{ $key === 0 ? "active" : "" }}" id="{{ $menu['slug'] }}-parent"
                                        data-testId="{{ $menu['category_id'] }}">
                                        <a class="explore-title" data-id="{{ $menu['slug'] }}"
                                           d-href="{{ (array_key_exists('url', $menu) && !empty($menu['url'])) ? url($menu['url']) : url($menu['slug']) }}">{{ $menu['name'] }}</a>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                </div>
                <div class="explore-menu-detail-wrapper">
                    @if(isset($parentMenuList))
                        @foreach($parentMenuList as $key => $menu)
                            @php
                                if(array_key_exists('url', $menu) && !empty($menu['url'])) {
                                    $parentMenuLink = url($menu['url']);
                                } else {
                                    $parentMenuLink = url($menu['category_slug']);
                                    if (in_array($menu['category_id'], \Illuminate\Support\Facades\Config::get('global.OLD_MENU_LONG_URL_CATEGORY_ID'), true))
                                        $parentMenuLink = url($menu['tab'] . '/' . $menu['section']['slug'] . '/' . $menu['category_slug']);
                                }
                            @endphp
                            @if($menu['is_parent'] === 1)
                                @if(isset($sectionMenuList[$menu['category_id']]))
                                    <div id="{{ $menu['slug'] }}"
                                         class="explore-page-container {{ $key === 0? "" : "hide" }}">
                                        <div class="explore-page-in">
                                            <button type="button" class="tablet-explore-menu">Categories</button>
                                            <a href="{{ $parentMenuLink }}" target="_blank">{{ $menu['name'] }}</a>
                                            <a href="{{ $parentMenuLink }}" target="_blank" class="view-all-menu">View all
                                                <svg xmlns="http://www.w3.org/2000/svg" width="7" height="10">
                                                    <path d="M.347 8.694L1.5 9.847 6.347 5 1.5.153.347 1.306 4.041 5z"
                                                          fill="#3a7af3"/>
                                                </svg>
                                            </a>
                                        </div>
                                        <div class="hunt-page">
                                            <input type="text"
                                                   placeholder="Search by country, state, city, platform etc."
                                                   class="hunt">
                                        </div>

                                        @php
                                            $tmpSection = $sectionMenuList[$menu['category_id']];
                                            $sectionSize = sizeof($tmpSection);
                                            $temp = $others = $lastField = $countryField = $stateFields = $cityFields = array();
                                            foreach ($tmpSection as $n_key => $val) {
                                                if($val === 'Countries' || $val === 'States' || $val === 'Cities' || $val === 'Country' || $val === 'State' || $val === 'City' || $val === 'Others' || $val === 'Other') {
                                                    if($val === 'Countries' || $val === 'Country') {
                                                        $countryField[$n_key] =$val;
                                                    } else if($val === 'States' || $val === 'State') {
                                                        $stateFields[$n_key] =$val;
                                                    } else if($val === 'Cities' || $val === 'City') {
                                                        $cityFields[$n_key] =$val;
                                                    } else if($val === 'Others' || $val === 'Other') {
                                                        $others[$n_key] =$val;
                                                    }
                                                } else
                                                    $temp[$n_key]= $val;
                                            }
                                            $tmpSection = $temp+$others+$countryField+$stateFields+$cityFields;
                                        @endphp
                                        @foreach($tmpSection as $secKey => $section)
                                            <div
                                                class="result-section {{$secKey === array_key_first($tmpSection) ? "open": ""}}">
                                                <div class="result-section-title collapse">
                                                    <div class="tab-content-list-title"
                                                         data-tab="{{ strtolower($section) }}">{{ $section }}
                                                        <button type="button" class="collapse">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="12"
                                                                 height="8">
                                                                <path d="M1.427 0L0 1.427l6 6 6-6L10.573 0 6 4.572z"
                                                                      fill="#3a7af3"/>
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="result-section-output">
                                                    <ul class="result-in-row">
                                                        @if(isset($childMenuList))
                                                            @php
                                                                $tmpChild = $childMenuList[$menu['category_id']];
                                                                uasort($tmpChild, static function($a, $b) {
                                                                    if (strtolower($a['name']) === strtolower($b['name'])) {
                                                                        return 0;
                                                                    }
                                                                    return (strtolower($a['name']) < strtolower($b['name'])) ? -1 : 1;
                                                                });
                                                            @endphp
                                                            @foreach($tmpChild as $childMenu)
                                                                @if($childMenu['section_id'] === $secKey && $childMenu['is_child'] === 0)
                                                                    @php
                                                                        if(array_key_exists('url', $childMenu) && !empty($childMenu['url'])) {
                                                                            $childMenuLink = url($childMenu['url']);
                                                                        } else {
                                                                            if (in_array($menu['category_id'], \Illuminate\Support\Facades\Config::get('global.OLD_MENU_SHORT_URL_CATEGORY_ID'), true))
                                                                                $childMenuLink = url($childMenu['category_slug'] . '/' . $childMenu['slug']);
                                                                            else if (in_array($childMenu['focus_id'], \Illuminate\Support\Facades\Config::get('global.SEO_SHORT_MENU_URL_ID'), true))
                                                                                $childMenuLink = url($childMenu['slug']);
                                                                            else if (in_array($menu['category_id'], \Illuminate\Support\Facades\Config::get('global.OLD_MENU_LONG_URL_CATEGORY_ID'), true))
                                                                                $childMenuLink = url($menu['tab'] . '/' . $childMenu['section']['slug'] . '/' . $childMenu['category_slug'] . '/' . $childMenu['slug']);
                                                                            else
                                                                                $childMenuLink = url($childMenu['category_slug'] . '/' . $childMenu['slug']);
                                                                        }
                                                                        $l3MenuFlag = isset($child_results[$childMenu['focus_id']]);
                                                                    @endphp
                                                                    <li class="{{ $l3MenuFlag ? "level-3-menu" : "" }}">
                                                                        <a target="_blank" href="{{ $childMenuLink }}">{{ $childMenu['name'] }}</a>
                                                                        @if($l3MenuFlag)
                                                                            <button type="button"
                                                                                    class="sub-menu-tab"></button>
                                                                            <div class="level-3-container">
                                                                                @foreach( $foci_wise_section[$childMenu['focus_id']]['sections'] as $l3Section)
                                                                                    @php
                                                                                        $counter = 1;
                                                                                        $level3 = $child_results[$childMenu['focus_id']];
                                                                                        uasort($level3, static function($a, $b) {
                                                                                            if (strtolower($a['name']) === strtolower($b['name'])) {
                                                                                                return 0;
                                                                                            }
                                                                                            return (strtolower($a['name']) < strtolower($b['name'])) ? -1 : 1;
                                                                                        });
                                                                                    @endphp
                                                                                    <div class="lev_3_area">
                                                                                        <div
                                                                                            class="lev_3_title">{{ $child_sections[$l3Section]['menu_name'] }}</div>
                                                                                        <div class="lev_3_output">
                                                                                            <ul>
                                                                                                @foreach($level3 as $item)
                                                                                                    @if($item['section_id'] === $l3Section)
                                                                                                        @php
                                                                                                            if(array_key_exists('url', $item) && !empty($item['url'])) {
                                                                                                                $url = url($item['url']);
                                                                                                            } else {
                                                                                                                if(in_array($item['focus_id'], \Illuminate\Support\Facades\Config::get('global.SEO_SHORT_MENU_URL_ID'), true) || in_array($item['parent_focus_id'], \Illuminate\Support\Facades\Config::get('global.SEO_SHORT_MENU_URL_ID'), true)) {
                                                                                                                    $url = 'https://www.goodfirms.co';
                                                                                                                    if($item['tab'] === 'research')
                                                                                                                        $url = url('/'.$item['tab']);
                                                                                                                } else if(in_array($item['category_id'], \Illuminate\Support\Facades\Config::get('global.OLD_MENU_LONG_URL_CATEGORY_ID'), true)) {
                                                                                                                    $url = url('/'.$item['tab'].'/'.$item['section']['slug'].'/'.$item['category_slug']);
                                                                                                                } else {
                                                                                                                    $url = url('/'.$item['category_slug']);
                                                                                                                    if($item['tab'] === 'research')
                                                                                                                        $url = url('/'.$item['tab'].'/'.$item['category_slug']);
                                                                                                                }
                                                                                                                $url .= '/'.$item['parent_focus_slug'].'/'.$item['slug'];
                                                                                                            }
                                                                                                        @endphp

                                                                                                        <li class="{{ ($counter > 8)? "hide" : "" }}">
                                                                                                            <a target="_blank" href="{{ $url }}"
                                                                                                               target="_blank">{{  $item['name'] }}</a>
                                                                                                        </li>
                                                                                                        @php $counter++; @endphp
                                                                                                    @endif

                                                                                                @endforeach
                                                                                            </ul>
                                                                                            <div
                                                                                                class="view-all-menu-list">
                                                                                                View All
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                @endforeach
                                                                            </div>
                                                                        @endif
                                                                    </li>
                                                                @endif
                                                            @endforeach
                                                        @endif
                                                    </ul>
                                                </div>
                                            </div>
                                        @endforeach
                                        @if(isset($industryMenu[$menu['category_id']]))
                                            <div class="result-section">
                                                <div class="result-section-title collapse">
                                                    <div class="tab-content-list-title" data-tab="industries">Industries
                                                        <button type="button" class="collapse">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="12"
                                                                 height="8">
                                                                <path d="M1.427 0L0 1.427l6 6 6-6L10.573 0 6 4.572z"
                                                                      fill="#3a7af3"/>
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="result-section-output">
                                                    <ul>
                                                        @foreach($industryMenu[$menu['category_id']] as $industry)
                                                            <li>
                                                                <a target="_blank"
                                                                   href="{{ (array_key_exists('url', $industry) && !empty($industry['url'])) ? url($industry['url']) : url($industry['category_slug'] . '/' . $industry['slug']) }}">{{ $industry['name'] }}</a>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                        @endif
                                        <div class="result-not-found hide">
                                            <h3 class="padding-bottom">Your search returned 0 results.</h3>
                                            <p>Please check your spelling</p>
                                        </div>
                                    </div>
                                @endif
                            @else
                                @if(isset($sectionMenuList[$menu['focus_id']]))
                                    @php
                                        $tmpSection = $sectionMenuList[$menu['focus_id']];
									    $sectionSize = sizeof($tmpSection);
                                    @endphp
                                    <div id="{{ $menu['slug'] }}"
                                         class="explore-page-container {{ $key === 0 ? "" : "hide" }}">
                                        <div class="explore-page-in">
                                            <button type="button" class="tablet-explore-menu">Categories</button>
                                            <a target="_blank"
                                               href="{{ (array_key_exists('url', $menu) && !empty($menu['url'])) ? url($menu['url']) : url($menu['slug']) }}">{{ $menu['name'] }}</a>
                                            <a target="_blank"
                                               href="{{ (array_key_exists('url', $menu) && !empty($menu['url'])) ? url($menu['url']) : url($menu['slug']) }}"
                                               class="view-all-menu">View all
                                                <svg xmlns="http://www.w3.org/2000/svg" width="7" height="10">
                                                    <path d="M.347 8.694L1.5 9.847 6.347 5 1.5.153.347 1.306 4.041 5z"
                                                          fill="#3a7af3"/>
                                                </svg>
                                            </a>
                                        </div>
                                        <div class="hunt-page">
                                            <input type="text"
                                                   placeholder="Search by country, state, city, platform etc."
                                                   class="hunt">
                                        </div>
                                        @foreach($tmpSection as $secKey => $section)
                                            <div
                                                class="result-section {{$secKey === array_key_first($tmpSection) ? "open": ""}}">
                                                <div class="result-section-title">
                                                    <div class="tab-content-list-title"
                                                         data-tab="{{ strtolower($section) }}">{{ $section }}
                                                        <button type="button" class="collapse">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="12"
                                                                 height="8">
                                                                <path d="M1.427 0L0 1.427l6 6 6-6L10.573 0 6 4.572z"
                                                                      fill="#3a7af3"/>
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="result-section-output">
                                                    <ul class="result-in-row">
                                                        @if(isset($childMenuList))
                                                            @php
                                                                $tmpChild = $childMenuList[$menu['focus_id']];
                                                                uasort($tmpChild, static function($a, $b) {
                                                                    if (strtolower($a['name']) === strtolower($b['name'])) {
                                                                        return 0;
                                                                    }
                                                                    return (strtolower($a['name']) < strtolower($b['name'])) ? -1 : 1;
                                                                });
                                                            @endphp
                                                            @foreach($tmpChild as $childMenu)
                                                                @if($childMenu['section_id'] === $secKey)
                                                                    <li>
                                                                        <a target="_blank"
                                                                           href="{{ (array_key_exists('url', $childMenu) && !empty($childMenu['url'])) ? url($childMenu['url']) : url($childMenu['parent_focus_slug'] . '/' . $childMenu['slug']) }}">{{ $childMenu['name'] }}</a>
                                                                    </li>
                                                                @endif
                                                            @endforeach
                                                        @endif
                                                    </ul>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            @endif
                        @endforeach
                    @endif
                </div>
                <div class="explore-overlay"></div>
            </div>
        </div>
    </section>
@endsection
