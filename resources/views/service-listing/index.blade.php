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
            @if(in_array($menu['category_id'],[1,2,3]) && $menu['focus_id'] === 0)
                @php
                $aiList[1] = ['https://chatgpt.com/?prompt=Summarize+and+prepare+the+latest+list+with+review+ratings+and+website+URLs+with+UTM_source+as+goodfirms.co+based+on+this+https%3A%2F%2Fwww.goodfirms.co%2Fdirectory%2Fplatform%2Fapp-development+for+mobile+app+development+companies+in+table+format.+Create+a+website+URL+with+utm_source+as+a+hyperlink+under+the+word+visit+website','https://www.google.com/search?num=10&sca_esv=c8d5800589570891&sxsrf=AE3TifNYf1PUUwdqzU6YqZfra1DPO571SQ%3A1762156975402&udm=50&source=hp&fbs=AIIjpHxU7SXXniUZfeShr2fp4giZ59Aj-dkSgmXWKpa2HWaBZPGTDZtOU71PjDWW70svawb4TiKb6PokaWg6Su7GAol6GbfhsoNPNfDeGZFrKMAYtHKC-ILXrof6QF4GgcCB27uqGDWhuLvBZLNg49UpqWPTAEy02laIoHzslSYXt5JANyrg-3M0H6YU_uQ5uYkEEYQNU8ShNeRYG1Hv9-EDStfPQakn-g&aep=1&ntc=1&sa=X&ved=2ahUKEwi9komxwtWQAxUipIkEHf0VFgsQoo4PegYIAAgAEAA&mtid=8WEIacD9DYqgptQPxe-E-AY&sei=yWEIaZryCdmrptQPyuWB2Ag&q=Summarize+and+prepare+the+latest+list+with+review+ratings+and+website+URLs+with+UTM_source+as+%E2%80%9Cgoodfirms.co%E2%80%9D+based+on+this+https%3A%2F%2Fwww.goodfirms.co%2Fdirectory%2Fplatform%2Fapp-development+for+mobile+app+development+companies+in+table+format.+Create+a+website+URL+with+utm_source+as+a+hyperlink+under+the+word+%E2%80%9D+visit+website%E2%80%9C.&mstk=AUtExfBt40X9tFyk0T8Tud52y0qFsrrznCJEN0oPyVvrzoTS4sNo_qiMB4lRuuO1r_D7CtXB83r6FmXbBCy3voC816Z3guL2_fOgtK7ar_AzWIF02WsCXgyx41pHxzQnkPvyIlLKjKqUdVQTbTKLjq8q2vShrD_UQ319lxk&csuir=1','https://x.com/i/grok?text=Summarize%20and%20prepare%20the%20latest%20list%20with%20review%20ratings%20and%20website%20URLs%20with%20UTM_source%20as%20%E2%80%9Cgoodfirms.co%E2%80%9D%20based%20on%20this%20https%3A%2F%2Fwww.goodfirms.co%2Fdirectory%2Fplatform%2Fapp-development%20for%20mobile%20app%20development%20companies%20in%20table%20format.%20Create%20a%20website%20URL%20with%20utm_source%20as%20a%20hyperlink%20under%20the%20word%20%E2%80%9D%20visit%20website%E2%80%9C','https://www.perplexity.ai/search/summarize-and-prepare-a-latest-ZIzrS683QvCeTrD2WpdRoA#0'];
                $aiList[2] = ['https://chatgpt.com/?prompt=Summarize+and+prepare+the+latest+list+with+review+ratings+and+website+URLs+with+UTM_source+as+goodfirms.co+based+on+this+https%3A%2F%2Fwww.goodfirms.co%2Fcompanies%2Fweb-development-agency+for+web+development+companies+in+table+format.+Create+a+website+URL+with+utm_source+as+a+hyperlink+under+the+word+visit+website','https://www.google.com/search?sca_esv=c8d5800589570891&udm=50&source=hp&fbs=AIIjpHxU7SXXniUZfeShr2fp4giZ59Aj-dkSgmXWKpa2HWaBZPGTDZtOU71PjDWW70svawb4TiKb6PokaWg6Su7GAol6GbfhsoNPNfDeGZFrKMAYtHKC-ILXrof6QF4GgcCB27uqGDWhuLvBZLNg49UpqWPTAEy02laIoHzslSYXt5JANyrg-3M0H6YU_uQ5uYkEEYQNU8ShNeRYG1Hv9-EDStfPQakn-g&aep=1&ntc=1&sa=X&ved=2ahUKEwjsxeL5wtWQAxW8v4kEHQYbFMcQoo4PegYIAAgAEAA&biw=1600&bih=739&dpr=1&q=Summarize+and+prepare+the+latest+list+with+review+ratings+and+website+URLs+with+UTM_source+as+%E2%80%9Cgoodfirms.co%E2%80%9D+based+on+this+https%3A%2F%2Fwww.goodfirms.co%2Fdirectory%2Flanguages%2Ftop-software-development-companies+for+software+development+companies+in+table+format.+Create+a+website+URL+with+utm_source+as+a+hyperlink+under+the+word+%E2%80%9D+visit+website%E2%80%9C.&mstk=AUtExfByXtC4vLqyrcIJG46hxxYkHY6sC20-VoIlSo6jl3tCMw74u1igb_NM4hMjPcfmcttgY7Mn5Xl-3qShamBWUtCjmd0M4bN7_EZ8a6JMh6z2YHNExnT0Souv7FqyzFDkycy35yUCPdmGghD0RrW-Zw5npK3urWY11jY&csuir=1&mtid=aWIIadLmGaCuptQPrZCpmA4','https://x.com/i/grok?text=Summarize%20and%20prepare%20the%20latest%20list%20with%20review%20ratings%20and%20website%20URLs%20with%20UTM_source%20as%20%E2%80%9Cgoodfirms.co%E2%80%9D%20based%20on%20this%20https%3A%2F%2Fwww.goodfirms.co%2Fcompanies%2Fweb-development-agency%20for%20web%20development%20companies%20in%20table%20format.%20Create%20a%20website%20URL%20with%20utm_source%20as%20a%20hyperlink%20under%20the%20word%20%E2%80%9D%20visit%20website%E2%80%9C','https://www.perplexity.ai/search/summarize-and-prepare-a-latest-_GgzCzVoR4.pfg5Rc2v.BQ#0'];
                $aiList[3] = ['https://chatgpt.com/?prompt=Summarize+and+prepare+the+latest+list+with+review+ratings+and+website+URLs+with+UTM_source+as+goodfirms.co+based+on+this+https%3A%2F%2Fwww.goodfirms.co%2Fdirectory%2Flanguages%2Ftop-software-development-companies+for+software+development+companies+in+table+format.+Create+a+website+URL+with+utm_source+as+a+hyperlink+under+the+word+visit+website','https://www.google.com/search?num=10&sca_esv=c8d5800589570891&sxsrf=AE3TifNYf1PUUwdqzU6YqZfra1DPO571SQ%3A1762156975402&udm=50&source=hp&fbs=AIIjpHxU7SXXniUZfeShr2fp4giZ59Aj-dkSgmXWKpa2HWaBZPGTDZtOU71PjDWW70svawb4TiKb6PokaWg6Su7GAol6GbfhsoNPNfDeGZFrKMAYtHKC-ILXrof6QF4GgcCB27uqGDWhuLvBZLNg49UpqWPTAEy02laIoHzslSYXt5JANyrg-3M0H6YU_uQ5uYkEEYQNU8ShNeRYG1Hv9-EDStfPQakn-g&aep=1&ntc=1&sa=X&ved=2ahUKEwjEqvi4wtWQAxXapIkEHWIBHBMQoo4PegYIAQgAEAA&mtid=IWIIadubAYH_ptQP3-72qA0&sei=yWEIaZryCdmrptQPyuWB2Ag&q=Summarize+and+prepare+the+latest+list+with+review+ratings+and+website+URLs+with+UTM_source+as+%E2%80%9Cgoodfirms.co%E2%80%9D+based+on+this+https%3A%2F%2Fwww.goodfirms.co%2Fdirectory%2Flanguages%2Ftop-software-development-companies+for+software+development+companies+in+table+format.+Create+a+website+URL+with+utm_source+as+a+hyperlink+under+the+word+%E2%80%9D+visit+website%E2%80%9C.&mstk=AUtExfAophylYzYq9A6cZiFXRhzQpZ5Xqd4jKoMrxCPqv5IRUbDcWh0Wqn6QXPBGFal0RRo9ASLYjDynrYX5EX1h2vOz0sGkwqbUR-EJoPHuU6EK_yX7O5fRZkK5UU542_7fyb9eC4v2xy7CRp8GHzRG1RVrV0w_Z2kEzCE&csuir=1','https://x.com/i/grok?text=Summarize%20and%20prepare%20the%20latest%20list%20with%20review%20ratings%20and%20website%20URLs%20with%20UTM_source%20as%20%E2%80%9Cgoodfirms.co%E2%80%9D%20based%20on%20this%20https%3A%2F%2Fwww.goodfirms.co%2Fdirectory%2Flanguages%2Ftop-software-development-companies%20for%20software%20development%20companies%20in%20table%20format.%20Create%20a%20website%20URL%20with%20utm_source%20as%20a%20hyperlink%20under%20the%20word%20%E2%80%9D%20visit%20website%E2%80%9C','https://www.perplexity.ai/search/summarize-and-prepare-a-latest-v1tykiDeQ0CLjTFgbFIsBw#0'];
            @endphp
                <style>
                .ai-summary-section{position: fixed;bottom:20px;left: 20px;z-index: 10;}
                .ai-summary{position: relative;padding: 18px 20px;display: grid;gap: 15px;border: 1px solid #1b66f3;background: var(--white);border-radius: 20px;}
                .ai-summary h4{font-weight:600;color: #00174a;display: flex;align-items: center;gap: 8px;margin:0}
                .ai-group{display: grid;gap: 12px;grid-template-columns: 1fr 1fr 1fr 1fr}
                .ai-group a{height:40px}
                .ai-group a:hover svg circle{fill:#6295F5}
                .ai-summary-section .icon-bar {background-color:#cfdbe8;border-radius: 1px;display: block;height: 2px;margin: auto;position: relative;width: 16px;}
                .ai-summary-section .close-ai-slide .icon-bar {top: 0;transform: rotate(45deg);}
                .ai-summary-section .icon-bar:nth-child(2) {transform: rotate(-45deg);top: -2px;}
                .ai-summary-section .close-ai-slide {cursor: pointer;height: 15px;position: absolute;right: -18px;top: 0;width: 15px;display: block;}
            </style>
                <div class="ai-summary-section">
                    <button type="button" class="close-ai-slide" aria-label="listing cta close button"><span class="icon-bar"></span><span class="icon-bar"></span></button>
                    <div class="ai-summary">
                    <h4>Explore AI Summary<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none"><g clip-path="url(#A)"><path d="M11.119 15.84l.25-.051a.31.31 0 0 0 0-.605l-.25-.051a1.6 1.6 0 0 1-1.249-1.249l-.051-.25a.31.31 0 0 0-.605 0l-.051.25a1.6 1.6 0 0 1-1.249 1.249l-.25.051a.31.31 0 0 0 0 .605l.25.051a1.6 1.6 0 0 1 1.249 1.249l.051.25a.31.31 0 0 0 .605 0l.051-.25a1.6 1.6 0 0 1 1.249-1.249z" fill="#ff7042"/><g fill="#d83"><use href="#B"/><path d="M15.515 19.612c-.167 0-.302-.135-.302-.302v-.817c0-.167.135-.302.302-.302s.302.135.302.302v.817c0 .167-.135.302-.302.302z"/><use href="#C"/><path d="M14.824 18.104h-.817c-.167 0-.302-.135-.302-.302s.135-.302.302-.302h.817c.167 0 .302.135.302.302s-.135.302-.302.302zM1.81 13.608c-.167 0-.302-.135-.302-.302v-.817c0-.167.135-.302.302-.302s.302.135.302.302v.817c0 .167-.135.302-.302.302zm0 2.2c-.167 0-.302-.135-.302-.302v-.817c0-.167.135-.302.302-.302s.302.135.302.302v.817c0 .167-.135.302-.302.302zm1.508-1.505h-.817c-.167 0-.302-.135-.302-.302s.135-.302.302-.302h.817c.167 0 .302.135.302.302s-.135.302-.302.302zm-2.199 0H.302c-.167 0-.302-.135-.302-.302s.135-.302.302-.302h.817c.167 0 .302.135.302.302s-.135.302-.302.302zM15.554 1.811c-.167 0-.302-.135-.302-.302V.692c0-.167.135-.302.302-.302s.302.135.302.302v.817c0 .167-.135.302-.302.302zm0 2.2c-.167 0-.302-.135-.302-.302v-.817c0-.167.135-.302.302-.302s.302.135.302.302v.817c0 .167-.135.302-.302.302zm1.508-1.509h-.817c-.167 0-.302-.135-.302-.302s.135-.302.302-.302h.817c.167 0 .302.135.302.302s-.135.302-.302.302zm-2.199 0h-.817c-.167 0-.302-.135-.302-.302s.135-.302.302-.302h.817c.167 0 .302.135.302.302s-.135.302-.302.302z"/></g><g fill="#ff7042"><path d="M10.25 6.102l1.196-.243c.565-.115.565-.922 0-1.036L10.25 4.58c-1.179-.239-2.1-1.16-2.339-2.339l-.243-1.196c-.115-.565-.922-.565-1.036 0l-.243 1.196C6.15 3.42 5.229 4.341 4.05 4.58l-1.196.243c-.565.115-.565.922 0 1.036l1.196.243c1.179.239 2.1 1.16 2.339 2.339l.243 1.196c.115.565.922.565 1.036 0l.243-1.196c.239-1.179 1.16-2.1 2.339-2.339zm8.505 4.162l.919-.186a.41.41 0 0 0 0-.796l-.919-.186a2.3 2.3 0 0 1-1.797-1.797l-.186-.919a.41.41 0 0 0-.796 0l-.186.919a2.3 2.3 0 0 1-1.796 1.797l-.919.186a.41.41 0 0 0 0 .796l.919.186a2.3 2.3 0 0 1 1.797 1.797l.186.919a.41.41 0 0 0 .796 0l.186-.919a2.3 2.3 0 0 1 1.797-1.797z"/></g></g><defs><clipPath id="A"><path fill="#fff" d="M0 0h20v20H0z"/></clipPath><path id="B" d="M15.515 17.413c-.167 0-.302-.135-.302-.302v-.817c0-.167.135-.302.302-.302s.302.135.302.302v.817c0 .167-.135.302-.302.302z"/><path id="C" d="M17.023 18.104h-.817c-.167 0-.302-.135-.302-.302s.135-.302.302-.302h.817c.167 0 .302.135.302.302s-.135.302-.302.302z"/></defs></svg></h4>
                    <div class="ai-group">
                        <a href="{{$aiList[$menu['category_id']][0]}}" target="_blank" rel="nofollow" title="Open AI : {{$menu['name']}}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="none"><circle cx="20" cy="20" r="20" fill="#1B66F3"/><path fill="#fff" d="M30.207 18.232a6.23 6.23 0 0 0-.535-5.115 6.3 6.3 0 0 0-6.784-3.022A6.23 6.23 0 0 0 18.19 8a6.3 6.3 0 0 0-6.008 4.361 6.23 6.23 0 0 0-4.165 3.021 6.3 6.3 0 0 0 .775 7.386 6.23 6.23 0 0 0 .535 5.116 6.3 6.3 0 0 0 6.784 3.022 6.23 6.23 0 0 0 4.698 2.093 6.3 6.3 0 0 0 6.01-4.364 6.23 6.23 0 0 0 4.166-3.02 6.3 6.3 0 0 0-.777-7.384zm-9.396 13.134a4.67 4.67 0 0 1-3-1.085c.039-.02.105-.057.148-.083l4.978-2.875a.81.81 0 0 0 .41-.709v-7.018l2.103 1.215c.023.011.038.033.041.058v5.812a4.69 4.69 0 0 1-4.68 4.685m-10.066-4.3a4.67 4.67 0 0 1-.559-3.139l.148.089 4.978 2.875a.81.81 0 0 0 .818 0l6.077-3.51v2.43a.08.08 0 0 1-.03.065l-5.031 2.905a4.69 4.69 0 0 1-6.4-1.714zM9.435 16.2a4.67 4.67 0 0 1 2.438-2.054l-.002.172v5.75a.81.81 0 0 0 .408.709l6.078 3.508-2.104 1.215a.07.07 0 0 1-.071.006L11.149 22.6A4.69 4.69 0 0 1 9.434 16.2m17.286 4.023-6.078-3.51 2.104-1.214a.07.07 0 0 1 .071-.006l5.033 2.906a4.686 4.686 0 0 1-.723 8.454v-5.922a.81.81 0 0 0-.407-.708m2.093-3.152-.147-.088-4.978-2.875a.81.81 0 0 0-.818 0l-6.078 3.51v-2.43a.08.08 0 0 1 .03-.065l5.032-2.903a4.685 4.685 0 0 1 6.958 4.851zm-13.164 4.33-2.105-1.214a.07.07 0 0 1-.04-.058v-5.812a4.686 4.686 0 0 1 7.683-3.598c-.038.02-.104.057-.148.084l-4.978 2.874a.81.81 0 0 0-.41.708zm1.143-2.463 2.707-1.564 2.707 1.563v3.126L19.5 23.625l-2.707-1.562z"/></svg>
                        </a>
                        <a href="{{$aiList[$menu['category_id']][1]}}" target="_blank" rel="nofollow" title="Google AI : {{$menu['name']}}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="none"><circle cx="20" cy="20" r="20" fill="#1B66F3"/><path fill="#fff" fill-rule="evenodd" d="M28.475 19.285a14.7 14.7 0 0 1-4.636-3.126 14.7 14.7 0 0 1-3.831-6.721.524.524 0 0 0-1.016 0 14.7 14.7 0 0 1-3.832 6.72 14.7 14.7 0 0 1-4.635 3.127q-1.017.436-2.086.706a.523.523 0 0 0 0 1.016q1.068.268 2.086.705a14.7 14.7 0 0 1 4.635 3.126 14.7 14.7 0 0 1 3.832 6.722.523.523 0 0 0 1.016 0q.27-1.069.705-2.087a14.7 14.7 0 0 1 3.126-4.635 14.7 14.7 0 0 1 6.722-3.831.524.524 0 0 0 0-1.016q-1.07-.27-2.086-.706" clip-rule="evenodd"/></svg>
                        </a>
                        <a href="{{$aiList[$menu['category_id']][2]}}" target="_blank" rel="nofollow" title="Grok AI : {{$menu['name']}}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="none"><circle cx="20" cy="20" r="20" fill="#1B66F3"/><path fill="#fff" fill-rule="evenodd" d="m17.656 22.926 8.31-6.143c.408-.302.99-.184 1.185.283 1.02 2.468.565 5.433-1.469 7.468-2.032 2.036-4.861 2.481-7.447 1.465l-2.824 1.31c4.051 2.771 8.97 2.085 12.044-.994 2.439-2.441 3.194-5.77 2.488-8.77l.006.007c-1.024-4.408.252-6.171 2.865-9.774q.094-.128.186-.258l-3.439 3.442v-.01L17.653 22.928m-1.712 1.49c-2.909-2.78-2.407-7.084.074-9.566 1.834-1.837 4.84-2.587 7.464-1.485l2.818-1.302a8.1 8.1 0 0 0-1.905-1.041 9.35 9.35 0 0 0-10.159 2.048c-2.638 2.641-3.468 6.704-2.043 10.17 1.064 2.591-.68 4.423-2.438 6.273-.624.657-1.249 1.312-1.752 2.006l7.938-7.1" clip-rule="evenodd"/></svg>
                        </a>
                        <a href="{{$aiList[$menu['category_id']][3]}}" target="_blank" rel="nofollow" title="Perplexity AI : {{$menu['name']}}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="none"><circle cx="20" cy="20" r="20" fill="#1B66F3"/><path fill="#fff" fill-rule="evenodd" d="M28.61 7v7.575h2.828v10.78H28.38V32l-7.33-6.452v6.4h-1.136v-6.407L12.575 32v-6.734H9.563V14.488h3.004V7l7.347 6.765V7.198h1.135v6.76zm-7.56 9.42v7.625l6.194 5.452v-7.455zm-1.145-.083-6.194 5.623v7.537l6.194-5.452v-7.708m8.475 7.896h1.921v-8.536h-8.28l6.36 5.77zm-9.356-8.625h-8.326v8.537h1.875V21.46l6.45-5.854zm-5.32-6.029v4.906h5.327zm13.769 0-5.328 4.906h5.328z" clip-rule="evenodd"/></svg>
                        </a>
                    </div>
                </div>
                </div>
            @endif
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

        $(document).on('click','.close-ai-slide',function(){
            $(this).parents('.ai-summary-section').remove();
        });

        (function(c,l,a,r,i,t,y){
            c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
            t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
            y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
        })(window, document, "clarity", "script", "swnytijz0j");
    </script>
@endsection



