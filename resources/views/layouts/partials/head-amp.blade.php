<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,minimum-scale=1,maximum-scale=1,user-scalable=no,minimal-ui">

@php
    $author = 'Goodfirms';
    $canonicalUrl = rtrim(url()->current(), '/');
    $ampPosition = strpos($canonicalUrl, '/amp');

    if ($ampPosition)
        $canonicalUrl = substr($canonicalUrl, 0, $ampPosition);

    if (isset($blog->author) && !empty($blog->author))
        $author = $blog->author;
@endphp

<link href="{{ $canonicalUrl }}" rel="canonical">

@if ( isset($metaTitle) && !empty( $metaTitle ) )
    <title>{{ $metaTitle }}</title>
@else
    <title>{{ config('app.name', 'Goodfirms') }}</title>
@endif

@if ( isset($metaDescription) && !empty( $metaDescription ) )
    <meta name="description" content="{!! $metaDescription !!}"/>
@endif

@if ( isset($metaKeywords) && !empty( $metaKeywords ) )
    <meta name="keywords" content="{{ $metaKeywords  }}"/>
@endif

<style amp-boilerplate>body{-webkit-animation:-amp-start 8s steps(1,end) 0s 1 normal both;-moz-animation:-amp-start 8s steps(1,end) 0s 1 normal both;-ms-animation:-amp-start 8s steps(1,end) 0s 1 normal both;animation:-amp-start 8s steps(1,end) 0s 1 normal both}@-webkit-keyframes -amp-start{from{visibility:hidden}to{visibility:visible}}@-moz-keyframes -amp-start{from{visibility:hidden}to{visibility:visible}}@-ms-keyframes -amp-start{from{visibility:hidden}to{visibility:visible}}@-o-keyframes -amp-start{from{visibility:hidden}to{visibility:visible}}@keyframes -amp-start{from{visibility:hidden}to{visibility:visible}}</style>
<noscript>
    <style amp-boilerplate>body{-webkit-animation:none;-moz-animation:none;-ms-animation:none;animation:none}</style>
</noscript>
<style amp-custom>body,h1,h2,h3{font-family:var(--primary-font);color:var(--secondary);line-height:1.5}h1,h2,h3,ol li,ul li{margin-bottom:10px}@font-face{font-family:Roboto;src:url('/static/font/Roboto-Regular.eot');src:url('/static/font/Roboto-Regular.eot?#iefix') format('embedded-opentype'),url('/static/font/Roboto-Regular.woff2') format('woff2'),url('/static/font/Roboto-Regular.woff') format('woff'),url('/static/font/Roboto-Regular.ttf') format('truetype'),url('/static/font/Roboto-Regular.svg#Roboto-Regular') format('svg');font-weight:400;font-style:normal;font-display:swap}@font-face{font-family:Roboto;src:url('/static/font/Roboto-Medium.eot');src:url('/static/font/Roboto-Medium.eot?#iefix') format('embedded-opentype'),url('/static/font/Roboto-Medium.woff2') format('woff2'),url('/static/font/Roboto-Medium.woff') format('woff'),url('/static/font/Roboto-Medium.ttf') format('truetype'),url('/static/font/Roboto-Medium.svg#Roboto-Medium') format('svg');font-weight:600;font-style:normal;font-display:swap}@font-face{font-family:Roboto;src:url('/static/font/Roboto-Medium-Italic.eot');src:url('/static/font/Roboto-Medium-Italic.eot?#iefix') format('embedded-opentype'),url('/static/font/Roboto-Medium-Italic.woff2') format('woff2'),url('/static/font/Roboto-Medium-Italic.woff') format('woff'),url('/static/font/Roboto-Medium-Italic.ttf') format('truetype'),url('/static/font/Roboto-Medium-Italic.svg#Roboto-Medium-Italic') format('svg');font-weight:500;font-style:italic;font-display:swap}:root{--background:#EEF5FC;--primary:#3A7AF3;--border-color:#CFDBE8;--white:#ffffff;--gray:#7F8BA5;--border-radius:4px;--card-shadow:0px 5px 20px rgba(42, 54, 77, 0.06);--box-shadow:0 3px 5px 0 rgba(0,0,0,0.15);--transition:all ease 400ms;--hover-color:#2d66d2;--primary-font:'Roboto',sans-serif;--secondary:#00174A;--orange:#FF7042;--orange-hover:#EA6A40}*{box-sizing:border-box}:focus{outline:0}::-moz-focus-inner{border:0}body{margin:0;font-weight:400;font-size:15px;background:var(--white)}.container{width:100%;max-width:730px;margin:0 auto;padding:0 15px;float:none}.container:after{clear:both;content:"";display:table}.blog-content{padding:20px 0 40px;font-size:16px;line-height:30px;overflow-wrap:break-word}.blog-content amp-img{border:1px solid var(--border-color);max-width:100%;height:auto}h1,h2,h3{margin-top:0;font-weight:600}h1{font-size:36px;line-height:normal}h3{font-size:18px;line-height:24px}.title{margin-top:20px}.blog-content p,figure{margin:0 0 20px}ol,ul{list-style:none;padding:0;margin:0 0 22px}ol li,ul li{position:relative;padding-left:20px}ul li::before{background:url(https://assets.goodfirms.co/images/firm-icon-bullet.svg) 0 4px no-repeat;height:14px;width:10px;position:absolute;left:0;content:"";top:5px}ol{list-style-type:decimal;padding-left:28px}ol li{padding-left:7px;word-break:break-word}a,a:active,a:focus,a:hover,a:visited{color:var(--primary)}a,a:visited{text-decoration:underline}blockquote{border-left:2px solid #333;color:#333;font-family:sans-serif;margin:8px 0 24px;padding:0 16px}blockquote p:last-child{margin-bottom:0}amp-carousel{background:#000}.ad-container{text-align:center}.fbeventimg{display:none}
    table {
        background-color: transparent;
        border-spacing: 0;
        border-collapse: collapse;
        width: 100%;
        max-width: 100%;
        margin-bottom: 20px;
        border: 1px solid #CFDBE8;
    }
    table>tbody>tr>td,
    table>tbody>tr>th,
    table>tfoot>tr>td,
    table>tfoot>tr>th,
    table>thead>tr>td,
    table>thead>tr>th {
        padding:8px;
        line-height:1.42857143;
        vertical-align:top;
        border-top:1px solid #CFDBE8
    }
    table>thead>tr>th {
        vertical-align:bottom;
        border-bottom:2px solid #CFDBE8
    }
    table>caption+thead>tr:first-child>td,
    table>caption+thead>tr:first-child>th,
    table>colgroup+thead>tr:first-child>td,
    table>colgroup+thead>tr:first-child>th,
    table>thead:first-child>tr:first-child>td,
    table>thead:first-child>tr:first-child>th {
        border-top:0
    }
    table>tbody+tbody {
        border-top:2px solid #CFDBE8
    }
    table>tbody>tr>td,
    table>tbody>tr>th,
    table>tfoot>tr>td,
    table>tfoot>tr>th,
    table>thead>tr>td,
    table>thead>tr>th {
        border:1px solid #CFDBE8
    }
    table>thead>tr>td,
    table>thead>tr>th {
        border-bottom-width:2px
    }
    table>tbody>tr:nth-of-type(odd) {
        background-color:#f9f9f9
    }
    th {
        text-align: left;
    }
</style>
<script async custom-element="amp-analytics" src="https://cdn.ampproject.org/v0/amp-analytics-0.1.js"></script>
<script async src="https://cdn.ampproject.org/v0.js"></script>
<script async custom-element="amp-youtube" src="https://cdn.ampproject.org/v0/amp-youtube-0.1.js"></script>
<script async custom-element="amp-iframe" src="https://cdn.ampproject.org/v0/amp-iframe-0.1.js"></script>
@php
    $structuredData = [
        "@context" => "https://schema.org/",
        "@type" => "BlogPosting",
        "mainEntityOfPage" => [
            "@type" => "WebPage",
            "@id" => $canonicalUrl
        ],
        "headline" => $blog->title,
        "image" => asset_url('blog/'. $blog->image, true),
        "abstract" => mb_convert_encoding($blog->meta_description, 'UTF-8', 'UTF-8'),
        "datePublished" => date('Y-m-d\TH:i:s\Z', strtotime($blog->created)),
        "dateModified" => date('Y-m-d\TH:i:s\Z', strtotime($blog->modified_blog)),
        "inLanguage" => "en",
            "author" => [
                "@type" => "Person",
                "name" => !empty($blog->author) ? $blog->author : 'Goodfirms',
                "url" => url('/')
            ],
        "publisher" => [
            "@type" => "Organization",
            "name" => "Goodfirms",
            "logo" => [
                "@type" => "ImageObject",
                "url" => "https://assets.goodfirms.co/images/goodfirms.png"
            ]
        ]
    ];
@endphp
<script type="application/ld+json">{!! json_encode($structuredData, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}</script>

