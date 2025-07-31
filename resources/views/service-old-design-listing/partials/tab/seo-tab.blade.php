@section('tab')
    @if( isset( $tablinks['research'] ) && !empty( $tablinks['research'] ) )
        @php
            $slug_exist = ( !empty( $slug ) ) ? '/' . $slug : '';

            if( $child_slug )
                $slug_exist .= '/' . $child_slug;

            $researchLink = url('research' . $slug_exist);
        @endphp
        <div class="listing-tabs">
            <a href="{{ $researchLink }}" title="Go to the Leaders Matrix Page" aria-label="Go to the Leaders Matrix Page">Leaders Matrix</a>
        </div>
    @endif
@endsection
