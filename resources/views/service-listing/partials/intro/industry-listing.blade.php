<?php
use Carbon\Carbon;
?>
@section('introduction')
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
                @php $lastUpdated = $companiesList['last_update'] ?? now(); @endphp
                <h1>{{ trim( $menu['h1'] ) }}</h1>
                @if ($menu['description'])
                    <div @class(['introduction-text', 'mini-content' => (strlen($description) > 650)])>{!! $menu['description'] !!}</div>
                    @if(strlen($description) > 145)
                        <button type="button" class="read-more-intro" aria-label="Toggle expanded description" aria-expanded="false">Read more</button>
                    @endif
                @endif
                <div class="last_update">Rankings updated: {{ Carbon::parse($companiesList['last_update'] ?? now())->format('M j, Y') }}</div>
            </div>
    </div>
@endsection
