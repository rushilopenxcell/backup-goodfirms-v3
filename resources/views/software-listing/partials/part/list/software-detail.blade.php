<li class="software-firm firm-wrapper"  itemprop="itemListElement" itemscope="" itemtype="https://schema.org/ListItem" id="{{ $software->slug }}" entity-name="{{ $software->name }}" entity-slug="{{ $software->slug }}" entity-id="{{ $software->_id }}">
    <meta itemprop="position" content="{{ $indexNo }}" />
    <article class="firm-wrapper-item" itemprop="item" itemscope itemtype="https://schema.org/Organization">
        @include('software-listing.partials.part.list.software_box.header')
        @include('software-listing.partials.part.list.software_box.description')
        @include('software-listing.partials.part.list.software_box.services')
        @include('software-listing.partials.part.list.tabs.index')
        @include('software-listing.partials.part.list.software_box.urls')
    </article>
</li>
