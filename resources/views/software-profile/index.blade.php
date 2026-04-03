@extends('layouts.default')

@include('software-profile.partials.header')
@include('software-profile.partials.navigation')
@include('software-profile.partials.sections.index')

@section('content')
    <main class="firm-profile" itemscope itemtype="https://schema.org/Organization"  data-profile-id="{{ $software->id }}">
        @yield('profile-header')
        @yield('profile-navigation')
        <div class="profile-content-wrap flex-column gap-20">
            @yield('profile-sections')
        </div>
    </main>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ url('static/css/profile-new.css') }}?v={{filemtime('static/css/profile-new.css')}}">
    <link rel="stylesheet" href="{{ url('static/css/software-profile.css') }}?v={{filemtime('static/css/software-profile.css')}}">
@endsection

@section('js')
    <script type="text/javascript" src="{{ asset_url('/static/js/softwareProfileMin.js') }}?v={{filemtime('static/js/softwareProfileMin.js')}}"></script>
    @if(!$software->is_claimed)
        <script type="text/javascript" src="{{ asset_url('static/js/jquery.validate.min.js', true) }}"></script>
    @endif
@endsection
