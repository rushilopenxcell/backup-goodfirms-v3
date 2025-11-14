@section('topInsides')
    @if(isset($industryInsights) && !$industryInsights->isEmpty())
        <section id="blog-top-industry-research">
            <div class="container">
                <div class="industry-research-wrap">
                    <div class="top-industry-research-wrapper">

                        <div class="top-industry-research-list">
                            <h2><span>Insights</span> by Goodfirms</h2>
                            @foreach($industryInsights as $research)
                                <div class="latest-research">
                                    <a class="research-banner" href="{{ route('research.view', ['slug' => $research->slug]) }}">
                                        <img alt="{{ $research->title }}" src=""
                                             data-src="{{ asset_url('blog/' . $research->banner, true) }}"
                                             class="lazy" loading="lazy"
                                             width="100%" height="100%">
                                    </a>
                                    <h3 class="research-title">
                                        <a href="{{ route('research.view', ['slug' => $research->slug]) }}">{{ $research->title }}</a>
                                    </h3>
                                </div>
                            @endforeach
                            <div class="top-industry-research-bottom">
                                <a href="{{ route('research') }}" class="view-all-services">Browse All Insights<svg xmlns="http://www.w3.org/2000/svg" width="27" height="26" fill="none"><rect x="1" y=".5" width="25" height="25" rx="5.5" stroke="#171923"></rect><path d="M18.324 13.48c.234-.265.234-.695 0-.96l-3.818-4.321a.55.55 0 0 0-.848 0c-.234.265-.234.695 0 .96L17.051 13l-3.394 3.841c-.234.265-.234.695 0 .96a.55.55 0 0 0 .848 0l3.818-4.321zM9.1 12.321c-.331 0-.6.304-.6.679s.269.679.6.679v-1.358zm8.8 0H9.1v1.358h8.8v-1.358z" fill="#171923"></path></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="top-industry-research-wrapper">

                        <div class="top-industry-research-list">
                            <h2>From Goodfirms <span>Podcast</span> Library</h2>
                            @foreach($podcastsInsights as $podcast)
                                <div class="latest-research">
                                    <a class="research-banner" href="{{ !empty($podcast->softwareCategory) ? route('blog.view.software', ['categorySlug' => $podcast->softwareCategory->slug, 'slug' => $podcast->slug]) :  route('blog.view', ['slug' => $podcast->slug]) }}">
                                        <img alt="{{ $podcast->title }}"
                                             data-src="{{ asset_url('blog/' . $podcast->picture, true) }}"
                                             class="lazy" src="" loading="lazy"
                                             width="100%" height="100%" >
                                    </a>
                                    <h3 class="research-title">
                                        <a href="{{ !empty($podcast->softwareCategory) ? route('blog.view.software', ['categorySlug' => $podcast->softwareCategory->slug, 'slug' => $podcast->slug]) :  route('blog.view', ['slug' => $podcast->slug]) }}" >{{ $podcast->title }}</a>
                                    </h3>
                                </div>
                            @endforeach
                            <div class="top-industry-research-bottom">
                                <a href="{{ route('podcast') }}" class="view-all-services">Explore Our Podcasts<svg xmlns="http://www.w3.org/2000/svg" width="27" height="26" fill="none"><rect x="1" y=".5" width="25" height="25" rx="5.5" stroke="#C5A063"></rect><path d="M18.324 13.48c.234-.265.234-.695 0-.96l-3.818-4.321a.55.55 0 0 0-.848 0c-.234.265-.234.695 0 .96L17.051 13l-3.394 3.841c-.234.265-.234.695 0 .96a.55.55 0 0 0 .848 0l3.818-4.321zM9.1 12.321c-.331 0-.6.304-.6.679s.269.679.6.679v-1.358zm8.8 0H9.1v1.358h8.8v-1.358z" fill="#C5A063"></path></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif
@endsection
