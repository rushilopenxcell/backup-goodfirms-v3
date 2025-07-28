@section('similarResearches')
    <section id="similar-articles-wrapper" class="similar-articles">
        <div class="container">
            <div class="similar-article-container">
                <h3 class="text-center">Read Similar Research</h3>
                <div class="latest-articles-list">
                    @foreach($recentResearches as $index => $research)
                        @include('researches.partials.single-research')
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
