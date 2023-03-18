@section('leadersMatrixTab')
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
        <ul class="nav nav-tabs">
            <li>
                <a href="{{ $directoryLink }}">
                    <svg width="22px" height="22px" viewBox="0 0 22 22" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                        <path d="M22 17.417C22 19.948 19.948 22 17.417 22H4.583C2.052 22 0 19.948 0 17.417V4.583C0 2.052 2.052 0 4.583 0h12.833C19.948 0 22 2.052 22 4.583v12.833zm-1.291.054V4.528a3.21 3.21 0 0 0-3.032-3.204l-.176-.005H4.467a3.21 3.21 0 0 0-3.204 3.032l-.005.176v12.943a3.21 3.21 0 0 0 3.032 3.204l.176.005h13.034a3.21 3.21 0 0 0 3.204-3.032l.005-.176zm-3.292-6.534a.73.73 0 0 1-.727.727H6.227a.73.73 0 0 1-.727-.727.73.73 0 0 1 .727-.727h10.462a.73.73 0 0 1 .727.727zm-5.233 4.388a.73.73 0 0 1-.727.727H6.227a.73.73 0 0 1-.727-.727.73.73 0 0 1 .727-.727h5.229a.73.73 0 0 1 .727.727zm5.233-8.771a.73.73 0 0 1-.727.727H6.227a.73.73 0 0 1-.727-.727.73.73 0 0 1 .727-.727h10.462a.73.73 0 0 1 .727.727z" fill="#7f8ba5"></path>
                    </svg>
                    Directory
                </a>
            </li>
            <li class="active">
                <a href="javascript:;">
                    <svg width="22px" height="22px" viewBox="0 0 22 22" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                        <path d="M17.417 0C19.948 0 22 2.052 22 4.583v12.833C22 19.948 19.948 22 17.417 22H4.583C2.052 22 0 19.948 0 17.417V4.583C0 2.052 2.052 0 4.583 0h12.833zm-6.85 11.799H1.258v5.944a3.21 3.21 0 0 0 3.032 3.204l.176.005 6.1-.001v-9.152zm10.142 0h-9.088v9.152l5.88.001a3.21 3.21 0 0 0 3.204-3.032l.005-.176v-5.944zM10.567 1.592h-6.1a3.21 3.21 0 0 0-3.204 3.032l-.005.176v5.944h9.309V1.592zm6.934 0h-5.88v9.153h9.088V4.801a3.21 3.21 0 0 0-3.032-3.204l-.176-.005z" fill="#7f8ba5"></path>
                    </svg>
                    Leaders Matrix
                </a>
            </li>
        </ul>
    </div>
@endsection
