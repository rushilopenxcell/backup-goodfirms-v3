@section('search')
    <form class="website-search-form" action="{{route('search')}}" method="GET">
        <input type="search" autocomplete="off" placeholder="Search" name="query" value="" class="live-search-input">
        <button type="button" class="tab-searching-button" aria-label="Tab search button"></button>
        <button type="button" class="searching-action-button" aria-label="search button"></button>
        <div class="live-search-result hide">
            <div class="menu-result-section">
                <div class="search-result-label"></div>
                <div class="result-container"></div>
            </div>
            <div class="company-result-section">
                <div class="search-result-label"></div>
                <div class="result-container"></div>
            </div>
            <div class="software-result-section">
                <div class="search-result-label"></div>
                <div class="result-container"></div>
            </div>
            <div class="blog-result-section">
                <div class="search-result-label"></div>
                <div class="result-container"></div>
            </div>
            <div class="research-result-section">
                <div class="search-result-label"></div>
                <div class="result-container"></div>
            </div>
            <div class="empty-search-result">
                <img alt="No search result" src="https://assets.goodfirms.co/static/no-search.svg" loading="lazy" width="48" height="48">
                <div class="no-search-result-text"></div>
            </div>
            <div class="view-all-search-result-section"></div>
        </div>
    </form>
@endsection
