@section('pressReleaseList')
    <section id="featured-article-wrapper" class="inner-list-page">
        @if(isset($pressReleases))
        <div class="container">
            <div class="prNewsList">
                @foreach($pressReleases as $pressRelease)
                <div class="prNewsElement">
                    <div class="{{ $pressRelease->is_pr ? "press" : "news" }}-label">{{ $pressRelease->is_pr ? "Press Release" : "News" }}</div>
                    <h2><a href="{{ route('pressRelease.view', ['slug' => $pressRelease->slug]) }}">{{ $pressRelease->title }}</a></h2>
                    <div class="pressDate">{{ date('F d, Y', strtotime($pressRelease->created)) }}</div>
                </div>
                @endforeach
                {{--<div class="prNewsElement">
                    <div class="news-label">News</div>
                    <h2><a href="/press-releases/abc">Global Ledger Leaders: A Look at the 10 Top Blockchain Countries (Part -1)</a></h2>
                    <div class="pressDate">April 09, 2024</div>
                </div>
                <div class="prNewsElement">
                    <div class="press-label">Press Release</div>
                    <h2><a href="/press-releases/abc">GoodFirms Publishes a New List of Top-Performing Web Design Companies in Australia for 2024</a></h2>
                    <div class="pressDate">April 09, 2024</div>
                </div>
                <div class="prNewsElement">
                    <div class="news-label">News</div>
                    <h2><a href="/press-releases/abc">Global Ledger Leaders: A Look at the 10 Top Blockchain Countries (Part -1)</a></h2>
                    <div class="pressDate">April 09, 2024</div>
                </div>
                <div class="prNewsElement">
                    <div class="press-label">Press Release</div>
                    <h2><a href="/press-releases/abc">GoodFirms Publishes a New List of Top-Performing Web Design Companies in Australia for 2024</a></h2>
                    <div class="pressDate">April 09, 2024</div>
                </div>
                <div class="prNewsElement">
                    <div class="news-label">News</div>
                    <h2><a href="/press-releases/abc">Global Ledger Leaders: A Look at the 10 Top Blockchain Countries (Part -1)</a></h2>
                    <div class="pressDate">April 09, 2024</div>
                </div>
                <div class="prNewsElement">
                    <div class="press-label">Press Release</div>
                    <h2><a href="/press-releases/abc">GoodFirms Publishes a New List of Top-Performing Web Design Companies in Australia for 2024</a></h2>
                    <div class="pressDate">April 09, 2024</div>
                </div>
                <div class="prNewsElement">
                    <div class="news-label">News</div>
                    <h2><a href="/press-releases/abc">Global Ledger Leaders: A Look at the 10 Top Blockchain Countries (Part -1)</a></h2>
                    <div class="pressDate">April 09, 2024</div>
                </div>--}}

            </div>

            {{ $pressReleases->withQueryString()->links('press-release.partials.pagination', ['onEachSide' => 2]) }}
        </div>
        @endif
    </section>
@endsection
