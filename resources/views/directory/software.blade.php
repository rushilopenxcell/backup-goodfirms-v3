@extends('layouts.default')
@include('directory.softwareHeader')
@include('directory.softwareList')
@section('content')
    <main class="directories" id="software-directories">
        @yield('directoryHeader')
        @yield('softwareList')
    </main>
@endsection
@section('css')
    <link rel="stylesheet" href="{{ url('/static/css/directory.css') }}">
@endsection
