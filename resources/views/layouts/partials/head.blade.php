<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<meta http-equiv="X-UA-Compatible" content="IE=edge"/>
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=2"/>
<meta http-equiv="x-dns-prefetch-control" content="on"/>
<meta name="csrf-token" content="{{ csrf_token() }}"/>
<meta name="google-site-verification" content="JgcnRyITkSpI2nybSFAS9fsfuXKjPRgV3OwH3bOc8Lc"/>
<meta name="google-site-verification" content="aui_FkeHhAVB0KLeztk5m8PrItoysFkbueKS-EfPpeM"/>
<meta name="theme-color" content="#4385f4"/>

@if ( !empty( $metaTitle ) )
    <title>{{ $metaTitle }}</title>
    <meta property="og:title" content="{{ $metaTitle }}"/>
@else
    <title>{{ config('app.name', 'GoodFirms') }}</title>
    <meta property="og:title" content="{{ config('app.name', 'GoodFirms') }}"/>
@endif

@if ( !empty( $metaDescription ) )
    <meta name="description" content="{!! $metaDescription !!}"/>
    <meta name="og:description" content="{!! $metaDescription !!}"/>
@endif

@if ( !empty( $metaKeywords ) )
    <meta name="keywords" content="{{ $metaKeywords  }}"/>
@endif

@if ( !empty( $canonicalUrl ) )
    <link rel="canonical" href="{{ $canonicalUrl }}"/>
@endif
<link rel="preconnect" href="https://www.goodfirms.co">
@if ( !empty( $ampUrl ) )
    <link rel="amphtml" href="{{ $ampUrl }}"/>
@endif

@if ( !empty( $isNoFollow ) )
    <meta name="robots" content="noindex, follow"/>
@endif

<meta property="og:url"
      content="{{ !empty( $canonicalUrl ) ? $canonicalUrl : url()->current() }}"/>
<meta property="og:locale" content="en_US"/>
<meta property="og:type" content="website"/>

@if ( !empty( $ogImage ) )
    <meta property="og:image" content="{{ $ogImage  }}"/>
@endif

@if ( !empty( $ogImageWidth ) )
    <meta property="og:image:width" content="{{ $ogImageWidth  }}"/>
@endif

@if ( !empty( $ogImageHeight ) )
    <meta property="og:image:height" content="{{ $ogImageHeight  }}"/>
@endif

<meta property="fb:app_id" content="208589359595574"/>

<link rel="shortcut icon" href="{{ url('static/icons/favicon.png') }}" type="image/png">
<link rel="apple-touch-icon" href="{{ url('static/icons/favicon-120x120.png') }}" type="application/octet-stream"
      sizes="120x120">
<link rel="apple-touch-icon" href="{{ url('static/icons/favicon-152x152.png') }}" type="application/octet-stream"
      sizes="152x152">
<link rel="apple-touch-icon" href="{{ url('static/icons/favicon-167x167.png') }}" type="application/octet-stream"
      sizes="167x167">
<link rel="apple-touch-icon" href="{{ url('static/icons/favicon-180x180.png') }}" type="application/octet-stream"
      sizes="180x180">
<link rel='shortlink' href='https://www.goodfirms.co/'/>
<link rel="dns-prefetch" href="//www.googletagmanager.com">
@if(!empty($companiesList['alternateHrefLang']))
    @foreach ($companiesList['alternateHrefLang'] as $hrefLink)<link rel="alternate" hreflang="{{ $hrefLink['lang'] }}" href="{{ $hrefLink['url'] }}"/>@endforeach
@else
    @if ((!is_null(request()->route()) && !is_null(request()->route()->controller)) && (!empty($controller = class_basename(request()->route()->getControllerClass())) && !empty($action = request()->route()->getActionMethod())))
        @if($controller === 'ServiceListingController' && in_array($action, ['oldListing', 'seoListing', 'listing', 'industryListing', 'newListing', 'newIndustryListing']))<link rel="alternate" hreflang="en" href="{{$canonicalUrl}}"><link rel="alternate" hreflang="x-default" href="{{$canonicalUrl}}">@endif
    @endif
@endif
<style>
    @include('layouts.partials.css.common')
    @if ((!is_null(request()->route()) && !is_null(request()->route()->controller)) && (!empty($controller = class_basename(request()->route()->getControllerClass())) && !empty($action = request()->route()->getActionMethod())))
        @if (($controller === 'SoftwareListingController' && $action === 'index') || ($controller === 'SoftwareCompareController' && $action === 'index'))
            @include('layouts.partials.css.commonListing')
            @include('layouts.partials.css.softwareListing')
        @elseif($controller === 'ServiceListingController' && in_array($action, ['oldListing', 'seoListing', 'listing', 'industryListing', 'newListing', 'newIndustryListing']))
            @if (!empty($menu['category_id']) && in_array($menu['category_id'], config('global.listing_old_design_categories', []), true))
                @include('layouts.partials.css.newlisting')
            @else
                @include('layouts.partials.css.commonListing')
                @include('layouts.partials.css.serviceListing')
            @endif
        @elseif($controller === 'HomeController' && $action === 'index')
            @include('layouts.partials.css.home')
{{--        @elseif($controller === 'SoftwareController' && $action === 'view')--}}
{{--            @include('layouts.partials.css.softwareProfile')--}}
        @endif
    @endif
</style>
@yield('head_css')
