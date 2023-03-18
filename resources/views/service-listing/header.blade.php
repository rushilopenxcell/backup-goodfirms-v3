@include('service-listing.partials.breadcrumb')
@include('service-listing.partials.intro')
@include('service-listing.partials.tab')

@section('serviceHeader')
    <section id="header">
        <div class="container">
            @yield('serviceBreadcrumb')
            @yield('serviceIntroduction')
            @yield('serviceTab')
        </div>
    </section>
@endsection
