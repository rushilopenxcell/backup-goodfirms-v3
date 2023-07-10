@extends('layouts.default')

@section('content')
    <main class="directory service-leaders-matrix" itemscope itemtype="http://schema.org/WebPage">
        @if(isset($menu))
            @if($menu['is_leader_matrix'] == 1)
                @include('leaders-matrix.matrix')
                @yield('leadersMatrix')
            @else
                @include('leaders-matrix.research')
                @yield('research')
            @endif
        @endif
    </main>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ url('static/css/listing.css') }}?v={{filemtime('static/css/listing.css')}}">
@endsection


