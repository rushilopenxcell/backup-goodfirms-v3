@section('latestInsightsTop')
    <section id="featured-article-wrapper">
        <div class="container">
            <div class="list-of-blogs-wrap">
                @foreach($researches->take(4) as $index => $research)
                    @if($loop->first)
                        <div class="first-blog blog-wrap resource-wrap top-blog-wrap">
                            <a class="blog-banner" href="{{ route('research.view', ['slug' => $research->slug]) }}">
                                <img
                                    data-src="{{ asset_url('blog/' . rawurlencode($research->banner), true) }}"
                                    alt="{{ $research->title }}"
                                    class="lazy" src="" loading="lazy"
                                    width="100%"
                                    height="100%">
                            </a>
                            <div class="blog-information">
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
                                    <span class="updated-on">Updated on :{{ date('F d, Y', strtotime($research->modified_blog)) }}</span>
                                </div>
                                <h3 class="blog-title">
                                    <a href="{{ route('research.view', ['slug' => $research->slug]) }}">{{ $research->title }}</a>
                                </h3>
                                <div class="blog-short-description">
                                    <p>{!! $research->listing_short_description !!}</p>
                                </div>
                            </div>
                        </div>
                    @else
                        @if($loop->index === 1)
                            <div class="list-of-blogs">
                                @endif
                                <div class="top-order-blog blog-wrap resource-wrap top-blog-wrap">
                                    <a class="blog-banner" href="{{ route('research.view', ['slug' => $research->slug]) }}">
                                        <img loading="lazy"  data-src="{{ asset_url('blog/' . rawurlencode($research->banner), true) }}"
                                             alt="{{ $research->title }}" src=""
                                             class="lazy"
                                             width="100%" height="100%">
                                    </a>
                                    <div class="blog-information">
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

                                                <span class="updated-on">Updated {{ date('F d, Y', strtotime($research->modified_blog)) }}</span>
                                        </div>
                                        <h3 class="blog-title">
                                            <a href="{{ route('research.view', ['slug' => $research->slug]) }}">{{ $research->title }}</a>
                                        </h3>
                                    </div>
                                </div>
                                @if($loop->last)
                            </div>
                        @endif
                    @endif
                @endforeach
            </div>
        </div>
    </section>
@endsection
