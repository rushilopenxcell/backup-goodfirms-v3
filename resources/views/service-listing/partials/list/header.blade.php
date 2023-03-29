@section('serviceListHeader')
    <div class="list-header">
        @if( isset( $menu['subtitle_text'] ) )
            <h2 itemprop="name">{{ $menu['subtitle_text'] }}</h2>
        @elseif( isset( $menu['h2'] ) )
            <h2 itemprop="name">{{ $menu['h2'] }}</h2>
        @endif
    </div>
@endsection
