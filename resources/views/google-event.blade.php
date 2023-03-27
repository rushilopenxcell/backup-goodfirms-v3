@if(isGuestOrReviewerLoggedIn())
    @push('inline_js')
        {!! $menuWriteReviewEvent !!}
        {!! $footerWriteReviewEvent !!}
    @endpush
@endif
@push('inline_js')
    {{!! $globalSearchEvent !!}}
    {!! $pageViseEvent !!}
@endpush


