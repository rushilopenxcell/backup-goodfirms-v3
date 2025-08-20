@extends('layouts.default')
@include('home.banner')
@include('home.browse-service')
@include('home.write-review')
@include('home.new-companies')
@include('home.podcast')
@include('home.pro')
@include('home.testimonial')
@include('home.insights')
@include('home.faqs')
@include('home.service-provider-category')
@include('home.software-provider-category')
@section('content')
    <main>
        <article>
            @yield('banner')
            @yield('browseService')
            @yield('serviceProvider')
            @yield('softwareProvider')
            @yield('writeReview')
            @yield('newCompanies')
            @yield('podcast')
            @yield('pro')
            @yield('testimonial')
            @yield('insights')
            @yield('faqs')
        </article>
    </main>
@endsection

@section('js')
    <script type="application/ld+json">@verbatim{"@context": "https://schema.org","@type": "WebSite","name": "GoodFirms - B2B Reviews of IT Companies & Research","url": "https://www.goodfirms.co/","description": "GoodFirms is your trusted B2B Reviews & Rating platform, helping you choose the right partner from hand-picked lists of vetted companies using credible, verified reviews from real users.","sameAs": ["https://www.linkedin.com/company/goodfirms", "https://www.facebook.com/goodfirms", "https://twitter.com/GoodFirms"],"potentialAction": {"@type": "SearchAction","target": {"@type": "EntryPoint","urlTemplate": "https://www.goodfirms.co/search?query={search_term_string}"},"query-input": "required name=search_term_string"}}@endverbatim</script>
    @include('layouts.partials.js.home')
    <script data-cfasync="false" async type="text/javascript">
        (function(c,l,a,r,i,t,y){
            c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
            t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
            y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
        })(window, document, "clarity", "script", "swnytijz0j");
    </script>
@endsection


