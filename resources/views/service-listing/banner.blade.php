@section('serviceBanner')
    <section id="service-banner" class="listing-banner">
        <div class="container">
            @php
                $freshworksLink = "https://www.freshworks.com/freshdesk/lp/home/?utm_source=goodfirms&utm_medium=cpc&utm_campaign=marketplace-expansion&utm_content=banner";
                    if($menu['category_id'] === 36)
                    {
                        $freshworksLink = "https://www.freshworks.com/freshdesk/lp/home/?utm_source=goodfirms&utm_medium=supply_chain_logistics&utm_term=banner&utm_content=supply_chain_logistics_main_category";
                    }
                    elseif($menu['category_id'] === 10 && $menu['focus_id'] === 0)
                    {
                        $freshworksLink = "https://www.freshworks.com/freshdesk/lp/home/?utm_source=goodfirms&utm_medium=it_services&utm_term=banner&utm_content=it_services_main_category";
                    }
                    elseif($menu['category_id'] === 23 && $menu['focus_id'] === 0)
                    {
                        $freshworksLink = "https://www.freshworks.com/freshdesk/lp/home/?utm_source=goodfirms&utm_medium=bpo_companies&utm_term=banner&utm_content=bpo_companies_main_category";
                    }
                    elseif($menu['category_id'] === 23 && $menu['focus_id'] === 755)
                    {
                        $freshworksLink = "https://www.freshworks.com/freshdesk/lp/home/?utm_source=goodfirms&utm_medium=bpo_companies&utm_term=banner&utm_content=technical_support_services";
                    }
                    elseif($menu['category_id'] === 23 && $menu['focus_id'] === 4165)
                    {
                        $freshworksLink = "https://www.freshworks.com/freshdesk/lp/home/?utm_source=goodfirms&utm_medium=bpo_companies&utm_term=banner&utm_content=call_center_services";
                    }
                    elseif($menu['category_id'] === 23 && $menu['focus_id'] === 750)
                    {
                        $freshworksLink = "https://www.freshworks.com/freshdesk/lp/home/?utm_source=goodfirms&utm_medium=bpo_companies&utm_term=banner&utm_content=customer_services";
                    }
                    elseif($menu['category_id'] === 23 && $menu['focus_id'] === 757)
                    {
                        $freshworksLink = "https://www.freshworks.com/freshdesk/lp/home/?utm_source=goodfirms&utm_medium=bpo_companies&utm_term=banner&utm_content=chat_services";
                    }
            @endphp
            <a href="{{ $freshworksLink }}" target="_blank" rel="nofollow" title="Freshworks" class="banner-list-wrap">
                <div class="banner-information">
                    <div class="banner-heading">The time-saving <span>ticketing tool</span></div>
                    <div class="banner-footer"><span class="banner-link">BOOK DEMO</span><img alt="Freshworks" data-src="https://assets.goodfirms.co/static/img/freshworks-logo.png" loading="lazy" class="lazy" width="164" height="33"/></div>
                </div>
                <img alt="Freshworks" data-src="https://assets.goodfirms.co/static/img/freshworks-service-list.png"  loading="lazy" class="lazy banner-service-list" width="266" height="150"/>
            </a>
        </div>
    </section>
@endsection
