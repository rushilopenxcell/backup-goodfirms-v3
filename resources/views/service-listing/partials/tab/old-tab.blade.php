@section('tab')
    @if( isset( $tablinks['research'] ) && !empty( $tablinks['research'] ) )

        @if(isset($listingType))
            @if($listingType == 'seoListing')
                @php
                    $slug_exist = ( !empty( $slug ) ) ? '/' . $slug : '';

                    if( $child_slug )
                        $slug_exist .= '/' . $child_slug;

                    $researchLink = url('research' . $slug_exist);
                @endphp
            @elseif($listingType == 'listing')
                @php
                    $researchurl = $ptype;
                    if( !empty( $slug ) )
                        $researchurl .= '/' . $slug;

                    if( $child_slug )
                        $researchurl .= '/' . $child_slug;

                    $researchLink = url('research/' . $researchurl);
                @endphp
            @endif
        @else
            @php
                $slug_exist = ( !empty( $slug ) ) ? '/' . $slug : '';

                if( $child_slug )
                    $slug_exist .= '/' . $child_slug;

                if( in_array( $category_id, config('global.OLD_MENU_LONG_URL_CATEGORY_ID') ) )
                    $researchLink = url('research/' . array_values(\Illuminate\Support\Facades\Route::current()->parameters )[0] . '/' . @$tablinks['research'] . $slug_exist);
                else
                    $researchLink = url('research/' . @$tablinks['research'] . $slug_exist);
            @endphp
        @endif
        <div class="listing-tabs">
            <a href="{{ $researchLink }}" target="_blank">
                Leaders Matrix<svg xmlns="http://www.w3.org/2000/svg" width="17" height="17"><path d="M8.5 0a8.5 8.5 0 1 1 0 17 8.5 8.5 0 1 1 0-17zm.429 5.172c-.229-.229-.6-.229-.828 0s-.229.6 0 .828l1.857 1.857H4.586c-.324 0-.586.262-.586.586s.262.586.586.586h5.455L8.1 10.971c-.229.229-.229.6 0 .828s.6.229.828 0L11.827 8.9c.229-.229.229-.6 0-.828z" fill="#3a7af3" fill-rule="evenodd"/></svg>
            </a>
        </div>
    @endif
@endsection
