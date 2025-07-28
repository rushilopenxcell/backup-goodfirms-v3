@section('list')
    <section id="blogs-middle-wrapper">
        <div class="container">
            <div class="main-page-blogs-list">
        @foreach($podcasts as $index => $blog)
            <div class="blog-wrap">
                <a class="blog-banner" href="{{ !empty($blog->softwareCategory) ? route('blog.view.software', ['categorySlug' => $blog->softwareCategory->slug, 'slug' => $blog->slug]) :  route('blog.view', ['slug' => $blog->slug]) }}">
                    <img loading="lazy"  alt="{{ $blog->title }}" data-src="{{ asset_url('blog/' . $blog->picture, true) }}" src="" class="lazy" width="100%" height="100%" >
                </a>
                <div class="blog-information">
                    <h3 class="blog-title">
                        <a href="{{ !empty($blog->softwareCategory) ? route('blog.view.software', ['categorySlug' => $blog->softwareCategory->slug, 'slug' => $blog->slug]) :  route('blog.view', ['slug' => $blog->slug]) }}">
                            {{ $blog->title }}
                        </a>
                    </h3>

                </div>
            </div>
        @endforeach
    </div>
        </div>
    </section>
@endsection
