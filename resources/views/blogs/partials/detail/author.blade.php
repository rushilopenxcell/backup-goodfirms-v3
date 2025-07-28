@section('author')
    @if(!empty($blog->author))
    <section id="blog-author-wrapper" >
        <div class="container">
            <div class="blog-author">
                <div class="author-image-name">
                    <div class="author-image">
                        <img alt="{{ $blog->author }}"
                             data-src="{{ asset_url('blog/post_by/'. $blog->post_by_image, true) }}"
                             class="lazy"
                             width="100%"
                             height="100%">
                    </div>
                    <div class="author-name">{{ $blog->author }}</div>
                </div>
                <div class="author-information nofollow">
                    {!! $blog->post_by_description !!}
                </div>
            </div>
        </div>
    </section>
    @endif
@endsection
