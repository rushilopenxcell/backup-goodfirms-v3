@extends('layouts.amp')

@section('content')
    @yield('detailHeader')
    <main class="blog-content-wrapper">
        <div class="container">
            <div class="blog-content">
                <amp-img src="{{ asset_url('blog/'. rawurlencode($blog->image), true) }}" layout="responsive" width="700" height="390"></amp-img>
                <h1 class="title">{{ $blog->title }}</h1>
                {!! $blog->amp_detail_description !!}
                <amp-addthis width="320" height="92" layout="responsive" data-pub-id="ra-5c4adc186f587f78" data-widget-id="fr7n"></amp-addthis>
            </div>
        </div>
    </main>
@endsection

