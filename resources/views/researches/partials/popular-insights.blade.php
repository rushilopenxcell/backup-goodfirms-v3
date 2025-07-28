@section('popularInsights')
    @if(!$popularResearches->isEmpty())
        <section id="popular-insights-wrap">
            <div class="container">
                <div class="popular-insights-list">
                    <h2>Popular Insights</h2>
                    <div class="popular-insights-body">
                    @foreach($popularResearches as $research)
                        <div class="resource-wrap blog-wrap">
                            <a class="popular-banner"  href="{{ route('research.view', ['slug' => $research->slug]) }}">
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
                                    <span class="updated-on">Updated {{ date('F d, Y', strtotime($research->modified_blog)) }}</span>
                                </div>
                                <h3 class="blog-title">
                                    <a href="{{ route('research.view', ['slug' => $research->slug]) }}">{{ $research->title }}</a>
                                </h3>
                            </div>
                        </div>
                    @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif
@endsection
