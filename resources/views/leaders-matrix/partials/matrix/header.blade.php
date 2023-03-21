@include('leaders-matrix.partials.matrix.header.breadcrumb')
@include('leaders-matrix.partials.matrix.header.intro')
@include('leaders-matrix.partials.matrix.header.tab')

@section('leadersMatrixHeader')
    <section id="header">
        <div class="container">

            @yield('leadersMatrixBreadcrumb')

            @yield('leadersMatrixIntroduction')
            @yield('leadersMatrixTab')
        </div>
    </section>
@endsection
