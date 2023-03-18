    @if ($message = Session::get('success'))
        @push('inline_js')
            notificationMessage("{{ $message }}", 'alert-success');
        @endpush
    @endif


    @if ($message = Session::get('error'))
        @push('inline_js')
            notificationMessage("{{ $message }}", 'alert-danger');
        @endpush
    @endif

