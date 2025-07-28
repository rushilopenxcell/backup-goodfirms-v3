@section('researchList')
    @if(isset($researches) && !$researches->isEmpty())
        @include('researches.partials.newsletter')
        <section id="list-of-blogs-wrapper">
            <div class="container">
                <div class="main-page-blogs-list research-inner-list">
                    @foreach($researches as $index => $research)
                        <div class="blog-wrap resource-wrap">
                            <a class="blog-banner" href="{{ route('research.view', ['slug' => $research->slug]) }}">
                                <img alt="{{ $research->title }}"
                                     data-src="{{ asset_url('blog/' . rawurlencode($research->banner), true) }}"
                                     loading="lazy" src="" class="lazy"
                                     width="100%" height="100%" />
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
                                <div class="blog-short-description">
                                    <p>
                                        {!! $research->listing_short_description !!}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @yield('newsletter')
        {{ $researches->withQueryString()->links('pagination', ['onEachSide' => 2]) }}
    @endif
@endsection
