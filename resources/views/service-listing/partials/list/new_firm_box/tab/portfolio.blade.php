<details class="portfolios list-tab-content">
    <summary class="m-list-tab-head portfolios-tab" data-tab="portfolios">Portfolios</summary>
    <div class="list-tab-container">
        @if(isset($company->new_key_clients) && $company->new_key_clients->isNotEmpty())
            <div class="key-client-wrap">
                <div class="heading">Key Clients</div>
                <ul>
                    @foreach($company->new_key_clients as $keyClient)
                        <li>{{ $keyClient }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(!empty($company->tabs['portfolios']) && !empty($company->tabs['portfolios']['items']))
            <div class="portfolio-cards-wrap">
                <div class="heading">Portfolios</div>
                <div class="portfolio-cards">
                    @foreach($company->tabs['portfolios']['items'] as $portfolio)
                        <div class="portfolio-item">
                            <div class="portfolio-item-wrapper">
                                <img alt="{{ $portfolio['title'] }}" class="lazy"  data-src="{{ $portfolio['thumbnail'] }}" loading="lazy">
                                <div class="portfolio-item-overlay">
                                    <a href="{{ $company->profile_url }}#portfolio" target="_blank">View Portfolio</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                @if($company->tabs['portfolios']['total_portfolio'] > 6)
                    <a href="{{ $company->profile_url }}#portfolio" target="_blank" class="btn-link show-full-profile">Show all portfolios</a>
                @endif
            </div>
        @endif
    </div>
</details>
