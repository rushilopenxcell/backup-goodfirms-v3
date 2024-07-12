@section('softwareBreadcrumb')
    <div class="breadcrumb">
        <ul  itemprop="breadcrumb" itemscope itemtype="https://schema.org/BreadcrumbList">
            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                <a href="{{ url('/') }}"><span>Home</span></a>
                <meta itemprop="item" content="{{ url('/') }}" />
                <meta itemprop="name" content="Home" />
                <meta itemprop="position" content="1" />
            </li>
            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                {{ $softwareCategory->name }}
                <meta itemprop="item" content="{{ url()->current() }}" />
                <meta itemprop="name" content="{{ $softwareCategory->name }}" />
                <meta itemprop="position" content="2" />
            </li>
        </ul>
    </div>
@endsection
