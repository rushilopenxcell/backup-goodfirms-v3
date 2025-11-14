@section('insights')
    @if(!empty($homeList['insights']))
    <section class="insights-wrapper">
        <div class="container">
            <section class="insights-segment" aria-labelledby="insights-heading" role="group">
                <div class="insights-wrapper-header">
                    <h2>Trending Insights From Goodfirms</h2>
                    <p class="gray">Valuable insights from top experts accelerate decision-making.</p>
                </div>
                <div class="popular-list-of-blogs">
                    @foreach($homeList['insights'] as $research)
                        @if($loop->first)
                            <div class="top-popular-blog">
                                <a class="blog-banner"  href="{{ route('research.view', ['slug' => $research->slug]) }}">
                                    <img loading="lazy" src="{{ asset_url('blog/' . rawurlencode($research->banner), true) }}" alt="{{ $research->title }}" width="100%" height="100%" />
                                    @if(!empty($research->softwareCategory))
                                        <span class="tag">{{ $research->softwareCategory->name }}</span>
                                    @endif

                                    @if(!empty($research->category))
                                        <span class="tag">{{ $research->category->name }}</span>
                                    @endif
                                </a>
                                <div class="blog-other-info">
                                    @if(!empty($research->softwareCategory))
                                        <span class="tag">{{ $research->softwareCategory->name }}</span>
                                    @endif

                                    @if(!empty($research->category))
                                        <span class="tag">{{ $research->category->name }}</span>
                                    @endif
                                    <div class="blog-information">
                                        <h3 class="blog-title"><a href="{{ route('research.view', ['slug' => $research->slug]) }}">{{ $research->title }}</a></h3>

                                        <div class="blog-short-description">
                                            <p>
                                                {!! !empty($research->meta_description)?$research->meta_description:$research->listing_description !!} ... <a href="{{ route('research.view', ['slug' => $research->slug]) }}">Read research article</a>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            @if($loop->index === 1)
                                <div class="other-popular-blog">
                            @endif

                            <div class="popular-blog">
                                <a class="blog-banner"  href="{{ route('research.view', ['slug' => $research->slug]) }}">
                                    <img loading="lazy" src="{{ asset_url('blog/' . rawurlencode($research->banner), true) }}" alt="{{ $research->title }}" width="100%" height="100%" />
                                </a>
                                <div class="blog-other-info">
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
                                            {!! !empty($research->meta_description)?$research->meta_description:$research->listing_description !!} ... <a href="{{ route('research.view', ['slug' => $research->slug]) }}">Read research article</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if($loop->last)
                                </div>
                            @endif
                        @endif
                    @endforeach
                </div>
                <a href="{{ route('research') }}" class="view-all-services link-button">Read All Research Articles</a>
                <div class="pro-bar get-listed-bar">
                    <div class="pro-text">
                        <h2>Bring Your Business Where Your Customers Are</h2>
                        <p>Millions of people are finding their next business partner on Goodfirms, make sure they can find you.</p>
                    </div>
                    <a class="link-button" href="{{ get_user_signup_url() }}">Get Listed</a>
                </div>
            </section>
        </div>
    </section>
    @endif
@endsection
