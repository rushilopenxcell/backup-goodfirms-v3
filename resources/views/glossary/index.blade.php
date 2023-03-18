@extends('layouts.default')

@include('glossary.header')
@include('glossary.listing')

@section('content')
    <main class="glossaries-list">
        @yield('glossaryHeader')
        @yield('listing')
    </main>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset_url('/static/css/glossary.css') }}">
@endsection

@section('js')
    <script type="text/javascript">
        $(window).resize(function () {
            if ($(window).width() > 1024)
                $('.filter-section').removeAttr("style");
        });

        $(document).on('click','.search-by-alpha',function() {
            if ($(window).width() <= 1024)
                $(this).parents(".alphabet-list").toggleClass('open');
        });

        $(document).mouseup(function(e) {
            if (!$(".alphabet-list").is(e.target) && $(".alphabet-list").has(e.target).length === 0)
                $(".alphabet-list").removeClass('open');
        });
    </script>
@endsection
