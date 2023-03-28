<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr">
<head>
    @include('layouts.partials.head')
</head>
<body class="@yield('body_class')">

@yield('body')

@yield('footer_js')

</body>
</html>
