<?php
use Carbon\Carbon;
?>
@section('introduction')
    <div class="page-introduction" itemscope itemtype="https://schema.org/Article">
        @if ($menu['description'])
            @php
                $description = strip_tags($menu['description']);
                $description = nl2br($description);
            @endphp
            <div @class(['page-intro-text', 'head-content-more' => (strlen($description) > 650),'m-head-content-more' => (strlen($description) > 145)])>
        @else
            <div class="page-intro-text">
        @endif
                @php $lastUpdated = $companiesList['last_update'] ?? now(); @endphp
                <h1  itemprop="headline">{{ trim( $menu['h1'] ) }}</h1>
                <meta itemprop="alternativeHeadline" content="{{ $menu['h2'] }}">
                <meta itemprop="image" content="http://assets.goodfirms.co/static/img/goodfirms-social-share.jpg">
                <span itemprop="author" itemscope="" itemtype="https://schema.org/Organization">
                    <meta itemprop="name" content="GoodFirms">
                    <meta itemprop="url" content="https://www.goodfirms.co">
                </span>

                <span itemprop="publisher" itemscope="" itemtype="https://schema.org/Organization">
                    <meta itemprop="name" content="GoodFirms">
                </span>
                <meta content="{{ url()->current() }}" itemprop="url">
                <meta itemprop="mainEntityOfPage" itemscope="" itemtype="https://schema.org/WebPage" itemid="{{ url()->current() }}">
                <meta itemprop="datePublished" content="{{ date('Y-m-d\TH:i:s\Z', strtotime($menu['created']))  }}">
                <meta itemprop="dateModified" content="{{ date('Y-m-d\TH:i:s\Z', strtotime($lastUpdated))  }}">
                <meta itemprop="description" content="{{$metaDescription}}">

                @if ($menu['description'])
                    <div itemprop="articleBody"  @class(['introduction-text', 'mini-content' => (strlen($description) > 650)])>{!! $menu['description'] !!}</div>
                    @if(strlen($description) > 145)
                        <button type="button" class="read-more-intro" aria-label="Toggle expanded description" aria-expanded="false">Read more</button>
                    @endif
                @endif
                <div class="last_update">Rankings updated: {{ Carbon::parse($companiesList['last_update'] ?? now())->format('M j, Y') }}</div>
            </div>
    </div>
@endsection
