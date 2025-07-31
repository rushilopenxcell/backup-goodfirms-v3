@include('service-old-design-listing.partials.breadcrumb')
@include('service-old-design-listing.partials.intro')
@include('service-old-design-listing.partials.tab')

@section('serviceHeader')
    <section id="header">
        <div class="container">
            @yield('serviceBreadcrumb')
            @yield('serviceIntroduction')
            @yield('serviceTab')
        </div>
    </section>
@endsection
