@section('pressReleaseHeader')
    <section id="article-list-header">
        <div class="container">
            <div class="breadcrumb">
                <ul itemscope itemtype="https://schema.org/BreadcrumbList">
                    <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                        <a href="{{ url('/') }}" itemprop="item">
                            <span itemprop="name">Home</span>
                        </a>
                        <meta itemprop="position" content="1" />
                    </li>
                    <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                            <meta itemprop="item" content="{{ url()->current() }}">
                            <meta itemprop="name" content="Press Release & News">
                            <meta itemprop="position" content="2" />
                            <span>Press Release & News</span>
                    </li>
                </ul>
            </div>
            <div class="page-introduction">
                <h1 itemprop="name">Press Releases & News</h1>
                <p>Explore Press Releases & the Latest News Stories From Goodfirms</p>
            </div>
        </div>
    </section>
@endsection
