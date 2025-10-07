@php
    use Carbon\Carbon;
@endphp

@extends('layouts.listing-default')
@include('service-listing.header')
@include('service-listing.partials.tab')
@if (($menu['category_id'] === 36) || ($menu['category_id'] === 10 && $menu['focus_id'] === 0) || ($menu['category_id'] === 23 && $menu['focus_id'] === 0) || ($menu['category_id'] === 23 && $menu['focus_id'] === 755) || ($menu['category_id'] === 23 && $menu['focus_id'] === 4165) || ($menu['category_id'] === 23 && $menu['focus_id'] === 750) || ($menu['category_id'] === 23 && $menu['focus_id'] === 757))
    @include('service-listing.banner')
@endif
@include('service-listing.filter')
@include('service-listing.list')
@include('service-listing.footer')

@section('content')
    @php
        $lastUpdated = $companiesList['last_update'] ?? now();
        if(isset($listingType) && $listingType === 'industryListing')
        {
            $description = strip_tags($menu['description']);
            $description = nl2br($description);
            $schemaTitle = trim( $menu['h1']);
            $schemaDesc = $description ?: $metaDescription;
            $schemaH2 = $menu['h2'];
        }
        else
        {
            $schemaTitle = trim( $menu['heading_text']);
            $description = strip_tags($menu['heading_description']);
            $description = nl2br($description);
            $schemaDesc = $description ?: $metaDescription;
            $schemaH2 = $menu['subtitle_text'];
        }
    @endphp

    @php
//        $structuredData = [
//            "@context" => "https://schema.org",
//            "@graph" => [
//                [
//                    "@type" => "WebPage",
//                    "url" => url()->current(),
//                    "name" => $schemaTitle,
//                    "description" => $schemaDesc,
//                    "inLanguage" => "en-US",
//                    "potentialAction" => [
//                        [
//                            "@type" => "ReadAction",
//                            "target" => [url()->current()]
//                        ]
//                    ]
//                ]
//            ]
//        ];
//        $articleStructuredData = [
//            "@context" => "https://schema.org",
//            "@type"=>"Article",
//            "headline"=> $schemaTitle,
//            "alternativeHeadline"=> $schemaH2,
//            "image"=> "https://assets.goodfirms.co/static/img/goodfirms-social-share.jpg",
//            "author"=> [
//                "@type"=> "Organization",
//                "name"=> "GoodFirms",
//                "url"=> "https://www.goodfirms.co"
//              ],
//              "publisher"=> [
//                "@type"=> "Organization",
//                "name"=> "GoodFirms"
//              ],
//              "url"=> url()->current(),
//              "mainEntityOfPage"=> [
//                "@type"=> "WebPage",
//                "@id"=> url()->current(),
//              ],
//              "datePublished"=> date('Y-m-d\TH:i:s\Z', strtotime($menu['created'])),
//              "dateModified"=>  date('Y-m-d\TH:i:s\Z', strtotime($lastUpdated)),
//              "description"=> $metaDescription
//        ];

        if(!empty($companiesList['schema']))
        {
            if(!empty($menu['type']))
            {
                if($menu['type'] === 'platform')
                {
                    if($menu['is_parent'] === 1)
                    {
                        $about = [
                            [ "@type"=> "Thing", "name"=> $menu['name'] ]
                        ];
                    }
                    elseif($menu['is_child'] === 1)
                    {
                        $about = [
                            [ "@type"=> "Thing", "name"=> $menu['name'] ],
                            [ "@type"=> "Thing", "name"=>str_replace( '-', ' ',ucfirst($menu['parent_focus_slug']))],
                            [ "@type"=> "Thing", "name"=> $categoryList[$menu['category_id']]]
                        ];
                    }
                    else
                    {
                        $about = [
                            [ "@type"=> "Thing", "name"=> $menu['name'] ],
                            [ "@type"=> "Thing", "name"=> $categoryList[$menu['category_id']]]
                        ];
                    }
                }
                else
                {
                    if($menu['is_child'] === 1)
                    {
                        $about = [
                            [ "@type"=> "Place", "name"=> $menu['name'] ],
                            [ "@type"=> "Thing", "name"=>str_replace( '-', ' ',ucfirst($menu['parent_focus_slug'] ))],
                            [ "@type"=> "Thing", "name"=> $categoryList[$menu['category_id']]]
                        ];
                    }
                    else
                    {
                        $about = [
                                [ "@type"=> "Place", "name"=> $menu['name'] ],
                                [ "@type"=> "Thing", "name"=> $categoryList[$menu['category_id']]]
                            ];
                    }
                }
            }
            else
                {
                    $about = [
                            [ "@type"=> "Thing", "name"=> $menu['name'] ],
                            [ "@type"=> "Thing", "name"=> $categoryList[$menu['category_id']]]
                        ];
                }
            $finalStructuredData = [
                "@context" => "https://schema.org",
                "@graph" => [
                    [
                        "@type" => "WebPage",
                        "@id" => url()->current(),
                        "url" => url()->current(),
                        "name" => $metaTitle,
                        "headline" => $schemaTitle,
                        "description" => mb_convert_encoding($metaDescription, 'UTF-8', 'UTF-8'),
                        "inLanguage" => "en-US",
                        "about"=> $about,
                        "publisher"=> [
                            "@type"=> "Organization",
                            "name"=> "GoodFirms",
                            "url"=> "https://www.goodfirms.co",
                            "logo"=> [
                                "@type"=> "ImageObject",
                                "url"=> "https://assets.goodfirms.co/static/img/goodfirms-social-share.jpg"
                            ],
                            "sameAs"=> [
                                "https://www.facebook.com/goodfirms",
                                "https://x.com/GoodFirms",
                                "https://www.linkedin.com/company/goodfirms",
                                "https://www.instagram.com/goodfirms_/",
                                "https://www.youtube.com/@GoodFirms"
                              ]
                        ],
                        "datePublished"=> date('Y-m-d\TH:i:s\Z', strtotime($menu['created'])),
                        "dateModified"=>  date('Y-m-d\TH:i:s\Z', strtotime($lastUpdated)),
                        "mainEntity"=>[
                            "@id"=> url()->current()."#itemlist"
                        ]
                    ],
                    $companiesList['schema']
                ]
            ];
        }

    @endphp
{{--    <script--}}
{{--        type="application/ld+json">{!! json_encode($structuredData, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}</script>--}}
{{--    <script--}}
{{--        type="application/ld+json">{!! json_encode($articleStructuredData, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}</script>--}}
    @if(!empty($companiesList['schema']))
        <script
            type="application/ld+json">{!! json_encode($finalStructuredData, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}</script>
    @endif
        <main class="directory service-directory">

        @yield('serviceHeader')
        @if (($menu['category_id'] === 36) || ($menu['category_id'] === 10 && $menu['focus_id'] === 0) || ($menu['category_id'] === 23 && $menu['focus_id'] === 0) || ($menu['category_id'] === 23 && $menu['focus_id'] === 755) || ($menu['category_id'] === 23 && $menu['focus_id'] === 4165) || ($menu['category_id'] === 23 && $menu['focus_id'] === 750) || ($menu['category_id'] === 23 && $menu['focus_id'] === 757))
            @yield('serviceBanner')
        @endif
        @yield('serviceTab')
        @yield('serviceFilter')
        @yield('serviceList')
        @yield('serviceFooter')
    </main>

    <div id="overlayModal" class="modal fade" style="display: none;">
        <div class="backdrop-overlay hide"></div>
        <div class="modal-dialog modal-confirm">
            <button type="button" class="model-close"></button>
            <div class="modal-content"></div>
        </div>
    </div>
@endsection

{{-- @section('css')
    <link rel="stylesheet" href="{{ url('static/css/listing.css') }}?v={{filemtime('static/css/listing.css')}}">
@endsection --}}

@section('js')
    @push('inline_js')
        $(document).on('click', '.visit-website', function(e) {
        let id = $(this).parents('li.firm-wrapper').attr('entity-id');
        $.ajax({
        headers: {
        'X-CSRF-TOKEN': "{{ csrf_token() }}"
        },
        url: '{{ route('report.visitWebsite') }}',
        data: {
        _token: "{{ csrf_token() }}",
        website: $(this).attr('href'),
        id: id,
        type: 'service-listing'
        },
        type: 'POST',
        error: function() {
        return true;
        },
        success: function(msg) {
        return true;
        }
        });
        });
    @endpush
    {{-- @if(isset($companiesList) && !empty($companiesList['schema']))
        <script type="application/ld+json">{!! json_encode($companiesList['schema'], JSON_THROW_ON_ERROR) !!}</script>
    @endif--}}
    {{-- <script data-cfasync="false" defer type="text/javascript" src="{{ url('/static/js/listing.js') }}?v={{filemtime('static/js/listing.js')}}"></script> --}}
    {{--    @include('layouts.partials.js.listing') keep for old design --}}
    {{--    @include('layouts.partials.js.newListing')--}}
    @include('layouts.partials.js.commonListing')
    @include('layouts.partials.js.serviceListing')
    <script data-cfasync="false" async type="text/javascript">
        (function(c,l,a,r,i,t,y){
            c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
            t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
            y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
        })(window, document, "clarity", "script", "swnytijz0j");
    </script>
@endsection



