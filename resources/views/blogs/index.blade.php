@php
    use Carbon\Carbon;
@endphp
@extends('layouts.default')

@include('blogs.partials.listing.header')

@section('content')
    <main class="blog">
        @yield('blogHeader')

        @if($blogs->currentPage() === 1 && Route::currentRouteName() !== 'blog.software.category' && Route::currentRouteName() !== 'blog.service.category' && empty($type))
            @include('blogs.partials.listing.home')
            @yield('listingHome')
        @endif

        @if($blogs->currentPage() > 1 || Route::currentRouteName() === 'blog.software.category' || Route::currentRouteName() === 'blog.service.category' || isset($type))

            @include('blogs.partials.listing.list')
            @yield('BlogList')

        @endif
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
