@section('latestBlog')
    <section id="latest-blogs-wrapper">
        <div class="container">
            <h2>Latest Blogs</h2>
            <div class="latest-blogs-list">
                @foreach($blogs->take(6) as $index => $blog)
                    @include('blogs.partials.single-blog')
                @endforeach
            </div>

            @if($blogs->total() <= 6)
                @include('blogs.partials.listing.newsletter')
                @yield('newsletter')
            @endif
        </div>
    </section>
@endsection
