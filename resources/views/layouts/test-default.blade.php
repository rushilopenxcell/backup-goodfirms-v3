@extends('layouts.master-test')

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
@stop
