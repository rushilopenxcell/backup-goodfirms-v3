@section('researchHeader')
    <section id="article-header">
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
                        <a href="{{ route('research') }}" itemprop="item">
                            <span itemprop="name">Insights</span>
                        </a>
                        <meta itemprop="position" content="2"/>
                    </li>
                    <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                        <meta itemprop="item" content="{{ url()->current() }}">
                        <meta itemprop="name" content="{{ $research->title }}">
                        <meta itemprop="position" content="3"/>
                        {{ $research->title }}
                    </li>
                </ul>
            </div>
            <div class="article-header">
                <div class="article-header-info">
                    <h1 itemprop="name">{{ $research->title }}</h1>
                    <div class="article-publish-info">
                        <div class="article-publish">
                            @if($research->slug === 'seo-pricing-plans' )
                                <span>Updated on :</span>{{ date('F d, Y', strtotime($research->updated)) }}
                            @else
                                <span>Published on :</span>{{ date('F d, Y', strtotime($research->created)) }}
                            @endif
                        </div>
                        <span class="separator"></span>
                        <div class="article-author-name">
                            <span>By :</span>{{ $research->author }}
                        </div>
                        <button type="button" class="sharing-button">Share</button>
                    </div>
                </div>
                <meta itemprop="publisher" content="{{ $research->author }}"/>
                <meta content="{{ date('Y-m-d', strtotime($research->updated)) }}" itemprop="dateModified"/>
            </div>
        </div>
    </section>
@endsection
