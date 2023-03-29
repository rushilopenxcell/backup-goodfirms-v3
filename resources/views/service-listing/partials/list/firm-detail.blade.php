<li class="firm-wrapper" itemprop="itemListElement" itemscope="" itemtype="https://schema.org/ListItem" entity-name="{{ $company['company_name'] }}" entity-id="{{ $company['id'] }}">
    <meta itemprop="position" content="<?php echo $counterno; ?>" />
    @include('service-listing.partials.list.firm_box.header')
    <div class="firm-container">
        @include('service-listing.partials.list.firm_box.description')
        @include('service-listing.partials.list.firm_box.services')
    </div>
</li>
