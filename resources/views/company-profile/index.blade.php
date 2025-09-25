@extends('layouts.default')

@include('company-profile.partials.header')
@include('company-profile.partials.navigation')
@include('company-profile.partials.sections.index')

@section('content')
    <main class="firm-profile" itemscope itemtype="https://schema.org/LocalBusiness" data-is-pro="{{ $company->is_pro_member }}" data-profile-id="{{ $company->id }}">
        @yield('profile-header')
        @yield('profile-navigation')
        <div class="profile-content-wrap flex-column gap-30">
            @yield('profile-sections')
        </div>
    </main>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ url('static/css/profile-new.css') }}?v={{filemtime('static/css/profile-new.css')}}">
@endsection

@section('js')
    <script type="text/javascript" src="{{ asset_url('/static/js/profile.min.js') }}"></script>
    @if(!$company->is_claimed)
        <script type="text/javascript" src="{{ asset_url('static/js/jquery.validate.min.js', true) }}"></script>
    @endif
@endsection
