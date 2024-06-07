@extends('layouts.listing-default')
@include('service-listing.header')
@include('service-listing.filter')
@include('service-listing.list')
@include('service-listing.footer')

@section('content')
    @yield('serviceHeader')
    <main class="directory service-directory">
        @yield('serviceFilter')
        @yield('serviceList')
        @yield('serviceFooter')
    </main>

    <div id="overlayModal" class="modal fade" style="display: none;">
        <div class="backdrop-overlay hide"></div>
        <div class="modal-dialog modal-confirm">
            <button type="button" class="model-close"></button>
            <div class="modal-content"></div>
        </div>
    </div>
@endsection

{{-- @section('css')
    <link rel="stylesheet" href="{{ url('static/css/listing.css') }}?v={{filemtime('static/css/listing.css')}}">
@endsection --}}

@section('js')
    @push('inline_js')
        $(document).on('click', '.visit-website', function(e) {
            let id = $(this).parents('li.firm-wrapper').attr('entity-id');
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                url: '{{ route('report.visitWebsite') }}',
                data: {
                    _token: "{{ csrf_token() }}",
                    website: $(this).attr('href'),
                    id: id,
                    type: 'service-listing'
                },
                type: 'POST',
                error: function() {
                    return true;
                },
                success: function(msg) {
                    return true;
                }
            });
        });
    @endpush
    {{-- @if(isset($companiesList) && !empty($companiesList['schema']))
        <script type="application/ld+json">{!! json_encode($companiesList['schema'], JSON_THROW_ON_ERROR) !!}</script>
    @endif--}}
    {{-- <script data-cfasync="false" defer type="text/javascript" src="{{ url('/static/js/listing.js') }}?v={{filemtime('static/js/listing.js')}}"></script> --}}
{{--    @include('layouts.partials.js.listing') keep for old design --}}
    @if((isset($menu['focus_id']) && (($menu['focus_id'] === 99) || ($menu['parent_focus_id'] === 99))) || in_array($menu['category_id'], [19,5], true))
        @include('layouts.partials.js.newListing')
    @else
        @include('layouts.partials.js.listing')
    @endif
@endsection


