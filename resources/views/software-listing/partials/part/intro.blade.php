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
                    <button type="button" class="read-more-intro">Read more</button>
                @endif
            @endif
            <div class="disclaimer">Goodfirms follows a total trust approach to verify reviews and evaluate companies—helping you make the right choice every time. Select placements go for our sponsors. <a href="#why-trust">[How Goodfirms ensures trust]</a></div>
            <div class="firms-navbar">
                <div class="last_update">{!! __('listing.last_updated', ['date' => Carbon::parse($last_update)->format('M j, Y')]) !!}</div>
            </div>
        </div>
    </div>
@endsection
