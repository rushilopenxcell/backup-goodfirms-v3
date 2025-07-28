<div class="latest-article-wrapper article-wrap">
    <a class="article-banner"
       href="{{ (!empty($blog->softwareCategory)) ? route('blog.view.software', ['categorySlug' => $blog->softwareCategory->slug, 'slug' => $blog->slug]) :  route('blog.view', ['slug' => $blog->slug]) }}">
        <img alt="{{ $blog->title }}"
             data-src="{{ asset_url('blog/' . $blog->picture, true) }}"
             loading="lazy" src="" class="lazy"
             width="100%" height="100%">
    </a>
    <div class="article-information">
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
        <h3 class="article-title">
            <a href="{{ (!empty($blog->softwareCategory)) ? route('blog.view.software', ['categorySlug' => $blog->softwareCategory->slug, 'slug' => $blog->slug]) :  route('blog.view', ['slug' => $blog->slug]) }}">
                {!! $blog->title !!}
            </a>
        </h3>
        <div class="blog-short-description">
            <p>
                {!! $blog->listing_short_description !!}
            </p>
        </div>
        <div class="updated-on">Updated on : {{ date('F d, Y', strtotime($blog->modified_blog)) }}</div>
    </div>
</div>
