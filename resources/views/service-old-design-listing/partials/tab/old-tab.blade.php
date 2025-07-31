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
            <a href="{{ $researchLink }}" title="Go to the Leaders Matrix Page" aria-label="Go to the Leaders Matrix Page">Leaders Matrix</a>
        </div>
    @endif
@endsection
