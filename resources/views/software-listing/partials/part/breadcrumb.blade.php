<?php

use Carbon\Carbon;

?>
@section('softwareBreadcrumb')
    <div class="breadcrumb">
        <ul>
            <li><a href="{{ url('home') }}">Home</a></li>
            <li>{{ $softwareCategory->name }}</li>
            <li class="last_update">
                {!! trans_choice('listing.total_software', $softwares->total(), ['total' => $softwares->total()]) !!}
                &nbsp;&nbsp;|&nbsp;&nbsp;{!! __('listing.last_updated', ['date' => Carbon::now()->format('M j, Y')]) !!}
            </li>
        </ul>
    </div>
@endsection
