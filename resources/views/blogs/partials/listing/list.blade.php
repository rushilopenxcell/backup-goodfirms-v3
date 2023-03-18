@section('BlogList')
    <section id="list-of-blogs-wrapper">
        <div class="container">
            @if(isset($blogs) && !$blogs->isEmpty())
                <div class="list-of-blogs">
                    @foreach($blogs as $index => $blog)
                        @include('blogs.partials.single-half-blog')
                    @endforeach
                </div>
            @endif

            @include('blogs.partials.listing.newsletter')
            @yield('newsletter')

            {{ $blogs->withQueryString()->links('pagination', ['onEachSide' => 2]) }}
        </div>
    </section>
@endsection
