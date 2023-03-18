@section('researchList')
    @if(isset($researches) && !$researches->isEmpty())
        <section id="latest-articles-wrapper" class="inner-list-page">
            <div class="container">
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
