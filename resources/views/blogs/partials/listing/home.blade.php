@section('listingHome')

                @include('blogs.partials.listing.latest-blog-top')
                @include('blogs.partials.listing.top-categories')
                @include('blogs.partials.listing.latest-blog-middle')
                @include('blogs.partials.listing.top-inside-podcast')
                @include('blogs.partials.listing.latest-blog-bottom')
                @include('blogs.partials.listing.newsletter')

                @yield('latestBlogTop')
                @yield('topCategories')
                @yield('latestBlogMiddle')
                @yield('topInsides')
                @yield('latestBlogBottom')

                <section id="insights-subscribe-wrapper">
                    <div class="container">
                        @yield('newsletter')
                    </div>
                </section>
                @if(isset($blogs) && !$blogs->isEmpty())
                    <div class="pagination-section">
                        <div class="container">
                            {{ $blogs->withQueryString()->links('pagination', ['onEachSide' => 2]) }}
                        </div>
                    </div>
                @endif


{{--    @if(isset($popularBlogs) && !$popularBlogs->isEmpty())--}}

{{--        @if(isset($blogs) && !$blogs->isEmpty())--}}

{{--            @include('blogs.partials.listing.popular-blog')--}}
{{--            @include('blogs.partials.listing.top-categories')--}}
{{--            @include('blogs.partials.listing.latest-blog')--}}

{{--            @yield('popularBlog')--}}
{{--            @yield('topCategories')--}}
{{--            @yield('latestBlog')--}}

{{--            @if($blogs->total() > 6)--}}

{{--                @include('blogs.partials.listing.industry-insights')--}}
{{--                @yield('industryInsights')--}}
{{--            @endif--}}

{{--        @else--}}
{{--            @include('blogs.partials.listing.popular-blog-list')--}}
{{--            @yield('popularBlogList')--}}
{{--        @endif--}}

{{--    @endif--}}

{{--    @if((isset($blogs) && !$blogs->isEmpty()) && $blogs->total() > 6)--}}
{{--        @include('blogs.partials.listing.list-home')--}}
{{--        @yield('listHome')--}}
{{--    @endif--}}

{{--    @if((isset($popularBlogs) && $popularBlogs->isEmpty()) && (isset($blogs) && $blogs->isEmpty()))--}}
{{--        <section id="list-of-blogs-wrapper">--}}
{{--            <div class="container">--}}
{{--                @include('blogs.partials.listing.newsletter')--}}
{{--                @yield('newsletter')--}}
{{--            </div>--}}
{{--        </section>--}}
{{--    @endif--}}

@endsection
