@section('tab')
    @if( isset( $tablinks['research'] ) && !empty( $tablinks['research'] ) )
        @php
            $slug_exist = ( !empty( $slug ) ) ? '/' . $slug : '';

            if( $child_slug )
                $slug_exist .= '/' . $child_slug;

            $researchLink = url('research' . $slug_exist);
        @endphp
        <div class="listing-tabs">
            <a href="{{ $researchLink }}" target="_blank">Leaders Matrix</a>
        </div>
    @endif
@endsection
