@section('listing')
    @include('podcasts.partials.podcast-list')
    @include('podcasts.partials.top-inside-podcast')
    @include('podcasts.partials.newsletter')

    @yield('list')
    @if(isset($podcasts) && !$podcasts->isEmpty())
        <section id="insights-subscribe-wrapper">
            <div class="container">
                @yield('newsletter')
            </div>
        </section>
        <div class="pagination-section">
            <div class="container">
                {{ $podcasts->withQueryString()->links('pagination', ['onEachSide' => 2]) }}
            </div>
        </div>

    @endif
    @yield('topInsides')



@endsection
