<li class="software-firm firm-wrapper"  itemprop="itemListElement" itemscope="" itemtype="https://schema.org/ListItem" id="{{ $software->slug }}" entity-name="{{ $software->name }}" entity-slug="{{ $software->slug }}" entity-id="{{ $software->_id }}">
    <meta itemprop="position" content="<?php echo $indexNo; ?>" />
    <div itemprop="item" itemscope itemtype="https://schema.org/Organization">
        @include('software-listing.partials.part.list.software_box.header')
        @include('software-listing.partials.part.list.software_box.description')
        @include('software-listing.partials.part.list.software_box.services')
        @include('software-listing.partials.part.list.software_box.tabs')
        @include('software-listing.partials.part.list.software_box.urls')
    </div>
</li>
