@extends('layouts.amp')

@section('content')
    @yield('detailHeader')
    <main class="blog-content-wrapper">
        <div class="container">
            <div class="blog-content">
                <amp-img src="{{ asset_url('blog/'. rawurlencode($blog->image), true) }}" layout="responsive" width="700" height="390"></amp-img>
                <h1 class="title">{{ $blog->title }}</h1>
                {!! $blog->amp_detail_description !!}
            </div>
        </div>
    </main>
@endsection

