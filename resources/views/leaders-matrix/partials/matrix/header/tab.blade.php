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
        <a href="{{ $directoryLink }}">
            Directory
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17">
                <path d="M8.5 0a8.5 8.5 0 1 1 0 17 8.5 8.5 0 1 1 0-17zm.429 5.172c-.229-.229-.6-.229-.828 0s-.229.6 0 .828l1.857 1.857H4.586c-.324 0-.586.262-.586.586s.262.586.586.586h5.455L8.1 10.971c-.229.229-.229.6 0 .828s.6.229.828 0L11.827 8.9c.229-.229.229-.6 0-.828z" fill="#3a7af3" fill-rule="evenodd"/>
            </svg>
        </a>
    </div>
@endsection
