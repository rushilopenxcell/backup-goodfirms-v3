@php
    use Carbon\Carbon;
@endphp
@extends('layouts.default')

@include('podcasts.partials.header')

@section('content')
    <main class="blog podcast">
        @yield('blogHeader')
        @include('podcasts.partials.list')
        @yield('listing')
   </main>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ url('static/css/resources.css') }}?v={{filemtime('static/css/resources.css')}}">
@endsection

@section('js')
    <script type="text/javascript">
        $.when(
            $.getScript( "{{ asset_url('static/js/jsvalidation/jsvalidation.min.js', true) }}" ),
            $.Deferred(function( deferred ){
                $( deferred.resolve );
            })
        ).done(function() {
            {!! JsValidator::formRequest('App\Http\Requests\BlogSubscription', 'form#subscribe-form')->view('vendor.jsvalidation.blog-subscription') !!}
        });

        @isset($topics)
            $(document).ready(function() {
                $(document).on("click", ".blog-tabs-button", function() {
                    if ($(this).parents('.blog-tabs').hasClass('open'))
                        $(this).parents('.blog-tabs').removeClass('open');
                    else
                        $(this).parents('.blog-tabs').addClass('open');
                });
            });
        @endisset
    </script>
@endsection
