@section('prNewsHeader')
    <section id="article-header" class="prNewsHeader">
        <div class="container">
            <div class="breadcrumb">
                <ul itemscope itemtype="https://schema.org/BreadcrumbList">
                    <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                        <a href="{{ route('home') }}" itemprop="item">
                            <span itemprop="name">Home</span>
                        </a>
                        <meta itemprop="position" content="1"/>
                    </li>
                    <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                        <a href="{{ route('pressRelease') }}" itemprop="item">
                            <span itemprop="name">Press Release & News</span>
                        </a>
                        <meta itemprop="position" content="2"/>
                    </li>
                    <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                        <meta itemprop="item" content="{{ url()->current() }}">
                        <meta itemprop="name" content="{{ $prNews->title }}">
                        <meta itemprop="position" content="3"/>
                        {{ $prNews->title }}
                    </li>
                </ul>
            </div>
            <div class="article-header">
                <div class="article-header-info">
                    <h1 itemprop="name">{{ $prNews->title }}</h1>
                    <div class="prNews-publish-info">
                        <div class="article-publish">
                            @if(date('Y-m-d', strtotime($prNews->updated)) > date('Y-m-d', strtotime($prNews->created)))
                                <span>Updated on : </span>{{ date('F d, Y', strtotime($prNews->updated)) }}
                            @else
                                <span>Published on : </span>{{ date('F d, Y', strtotime($prNews->created)) }}
                            @endif
                        </div>
                        <button type="button" class="sharing-button">Share</button>
                    </div>
                </div>
                <meta itemprop="publisher" content="{{ $prNews->author }}"/>
                <meta content="{{ date('Y-m-d', strtotime($prNews->updated)) }}" itemprop="dateModified"/>
            </div>
        </div>
    </section>
@endsection
