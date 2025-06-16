@php
    use App\Support\SoftwareFilters;
    /**
     * @var SoftwareCategory $softwareCategory
     */
    $selectedFilters = SoftwareFilters::getSelectedFilters(null, $softwareCategory->slug);
    $totalSelectedFilters = SoftwareFilters::getTotalSelectedFilters($selectedFilters);
@endphp

@section('softwareListHeader')
    <div class="firms-filter">
        @if($totalSelectedFilters > 0)
            <button type="button" class="show-filter applied-filter">Applied Filter</button>
        @else
            <button type="button" class="show-filter">Filter</button>
        @endif
        <span content="{{ $softwares->total()}}" itemprop="numberOfItems" class="total-firms">{!! trans_choice('listing.total_software', $softwares->total(), ['total' => $softwares->total()]) !!}</span>
    </div>
@endsection
