@php
    use Illuminate\Support\Str;
    use Illuminate\Support\Number;
@endphp
@extends('layouts.default')
@include('company-profile.partials.header')
@include('company-profile.partials.navigation')
@include('company-profile.partials.sections.index')
@section('content')

    @php
        $sameAs[] = url()->current();
        if($company->linkedin)
            $sameAs[] = $company->linkedin;
        if($company->facebook)
            $sameAs[] = $company->facebook;
        if($company->twitter)
            $sameAs[] = $company->twitter;
        if($company->instagram)
            $sameAs[] = $company->instagram;
        $addresses = [];
        $contacts = [];
        foreach($company->locations as $location)
        {
            $address = $contact =[];
            $address["@type"] = "PostalAddress";

            $address["addressCountry"] = $location->country_name;
            $street = Str::endsWith($location->street, ',') ? Str::replaceLast(',', '', $location->street) : $location->street;
            if(!empty($street))
                $address["streetAddress"] =  $street;

            if(!empty($location->town->city))
                $address["addressLocality"] = $location->town->city;

            if(!empty($location->province->state))
                $address["addressRegion"] = $location->province->state;

            if($location->postal_code)
                $address["postalCode"] = $location->postal_code;

            if($location->phone)
            {
                $contact["@type"] = "ContactPoint";
                $contact["telephone"] = $location->phone;
                $contact["contactType"] = "Sales";
                $contact["areaServed"] = $location->country_name;
                $contact["email"] = $company->email;
                $contacts[] =$contact;
            }

            $addresses[] = $address;
        }

        $serviceType=[];
        foreach($company->service_focus as $service)
        {
            $schemaService = [
                    "@type"=> "Service",
                    "name"=>$service['name']
                ];

            if(!empty($service['foci']))
            {
                $subFocus = [];
                foreach($service['foci'] as $key => $focus)
                {
                    $subFocus[]=$focus['name'];
                }
                if(!empty($subFocus))
                {
                     $schemaService['serviceType'] = $subFocus;
                }

            }
            $serviceType[] = [
                "@type"=> "Offer",
                "itemOffered" =>$schemaService
            ];
        }
        if(empty($serviceType))
        {
            $schemaService = [
                    "@type"=> "Service",
                    "name"=> "Mobile App Development"
                ];
        }

        $businessData = [
                "@type" => "LocalBusiness",
                "@id"=> $company->website,
                "name" => $company->company_name,
                "url" => $company->website,
                "description" => $company->short_summary,
                "logo" => $company->company_pic,
                "image" => $company->company_pic,
                "foundingDate"=>$company->founded_year,
                "telephone"=>$company->phone,
                "priceRange"=>str_replace('/hr','', $company->hourly_rate),
                "sameAs"=> $sameAs,
                "address"=>$addresses,
                "contactPoint"=>$contacts,
                "areaServed"=>[
                    "@type"=> "Place",
                    "name"=> "Worldwide"
                ],
                "hasOfferCatalog"=>[
                    "@type"=> "OfferCatalog",
                    "name"=> $company->company_name." Services",
                    "itemListElement"=>$serviceType
                ],
            ];

            if($company->is_review_tab_enable)
            {
                $businessData['aggregateRating'] = [
                    "@type" => "AggregateRating",
                    "worstRating" => "1",
                    "bestRating" => "5",
                    "ratingValue" => Number::format($company->final_average_rating, 1),
                    "reviewCount" => $company->total_reviews
                ];
                $schemaReviews = [];
                foreach($nonFeaturedReviews as $review)
                {
                    $loopDesc = $review->new === 0 ? strip_tags($review->project_summary) : strip_tags($review->feedback_summary);

                    $loopReview = [
                            "@type" => "Review",
                            "name" => strip_tags($review->conclusion),
                            "reviewBody" => strip_tags($loopDesc ? $loopDesc : $review->conclusion),
                            "datePublished" => date('Y-m-d\TH:i:s\Z', strtotime($review->publish_date)),

                             "author"=> [
                                        "@type"=> "Person",
                                        "name"=> $review->hidden_identity<3?$review->client_name:'Anonymous'
                                    ],
                             "reviewRating"=> [
                                        "@type"=> "Rating",
                                        "ratingValue"=>  Number::format($review->overall, 1),
                                        "bestRating"=> 5
                             ]
                        ];
                    $schemaReviews[] =$loopReview;
                }
                $businessData['review'] = $schemaReviews;
            }
            $finalStructuredData = [
                "@context" => "https://schema.org",
                "@graph" => [ $businessData ] // now it's an array, ✅
            ];
    @endphp
    <script
        type="application/ld+json">{!! json_encode($finalStructuredData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_INVALID_UTF8_SUBSTITUTE); !!}</script>
    <main class="firm-profile" data-is-pro="{{ $company->is_pro_member }}" data-profile-id="{{ $company->id }}">
        @yield('profile-header')
        @yield('profile-navigation')
        <div class="profile-content-wrap flex-column gap-30">
            @yield('profile-sections')
        </div>
    </main>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ url('static/css/profile-new.css') }}?v={{filemtime('static/css/profile-new.css')}}">
@endsection

@section('js')
    <script type="text/javascript" src="{{ asset_url('/static/js/profile.min.js')}}?v={{filemtime('static/js/profile.min.js')}}"></script>
    @if(!$company->is_claimed)
        <script type="text/javascript" src="{{ asset_url('static/js/jquery.validate.min.js', true) }}"></script>
    @endif
@endsection
