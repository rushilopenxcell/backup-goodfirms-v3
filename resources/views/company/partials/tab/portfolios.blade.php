@section('companyTabPortfolio')
    <section id="portfolio" class="portfolio-wrapper">
        <div class="container">
            <h2>{{ $company->company_name }} Clients & Portfolios<button type="button" class="collapse"></button></h2>
            @if(isset($keyClients) && $keyClients->isNotEmpty())
                @include('company.partials.tab.portfolio.key-client')
                @yield('companyPortfolioKeyClient')
            @endif

            @if(isset($companyPortfolio) && $companyPortfolio->isNotEmpty())
                @include('company.partials.tab.portfolio.portfolio')
                @yield('companyPortfolio')
            @endif
        </div>
    </section>
@endsection
