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
                    <div class="author-name">
                        {{ $blog->author }}
                        @if($blog->post_position)
                            <span>{{ $blog->post_position }}</span>
                        @endif
                    </div>
                </div>
                <div class="author-information nofollow">
                    {!! $blog->post_by_description !!}
                </div>
                @if($blog->author_link || $blog->author_email)
                    <div class="author-link">
                        @if($blog->author_email)
                            <a href="mailto:{{ $blog->author_email }}" >
                                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="none"><path fill="#000" d="M14.59 15.319a3.76 3.76 0 0 1-4.18 0L.167 8.489A4 4 0 0 1 0 8.371v11.191a2.3 2.3 0 0 0 2.301 2.302h20.397A2.3 2.3 0 0 0 25 19.562V8.372q-.081.06-.167.117z"/><path fill="#000" d="m.979 7.267 10.244 6.83a2.3 2.3 0 0 0 2.554 0l10.244-6.83A2.2 2.2 0 0 0 25 5.437c0-1.268-1.032-2.3-2.3-2.3H2.3A2.304 2.304 0 0 0 0 5.439c0 .736.366 1.42.979 1.828"/></svg>
                            </a>
                        @endif
                        @if($blog->author_link)
                            <a href="{{ $blog->author_link }}" rel="nofollow" target="_blank">
                                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="none"><path fill="#171923" fill-rule="evenodd" d="M8.994 6.833a2.125 2.125 0 0 0-2.105-2.147 2.15 2.15 0 0 0-2.147 2.115 2.137 2.137 0 0 0 2.09 2.138c1.205.009 2.154-.916 2.162-2.106m-.479 8.26-.001-4.612c0-.46-.173-.628-.635-.631q-1.014-.003-2.026 0c-.438.001-.628.19-.628.621v9.2c0 .438.203.639.643.64H7.82c.526 0 .695-.17.695-.705v-4.515m4.833-4.003c-.022-.05-.033-.065-.033-.08l-.006-.61c-.011-.384-.175-.545-.558-.547h-2.149c-.42.002-.59.17-.59.591v9.274c0 .409.187.591.6.593h2.027c.506 0 .659-.15.659-.649l.003-4.735c.004-.603.135-1.179.478-1.687.377-.56.917-.773 1.58-.712.684.063 1.157.424 1.327 1.074.131.504.189 1.039.198 1.561l.007 4.564c0 .404.174.576.582.577h2.197c.414 0 .599-.183.597-.596l-.012-5.125c-.006-.78-.065-1.558-.281-2.316-.373-1.308-1.155-2.206-2.533-2.479a5.2 5.2 0 0 0-2.343.062 2.9 2.9 0 0 0-1.614 1.07zM0 22.07V2.929c.015-.028.039-.053.044-.081C.384 1.114 1.729 0 3.486 0h18.118a3.39 3.39 0 0 1 3.4 3.393v18.21a3.38 3.38 0 0 1-2.3 3.21c-.221.076-.451.125-.678.186H2.98c-.045-.016-.09-.038-.137-.046C1.45 24.677.55 23.85.12 22.506z" clip-rule="evenodd"/></svg>
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </section>
    @endif
@endsection
