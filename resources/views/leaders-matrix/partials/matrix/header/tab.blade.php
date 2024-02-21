@section('leadersMatrixTab')
    @if(array_key_exists('tab_url', $menu) && !empty($menu['tab_url']))
        <div class="listing-tabs">
            <a href="{{ url($menu['tab_url']) }}">Directory</a>
        </div>
    @else
        @if(isset($listingType))
            @if($listingType == 'researchListing')
                @php
                    $slug_exist = ( !empty( $slug ) ) ? $slug : '';
                    if( $child_slug )
                        $slug_exist .= '/' . $child_slug;

                    $directoryLink = url($slug_exist);
                @endphp
            @elseif($listingType == 'research')
                @php
                    $directoryLink = $ptype;
                    if( !empty( $slug ) )
                        $directoryLink .= '/' . $slug;

                    if( $child_slug )
                        $directoryLink .= '/' . $child_slug;
                    $directoryLink = url($directoryLink);
                @endphp
            @endif
        @else
            @php
                $slug_exist = ( !empty( $slug ) ) ? '/' . $slug : '';

                if( $child_slug )
                   $slug_exist .= '/' . $child_slug;

                if( in_array( $menu['category_id'], config('global.OLD_MENU_LONG_URL_CATEGORY_ID') ) )
                    $directoryLink = url('directory/' . array_values(\Illuminate\Support\Facades\Route::current()->parameters )[0] . '/' . $tablinks['directory'] . $slug_exist);
                else
                    $directoryLink = url(rtrim( $tablinks['directory'] . '/' . $slug_exist, '/' ));
            @endphp
        @endif
        <div class="listing-tabs">
            <a href="{{ $directoryLink }}">Directory</a>
        </div>
    @endif
@endsection
