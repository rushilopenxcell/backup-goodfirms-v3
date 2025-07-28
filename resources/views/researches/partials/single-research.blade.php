<div class="latest-article-wrapper article-wrap">
    <a class="article-banner" href="{{ route('research.view', ['slug' => $research->slug]) }}">
        <img alt="{{ $research->title }}"
             data-src="{{ asset_url('blog/' . rawurlencode($research->banner), true) }}"
             loading="lazy" src="" class="lazy"
             width="100%" height="100%" />
    </a>
    <div class="article-information">
        <div class="resource-tags">
            @if(!empty($research->softwareCategory))
                <a href="{{ route('research.software.category', ['categorySlug' => $research->softwareCategory->slug]) }}">
                    {{ $research->softwareCategory->name }}
                </a>
            @endif

            @if(!empty($research->category))
                <a href="{{ route('research.service.category', ['categorySlug' => $research->category->slug4]) }}">
                    {{ $research->category->name }}
                </a>
            @endif
            <span class="updated-on">Updated on : {{ date('F d, Y', strtotime($research->modified_blog)) }}</span>
        </div>
        <h3 class="article-title">
            <a href="{{ route('research.view', ['slug' => $research->slug]) }}">{{ $research->title }}</a>
        </h3>
        <div class="article-short-description">
            <p>
                {!! $research->listing_short_description !!}
            </p>
        </div>
    </div>
</div>
