@section('featuredResearch')
    <section id="featured-article-wrapper">
        <div class="container">
            <h2>Explore Featured Research and Surveys</h2>
            <div class="featured-list-of-article">
                @foreach($featuredResearches as $research)
                    @if($loop->first)
                        <div class="top-featured-article">
                            <a class="article-banner"
                               href="{{ route('research.view', ['slug' => $research->slug]) }}">
                                <img
                                    data-src="{{ asset_url('blog/' . rawurlencode($research->banner), true) }}"
                                    alt="{{ $research->title }}"
                                    class="lazy"
                                    width="100%"
                                    height="100%">
                            </a>
                            <div class="article-information">
                                <div class="article-tags">
                                    @if(isset($research->softwareCategory) && !empty($research->softwareCategory))
                                        <a href="{{ route('research.software.category', ['categorySlug' => $research->softwareCategory->slug]) }}">
                                            {{ $research->softwareCategory->name }}
                                        </a>
                                    @endif

                                    @if(isset($research->category) && !empty($research->category))
                                        <a href="{{ route('research.service.category', ['categorySlug' => $research->category->slug4]) }}">
                                            {{ $research->category->name }}
                                        </a>
                                    @endif

                                    @if(!empty($research->type))
                                        <a href="{{ url('/research?type=' . $research->type->slug) }}">{{ $research->type->name }}</a>
                                    @endif
                                </div>
                                <h3 class="article-title">
                                    <a href="{{ route('research.view', ['slug' => $research->slug]) }}">{{ $research->title }}</a>
                                </h3>
                                <div class="resource-short-description">
                                    <p>
                                        {!! $research->listing_description !!} ... <a href="{{ route('research.view', ['slug' => $research->slug]) }}">Read more</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    @else
                        @if($loop->index == 1)
                            <div class="other-featured-article">
                        @endif
                                <div class="featured-article">
                                    <a class="article-banner" href="{{ route('research.view', ['slug' => $research->slug]) }}">
                                        <img
                                            data-src="{{ asset_url('blog/' . rawurlencode($research->banner), true) }}"
                                            alt="{{ $research->title }}"
                                            class="lazy"
                                            width="100%"
                                            height="100%">
                                    </a>
                                    <div class="article-information">
                                        <div class="article-tags">
                                            @if(isset($research->softwareCategory) && !empty($research->softwareCategory))
                                                <a href="{{ route('research.software.category', ['categorySlug' => $research->softwareCategory->slug]) }}">
                                                    {{ $research->softwareCategory->name }}
                                                </a>
                                            @endif

                                            @if(isset($research->category) && !empty($research->category))
                                                <a href="{{ route('research.service.category', ['categorySlug' => $research->category->slug4]) }}">
                                                    {{ $research->category->name }}
                                                </a>
                                            @endif

                                            @if(!empty($research->type))
                                                <a href="{{ url('/research?type=' . $research->type->slug) }}">{{ $research->type->name }}</a>
                                            @endif
                                        </div>
                                        <h3 class="article-title">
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
