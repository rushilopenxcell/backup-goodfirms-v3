@extends('layouts.default')
@php
    /**
    * @var \App\Models\SoftwareCategory $softwareCategory
    * @var \App\Models\Software[] $softwares
    * @var \App\Models\CoreFeature $coreFeatures
    */
@endphp
@section('content')
    <main class="software-compare-wrapper" itemscope itemtype="http://schema.org/WebPage">
        <section id="software-compare-header">
            <div class="container">
                <div class="breadcrumb">
                    <ul itemscope itemtype="http://schema.org/BreadcrumbList">
                        <li itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
                            <a href="{{ url('/') }}" itemprop="item">
                                <span itemprop="name">Home</span>
                            </a>
                            <meta itemprop="position" content="1">
                        </li>
                        <li itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
                            <a href="{{ route('software.listing', $softwareCategory->slug) }}" itemprop="item">
                                <span itemprop="name">{{ $softwareCategory->name }}</span>
                            </a>
                            <meta itemprop="position" content="2">
                        </li>
                        <li itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
                            <span itemprop="name">{{ implode(" vs ", $softwares->pluck('name')->toArray()) }}</span>
                            <meta itemprop="item" content="{{ url()->current() }}">
                            <meta itemprop="position" content="3">
                        </li>
                        <li class="last_update">Last updated {{ \Carbon\Carbon::parse(max(array_column($softwares->toArray(), 'updated')))->format('M d, Y') }}</li>
                    </ul>
                </div>
                <h1 itemprop="headline">Comparing {{ count($softwares) }} {{ $softwareCategory->name }} Products</h1>
                <h2>{{ implode(" vs ", $softwares->pluck('name')->toArray()) }}</h2>
            </div>
        </section>
        <section class="software-comparison-list-wrapper">
            <div class="container">
                <div class="software-comparison-list {{ count($softwares) < 3 ? "search-software-wrapper" : ""}}">
                    <div class="product-name-container comparison-product-row open">
                        <div class="comparison-product-head">
                            <div class="comparison-field-label">Product
                                <div class="summary-chevron-container">
                                    <svg class="summary-chevron" viewBox="0 0 100 100">
                                        <g class="summary-chevron-lines">
                                            <path class="summary-chevron-line summary-chevron-line-left" d="M10 50h40"></path>
                                            <path class="summary-chevron-line summary-chevron-line-right" d="M90 50H50"></path>
                                        </g>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        @foreach($softwares as $key => $software)
                            <div class="comparison-product-column">
                                @php
                                    $names = $softwares->pluck('slug')->toArray();
                                    array_splice($names, $key, 1);
                                    $newSlug = implode("-vs-", $names);
                                @endphp
                                <a class="comparison-product-remove" href="{{ route('software.compare', ['categorySlug' => $softwareCategory->slug, 'slug' => $newSlug]) }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" contain="paint" viewBox="0 0 512 512" class="comparison-product-remove-icon">
                                        <path d="M391 345l-46 46-89-90-89 90-46-46 90-89-90-89 46-46 89 90 89-90 46 46-90 89z"></path>
                                    </svg>
                                </a>
                                <div class="comparison-product-logo">
                                    <a href="{{ route('software.profile', $software->slug) }}">
                                        <img property="image" data-src="{{ asset_url('software/general/' . $software->logo ?? "software.png", true ) }}" class="lazy" alt="{{ $software->name }}">
                                    </a>
                                </div>
                                <h3 class="comparison-product-title">
                                    <a href="{{ route('software.profile', $software->slug) }}" >{{ $software->name }}</a>
                                </h3>
                                <a target="_blank" href="{{ $software->website }}" class="link-button comparison-product-visit-btn" rel="nofollow">Visit Website</a>
                            </div>
                        @endforeach
                        @if(count($softwares) < 3)
                            <div class="comparison-product-column">
                                <div class="search-box-container">
                                    <div class="search-box-wrapper">
                                        <input type="search" placeholder="Search software" autocomplete="off" class="ajax-search-field" spellcheck="false">
                                        <button type="button" class="software-search-button"></button>
                                    </div>
                                   <div class="searched-result-wrapper transition hidden">
                                       @if(isset($recommendedSoftwares) && !$recommendedSoftwares->isEmpty())
                                           <div class="recommended-software-label">Recommended Software</div>
                                           @foreach($recommendedSoftwares as $software)
                                               <a class="searched-software" href="{{ $software->url }}">
                                                   <div class="product-wrapper">
                                                       <div class="product-logo">
                                                           <img data-src="{{ asset_url('software/general/' . $software->logo ?? "software.png", true ) }}" class="lazy" alt="{{ $software->name }}" width="100%" height="100%">
                                                       </div>
                                                       <div class="product-information">
                                                           <h3 class="product-title custom_tooltip" data-content="<i>{{ $software->name }}</i>" data-container="body">{{ $software->name }}</h3>
                                                           <div class="product-review-wrapper">
                                                               <div class="star-container small-star">
                                                                   <span class="profile-star"></span>
                                                                   <span class="fstar" style="width:{{ ($software->average * 100) / 5 }}%"></span>
                                                               </div>
                                                               <div class="review-rating">{{ number_format($software->average, 1, '.', '') }}</div>
                                                           </div>
                                                       </div>
                                                   </div>
                                               </a>
                                           @endforeach
                                       @endif
                                   </div>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="product-review-ratings-container comparison-product-row">
                        <div class="comparison-product-head">
                            <div class="comparison-field-label">Review & Ratings
                                <div class="summary-chevron-container">
                                    <svg class="summary-chevron" viewBox="0 0 100 100">
                                        <g class="summary-chevron-lines">
                                            <path class="summary-chevron-line summary-chevron-line-left" d="M10 50h40"></path>
                                            <path class="summary-chevron-line summary-chevron-line-right" d="M90 50H50"></path>
                                        </g>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        @foreach($softwares as $software)
                            <div class="comparison-product-column">
                                <div class="product-review-wrapper">
                                    @php($softwareAverage = number_format($software->average, 1, '.', '') )
                                    <label class="product-title">{{ $software->name }}</label>
                                    <div class="star-container">
                                        <span class="profile-star"></span>
                                        <span class="fstar" style="width:{{($softwareAverage*100)/5}}%"></span>
                                    </div>
                                    <div class="review-rating">{{ $softwareAverage }}</div>
                                    <a target="_blank" class="review-count" href="{{ route('software.profile', $software->slug) }}#reviews" title="Review count of {{ $software->name }}">
                                        Read all {{ $software->total_reviews . " " . \Illuminate\Support\Str::plural('Review', $software->total_reviews) }}
                                    </a>
                                </div>
                            </div>
                        @endforeach
                        @if(count($softwares) < 3)
                            <div class="comparison-product-column"></div>
                        @endif
                    </div>
                    <div class="product-description-container comparison-product-row">
                        <div class="comparison-product-head">
                            <div class="comparison-field-label">Description
                                <div class="summary-chevron-container">
                                    <svg class="summary-chevron" viewBox="0 0 100 100">
                                        <g class="summary-chevron-lines">
                                            <path class="summary-chevron-line summary-chevron-line-left" d="M10 50h40"></path>
                                            <path class="summary-chevron-line summary-chevron-line-right" d="M90 50H50"></path>
                                        </g>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        @foreach($softwares as $software)
                            <div class="comparison-product-column">
                                <div class="product-description-wrapper">
                                    <label class="product-title">{{ $software->name }}</label>
                                    @if( strlen( strip_tags($software->summary) ) > 385 )
                                        <div class="short_summary">{{ substr( strip_tags($software->summary), 0, 385 ) . '...' }}</div>
                                        <button type="button" class="show_full_summary">Read more</button>
                                        <div class="full_summary" style="display:none">{{ strip_tags( nl2br( $software->summary) ) }}</div>
                                    @else
                                        {{ strip_tags( nl2br($software->summary) )  }}
                                    @endif
                                </div>
                            </div>
                        @endforeach
                        @if(count($softwares) < 3)
                            <div class="comparison-product-column"></div>
                        @endif
                    </div>
                    <div class="product-free-trial-container comparison-product-row">
                        <div class="comparison-product-head">
                            <div class="comparison-field-label">Free Trial
                                <div class="summary-chevron-container">
                                    <svg class="summary-chevron" viewBox="0 0 100 100">
                                        <g class="summary-chevron-lines">
                                            <path class="summary-chevron-line summary-chevron-line-left" d="M10 50h40"></path>
                                            <path class="summary-chevron-line summary-chevron-line-right" d="M90 50H50"></path>
                                        </g>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        @foreach($softwares as $software)
                            <div class="comparison-product-column">
                                <label class="product-title">{{ $software->name }}</label>
                                <div class="product-free-trial-wrapper">
                                    @if(isset($software->trial_period))
                                        {{ ($software->trial_period == 0) ? "Available" : $software['trial_period'] . " Days" }}
                                    @else
                                        {{ "N/A" }}
                                    @endif
                                </div>
                            </div>
                        @endforeach
                        @if(count($softwares) < 3)
                            <div class="comparison-product-column"></div>
                        @endif
                    </div>
                    <div class="product-price-container comparison-product-row">
                        <div class="comparison-product-head">
                            <div class="comparison-field-label">Starting Price<div class="summary-chevron-container"><svg class="summary-chevron" viewBox="0 0 100 100"><g class="summary-chevron-lines"><path class="summary-chevron-line summary-chevron-line-left" d="M10 50h40"></path><path class="summary-chevron-line summary-chevron-line-right" d="M90 50H50"></path></g></svg></div></div>
                        </div>
                        @foreach($softwares as $software)
                            <div class="comparison-product-column">
                                <div class="product-price-wrapper">
                                    <label class="product-title">{{ $software->name }}</label>
                                    <div class="product-price-section">
                                        @if($software->pricing_plan == "free")
                                            {{ "Free version" }}
                                        @else
                                            @if(isset($software->package['1']['price']))
                                                {{ "$" . $software->package['1']['price'] . "/" . $software->package['1']['units']}}
                                            @else
                                                {{ "Contact vendor" }}
                                            @endif
                                        @endif
                                        <Month></Month> {{-- Todo get info about this tag--}}
                                    </div>
                                    <a href="https://www.claris.com/pricing/" target="_blank" rel="nofollow">Check Vendor Pricing</a>
                                </div>
                            </div>
                        @endforeach
                        @if(count($softwares) < 3)
                            <div class="comparison-product-column"></div>
                        @endif
                    </div>
                    <div class="features-container comparison-product-details">
                        <div class="comparison-product-details-header">{{ $softwareCategory->name }} Features
                            <div class="summary-chevron-container">
                                <svg class="summary-chevron" viewBox="0 0 100 100">
                                    <g class="summary-chevron-lines">
                                        <path class="summary-chevron-line summary-chevron-line-left" d="M10 50h40"></path>
                                        <path class="summary-chevron-line summary-chevron-line-right" d="M90 50H50"></path>
                                    </g>
                                </svg>
                            </div>
                        </div>
                        <div class="comparison-product-details-container">
                            <div class="list-features-labels">
                                @foreach($softwareCategory->features as $feature)
                                    <div class="product-feature-label-wrapper">
                                        <div class="custom_tooltip" data-content="<i>{{ $feature }}</i>" data-container="body">
                                            <div class="feature-title">{{ $feature }}</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @foreach($softwares as $software)
                                <div class="list-features-by-product">
                                    <label class="product-title">{{ $software->name }}</label>
                                    @foreach($softwareCategory->features as $feature)
                                        @if(in_array($feature, $software->categories[array_search($softwareCategory->slug, array_column($software->categories, 'type'))]['options']))
                                            <div class="product-feature-wrapper">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" class="feature-exist">
                                                    <path d="M11 0c6.075 0 11 4.925 11 11s-4.925 11-11 11S0 17.075 0 11 4.925 0 11 0zm5.974 7.015a1.01 1.01 0 0 0-1.43-.019h0l-6.17 6.008-2.78-2.78-.037-.035a1.01 1.01 0 0 0-1.394.035 1.01 1.01 0 0 0 0 1.43h0l3.397 3.397.037.035a1.01 1.01 0 0 0 .768.257 1.01 1.01 0 0 0 .795-.283h0l6.795-6.616.035-.036a1.01 1.01 0 0 0-.016-1.394z" fill="#3a7af3"/>
                                                </svg>
                                                <div class="feature-title">{{ $feature }}</div>
                                            </div>
                                        @else
                                            <div class="product-feature-wrapper">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill-rule="evenodd" opacity=".5" class="feature-no-exist">
                                                    <g fill="#7f8ba5" fill-rule="nonzero">
                                                        <path d="M11 0c6.075 0 11 4.925 11 11s-4.925 11-11 11S0 17.075 0 11 4.925 0 11 0zM8.574 6.665c-.357-.365-.925-.397-1.319-.092l-.095.084-.078.088a1.02 1.02 0 0 0 .07 1.343l2.6 2.663-2.681 2.623c-.365.357-.397.925-.092 1.319l.084.095.088.078a1.02 1.02 0 0 0 1.343-.07l2.666-2.603 2.643 2.705a1.01 1.01 0 0 0 1.394-.016l.075-.081a1.01 1.01 0 0 0-.056-1.349l-2.611-2.669 2.7-2.637a1.01 1.01 0 0 0-.016-1.394l-.081-.075a1.01 1.01 0 0 0-1.349.056l-2.666 2.608z"/>
                                                    </g>
                                                </svg>
                                                <div class="feature-title">{{ $feature }}</div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @endforeach
                            @if(count($softwares) < 3)
                                <div class="list-features-by-product"></div>
                            @endif
                        </div>
                    </div>
                    <div class="other-info-container comparison-product-details">
                        <div class="comparison-product-details-header">Other Informartion
                            <div class="summary-chevron-container">
                                <svg class="summary-chevron" viewBox="0 0 100 100">
                                    <g class="summary-chevron-lines">
                                        <path class="summary-chevron-line summary-chevron-line-left" d="M10 50h40"></path>
                                        <path class="summary-chevron-line summary-chevron-line-right" d="M90 50H50"></path>
                                    </g>
                                </svg>
                            </div>
                        </div>
                        @foreach($coreFeatures as $feature)
                            <div class="{{ strtolower(str_replace(" ", "-", $feature->name)) }}-info-wrapper comparison-product-row">
                                <div class="comparison-product-head">
                                    <div class="comparison-field-label">{{ $feature->name }}
                                        <div class="summary-chevron-container">
                                            <svg class="summary-chevron" viewBox="0 0 100 100">
                                                <g class="summary-chevron-lines">
                                                    <path class="summary-chevron-line summary-chevron-line-left" d="M10 50h40"></path>
                                                    <path class="summary-chevron-line summary-chevron-line-right" d="M90 50H50"></path>
                                                </g>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                                @foreach($softwares as $software)
                                    <div class="comparison-product-column">
                                        <div class="product-{{ strtolower(str_replace(" ", "-", $feature->name)) }}-wrapper">
                                            <label class="product-title">{{ $software->name }}</label>
                                            <div class="product-{{ strtolower(str_replace(" ", "-", $feature->name)) }}-wrapper">
                                                @if(is_array($software[$feature->name]))
                                                    {{ implode(", ", $software[$feature->name]) }}
                                                @else
                                                    {{ $software[$feature->name] }}
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                                @if(count($softwares) < 3)
                                    <div class="comparison-product-column"></div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        @if(!$popularComparisons->isEmpty())
            <section class="popular-comparison-list-wrapper">
                <div class="container">
                    <div class="popular-comparison-list-container">
                        <h2>Popular Comparisons</h2>
                        <div class="popular-comparison-list">
                            @foreach($popularComparisons as $comparison)
                                @if(isset($comparison->software) && !empty($comparison->software) && $comparison->software->count() >= 2)
                                    <div class="popular-comparison">
                                        <a href="{{ route('software.compare', [
                                                'categorySlug' => $comparison->category[0]->slug, 'slug' => implode('-vs-', array_slice(\App\Support\ArrayUtility::extract($comparison->software, '{n}.slug'), 0, $comparison->software->count()))
                                        ]) }}">
                                            @foreach($comparison->software as $software)
                                                <div class="comparison-product">
                                                    <div class="product-logo">
                                                        <img property="image" alt="{{ $software->name }}" data-src="{{ asset_url('software/general/' . $software->logo ?? "software.png", true ) }}" class="lazy" width="100%" height="100%">
                                                    </div>
                                                    <div class="product-information">
                                                        <div class="product-title custom_tooltip" data-content="<i>{{ $software->name }}</i>" data-container="body">
                                                            <span>{{ $software->name }}</span>
                                                        </div>
                                                        <div class="product-review-wrapper">
                                                            @php( $softwareAverage = number_format($software->average, 1, '.', '') )
                                                            <div class="star-container"><span class="profile-star"></span><span class="fstar" style="width:{{ ($softwareAverage*100)/5 }}%"></span></div>
                                                            <div class="review-rating">{{ number_format($software->average, 1, '.', '') }}</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </a>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif
    </main>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset_url('static/css/listing.css') }}">
@endsection

@section('js')
    @if(count($softwares) < 3)
        <script type="text/javascript" src="{{ asset_url('static/js/compare-search.js') }}"></script>
    @endif

    <script type="text/javascript">
        $( '.show_full_summary' ).on( 'click', function() {
            $(this).parent().find( '.short_summary' ).toggle();
            $(this).parent().find( '.full_summary' ).toggle();
            $(this).remove();
        });

        $( '.comparison-product-head' ).on( 'click', function() {
            if ($(window).width() <= 1024) {
                $(this).parents('.comparison-product-row').toggleClass('open');
            }
        });

        $( '.features-container .comparison-product-details-header' ).on( 'click', function() {
            if ($(window).width() <= 1024) {
                $(this).parents('.features-container').toggleClass('open');
            }
        });

        @if(count($softwares) < 3)
            $('.search-box-container').search({
                apiSettings: {
                    method : 'post',
                    base : '{{ url('/compare-search/' . $softwareCategory->slug.'') }}/',
                    url: '{query}',
                    data : {
                        '_token' : '{{ csrf_token() }}',
                        'exceptSoftware' : '{{ implode(",", $softwares->pluck('slug')->toArray()) }}'
                    }
                }
            });
        @endif
    </script>
@endsection

