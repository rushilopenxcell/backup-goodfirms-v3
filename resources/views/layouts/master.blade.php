<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr">
<head>
    @include('layouts.partials.head')
</head>
<body class="@yield('body_class')">

@yield('body')

<script type="text/javascript" src="{{ asset_url('static/js/jquery.min.js') }}"></script>
<script data-cfasync="false" async src="https://www.googletagmanager.com/gtag/js?id=G-Y4LXXPPS4N"></script>
<script type="text/javascript">var ask_by_company = '';</script>
<script data-cfasync="false" type="text/javascript">
    window.dataLayer = window.dataLayer || [];
    function gtag() {
        dataLayer.push(arguments)
    }
    ;
    gtag('js', new Date());
    gtag('config', 'UA-66721889-1');
    gtag('config', 'G-Y4LXXPPS4N');
</script>
@yield('footer_js')

</body>
</html>
