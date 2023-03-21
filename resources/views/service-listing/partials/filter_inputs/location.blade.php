@section('locationFilterInput')
    <div class="filter-input location-filter">
        <div class="filter-item">
            <!-- add close button in location-searching-button to show close symbol -->
            <input type="search" name="location" autocomplete="off" data-id="{{$menu['id']}}" placeholder="Search Location" class="live-location-search" />
            <button type="button" class="location-searching-button"></button>
            <div class="location-results searched-item-results hide"></div>
        </div>
    </div>
@endsection
