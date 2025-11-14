@section('serviceFooter')

    @php
        $isBuyersGuide = $isFaqs =  false;
        $footerBG = 1;
        $faqCol1 = $faqCol2 = 0;

        if (!empty($menu['description']) && (isset($listingType) && $listingType !== 'industryListing'))
            $isBuyersGuide = true;
        elseif((!empty($menu['question'])) && (!empty($menu['answer']))){
            $buyersQuestions = json_decode($menu['question'], false, 512, JSON_THROW_ON_ERROR);
            $buyersAnswers = json_decode($menu['answer'], false, 512, JSON_THROW_ON_ERROR);
            if(($menu['category_id'] === 3 && $menu['is_parent'] ===1 ) || ($menu['category_id'] === 1 && $menu['is_parent'] ===1))
            {
                $buyersQuestions = $buyersAnswers = [];
            }
            if(!empty($buyersQuestions) && !empty($buyersAnswers))
                $isBuyersGuide = true;
        }
        if(!empty($menu['faq_question']) && !empty($menu['faq_answer'])){
            $faqQuestions = json_decode($menu['faq_question'], false, 512, JSON_THROW_ON_ERROR);
            $faqAnswers = json_decode($menu['faq_answer'], false, 512, JSON_THROW_ON_ERROR);
            if(!empty($faqQuestions) && !empty($faqAnswers))
                $isFaqs = true;
        }
    @endphp

    @if(!empty( $menu['description'] ) && (isset($listingType) && $listingType !== 'industryListing'))
        <section class="buyers-guide-wrapper {{ $footerBG }}">
            <div class="container">
                <div class="nofollow buyers-guide-container">
                    <div class="buyers-guide-scope no-border">
                        <div class="buyers-guide-answer">{!! $menu['description'] !!}</div>
                    </div>
                </div>
            </div>
        </section>
        @php
            $footerBG++;
        @endphp
    @elseif($isBuyersGuide === true)
        <section id="buyers-guide" class="buyers-guide-wrapper fbg{{$footerBG}}">
            <div class="container">
                <div class="footer-frame">
                    <h2>Buyer’s Guide</h2>
                    <div class="nofollow buyers-guide-container">
                        <aside class="table-of-contents">
                            <ul>
                                @foreach($buyersQuestions as $key => $question)
                                    <li class="{{$key === 0 ? "active" : ''}}"><a  href="#bgtopic{{$key}}">{{ $question }}</a></li>
                                @endforeach
                            </ul>
                        </aside>
                        <div class="buyers-guide">
                            @foreach($buyersQuestions as $key => $question)
                                <div id="bgtopic{{$key}}" class="buyers-guide-scope">
                                    <h3 class="buyers-guide-question">{{ $question }}</h3>
                                    <div class="buyers-guide-answer nofollow">
                                        <div>{!! clean_html($buyersAnswers[$key],false) !!}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @php
            $footerBG++;
        @endphp
    @endif

    @if($isFaqs === true)
        <section id="faqs" class="faqs-wrapper fbg{{$footerBG}}">
            <div class="container">
                <div class="footer-frame">
                    <h2>Frequently Asked Questions</h2>
                    <div class="nofollow faqs-container">
                        <div class="faq-questions-group">
                            @foreach( $faqQuestions as $key => $question )
                                <div class="faq-question">
                                    <details class="faq-expandable-details" {{ ($loop->first) ? 'open' : '' }}>
                                        <summary class="pointer">
                                            <div class="faq-questions-header">
                                                <h3 class="faq-questions-title">{{ $question }}</h3>
                                                <div class="faq-chevron-container">
                                                    <svg class="faq-chevron" viewBox="0 0 100 100">
                                                        <g class="faq-chevron-lines">
                                                            <path class="faq-chevron-line faq-chevron-line-left"
                                                                  d="M10 50h40"></path>
                                                            <path class="faq-chevron-line faq-chevron-line-right"
                                                                  d="M90 50H50"></path>
                                                        </g>
                                                    </svg>
                                                </div>
                                            </div>
                                        </summary>
                                        <div class="faq-questions-description">
                                            <div class="faq-answer">{!! clean_html($faqAnswers[$key],false) !!}</div>
                                        </div>
                                    </details>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <script type="application/ld+json">
            @php
                $faqArray = [];
                $combinedFaqs = collect($faqQuestions)->zip($faqAnswers);
                foreach ($combinedFaqs as $faq) {
                    $answer = preg_replace('/<li>(.*?)<\/li>/i', "$1, ", $faq[1]);
                    $faqArray[] = [
                        "@type" => "Question",
                        "name" => $faq[0],
                        "acceptedAnswer" => [
                            "@type" => "Answer",
                            "text" => strip_tags($answer)
                        ]
                    ];
                }
                $jsonLd = [
                    "@context" => "https://schema.org",
                    "@type" => "FAQPage",
                    "mainEntity" => $faqArray
                ];
            @endphp
            {!! json_encode($jsonLd, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) !!}
        </script>
        @php
            $footerBG++;
        @endphp
    @endif

    @if( !empty( $relatedCategories ) || !empty( $relatedLocations ) || !empty( $relatedIndustries ) )
        <section class="related-services-wrapper fbg{{$footerBG}}">
            <div class="container">
                @if(!empty( $relatedCategories ))
                    <div class="footer-frame">
                        <h2>Find a Related Service Providers</h2>
                        <div class="related-services-list-container">
                            <div class="related-services-list">
                                @foreach($relatedCategories as $relatedCategory)
                                    <div class="related-service">
                                        <a href="{{ $relatedCategory['url'] }}">{{ $relatedCategory['heading_text'] }}</a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                @if(!empty( $relatedLocations ))
                    <div class="footer-frame">
                        <h2>Find a Related Service Providers in Popular Locations</h2>
                        <div class="related-services-list-container">
                            <div class="related-services-list">
                                @foreach($relatedLocations as $relatedLocation)
                                    <div class="related-service">
                                        <a href="{{ $relatedLocation['url'] }}">{{ $relatedLocation['heading_text'] }}</a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                @if(!empty( $relatedIndustries ))
                    <div class="footer-frame">
                        <h2>Specialized Service Providers</h2>
                        <div class="related-services-list-container">
                            <div class="related-services-list">
                                @foreach($relatedIndustries as $relatedIndustry)
                                    <div class="related-service">
                                        <a href="{{ $relatedIndustry['url'] }}">{{ $relatedIndustry['heading_text'] }}</a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </section>
        @php
            $footerBG++;
        @endphp
    @endif

    @if(!empty($insights))
        <section id="insights" class="insights-wrapper fbg{{$footerBG}}">
            <div class="container">
                <section class="insights-segment" aria-labelledby="insights-heading" role="group">
                <div class="insights-wrapper-header">
                    <h2>Trending insights from Goodfirms</h2>
                    <p>Valuable insights from top experts accelerate decision-making.</p>
                </div>
                <div class="latest-articles-list">
                    @foreach($insights as $blog)
                        <div class="latest-article-wrapper">
                            <a class="article-banner"  href="{{ (!empty($blog->softwareCategory)) ? route('blog.view.software', ['categorySlug' => $blog->softwareCategory->slug, 'slug' => $blog->slug]) :  route('blog.view', ['slug' => $blog->slug]) }}">
                                <img alt="{{ $blog->title }}"
                                     data-src="{{ asset_url('blog/' . $blog->picture, true) }}"
                                     class="lazy" src=""
                                     width="100%" height="100%" />
                            </a>
                            <div class="article-information">
                                <div class="resource-tags">
                                    @if(!empty($blog->category))
                                        <span class="tag">{{ $blog->category->name }}</span>
                                    @endif
                                </div>
                                <h3 class="article-title">
                                    <a href="{{ (!empty($blog->softwareCategory)) ? route('blog.view.software', ['categorySlug' => $blog->softwareCategory->slug, 'slug' => $blog->slug]) :  route('blog.view', ['slug' => $blog->slug]) }}">{{ $blog->title }}</a>
                                </h3>
                                <div class="article-short-description">
                                    <p>
                                        {!! $blog->meta_description !!}
                                    </p>
                                </div>
                                <div class="updated-on">Updated on : {{ date('F d, Y', strtotime($blog->modified_blog)) }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <a href="{{ route('blog') }}" class="view-all-services link-button">Read All Research Articles</a>
                </section>
            </div>
        </section>
    @endif

@endsection
