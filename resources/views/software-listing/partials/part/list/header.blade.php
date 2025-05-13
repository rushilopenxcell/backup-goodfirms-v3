@section('softwareListHeader')
    <div class="list-header">
        <h2>{{ $softwareCategory->h2 }}</h2>
        <div class="firms-filter">
            <button type="button" class="show-filter">Filter</button><span content="{{ $softwares->total()}}" itemprop="numberOfItems" class="total-firms">{!! trans_choice('listing.total_software', $softwares->total(), ['total' => $softwares->total()]) !!}</span>
        </div>
    </div>
@endsection
