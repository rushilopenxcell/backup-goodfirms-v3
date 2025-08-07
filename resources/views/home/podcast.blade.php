@section('podcast')
    @if(!empty($homeList['podcasts']))
    <section class="insights-wrapper whitebg podcast-wrapper">
        <div class="container">
            <div class="insights-wrapper-header">
                <h2>Trending Podcasts From GoodFirms</h2>
                <p class="gray">Company Podcasts Sharing Real Stories and Strategies.</p>
                <a href="{{ route('podcast') }}" class="view-all-services">Explore Our Podcasts<svg xmlns="http://www.w3.org/2000/svg" width="27" height="26" fill="none"><rect x="1" y=".5" width="25" height="25" rx="5.5" stroke="#3a7af3"/><path d="M18.324 13.48c.234-.265.234-.695 0-.96l-3.818-4.321a.55.55 0 0 0-.848 0c-.234.265-.234.695 0 .96L17.051 13l-3.394 3.841c-.234.265-.234.695 0 .96a.55.55 0 0 0 .848 0l3.818-4.321zM9.1 12.321c-.331 0-.6.304-.6.679s.269.679.6.679v-1.358zm8.8 0H9.1v1.358h8.8v-1.358z" fill="#3a7af3"/></svg></a>
            </div>
            <div class="main-page-blogs-list">
                @foreach($homeList['podcasts'] as $index => $blog)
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
    @endif
@endsection
