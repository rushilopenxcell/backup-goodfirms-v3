@php
    use Carbon\Carbon;
@endphp
@include('service-listing.partials.breadcrumb')
@include('service-listing.partials.intro')
@include('service-listing.partials.tab')

@section('serviceHeader')
    <section id="header" itemscope itemtype="https://schema.org/WebPage">
        <div class="container">
            <meta content="{{  Carbon::parse($menu['created'])->format('M j, Y') }}" itemprop="datePublished" >
            <meta content="{{  Carbon::parse(isset($companiesList['last_update']) ? $companiesList['last_update'] : now())->format('M j, Y') }}" itemprop="dateModified">
            <meta content="{{ url()->current() }}" itemprop="url">
            @yield('serviceBreadcrumb')
            @yield('serviceIntroduction')
            @yield('serviceTab')
        </div>
    </section>
@endsection
