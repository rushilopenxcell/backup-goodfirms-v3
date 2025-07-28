@section('latestBlogBottom')
    <section id="blogs-bottom-wrapper">
        <div class="container">
            <div class="main-page-blogs-list">
                @foreach($blogs->skip(16)->take(6) as $index => $blog)
                    <div class="blog-wrap">
                        <a class="blog-banner" href="{{ !empty($blog->softwareCategory) ? route('blog.view.software', ['categorySlug' => $blog->softwareCategory->slug, 'slug' => $blog->slug]) :  route('blog.view', ['slug' => $blog->slug]) }}">
                            <img loading="lazy"  alt="{{ $blog->title }}" data-src="{{ asset_url('blog/' . $blog->picture, true) }}" src="" class="lazy" width="100%" height="100%">
                        </a>
                        <div class="blog-information">
                            <div class="resource-tags">
                                @if(!empty($blog->softwareCategory))
                                    <a href="{{ route('blog.software.category', ['categorySlug' => $blog->softwareCategory->slug]) }}">
                                        {{ $blog->softwareCategory->name }}
                                    </a>
                                @endif

                                @if(!empty($blog->category))
                                    <a href="{{ route('blog.service.category', ['categorySlug' => $blog->category->slug4]) }}">
                                        {{ $blog->category->name }}
                                    </a>
                                @endif

                                @if(!empty($blog->type))
                                    <a href="{{ url('/blog?type=' . $blog->type->slug) }}">{{ $blog->type->name }}</a>
                                @endif
                            </div>
                            <h3 class="blog-title">
                                <a href="{{ !empty($blog->softwareCategory) ? route('blog.view.software', ['categorySlug' => $blog->softwareCategory->slug, 'slug' => $blog->slug]) :  route('blog.view', ['slug' => $blog->slug]) }}">
                                    {{ $blog->title }}
                                </a>
                            </h3>
                            <div class="blog-short-description">
                                <p>
                                    {!! $blog->listing_short_description !!}
                                </p>
                            </div>
                            <span class="updated-on">Updated {{ date('F d, Y', strtotime($blog->modified_blog)) }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
