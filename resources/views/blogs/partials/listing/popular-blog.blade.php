@section('popularBlog')
    <section id="popular-blogs-wrapper">
        <div class="container">
            <h2>Most Popular Blogs</h2>
            <div class="popular-list-of-blogs">
                @foreach($popularBlogs as $blog)
                    @if($loop->first)
                        <div class="top-popular-blog">
                            <a class="blog-banner" href="{{ (isset($blog->softwareCategory) && !empty($blog->softwareCategory)) ? route('blog.view.software', ['categorySlug' => $blog->softwareCategory->slug, 'slug' => $blog->slug]) :  route('blog.view', ['slug' => $blog->slug]) }}">
                                <img alt="{{ $blog->title }}"
                                     data-src="{{ asset_url('blog/' . $blog->picture, true) }}"
                                     class="lazy"
                                     width="100%" height="100%">
                            </a>
                            <div class="blog-information">
                                <div class="blog-tags">
                                    @if(isset($blog->softwareCategory) && !empty($blog->softwareCategory))
                                        <a href="{{ route('blog.software.category', ['categorySlug' => $blog->softwareCategory->slug]) }}">
                                            {{ $blog->softwareCategory->name }}
                                        </a>
                                    @endif

                                    @if(isset($blog->category) && !empty($blog->category))
                                        <a href="{{ route('blog.service.category', ['categorySlug' => $blog->category->slug4]) }}">
                                            {{ $blog->category->name }}
                                        </a>
                                    @endif

                                    @if(!empty($blog->type))
                                        <a href="{{ url('/blog?type=' . $blog->type->slug) }}">{{ $blog->type->name }}</a>
                                    @endif
                                </div>
                                <h3 class="blog-title">
                                    <a href="{{ (isset($blog->softwareCategory) && !empty($blog->softwareCategory)) ? route('blog.view.software', ['categorySlug' => $blog->softwareCategory->slug, 'slug' => $blog->slug]) :  route('blog.view', ['slug' => $blog->slug]) }}">
                                        {{ $blog->title }}
                                    </a>
                                </h3>
                                <div class="blog-short-description">
                                    <p>
                                        {!! $blog->listing_description !!} ... <a href="{{ (isset($blog->softwareCategory) && !empty($blog->softwareCategory)) ? route('blog.view.software', ['categorySlug' => $blog->softwareCategory->slug, 'slug' => $blog->slug]) :  route('blog.view', ['slug' => $blog->slug]) }}">Read more</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    @else
                        @if($loop->index == 1)
                            <div class="other-popular-blog">
                        @endif
                                <div class="popular-blog">
                                    <a class="blog-banner" href="{{ (isset($blog->softwareCategory) && !empty($blog->softwareCategory)) ? route('blog.view.software', ['categorySlug' => $blog->softwareCategory->slug, 'slug' => $blog->slug]) :  route('blog.view', ['slug' => $blog->slug]) }}">
                                        <img alt="{{ $blog->title }}"
                                             data-src="{{ asset_url('blog/' . $blog->picture, true) }}"
                                             class="lazy"
                                             width="100%" height="100%">
                                    </a>
                                    <div class="blog-information">
                                        <div class="blog-tags">
                                            @if(isset($blog->softwareCategory) && !empty($blog->softwareCategory))
                                                <a href="{{ route('blog.software.category', ['categorySlug' => $blog->softwareCategory->slug]) }}">
                                                    {{ $blog->softwareCategory->name }}
                                                </a>
                                            @endif

                                            @if(isset($blog->category) && !empty($blog->category))
                                                <a href="{{ route('blog.service.category', ['categorySlug' => $blog->category->slug4]) }}">
                                                    {{ $blog->category->name }}
                                                </a>
                                            @endif

                                            @if(!empty($blog->type))
                                                <a href="{{ url('/blog?type=' . $blog->type->slug) }}">{{ $blog->type->name }}</a>
                                            @endif
                                        </div>
                                        <h3 class="blog-title">
                                            <a href="{{ (isset($blog->softwareCategory) && !empty($blog->softwareCategory)) ? route('blog.view.software', ['categorySlug' => $blog->softwareCategory->slug, 'slug' => $blog->slug]) :  route('blog.view', ['slug' => $blog->slug]) }}">
                                                {{ $blog->title }}
                                            </a>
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
