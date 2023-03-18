@section('researchHeader')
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
                        @if(!isset($category) || empty($category))
                            <meta itemprop="item" content="{{ url()->current() }}">
                            <meta itemprop="name" content="Insights">
                            <meta itemprop="position" content="2" />
                            <span>Insights</span>
                        @else
                            <a href="{{ route('research') }}" itemprop="item">
                                <span itemprop="name">Insights</span>
                            </a>
                            <meta itemprop="position" content="2" />
                        @endif
                    </li>
                    @if(isset($category) && !empty($category))
                        <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                            <meta itemprop="item" content="{{ url()->current() }}">
                            <meta itemprop="name" content="{{ $category->name }}">
                            <meta itemprop="position" content="3" />
                            <span>{{ $category->name }}</span>
                        </li>
                    @endif
                </ul>
            </div>
            <div class="page-introduction">
                <h1 itemprop="name">{{ (isset($category) && !empty($category)) ? $category->name : 'GoodFirms Insights' }}</h1>
                <p>Get insights into our original in-depth research to make better business decisions and drive growth for your business.</p>
            </div>
        </div>
    </section>
@endsection
