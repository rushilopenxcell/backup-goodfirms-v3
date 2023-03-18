<!DOCTYPE html>
<html amp>
    <head>
        @include('layouts.partials.head-amp')
    </head>
    <body>
        @yield('content')
        <amp-analytics type="googleanalytics">
            <script type="application/json">{"vars": {"account": "UA-66721889-2"},"triggers": {"trackPageview": {"on": "visible","request": "pageview"}}}</script>
        </amp-analytics>
    </body>
</html>
