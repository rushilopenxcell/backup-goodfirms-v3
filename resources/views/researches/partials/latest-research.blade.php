@section('latestResearch')
    @if(isset($researches) && !$researches->isEmpty())
        <section id="latest-articles-wrapper"
                 class="{{ ( isset($featuredResearches) && !$featuredResearches->isEmpty()) ? '' : 'inner-list-page' }}">
            <div class="container">
                @if( isset($featuredResearches) && !$featuredResearches->isEmpty())
                    <h2>Latest Research and Surveys</h2>
                @endif
                <div class="latest-articles-list">
                    @foreach($researches as $index => $research)
                        @include('researches.partials.single-research')
                    @endforeach
                </div>
                {{ $researches->withQueryString()->links('pagination', ['onEachSide' => 2]) }}
            </div>
        </section>
    @endif
@endsection
