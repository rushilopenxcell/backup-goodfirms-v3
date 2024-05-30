@section('similarPrNews')
    @if(!$similarPrNews->isEmpty())
    <section id="similar-articles-wrapper" class="similar-articles similar-prNews">
        <div class="container">
            <h2>More Press Releases & News</h2>
            <div class="prNewsList">
                @foreach($similarPrNews as $data)
                <div class="prNewsElement">
                    <div class="{{ $data->is_pr ? "press" : "news" }}-label">{{ $data->is_pr ? "Press Release" : "News" }}</div>
                    <h2><a href="{{ route('pressRelease.view', ['slug' => $data->slug]) }}">{{ $data->title }}</a></h2>
                    <div class="pressDate">{{ $data->created->format("M d, Y") }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif
@endsection
