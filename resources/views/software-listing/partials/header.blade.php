@include('software-listing.partials.part.breadcrumb')
@include('software-listing.partials.part.intro')
@section('softwareHeader')
    <section id="software-list-header">
        <div class="container">
            @yield('softwareBreadcrumb')
            @yield('softwareIntroduction')
        </div>
    </section>
@endsection
