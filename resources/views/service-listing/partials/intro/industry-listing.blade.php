@section('introduction')
    @if(!in_array($menu['category_id'],[19,5]))
        <div class="page-introduction">
            <div class="page-intro-text">
                <h1 itemprop="name">{{ trim( $menu['h1'] ) }}</h1>

                @if ($menu['description'])
                    @php
                        $description = strip_tags($menu['description']);
                        $description = nl2br($description);
                    @endphp
                    <div itemprop="description" @class(['introduction-text', 'mini-content' => (strlen($description) > 865)])>{!! $menu['description'] !!}</div>
                    @if(strlen($description) > 865)
                        <button type="button" class="read-more-intro">Read more
                            <svg width="10px" height="6px" viewBox="0 0 10 6" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                <path stroke="#3a7af3" stroke-width="2" d="M9 1L5 5 1 1" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    @endif
                @endif
            </div>
        </div>
    @else
        <div class="page-introduction">
            @if ($menu['description'])
                @php
                    $description = strip_tags($menu['description']);
                    $description = nl2br($description);
                @endphp
                <div @class(['page-intro-text', 'head-content-more' => (strlen($description) > 650),'m-head-content-more' => (strlen($description) > 145)])>
            @else
                <div class="page-intro-text">
            @endif
                    <h1 itemprop="name">{{ trim( $menu['h1'] ) }}</h1>
                    @if ($menu['description'])
                        <div itemprop="description" @class(['introduction-text', 'mini-content' => (strlen($description) > 650)])>{!! $menu['description'] !!}</div>
                        @if(strlen($description) > 145)
                            <button type="button" class="read-more-intro">Read more
                                <svg width="10px" height="6px" viewBox="0 0 10 6" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                    <path stroke="#3a7af3" stroke-width="2" d="M9 1L5 5 1 1" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                        @endif
                    @endif
                </div>
        </div>
    @endif
@endsection
