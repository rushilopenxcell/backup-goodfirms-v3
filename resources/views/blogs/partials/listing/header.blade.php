@section('blogHeader')
    <section id="blog-list-header">
        <div class="container">
            <div class="breadcrumb">
                <ul itemscope itemtype="https://schema.org/BreadcrumbList">
                    <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                        <a href="{{ route('home') }}" itemprop="item">
                            <span itemprop="name">Home</span>
                        </a>
                        <meta itemprop="position" content="1" />
                    </li>
                    @if((isset($category) && !empty($category)) || (isset($topic) && !empty($topic)))
                        @if(isset($category) && !empty($category))
                            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                                <a href="{{ route('blog') }}" itemprop="item">
                                    <span itemprop="name">Blogs</span>
                                </a>
                                <meta itemprop="position" content="2" />
                            </li>
                            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                                <meta itemprop="item" content="{{ url()->current() }}">
                                <meta itemprop="name" content="{{ $category->name }}">
                                <meta itemprop="position" content="3" />
                                <span>{{ $category->name }}</span>
                            </li>
                        @elseif(isset($topic) && !empty($topic))
                            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                                <a href="{{ route('blog') }}" itemprop="item">
                                    <span itemprop="name">Blogs</span>
                                </a>
                                <meta itemprop="position" content="2" />
                            </li>
                            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                                <meta itemprop="item" content="{{ url()->current() }}">
                                <meta itemprop="name" content="{{ $topic->name }}">
                                <meta itemprop="position" content="3" />
                                <span>{{ $topic->name }}</span>
                            </li>
                        @endif
                    @else
                        <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                            <meta itemprop="item" content="{{ url()->current() }}">
                            <meta itemprop="name" content="Blogs">
                            <meta itemprop="position" content="2" />
                            <span>Blogs</span>
                        </li>
                    @endif
                </ul>
            </div>
            <div class="page-introduction">
                <h1 itemprop="name">
                    @if((isset($category) && !empty($category)) || (isset($topic) && !empty($topic)))
                        @if(isset($category) && !empty($category))
                            {{ $category->name }}
                        @elseif(isset($topic) && !empty($topic))
                            {{ $topic->name }}
                        @endif
                    @else
                        Goodfirms Blog
                    @endif
                </h1>
                <p>Discover the latest business trends and developments.</p>
            </div>
            <div class="blog-tabs">
                <button type="button" class="blog-tabs-button">
                    @if(!isset($topic))
                        <span class="selected-tab">All Categories</span>
                    @else
                        @foreach ($topics as $currentTopic)
                            @if((isset($topic) && $currentTopic->slug === $topic->slug))
                                <span class="selected-tab">{{ $currentTopic->name }}</span>
                                @break;
                            @endif
                        @endforeach
                    @endif
                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="6">
                        <path d="M1.073.25L-.018 1.341l4.586 4.586 4.586-4.586L8.063.25 4.568 3.745z" fill="#c5a063"/>
                    </svg>
                </button>
                <ul class="nav nav-tabs">
                    @isset($topics)
                        <li class="{{ !isset($topic) ? 'active' : '' }}">
                            <a href="{{ route('blog') }}">All Categories</a>
                        </li>
                        @foreach ($topics as $currentTopic)
                            <li class="{{ (isset($topic) && $currentTopic->slug === $topic->slug) ? 'active' : '' }}">
                                <a href="{{ route('blog.topic', ['slug' => $currentTopic->slug]) }}">{{ $currentTopic->name }}</a>
                            </li>
                        @endforeach
                    @endisset
                </ul>
            </div>
        </div>
    </section>
@endsection
