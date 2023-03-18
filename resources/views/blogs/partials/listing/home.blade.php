@section('listingHome')

    @if(isset($popularBlogs) && !$popularBlogs->isEmpty())

        @if(isset($blogs) && !$blogs->isEmpty())

            @include('blogs.partials.listing.popular-blog')
            @include('blogs.partials.listing.top-categories')
            @include('blogs.partials.listing.latest-blog')

            @yield('popularBlog')
            @yield('topCategories')
            @yield('latestBlog')

            @if($blogs->total() > 6)

                @include('blogs.partials.listing.industry-insights')
                @yield('industryInsights')
            @endif

        @else
            @include('blogs.partials.listing.popular-blog-list')
            @yield('popularBlogList')
        @endif

    @endif

    @if((isset($blogs) && !$blogs->isEmpty()) && $blogs->total() > 6)
        @include('blogs.partials.listing.list-home')
        @yield('listHome')
    @endif

    @if((isset($popularBlogs) && $popularBlogs->isEmpty()) && (isset($blogs) && $blogs->isEmpty()))
        <section id="list-of-blogs-wrapper">
            <div class="container">
                @include('blogs.partials.listing.newsletter')
                @yield('newsletter')
            </div>
        </section>
    @endif

@endsection
