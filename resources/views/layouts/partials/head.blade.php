<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<meta http-equiv="X-UA-Compatible" content="IE=edge"/>
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=2"/>
<meta http-equiv="x-dns-prefetch-control" content="on"/>
<meta name="csrf-token" content="{{ csrf_token() }}"/>
<meta name="google-site-verification" content="JgcnRyITkSpI2nybSFAS9fsfuXKjPRgV3OwH3bOc8Lc"/>
<meta name="google-site-verification" content="aui_FkeHhAVB0KLeztk5m8PrItoysFkbueKS-EfPpeM"/>
<meta name="theme-color" content="#4385f4"/>

@if ( isset($metaTitle) && !empty( $metaTitle ) )
    <title>{{ $metaTitle }}</title>
    <meta property="og:title" content="{{ $metaTitle }}"/>
@else
    <title>{{ config('app.name', 'GoodFirms') }}</title>
    <meta property="og:title" content="{{ config('app.name', 'GoodFirms') }}"/>
@endif

@if ( isset($metaDescription) && !empty( $metaDescription ) )
    <meta name="description" content="{!! $metaDescription !!}"/>
    <meta name="og:description" content="{!! $metaDescription !!}"/>
@endif

@if ( isset($metaKeywords) && !empty( $metaKeywords ) )
    <meta name="keywords" content="{{ $metaKeywords  }}"/>
@endif

@if ( isset($canonicalUrl) && !empty( $canonicalUrl ) )
    <link rel="canonical" href="{{ $canonicalUrl }}"/>
@endif

@if ( isset($ampUrl) && !empty( $ampUrl ) )
    <link rel="amphtml" href="{{ $ampUrl }}"/>
@endif

@if ( isset($isNoFollow) && !empty( $isNoFollow ) )
    <meta name="robots" content="noindex, follow" />
@endif

<meta property="og:url" content="{{ ( isset($canonicalUrl) && !empty( $canonicalUrl ) ) ? $canonicalUrl : url()->current() }}"/>
<meta property="og:locale" content="en_US"/>
<meta property="og:type" content="website"/>

@if ( isset($ogImage) && !empty( $ogImage ) )
    <meta property="og:image" content="{{ $ogImage  }}"/>
@endif

@if ( isset($ogImageWidth) && !empty( $ogImageWidth ) )
    <meta property="og:image:width" content="{{ $ogImageWidth  }}"/>
@endif

@if ( isset($ogImageHeight) && !empty( $ogImageHeight ) )
    <meta property="og:image:height" content="{{ $ogImageHeight  }}"/>
@endif

<meta property="fb:app_id" content="208589359595574"/>

<link rel="shortcut icon" href="{{ url('static/icons/favicon.png') }}" type="image/png">
<link rel="apple-touch-icon" href="{{ url('static/icons/favicon-120x120.png') }}" type="application/octet-stream" sizes="120x120">
<link rel="apple-touch-icon" href="{{ url('static/icons/favicon-152x152.png') }}" type="application/octet-stream" sizes="152x152">
<link rel="apple-touch-icon" href="{{ url('static/icons/favicon-167x167.png') }}" type="application/octet-stream" sizes="167x167">
<link rel="apple-touch-icon" href="{{ url('static/icons/favicon-180x180.png') }}" type="application/octet-stream" sizes="180x180">
<link rel='shortlink' href='https://www.goodfirms.co/'/>
<style>
    @include('layouts.partials.css.common')
</style>
    @if ((!is_null(request()->route()) && !is_null(request()->route()->controller)) && (!empty($controller = class_basename(request()->route()->getControllerClass())) && !empty($action = request()->route()->getActionMethod())))
        @if (in_array($controller, ['SoftwareListingController']) && in_array($action, ['index']))
            <style>@include('layouts.partials.css.listing')</style>
        @elseif(in_array($controller, ['ServiceListingController']) && in_array($action, ['oldListing', 'seoListing', 'listing', 'industryListing', 'newListing', 'newIndustryListing', 'index']))

            @if(in_array($menu['category_id'],[19,5]) || isset($menu['focus_id']) && (($menu['focus_id'] == 99) ||  ($menu['parent_focus_id'] == 99)))
                @include('layouts.partials.css.newlisting')
            @else
                <style>@include('layouts.partials.css.listing')</style>
            @endif
        @endif
    @endif

{{-- <link rel="stylesheet" href="{{ url('static/css/common.css') }}?v={{filemtime('static/css/common.css')}}"> --}}

@yield('head_css')
