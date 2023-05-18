@extends('layouts.master-test')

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
