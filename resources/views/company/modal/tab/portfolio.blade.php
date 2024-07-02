@if(isset($companyPortfolio) && $companyPortfolio->isNotEmpty())
    <div class="section-description">
        @if(isset($keyClients) && $keyClients->isNotEmpty())
            {{ $company->company_name }} has  {{$keyClients->count()}} key clients and {{$companyPortfolio->count()}} portfolios
        @else
            {{ $company->company_name }} has {{$companyPortfolio->count()}} portfolios
        @endif
    </div>

    @if(isset($keyClients) && $keyClients->isNotEmpty())
        <div class="key-client-list-section">
            <h5>Key Clients</h5>
            <ul>
                @foreach($keyClients as $keyClient)
                    <li>{{ $keyClient }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="portfolio-list short">
        <h5>Portfolios</h5>
        <div class="portfolio-cards-section">
            @foreach($companyPortfolio->take(12) as $key => $portfolio)
                <div class="portfolio-card">
                    <div class="portfolio-image-wrapper">
                        <img alt="{{ $portfolio->title }}" class="lazy" data-src="{{ asset_url($portfolio->company_profile_id . '/thumb/' . $portfolio->thumbnail, true)  }}"/>
                        <div class="portfolio-image-overlay">
                            <a href="{{ route('company.profile', ['slug' => $company->slug]) }}#portfolio" target="_blank" >View Portfolio</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        @if($companyPortfolio->count() > 12)
            <a href="{{ route('company.profile', ['slug' => $company->slug]) }}#portfolio" target="_blank" class="btn-link show-full-profile">Show all portfolios</a>
        @endif
    </div>
@endif
