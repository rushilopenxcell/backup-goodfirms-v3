@section('listHome')
    <section id="list-of-blogs-wrapper" class="blog-list-home-page">
        <div class="container">
            <h2>Read More Blogs</h2>
            <div class="list-of-blogs">
                @foreach($blogs->skip(6) as $index => $blog)
                    @include('blogs.partials.single-half-blog')
                @endforeach
            </div>

            @include('blogs.partials.listing.newsletter')
            @yield('newsletter')

            @if(isset($blogs) && !$blogs->isEmpty())
                {{ $blogs->withQueryString()->links('pagination', ['onEachSide' => 2]) }}
            @endif
        </div>
    </section>
@endsection
