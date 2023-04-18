@section('detailHeader')
    <section id="blog-header">
        <div class="container">
            <div class="breadcrumb">
                <ul itemscope itemtype="http://schema.org/BreadcrumbList">
                    <li itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
                        <a itemprop="item" href="{{ route('home') }}"><span itemprop="name">Home</span></a>
                        <meta itemprop="position" content="1" />
                    </li>
                    @if(isset($blog->softwareCategory) && !empty($blog->softwareCategory))
                        <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                            <a href="{{ route('software.listing', $blog->softwareCategory->slug) }}" itemprop="item">
                                <span itemprop="name">{{ $blog->softwareCategory->name }}</span>
                            </a>
                            <meta itemprop="position" content="2" />
                        </li>
                        <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                            <a href="{{ route('blog.software.category', ['categorySlug' => $blog->softwareCategory->slug])  }}" itemprop="item">
                                <span itemprop="name">Blog</span>
                            </a>
                            <meta itemprop="position" content="2" />
                        </li>
                        <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                            <meta itemprop="item" content="{{ url()->current() }}">
                            <meta itemprop="name" content="{{ $blog->title }}">
                            <meta itemprop="position" content="3" />
                            {{ $blog->title }}
                        </li>
                    @else
                        <li itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
                            <a itemprop="item" href="{{ route('blog') }}">
                                <span itemprop="name">Blog</span>
                            </a>
                            <meta itemprop="position" content="2" />
                        </li>
                        <li itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
                            <meta itemprop="item" content="{{ url()->current() }}" >
                            <meta itemprop="name" content="{{ $blog->title }}" >
                            <meta itemprop="position" content="3" />
                            {{ $blog->title }}
                        </li>
                    @endif
                </ul>
            </div>
            <div class="blog-header">
                <div class="blog-banner">
                    <img alt="{{ $blog->title }}"
                         data-src="{{ asset_url('blog/'. $blog->picture, true) }}"
                         class="lazy"
                         width="100%"
                         height="100%">
                </div>
                <div class="blog-header-info">
                    <h1>{{ $blog->title }}</h1>
                    <div class="blog-publish-info">
                        <div class="blog-publish"><span>Published on :</span>{{ date('F d, Y', strtotime($blog->publish_date))  }}</div>
                        @if(!empty($blog->author))<div class="blog-author-name"><span>By :</span>{{ $blog->author }}</div>@endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
