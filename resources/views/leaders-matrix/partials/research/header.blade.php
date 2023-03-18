@include('leaders-matrix.partials.research.header.breadcrumb')
@include('leaders-matrix.partials.research.header.intro')
@include('leaders-matrix.partials.research.header.tab')

@section('researchHeader')
    <section id="header">
        <div class="container">
            @yield('researchBreadcrumb')
            @yield('researchIntroduction')
            @yield('researchTab')
        </div>
    </section>
@endsection
