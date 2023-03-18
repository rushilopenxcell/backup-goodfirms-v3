@include('glossary.filter')

@section('listing')
    <section class="glossary-list-section">
        <div class="container">
            @yield('glossaryFilter')
            <div class="glossary-list-wrapper">
                @isset($glossaries)
                    @foreach($glossaries as $glossary)
                        <div class="glossary-box">
                            <div class="glossary-name">
                                <a href="{{ route('glossary.view', ['slug' => $glossary->slug]) }}">{{ $glossary->title }}</a>
                            </div>
                            <div class="glossary-content">
                                <p>{{ $glossary->content }}</p>
                            </div>
                        </div>
                    @endforeach
                @endisset
            </div>
        </div>
    </section>
@endsection
