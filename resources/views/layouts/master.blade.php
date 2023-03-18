<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr">
<head>
    @include('layouts.partials.head')
</head>
<body class="@yield('body_class')">

@yield('body')

<script type="text/javascript" src="{{ asset_url('static/js/jquery.min.js') }}"></script>
@yield('footer_js')

</body>
</html>
