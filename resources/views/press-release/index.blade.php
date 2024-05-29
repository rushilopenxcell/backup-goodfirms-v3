@extends('layouts.default')
@include('press-release.partials.header')
@include('press-release.partials.list')
@section('content')
    <main class="insights">
        @yield('pressReleaseHeader')
        @yield('pressReleaseList')

    </main>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ url('static/css/blog.css') }}?v={{filemtime('static/css/blog.css')}}">
@endsection
