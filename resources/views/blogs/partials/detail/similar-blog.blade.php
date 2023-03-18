@section('similarBlog')
    @if(isset($similarBlogs) && !$similarBlogs->isEmpty())
        <section id="similar-blogs-wrapper" class="similar-blogs">
            <div class="container">
                <h2>Read more similar blogs</h2>
                <div class="latest-blogs-list">
                    @foreach($similarBlogs as $index => $blog)

                        @include('blogs.partials.single-blog')

                        @break($index == 5)

                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
