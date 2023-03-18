@section('popularBlogList')
    <section id="list-of-blogs-wrapper">
        <div class="container">
            <div class="list-of-blogs">
                @foreach($popularBlogs as $index => $blog)
                    @include('blogs.partials.single-half-blog')
                @endforeach
            </div>

            @include('blogs.partials.listing.newsletter')
            @yield('newsletter')

        </div>
    </section>
@endsection
