@section('podcast')
    @if(!empty($homeList['podcasts']))
    <section class="insights-wrapper podcast-wrapper">
        <div class="container">
            <section class="podcast-segment" aria-labelledby="podcast-heading" role="group">
                <div class="insights-wrapper-header">
                    <h2>Top podcasts from Goodfirms</h2>
                    <p class="gray">Listen to real stories from founders and teams as they talk about their journey, challenges, and the successes along the way.</p>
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
                <a href="{{ route('podcast') }}" class="view-all-services link-button">Listen now</a>
            </section>
        </div>
    </section>
    @endif
@endsection
