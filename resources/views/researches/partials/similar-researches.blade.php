@section('similarResearches')
    <section id="similar-articles-wrapper" class="similar-articles">
        <div class="container">
            <h2>Read more recent research</h2>
            <div class="latest-articles-list">
                @foreach($recentResearches as $index => $research)
                    @include('researches.partials.single-research')
                @endforeach
            </div>
        </div>
    </section>
@endsection
