@php
    use App\Support\ServiceFilters;
    $total_firms = $companiesList['total'] ?? 0;
    $totalFirms = $total_firms ? '<strong>' . $total_firms . '</strong> Companies' : "No company available";
@endphp

@if ($type !== 'country' && $type !== 'state' && $type !== 'city')
    @php
        $selectedFilters = ServiceFilters::getSelectedFilters();
        $totalSelectedFilters = ServiceFilters::getTotalSelectedFilters($selectedFilters);
    @endphp
@else
    @php
        $selectedFilters = ServiceFilters::getSelectedFilters(null, ['locations']);
        $totalSelectedFilters = ServiceFilters::getTotalSelectedFilters($selectedFilters);
    @endphp
@endif
@section('serviceListHeader')
    <div class="list-header">
        @if( isset( $menu['subtitle_text'] ) )
            <h2>{{ $menu['subtitle_text'] }}</h2>
        @elseif( isset( $menu['h2'] ) )
            <h2>{{ $menu['h2'] }}</h2>
        @endif

        <div class="firms-filter">
            @if($totalSelectedFilters > 0)
                <button type="button" class="show-filter applied-filter">Applied Filter</button>
            @else
                <button type="button" class="show-filter">Filter</button>
            @endif
            <span content="{{$total_firms}}" itemprop="numberOfItems" class="total-firms">{!! $totalFirms !!}</span>
        </div>
    </div>
{{--    @push('inline_js')--}}
{{--        $(document).on('click', '.show-filter', function () {--}}
{{--            $('.filter-section,.filter-overlay').show();--}}
{{--            $(this).addClass('hide');--}}
{{--            $('.close-filter').removeClass('hide');--}}
{{--        });--}}
{{--    @endpush--}}
@endsection
