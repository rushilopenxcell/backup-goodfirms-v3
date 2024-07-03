<?php

use Carbon\Carbon;

?>
@section('softwareIntroduction')
    <div class="page-introduction">
        @php
            $description = strip_tags( $softwareCategory->description );
            $description = nl2br($description);
        @endphp
        <div @class(['page-intro-text', 'head-content-more' => (strlen($description) > 650),'m-head-content-more' => (strlen($description) > 145)])>
            <h1>{{ trim( $softwareCategory->h1 ) }}</h1>


            @if ($softwareCategory->description)
                <div @class(['introduction-text', 'mini-content' => (strlen($description) > 650)])>{!! $softwareCategory->description !!}</div>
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
    <div class="page-header-meta">
        <div class="last_update">
            {!! trans_choice('listing.total_software', $softwares->total(), ['total' => $softwares->total()]) !!}
            &nbsp;&nbsp;|&nbsp;&nbsp;{!! __('listing.last_updated', ['date' => Carbon::parse($last_update)->format('M j, Y')]) !!}
        </div>
    </div>
@endsection
