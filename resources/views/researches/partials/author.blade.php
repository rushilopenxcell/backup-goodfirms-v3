@section('author')
    <section id="article-author-wrapper">
        <div class="container">
            <div class="article-author">
                <div class="author-image-name">
                    <div class="author-image">
                        <img alt="{{ $research->author }}"
                             data-src="{{ asset_url( config('global.research_authors.' . $research->author . '.img', ''), true ) }}"
                             class="lazy"
                             width="100%"
                             height="100%">
                    </div>
                    <div class="author-information">
                        <div class="author-name">{{ $research->author }}</div>
                        <div class="author-position">{{ config('global.research_authors.' . $research->author . '.position', '') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
