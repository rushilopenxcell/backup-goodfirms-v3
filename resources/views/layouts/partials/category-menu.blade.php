@section('category-menu')
    @if(isset($menu) && ($menuId = (isset($menu['parent_focus_id']) && in_array($menu['parent_focus_id'], [99, 101, 107, 624, 829])) ? $menu['parent_focus_id'] : $menu['category_id']))
        @if(trans()->has('category-menu.' . $menuId))
            <li class="navbar-nav-li">
                <button type="button" class="navbar-nav-button">{{ __('category-menu.' . $menuId . '.name') }}</button>
                <div class="allMenu fullWidthMenu">
                    <ul class="left-submenu category-menu-list">
                        @foreach(trans('category-menu.' . $menuId . '.sections') as $sectionName => $sections)
                            <li class="category-menu {{$loop->first ? 'active-menu' : ''}}">
                                <button type="button" name="{{ $sectionName }}" class="service-title">{{ $sectionName }}</button>
                                <div class="mega-sub-menu">
                                    <ul>
                                        @foreach($sections as $name => $section)
                                            @if($name === 'Explore all')
                                                <li class="browse-all-menu-link"><a class="explore-all-link" href="{{ $section }}">{{ $name . ' ' . strtolower($sectionName) }}</a></li>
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
    @endif
@endsection
