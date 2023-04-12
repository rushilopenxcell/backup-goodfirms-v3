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
        @if(count($glossaries) == 0)
            <div class="no-search-result-text-detail">
                <div class="container">
                    <svg xmlns="http://www.w3.org/2000/svg" width="140" height="144" fill-rule="evenodd">
                        <circle fill="#eef5fc" cx="77.875" cy="62.125" r="62.125"/>
                        <path d="M77.68 12.25c27.239 0 49.321 22.082 49.321 49.321s-22.082 49.321-49.321 49.321c-11.884 0-22.786-4.205-31.301-11.206h0l-3.871 4.334 6.12 6.12-30.203 30.203c-2.103 2.104-4.868 3.155-7.632 3.155s-5.527-1.051-7.63-3.155a10.72 10.72 0 0 1 0-15.263h0l30.202-30.202 6.009 6.007 3.72-4.164c-9.092-8.947-14.734-21.388-14.734-35.152 0-27.239 22.082-49.321 49.321-49.321zm-44.316 88.889L6.292 128.211c-1.202 1.203-1.865 2.801-1.865 4.501a6.33 6.33 0 0 0 1.865 4.502c1.203 1.202 2.801 1.864 4.5 1.864s3.299-.662 4.502-1.864h0l27.073-27.073-9.003-9.002zM77.68 16.377c-24.96 0-45.193 20.235-45.193 45.194s20.234 45.194 45.193 45.194 45.194-20.235 45.194-45.194S102.64 16.377 77.68 16.377zM40.692 72.358c.87-.444 1.94-.034 2.27.884 2.792 7.784 8.293 14.337 15.417 18.602.806.483 1.016 1.555.479 2.325-.486.695-1.431.92-2.16.486-7.792-4.638-13.822-11.779-16.889-20.268-.277-.768.083-1.624.81-1.993h0l.073-.037zm37.613-9.18c4.856 0 10.301 2.979 10.301 9.469a1.66 1.66 0 1 1-3.32 0c0-4.45-4.124-6.149-6.98-6.149-2.785 0-6.979 1.699-6.979 6.149a1.66 1.66 0 1 1-3.32 0c0-6.49 5.301-9.469 10.299-9.469zm-12.71-10.979c2.84 0 5.142 2.303 5.142 5.142s-2.302 5.142-5.142 5.142-5.141-2.303-5.141-5.142 2.302-5.142 5.141-5.142zm24.777.001c2.839 0 5.142 2.302 5.142 5.142s-2.303 5.141-5.142 5.141-5.141-2.302-5.141-5.141 2.302-5.142 5.141-5.142z" fill="#7f8ba5" fill-rule="nonzero"/>
                    </svg>
                    <h1>We couldn’t find any results for “{{ $search }}”</h1>
                    <p>Make sure all words are spelled correctly or Try different keywords.</p>
                </div>
            </div>
        @endif
    </section>
@endsection
