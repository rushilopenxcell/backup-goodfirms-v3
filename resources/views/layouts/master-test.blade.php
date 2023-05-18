<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr">
<head>
    @include('layouts.partials.head')
    <meta name="robots" content="noindex, nofollow" />
</head>
<body>
    @yield('body')
    <script data-cfasync="false" defer type="text/javascript" src="{{ url('/static/js/common-test.js') }}"></script>
    @yield('footer_js')
    @if (!empty(Session::get('success')) || !empty(Session::get('error')))
        <script type="text/javascript">
            window.onload = function () {
                @if ($successMessage = Session::get('success'))
                    notificationMessage("{{ $successMessage }}", 'alert-success');
                @endif

                @if ($errorMessage = Session::get('error'))
                    notificationMessage("{{ $errorMessage }}", 'alert-danger');
                @endif
            }
        </script>
    @endif
    <script data-cfasync="false" defer src="https://www.googletagmanager.com/gtag/js?id=G-Y4LXXPPS4N"></script>
</body>
</html>
