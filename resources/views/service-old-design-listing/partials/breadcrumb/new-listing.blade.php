@section('breadcrumb')
    <div class="breadcrumb">
        <ul itemprop="breadcrumb" itemscope itemtype="https://schema.org/BreadcrumbList">
            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                <a href="{{ url('/') }}"><span>Home</span></a>
                <meta itemprop="item" content="{{ url('/') }}" />
                <meta itemprop="name" content="Home" />
                <meta itemprop="position" content="1" />
            </li>
            @foreach($menu->breadcrumbs as $breadcrumb)
                @if(!empty(trim($breadcrumb->title)))
                    @if(!empty($breadcrumb->url) && !$loop->last)
                        <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                            <a href="{{ url($breadcrumb->url) }}">
                                <span>{{ trim($breadcrumb->title) }}</span>
                            </a>
                            <meta itemprop="item" content="{{ url($breadcrumb->url) }}" />
                            <meta itemprop="name" content="{{ trim($breadcrumb->title) }}" />
                            <meta itemprop="position" content="{{ $loop->iteration + 1 }}" />
                        </li>
                    @else
                        <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                            <span>{{ trim($breadcrumb->title) }}</span>
                            <meta itemprop="item" content="{{ url()->current() }}" />
                            <meta itemprop="name" content="{{ trim($breadcrumb->title) }}" />
                            <meta itemprop="position" content="{{ $loop->iteration + 1 }}" />
                        </li>
                    @endif
                @endif
            @endforeach
        </ul>
    </div>
@endsection
