@extends('layouts.default')
@php
    /**
    * @var \App\Models\SoftwareCategory $softwareCategory
    * @var \App\Models\Software[] $softwares
    * @var \App\Models\CoreFeature $coreFeatures
    */
@endphp
@section('content')
    <main class="software-compare-wrapper" itemscope itemtype="https://schema.org/WebPage">
        <section id="software-compare-header">
            <div class="container">
                <div class="software-compare-header-wrap">
                    <div class="breadcrumb">
                        <ul itemscope itemtype="https://schema.org/BreadcrumbList">
                            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                                <a href="{{ url('/') }}" itemprop="item">
                                    <span itemprop="name">Home</span>
                                </a>
                                <meta itemprop="position" content="1">
                            </li>
                            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                                <a href="{{ route('software.listing', $softwareCategory->slug) }}/" itemprop="item">
                                    <span itemprop="name">{{ $softwareCategory->name }}</span>
                                </a>
                                <meta itemprop="position" content="2">
                            </li>
                            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                                <span itemprop="name">{{ implode(" vs ", $softwares->pluck('name')->toArray()) }}</span>
                                <meta itemprop="item" content="{{ url()->current() }}">
                                <meta itemprop="position" content="3">
                            </li>
                        </ul>
                    </div>
                    <h1 itemprop="headline">Comparison of {{ implode(" vs ", $softwares->pluck('name')->toArray()) }}:
                        Which is better?</h1>
                    @if(!empty($matchPopularComparison[0]->comparisons_description))
                        <p class="comparison-information">{{$matchPopularComparison[0]->comparisons_description}}</p>
                    @endif
                </div>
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
                                            <path class="summary-chevron-line summary-chevron-line-left"
                                                  d="M10 50h40"></path>
                                            <path class="summary-chevron-line summary-chevron-line-right"
                                                  d="M90 50H50"></path>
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
                                <a class="comparison-product-remove"
                                   href="{{ route('software.compare', ['categorySlug' => $softwareCategory->slug, 'slug' => $newSlug]) }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" contain="paint" viewBox="0 0 512 512"
                                         class="comparison-product-remove-icon">
                                        <path
                                            d="M391 345l-46 46-89-90-89 90-46-46 90-89-90-89 46-46 89 90 89-90 46 46-90 89z"></path>
                                    </svg>
                                </a>
                                <div class="comparison-product-logo">
                                    <a href="{{ route('software.profile', $software->slug) }}">
                                        <img property="image" data-src="{{ $software->logo }}" class="lazy"
                                             alt="{{ $software->name }}">
                                    </a>
                                </div>
                                <h3 class="comparison-product-title">
                                    <a href="{{ route('software.profile', $software->slug) }}">{{ $software->name }}</a>
                                </h3>
                                <a target="_blank" href="{{ $software->website }}"
                                   class="link-button comparison-product-visit-btn" rel="nofollow">Visit Website</a>
                            </div>
                        @endforeach
                        @if(count($softwares) < 3)
                            <div class="comparison-product-column">
                                <div class="add-alternative">+</div>
                                <h3 class="comparison-product-title">Add Alternative</h3>
                                <div class="search-box-container">
                                    <div class="search-box-wrapper">
                                        <input type="search" placeholder="Search software" autocomplete="off"
                                               class="ajax-search-field" spellcheck="false">
                                        <button type="button" class="software-search-button"></button>
                                    </div>
                                    <div class="searched-result-wrapper transition hidden">
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="product-detail-alternative-wrapper">
                        <div class="product-detail-wrap">
                            <div class="review-wrap-container">
                                <h2 class="container-h2">Reviews & Insights</h2>
                                @php $bg=1; @endphp
                                <div class="product-review-ratings-container product-f-review-ratings-container comparison-product-row bg{{$bg}}">
                                    <div class="comparison-product-head">
                                        <div class="comparison-field-label">Overall Rating
                                            <div class="summary-chevron-container">
                                                <svg class="summary-chevron" viewBox="0 0 100 100">
                                                    <g class="summary-chevron-lines">
                                                        <path class="summary-chevron-line summary-chevron-line-left"
                                                              d="M10 50h40"></path>
                                                        <path class="summary-chevron-line summary-chevron-line-right"
                                                              d="M90 50H50"></path>
                                                    </g>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                    @foreach($softwares as $software)
                                        <div class="comparison-product-column">
                                            <div class="product-review-wrapper">
                                                @php
                                                    $softwareAverage = number_format($software->average, 1, '.', '');
                                                @endphp
                                                <label class="product-title">{{ $software->name }}</label>
                                                <div class="firm-rating">
                                                    <div class="review-rating">{{ $softwareAverage }}</div>
                                                    <span class="rating-star-container-base">
                                                    <span class="rating-star-container"
                                                          style="width:{{($softwareAverage*100)/5}}%"></span>
                                                </span>
                                                </div>
                                                <a target="_blank" class="review-count"
                                                   href="{{ route('software.profile', $software->slug) }}#reviews"
                                                   title="Review count of {{ $software->name }}">
                                                    {{ $software->total_reviews . " " . \Illuminate\Support\Str::plural('Review', $software->total_reviews) }}
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                @if(!empty($groupedReviews))
                                    @php $bg++; @endphp
                                    <div class="product-review-ratings-container comparison-product-row bg{{$bg}}">
                                        <div class="comparison-product-head">
                                        <div class="comparison-field-label">
                                            <div class="review-other-rating-wrap">
                                                <div class="other-rating">Quality</div>
                                                <div class="other-rating">Schedule & Timing</div>
                                                <div class="other-rating">Quality</div>
                                            </div>

                                            <div class="summary-chevron-container">
                                                <svg class="summary-chevron" viewBox="0 0 100 100">
                                                    <g class="summary-chevron-lines">
                                                        <path class="summary-chevron-line summary-chevron-line-left"
                                                              d="M10 50h40"></path>
                                                        <path class="summary-chevron-line summary-chevron-line-right"
                                                              d="M90 50H50"></path>
                                                    </g>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>

                                        @foreach($softwares as $software)
                                            <div class="comparison-product-column">
                                                <div class="product-review-wrapper">
                                                    <label class="product-title">{{ $software->name }}</label>
                                                    @php
                                                        $easeOfUse = $featuresFunctionality = $customerSupport = 0;
                                                    @endphp
                                                    @if(!empty($groupedReviews[$software->_id]))
                                                        @foreach($groupedReviews[$software->_id] as $review)
                                                            @php
                                                                if ( empty($review['ease_of_use']) && empty($review['features_functionality']) && empty($review['customer_support']) ){
                                                                    $easeOfUse              += $review['overall'];
                                                                    $featuresFunctionality  += $review['overall'];
                                                                    $customerSupport        += $review['overall'];
                                                                } else {
                                                                    $easeOfUse              += $review['ease_of_use'];
                                                                    $featuresFunctionality  += $review['features_functionality'];
                                                                    $customerSupport        += $review['customer_support'];
                                                                }
                                                            @endphp
                                                        @endforeach
                                                        @php
                                                            $easeOfUse = number_format($easeOfUse/$software->total_reviews, 1, '.', '');
                                                            $featuresFunctionality = number_format($featuresFunctionality/$software->total_reviews, 1, '.', '');
                                                            $customerSupport = number_format($customerSupport/$software->total_reviews, 1, '.', '');
                                                        @endphp
                                                        <div class="review-other-rating-wrap">
                                                                <div class="other-rating">
                                                                    <div class="firm-rating">
                                                                        <div class="review-rating">{{ $easeOfUse }}</div>
                                                                        <span class="rating-star-container-base">
                                                                    <span class="rating-star-container"
                                                                          style="width:{{($easeOfUse*100)/5}}%"></span>
                                                                </span>
                                                                    </div>
                                                                </div>
                                                                <div class="other-rating">
                                                                    <div class="firm-rating">
                                                                        <div class="review-rating">{{ $featuresFunctionality }}</div>
                                                                        <span class="rating-star-container-base">
                                                                    <span class="rating-star-container"
                                                                          style="width:{{($featuresFunctionality*100)/5}}%"></span>
                                                                </span>
                                                                    </div>
                                                                </div>
                                                                <div class="other-rating">
                                                                    <div class="firm-rating">
                                                                        <div class="review-rating">{{ $customerSupport }}</div>
                                                                        <span class="rating-star-container-base">
                                                                    <span class="rating-star-container"
                                                                          style="width:{{($customerSupport*100)/5}}%"></span>
                                                                </span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                    @else
                                                        <div class="review-other-rating-wrap">
                                                            <div class="no-other-rating">N/A</div>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    @php $bg++; @endphp
                                    <div class="product-review-ratings-container comparison-product-row bg{{$bg}}">
                                        <div class="comparison-product-head">
                                            <div class="comparison-field-label">
                                                Majority of the users take on pricing
                                                <div class="summary-chevron-container">
                                                    <svg class="summary-chevron" viewBox="0 0 100 100">
                                                        <g class="summary-chevron-lines">
                                                            <path class="summary-chevron-line summary-chevron-line-left"
                                                                  d="M10 50h40"></path>
                                                            <path class="summary-chevron-line summary-chevron-line-right"
                                                                  d="M90 50H50"></path>
                                                        </g>
                                                    </svg>
                                                </div>
                                            </div>
                                        </div>

                                        @foreach($softwares as $software)
                                            <div class="comparison-product-column">
                                                <div class="product-review-wrapper">
                                                    <label class="product-title">{{ $software->name }}</label>
                                                    @php
                                                        $software_pricing[$software->_id] = [];
                                                    @endphp
                                                    @if(!empty($groupedReviews[$software->_id]))
                                                        @foreach($groupedReviews[$software->_id] as $review)
                                                            @if(!empty($review['software_pricing']))
                                                                @php
                                                                    $software_pricing[$software->_id][] = $review['software_pricing'];
                                                                @endphp
                                                            @endif
                                                        @endforeach
                                                        @if(!empty($software_pricing[$software->_id]))
                                                            @php
                                                                $uniqueCounts = array_count_values($software_pricing[$software->_id]);
                                                                $highestCount = max($uniqueCounts);
                                                                $softwarePricingValue = array_search($highestCount, $uniqueCounts, true);
                                                            @endphp
                                                            {{$softwarePricingValue}}
                                                        @else
                                                            <div class="review-other-rating-wrap">
                                                                <div class="no-other-rating">N/A</div>
                                                            </div>
                                                        @endif
                                                    @else
                                                        <div class="review-other-rating-wrap">
                                                            <div class="no-other-rating">N/A</div>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    @php $bg++; @endphp
                                    <div class="product-review-ratings-container comparison-product-row bg{{$bg}}">
                                        <div class="comparison-product-head">
                                            <div class="comparison-field-label">
                                                Majority of the users usage pattern of
                                                <div class="summary-chevron-container">
                                                    <svg class="summary-chevron" viewBox="0 0 100 100">
                                                        <g class="summary-chevron-lines">
                                                            <path class="summary-chevron-line summary-chevron-line-left"
                                                                  d="M10 50h40"></path>
                                                            <path class="summary-chevron-line summary-chevron-line-right"
                                                                  d="M90 50H50"></path>
                                                        </g>
                                                    </svg>
                                                </div>
                                            </div>
                                        </div>

                                        @foreach($softwares as $software)
                                            <div class="comparison-product-column">
                                                <div class="product-review-wrapper">
                                                    <label class="product-title">{{ $software->name }}</label>
                                                    @php
                                                        $frequent_use[$software->_id] = [];
                                                    @endphp
                                                    @if(!empty($groupedReviews[$software->_id]))
                                                        @foreach($groupedReviews[$software->_id] as $review)
                                                            @if(!empty($review['frequent_use']))
                                                                @php
                                                                    $frequent_use[$software->_id][] = $review['frequent_use'];
                                                                @endphp
                                                            @endif
                                                        @endforeach
                                                        @if(!empty($frequent_use[$software->_id]))
                                                            @php
                                                                $uniqueCounts = array_count_values($frequent_use[$software->_id]);
                                                                $highestCount = max($uniqueCounts);
                                                                $frequentUseValue = array_search($highestCount, $uniqueCounts, true);
                                                            @endphp
                                                            {{$frequentUseValue}}
                                                        @else
                                                            <div class="review-other-rating-wrap">
                                                                <div class="no-other-rating">N/A</div>
                                                            </div>
                                                        @endif
                                                    @else
                                                        <div class="review-other-rating-wrap">
                                                            <div class="no-other-rating">N/A</div>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                            <div class="price-plan-wrap-container">
                                <h2 class="container-h2">Pricing & Plans</h2>
                                @php $bg=1; @endphp
                                <div class="product-free-trial-container comparison-product-row bg{{$bg}}">
                                    <div class="comparison-product-head">
                                        <div class="comparison-field-label">Free Trial
                                            <div class="summary-chevron-container">
                                                <svg class="summary-chevron" viewBox="0 0 100 100">
                                                    <g class="summary-chevron-lines">
                                                        <path class="summary-chevron-line summary-chevron-line-left"
                                                              d="M10 50h40"></path>
                                                        <path class="summary-chevron-line summary-chevron-line-right"
                                                              d="M90 50H50"></path>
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
                                </div>
                                @php $bg++; @endphp
                                <div class="product-version-container comparison-product-row bg{{$bg}}">
                                    <div class="comparison-product-head">
                                        <div class="comparison-field-label">Free Version
                                            <div class="summary-chevron-container">
                                                <svg class="summary-chevron" viewBox="0 0 100 100">
                                                    <g class="summary-chevron-lines">
                                                        <path class="summary-chevron-line summary-chevron-line-left"
                                                              d="M10 50h40"></path>
                                                        <path class="summary-chevron-line summary-chevron-line-right"
                                                              d="M90 50H50"></path>
                                                    </g>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                    @foreach($softwares as $software)
                                        <div class="comparison-product-column">
                                            <label class="product-title">{{ $software->name }}</label>

                                            @php
                                                $freeVersionAvailable = 0;
                                            @endphp

                                            @if(!empty($software->pricing_plan) && $software->pricing_plan === 'free')
                                                @php
                                                    $freeVersionAvailable = 1;
                                                @endphp
                                            @endif

                                            @if(!empty($software['free_version']) && $freeVersionAvailable === 0)
                                                <div class="product-free-trial-wrapper">
                                                    {{ $software['free_version'] === 'yes' ? 'Yes' : 'No' }}
                                                </div>
                                            @else
                                                <div class="product-free-trial-wrapper">N/A</div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                                @php $bg++; @endphp
                                <div class="product-price-container comparison-product-row bg{{$bg}}">
                                    <div class="comparison-product-head">
                                        <div class="comparison-field-label">Entry Level Price
                                            <div class="summary-chevron-container">
                                                <svg class="summary-chevron" viewBox="0 0 100 100">
                                                    <g class="summary-chevron-lines">
                                                        <path class="summary-chevron-line summary-chevron-line-left"
                                                              d="M10 50h40"></path>
                                                        <path class="summary-chevron-line summary-chevron-line-right"
                                                              d="M90 50H50"></path>
                                                    </g>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                    @foreach($softwares as $software)
                                        <div class="comparison-product-column">
                                            <div class="product-price-wrapper">
                                                <label class="product-title">{{ $software->name }}</label>
                                                <div class="product-price-section">
                                                    @if($software->pricing_plan === "free")
                                                        {{ "Free version" }}
                                                    @elseif($software->pricing_plan === 'vendor')
                                                        {{ "Contact vendor" }}
                                                    @else
                                                        @if(isset($software->package['1']['price']))
                                                            {{ "$" . $software->package['1']['price'] . "/" . $software->package['1']['units']}}
                                                        @else
                                                            {{ "Contact vendor" }}
                                                        @endif
                                                    @endif
                                                </div>
                                                <a href="{{ $software->vendor_price_link }}" target="_blank" rel="nofollow">Check
                                                    Vendor Pricing</a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                @php $bg++; @endphp
                                <div class="product-price-container comparison-product-row bg{{$bg}}">
                                    <div class="comparison-product-head">
                                        <div class="comparison-field-label">Plans & Packages
                                            <div class="summary-chevron-container">
                                                <svg class="summary-chevron" viewBox="0 0 100 100">
                                                    <g class="summary-chevron-lines">
                                                        <path class="summary-chevron-line summary-chevron-line-left"
                                                              d="M10 50h40"></path>
                                                        <path class="summary-chevron-line summary-chevron-line-right"
                                                              d="M90 50H50"></path>
                                                    </g>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                    @foreach($softwares as $software)
                                        <div class="comparison-product-column">
                                            <div class="product-price-wrapper">
                                                <label class="product-title">{{ $software->name }}</label>
                                                @if(isset($software['pricing_plan_package']) && $software['pricing_plan_package'] === 'yes')
                                                    @if(!empty($software['package']))
                                                        @php
                                                            try {
                                                                $software['package'] = json_decode(json_encode($software['package'], JSON_THROW_ON_ERROR), true, 512, JSON_THROW_ON_ERROR);
                                                                $software['package'] = \Illuminate\Support\Arr::where($software['package'], static function ($package) {
                                                                    return (is_array($package) && (!empty($package['name']) && !empty($package['price'])));
                                                                });
                                                            } catch (JsonException) {
                                                                $software['package'] = [];
                                                            }
                                                        @endphp

                                                        @if(!empty($software['package']))
                                                            <div class="plan-package-area-wrapper">
                                                                <div class="plan-package-area-section">
                                                                    @foreach($software['package'] as $package)
                                                                        <div class="plan-package-area-legends">
                                                                            <div class="plan-package-legend">
                                                                                <div class="plan-package-name">{{ $package['name'] }}</div>
                                                                                <div class="plan-package-price">
                                                                                    ${{ $package['price'] }}
                                                                                    <span
                                                                                        class="plan-package-price-unitby">{{ config('global.SoftwarePriceBy', [])[$package['units']] }}</span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @endif
                                                @else
                                                    <div class="product-free-trial-wrapper">N/A</div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                @php $bg++; @endphp
                                <div class="product-price-container comparison-product-row bg{{$bg}}">
                                    <div class="comparison-product-head">
                                        <div class="comparison-field-label">Payment Frequency
                                            <div class="summary-chevron-container">
                                                <svg class="summary-chevron" viewBox="0 0 100 100">
                                                    <g class="summary-chevron-lines">
                                                        <path class="summary-chevron-line summary-chevron-line-left"
                                                              d="M10 50h40"></path>
                                                        <path class="summary-chevron-line summary-chevron-line-right"
                                                              d="M90 50H50"></path>
                                                    </g>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                    @foreach($softwares as $software)
                                        <div class="comparison-product-column">
                                            <div class="product-price-wrapper">
                                                <label class="product-title">{{ $software->name }}</label>
                                                @if(!empty($software['Pricing Model']))
                                                    @php
                                                        $pricing_model = '';
                                                    @endphp
                                                    @foreach($software['Pricing Model'] as $pm_key => $pm)
                                                        @if($pm_key > 0)
                                                            @php
                                                                $pricing_model .= ", ";
                                                                $pricing_model .= $pm;
                                                            @endphp
                                                        @endif
                                                    @endforeach
                                                    <div class="payment-frequency-section">
                                                        @foreach ($software['Pricing Model'] as $pm)
                                                            <div class="title">{{ $pm }}</div>
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <div class="product-free-trial-wrapper">
                                                    {{ "N/A" }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="features-container comparison-product-details">
                                <h2 class="container-h2 features-container-h2">{{ $softwareCategory->name }} Features</h2>
                                <div class="comparison-product-details-header"><h2 class="container-h2">{{ $softwareCategory->name }} Features</h2>
                                    <div class="summary-chevron-container">
                                        <svg class="summary-chevron" viewBox="0 0 100 100">
                                            <g class="summary-chevron-lines">
                                                <path class="summary-chevron-line summary-chevron-line-left"
                                                      d="M10 50h40"></path>
                                                <path class="summary-chevron-line summary-chevron-line-right"
                                                      d="M90 50H50"></path>
                                            </g>
                                        </svg>
                                    </div>
                                </div>
                                <div class="comparison-product-details-container ">
                                    <div class="list-features-labels">
                                        @php $bg=1; @endphp
                                        @foreach($softwareCategory->features as $feature)
                                            <div class="product-feature-label-wrapper bg{{$bg}}">
                                                <div class="custom_tooltip" data-content="<i>{{ $feature }}</i>"
                                                     data-container="body">
                                                    <div class="feature-title">{{ $feature }}</div>
                                                </div>
                                            </div>
                                            @php $bg++; @endphp
                                        @endforeach
                                    </div>

                                    @foreach($softwares as $software)
                                        <div class="list-features-by-product ">
                                            <label class="product-title">{{ $software->name }}</label>
                                            @php $bg=1; @endphp
                                            @foreach($softwareCategory->features as $feature)
                                                @if(isset($software->categories[array_search($softwareCategory->slug, array_column($software->categories, 'type'))]['options']) && in_array($feature, $software->categories[array_search($softwareCategory->slug, array_column($software->categories, 'type'))]['options']))
                                                    <div class="product-feature-wrapper bg{{$bg}}">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                                             class="feature-exist">
                                                            <path
                                                                d="M11 0c6.075 0 11 4.925 11 11s-4.925 11-11 11S0 17.075 0 11 4.925 0 11 0zm5.974 7.015a1.01 1.01 0 0 0-1.43-.019h0l-6.17 6.008-2.78-2.78-.037-.035a1.01 1.01 0 0 0-1.394.035 1.01 1.01 0 0 0 0 1.43h0l3.397 3.397.037.035a1.01 1.01 0 0 0 .768.257 1.01 1.01 0 0 0 .795-.283h0l6.795-6.616.035-.036a1.01 1.01 0 0 0-.016-1.394z"
                                                                fill="#24D790"/>
                                                        </svg>
                                                        <div class="feature-title">{{ $feature }}</div>
                                                    </div>
                                                @else
                                                    <div class="product-feature-wrapper bg{{$bg}}">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                                             fill-rule="evenodd" opacity=".5" class="feature-no-exist">
                                                            <g fill="#7f8ba5" fill-rule="nonzero">
                                                                <path
                                                                    d="M11 0c6.075 0 11 4.925 11 11s-4.925 11-11 11S0 17.075 0 11 4.925 0 11 0zM8.574 6.665c-.357-.365-.925-.397-1.319-.092l-.095.084-.078.088a1.02 1.02 0 0 0 .07 1.343l2.6 2.663-2.681 2.623c-.365.357-.397.925-.092 1.319l.084.095.088.078a1.02 1.02 0 0 0 1.343-.07l2.666-2.603 2.643 2.705a1.01 1.01 0 0 0 1.394-.016l.075-.081a1.01 1.01 0 0 0-.056-1.349l-2.611-2.669 2.7-2.637a1.01 1.01 0 0 0-.016-1.394l-.081-.075a1.01 1.01 0 0 0-1.349.056l-2.666 2.608z"/>
                                                            </g>
                                                        </svg>
                                                        <div class="feature-title">{{ $feature }}</div>
                                                    </div>
                                                @endif
                                                @php $bg++; @endphp
                                            @endforeach
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="other-info-container comparison-product-details">
                                <h2 class="container-h2">Other Information</h2>
                                @php $bg=1; @endphp
                                @foreach($coreFeatures as $feature)
                                    <div
                                        class="{{ strtolower(str_replace(" ", "-", $feature->name)) }}-info-wrapper comparison-product-row bg{{$bg}}">
                                        <div class="comparison-product-head">
                                            <div class="comparison-field-label">{{ $feature->name }}
                                                <div class="summary-chevron-container">
                                                    <svg class="summary-chevron" viewBox="0 0 100 100">
                                                        <g class="summary-chevron-lines">
                                                            <path class="summary-chevron-line summary-chevron-line-left"
                                                                  d="M10 50h40"></path>
                                                            <path class="summary-chevron-line summary-chevron-line-right"
                                                                  d="M90 50H50"></path>
                                                        </g>
                                                    </svg>
                                                </div>
                                            </div>
                                        </div>
                                        @foreach($softwares as $software)
                                            <div class="comparison-product-column">
                                                <div
                                                    class="product-{{ strtolower(str_replace(" ", "-", $feature->name)) }}-wrapper">
                                                    <label class="product-title">{{ $software->name }}</label>
                                                    <div
                                                        class="product-{{ strtolower(str_replace(" ", "-", $feature->name)) }}-wrapper">
                                                        @if(is_array($software[$feature->name]))
                                                            {{ implode(", ", $software[$feature->name]) }}
                                                        @else
                                                            {{ $software[$feature->name] }}
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    @php $bg++; @endphp
                                @endforeach
                            </div>
                            @php
                             $isIntegrationExist = false;
                            @endphp
                            @foreach($softwares as $software)
                                @if(!empty($software['integrate_software']))
                                    @php
                                        $isIntegrationExist = true;
                                        break;
                                    @endphp
                                @endif
                            @endforeach

                            @if($isIntegrationExist === true)
                                <div class="integration-wrap-container">
                                    <h2 class="container-h2">Integrations</h2>
                                    <div class="product-integration-container comparison-product-row">
                                        <div class="comparison-product-head">
                                            <div class="comparison-field-label">Integrations with
                                                <div class="summary-chevron-container">
                                                    <svg class="summary-chevron" viewBox="0 0 100 100">
                                                        <g class="summary-chevron-lines">
                                                            <path class="summary-chevron-line summary-chevron-line-left"
                                                                  d="M10 50h40"></path>
                                                            <path class="summary-chevron-line summary-chevron-line-right"
                                                                  d="M90 50H50"></path>
                                                        </g>
                                                    </svg>
                                                </div>
                                            </div>
                                        </div>
                                        @foreach($softwares as $software)
                                            <div class="comparison-product-column">
                                                <label class="product-title">{{ $software->name }}</label>
                                                @if(!empty($software['integrate_software']))
                                                    <ul class="core-feature-list">
                                                        @foreach($software['integrate_software'] as $integrateSoftware)
                                                            <li class="list-arrow">{{ $integrateSoftware }}</li>
                                                        @endforeach
                                                    </ul>
                                                @else
                                                    <div class="review-other-rating-wrap">
                                                        <div class="no-other-rating">N/A</div>
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                        </div>
                        @if(count($softwares) < 3)
                        <div class="product-alternative-wrap">
                            <p>Compare more software listed in this category to gain clearer insights into their features and capabilities.</p>
                            @if(isset($recommendedSoftwares) && !$recommendedSoftwares->isEmpty())
                                <div class="alternative-list">
                                @foreach($recommendedSoftwares as $software)
                                    <a class="searched-software" href="{{ $software->url }}">
                                        <div class="product-wrapper">
                                            <div class="product-logo">
                                                <img data-src="{{ $software->logo }}" class="lazy"
                                                     alt="{{ $software->name }}" width="100%" height="100%">
                                            </div>
                                            <div class="product-information">
                                                <h3 class="product-title custom_tooltip"
                                                    data-content="<i>{{ $software->name }}</i>"
                                                    data-container="body">{{ $software->name }}</h3>
                                                <div class="product-review-wrapper">
                                                    <div class="review-rating">{{ number_format($software->average, 1, '.', '') }}</div>
                                                    <div class="star-container small-star">
                                                        <span class="profile-star"></span>
                                                        <span class="fstar" style="width:{{ ($software->average * 100) / 5 }}%"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                                </div>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        @if(!$popularComparisons->isEmpty())
            <section class="popular-comparison-list-wrapper fbg1">
                <div class="container">
                    <div class="popular-comparison-list-container">
                        <h2>Popular Comparisons</h2>
                        <p>In this era of cyber-physical systems, financial leaders have understood the importance of a well-defined accounting management system that helps organizations to identify, develop and execute opportunities for financial growth. Traditional accounting systems have become obsolete in this period, where there is an explosion in data.</p>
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
                                                        <img property="image" alt="{{ $software->name }}"
                                                             data-src="{{ asset_url('software/general/' . $software->logo ?? "software.png", true ) }}"
                                                             class="lazy" width="100%" height="100%">
                                                    </div>
                                                    <div class="product-information">
                                                        <div class="product-title custom_tooltip"
                                                             data-content="<i>{{ $software->name }}</i>"
                                                             data-container="body">
                                                            <span>{{ $software->name }}</span>
                                                        </div>
                                                        <div class="product-review-wrapper">
                                                            @php
                                                                $softwareAverage = number_format($software->average, 1, '.', '');
                                                            @endphp
                                                            <div class="firm-rating">
                                                                <span class="rating-star-container-base"><span class="rating-star-container" style="width:{{ ($softwareAverage*100)/5 }}%"></span></span>
                                                                <span class="review-rating">{{ number_format($software->average, 1, '.', '') }}</span>
                                                                <span class="bar"></span>
                                                                <span class="review-count">{{ $software->total_reviews . " " . \Illuminate\Support\Str::plural('Review', $software->total_reviews) }}</span>
                                                            </div>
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

{{--@section('css')--}}
{{--    <link rel="stylesheet" href="{{ url('static/css/listing.css') }}?v={{filemtime('static/css/listing.css')}}">--}}
{{--@endsection--}}

@section('js')
    @if(count($softwares) < 3)
        <script type="text/javascript" src="{{ asset_url('static/js/compare-search.js') }}"></script>
    @endif

    <script type="text/javascript">
        $('.show_full_summary').on('click', function () {
            $(this).parent().find('.short_summary').toggle();
            $(this).parent().find('.full_summary').toggle();
            $(this).remove();
        });

        $('.comparison-product-head').on('click', function () {
            if ($(window).width() <= 1024) {
                $(this).parents('.comparison-product-row').toggleClass('open');
            }
        });

        $('.features-container .comparison-product-details-header').on('click', function () {
            if ($(window).width() <= 1024) {
                $(this).parents('.features-container').toggleClass('open');
            }
        });

        @if(count($softwares) < 3)
        $('.search-box-container').search({
            apiSettings: {
                method: 'post',
                base: '{{ url('/compare-search/' . $softwareCategory->slug.'') }}/',
                url: '{query}',
                data: {
                    '_token': '{{ csrf_token() }}',
                    'exceptSoftware': '{{ implode(",", $softwares->pluck('slug')->toArray()) }}'
                }
            }
        });
        @endif
    </script>
@endsection

