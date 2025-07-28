@section('insights')
    @if(!empty($homeList['insights']))
    <section class="insights-wrapper">
        <div class="container">
            <div class="insights-wrapper-header">
                <h2>Trending insights from GoodFirms</h2>
                <p class="gray">Valuable insights from top experts accelerate decision-making.</p>
                <a href="{{ route('research') }}" class="view-all-services">Read all research articles<svg xmlns="http://www.w3.org/2000/svg" width="27" height="26" fill="none"><rect x="1" y=".5" width="25" height="25" rx="5.5" stroke="#3a7af3"/><path d="M18.324 13.48c.234-.265.234-.695 0-.96l-3.818-4.321a.55.55 0 0 0-.848 0c-.234.265-.234.695 0 .96L17.051 13l-3.394 3.841c-.234.265-.234.695 0 .96a.55.55 0 0 0 .848 0l3.818-4.321zM9.1 12.321c-.331 0-.6.304-.6.679s.269.679.6.679v-1.358zm8.8 0H9.1v1.358h8.8v-1.358z" fill="#3a7af3"/></svg></a>
            </div>
            <div class="popular-list-of-blogs">
                @foreach($homeList['insights'] as $research)
                    @if($loop->first)
                        <div class="top-popular-blog">
                            <a class="blog-banner"  href="{{ route('research.view', ['slug' => $research->slug]) }}">
                                <img
                                    src=""
                                    data-src="{{ asset_url('blog/' . rawurlencode($research->banner), true) }}"
                                    alt="{{ $research->title }}"
                                    class="lazy"
                                    width="100%"
                                    height="100%" />
                                @if(!empty($research->softwareCategory))
                                    <span class="tag">
                                        {{ $research->softwareCategory->name }}
                                    </span>
                                @endif

                                @if(!empty($research->category))
                                    <span class="tag">
                                        {{ $research->category->name }}
                                    </span>
                                @endif
                            </a>
                            <div class="blog-information">
                                <h3 class="blog-title">
                                    <a href="{{ route('research.view', ['slug' => $research->slug]) }}">{{ $research->title }}</a>
                                </h3>

                                <div class="blog-short-description">
                                    <p>
                                        {!! !empty($research->meta_description)?$research->meta_description:$research->listing_description !!} ... <a href="{{ route('research.view', ['slug' => $research->slug]) }}">Read research article</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    @else
                        @if($loop->index === 1)
                            <div class="other-popular-blog">
                        @endif

                        <div class="popular-blog">
                                @if(!empty($research->softwareCategory))
                                    <span class="tag">
                                        {{ $research->softwareCategory->name }}
                                    </span>
                                @endif

                                @if(!empty($research->category))
                                    <span class="tag">
                                        {{ $research->category->name }}
                                    </span>
                                @endif
                                <div class="blog-information">
                                    <h3 class="blog-title">
                                        <a href="{{ route('research.view', ['slug' => $research->slug]) }}">{{ $research->title }}</a>
                                    </h3>
                                    <div class="blog-short-description">
                                        {!! !empty($research->listing_short_description)?$research->listing_short_description:$research->listing_description !!} ... <a href="{{ route('research.view', ['slug' => $research->slug]) }}">Read research article</a>
                                    </div>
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
    @endif
@endsection
