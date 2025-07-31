<div class="service-firm-tabs firm-list-tabs-wrapper">
    @include('service-old-design-listing.partials.list.new_firm_box.tab.services')

    @if(!empty($company->tabs['reviews']) && (!empty($company->tabs['reviews']['items']) || !empty($company->tabs['reviews']['strength'])))
        @include('service-old-design-listing.partials.list.new_firm_box.tab.review')
    @endif

    @if((!empty($company->tabs['portfolios']) && $company->tabs['portfolios']['total_portfolio'] > 0))
        @include('service-old-design-listing.partials.list.new_firm_box.tab.project')
    @endif

    @if((!empty($company->tabs['portfolios']) && $company->tabs['portfolios']['total_portfolio'] > 0) || (isset($company->new_key_clients) && $company->new_key_clients->isNotEmpty()))
        @include('service-old-design-listing.partials.list.new_firm_box.tab.portfolio')
    @endif
</div>
