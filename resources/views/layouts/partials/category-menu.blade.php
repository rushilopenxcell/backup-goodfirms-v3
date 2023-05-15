@section('category-menu')
    @if(trans()->has('category-menu.' . ((isset($menu['parent_focus_id']) && in_array($menu['parent_focus_id'], [99, 101, 107, 624, 829])) ? $menu['parent_focus_id'] : $menu['category_id'])))
        <li class="navbar-nav-li">
            <button type="button" class="navbar-nav-button">{{ __('category-menu.' . ((isset($menu['parent_focus_id']) && in_array($menu['parent_focus_id'], [99, 101, 107, 624, 829])) ? $menu['parent_focus_id'] : $menu['category_id']) . '.name') }}</button>
            <div class="allMenu">
                <ul class="left-submenu category-menu-list" id="service-category-menu">
                    @foreach(trans('category-menu.' . ((isset($menu['parent_focus_id']) && in_array($menu['parent_focus_id'], [99, 101, 107, 624, 829])) ? $menu['parent_focus_id'] : $menu['category_id']) . '.sections') as $sectionName => $sections)
                        <li class="category-menu">
                            <button type="button" name="{{ $sectionName }}" class="service-title">{{ $sectionName }}</button>
                            <div class="mega-sub-menu">
                                <ul>
                                    @foreach($sections as $name => $section)
                                        @if($name == 'Browse all')
                                            <li class="browse-all-menu-link"><a href="{{ $section }}">{{ $name . ' ' . strtolower($sectionName) }}</a></li>
                                        @else
                                            <li><a href="{{ $section }}">{{ $name }}</a></li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </li>
    @endif
@endsection
