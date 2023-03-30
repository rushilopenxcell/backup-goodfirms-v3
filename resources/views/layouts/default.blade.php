@extends('layouts.master')

@include('google-event')
@include('layouts.partials.header')
@include('layouts.partials.footer')

@section('head_css')
    @yield('css')
@stop

@section('body')
    @yield('header')
    @yield('content')
    @yield('footer')
@stop

@section('footer_js')
    <script type="text/javascript">
        const STATIC_ASSET_URL = '{{ env('STATIC_ASSET_URL', 'https://assets.goodfirms.co') }}',
            DEFAULT_SEARCH_ACTION = '{{ route('search') }}',
            DEFAULT_SEARCH_ALGOLIA_ACTION = '{{ route('search.algolia') }}',
            DEFAULT_SEARCH_CATEGORY_ACTION = '{{ route('search.category') }}',
            DEFAULT_SEARCH_LOCATION_ACTION = '{{ route('search.location') }}';
    </script>
    <script type="text/javascript" src="{{ asset_url('static/js/common.js') }}"></script>
    @yield('js')

    @if ($message = Session::get('success'))
        <script type="text/javascript">
            notificationMessage("{{ $message }}", 'alert-success');
        </script>
    @endif

    @if ($message = Session::get('error'))
        <script type="text/javascript">
            notificationMessage("{{ $message }}", 'alert-danger');
        </script>
    @endif

    @if (trim($__env->yieldPushContent('inline_js')))
        <script type="text/javascript">
            window.onload = function () {
                @stack('inline_js')
            }
        </script>
    @endif
@stop
