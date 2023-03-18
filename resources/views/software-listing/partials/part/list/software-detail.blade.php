<li class="software-firm firm-wrapper" id="{{ $software->slug }}" entity-name="{{ $software->name }}" entity-slug="{{ $software->slug }}" entity-id="{{ $software->_id }}">
    @include('software-listing.partials.part.list.software_box.header')
    <div class="firm-container">
        @include('software-listing.partials.part.list.software_box.description')
        @include('software-listing.partials.part.list.software_box.services')
    </div>
</li>
