<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<meta http-equiv="X-UA-Compatible" content="IE=edge"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<meta http-equiv="x-dns-prefetch-control" content="on"/>
<meta name="csrf-token" content="{{ csrf_token() }}"/>
<meta name="google-site-verification" content="JgcnRyITkSpI2nybSFAS9fsfuXKjPRgV3OwH3bOc8Lc"/>
<meta name="google-site-verification" content="aui_FkeHhAVB0KLeztk5m8PrItoysFkbueKS-EfPpeM"/>
<meta name="theme-color" content="#4385f4"/>
<meta name="referrer" content="always"/>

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

<link rel="shortcut icon" href="{{ asset_url('static/img/favicon.ico') }}">
<link rel='shortlink' href='https://www.goodfirms.co/'/>
<link rel="preconnect" href="https://assets.goodfirms.co"/>
<link rel="preconnect" href="https://www.googletagmanager.com"/>
<link rel="preconnect" href="https://www.google-analytics.com"/>
<link rel="preconnect" href="https://cdnjs.cloudflare.com"/>
<link rel="preconnect" href="https://static.cloudflareinsights.com"/>

<link rel="stylesheet" href="{{ asset_url('static/css/common.css') }}"/>

@yield('head_css')
