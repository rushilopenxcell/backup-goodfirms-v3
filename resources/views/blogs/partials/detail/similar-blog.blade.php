@section('similarBlog')
    @if(isset($similarBlogs) && !$similarBlogs->isEmpty())
        <section id="similar-articles-wrapper" class="similar-articles">
            <div class="container">
                <div class="similar-article-container">
                    <h3 class="text-center">Read Similar Blogs</h3>
                    <div class="latest-articles-list blog-detail">
                        @foreach($similarBlogs as $index => $blog)
                            @include('blogs.partials.single-blog')
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif
@endsection
