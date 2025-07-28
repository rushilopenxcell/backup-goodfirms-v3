@section('listingHome')
    @include('researches.partials.latest-insights-top')
    @include('researches.partials.popular-insights')
    @include('researches.partials.latest-insights-bottom')
    @include('researches.partials.newsletter')
    @include('researches.partials.top-inside-podcast')

    @yield('latestInsightsTop')
    @yield('popularInsights')
    @yield('latestInsightsBottom')
    @yield('newsletter')
    @if(isset($researches) && !$researches->isEmpty())
        <div class="pagination-section">
            <div class="container">
                {{ $researches->withQueryString()->links('pagination', ['onEachSide' => 2]) }}
            </div>
        </div>
    @endif
    @yield('topInsides')

@endsection
