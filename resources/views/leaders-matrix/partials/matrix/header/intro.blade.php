@section('leadersMatrixIntroduction')
    <div class="page-introduction">
        <div class="page-intro-text">
            <h1 itemprop="headline">{{ !empty($menu['heading_text']) ? $menu['heading_text'] : '' }}</h1>
            <div class="introduction-text" itemprop="description">
                {!! $menu['heading_description'] !!}
            </div>
        </div>
    </div>
@endsection
