@section('serviceFooter')

    <?php
    $isRelatedService = (!empty($relatedCategories) || !empty($relatedLocations) || !empty($relatedIndustries));
    $isBuyersGuide = $isFaqs = false;

    if (!empty($menu['description']) && (isset($listingType) && $listingType !== 'industryListing'))
        $isBuyersGuide = true;
    elseif ((!empty($menu['question']) && !empty($menu['answer']))) {

        try {
            $questions = json_decode($menu['question'], false, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            $questions = [];
        }

        try {
            $answers = json_decode($menu['answer'], false, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            $answers = [];
        }

        if($menu['category_id'] === 1 && $menu['is_parent'] ===1)
        {
            $questions = $answers = [];
        }

        $isBuyersGuide = (!empty($questions) && !empty($answers));
    }

    if (!empty($menu['faq_question']) && !empty($menu['faq_answer'])) {

        try {
            $faqQuestions = json_decode($menu['faq_question'], false, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            $faqQuestions = [];
        }

        try {
            $faqAnswers = json_decode($menu['faq_answer'], false, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            $faqAnswers = [];
        }

        $isFaqs = (!empty($faqQuestions) && !empty($faqAnswers));
    }

    if ($isRelatedService && $isBuyersGuide && $isFaqs) {

        $buyersGuideClass = $relatedServiceClass = 'system-bg';
        $faqClass = 'system-white-bg';

    } else if ($isBuyersGuide && ($isRelatedService || $isFaqs)) {

        $buyersGuideClass = 'system-bg';
        $relatedServiceClass = $faqClass = 'system-white-bg';

    } else if ($isRelatedService && $isFaqs) {

        $faqClass = 'system-bg';
        $relatedServiceClass = 'system-white-bg';

    } else if ($isRelatedService || $isBuyersGuide || $isFaqs)
        $relatedServiceClass = $buyersGuideClass = $faqClass = 'system-bg';
    ?>



    @if(!empty( $menu['description'] ) && (isset($listingType) && $listingType !== 'industryListing'))
        <section class="buyers-guide-wrapper {{ $buyersGuideClass }}">
            <div class="container">
                <div class="nofollow buyers-guide-container">
                    <div class="buyers-guide-scope no-border">
                        <div class="buyers-guide-answer">{!! $menu['description'] !!}</div>
                    </div>
                </div>
            </div>
        </section>
    @elseif((!empty($menu['question']) && !empty($menu['answer'])))

        @if(!empty($questions) && !empty($answers))
            <section class="buyers-guide-wrapper {{ $buyersGuideClass }}">
                <div class="container">
                    <div class="buyers-guide-container">
                        <div class="nofollow buyers-guide">
                            @foreach($answers as $key => $answer)
                                <div class="buyers-guide-scope" itemscope itemtype="https://schema.org/Question">
                                    <h3 class="buyers-guide-question" itemprop="name">{!! $questions[$key] !!}</h3>
                                    <div class="buyers-guide-answer" itemprop="acceptedAnswer" itemscope
                                         itemtype="https://schema.org/Answer">
                                        <div itemprop="text">{!! clean_html($answer,false) !!}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif
    @endif

    @if(!empty($menu['faq_question']) && !empty($menu['faq_answer']))

        @if(!empty( $faqQuestions ) && !empty( $faqAnswers ) )
            <section class="faqs-wrapper {{ $faqClass }}">
                <div class="container">
                    <div class="faqs-container">
                        <h2>Frequently Asked Questions</h2>
                        <div class="nofollow faq-questions-group" itemscope="" itemtype="https://schema.org/FAQPage">

                            @php($counter = 0)

                            @foreach( $faqQuestions as $key => $question )
                                <div class="faq-question" itemprop="mainEntity" itemscope=""
                                     itemtype="https://schema.org/Question">
                                    <details class="faq-expandable-details" {{ ( $counter === 0 ) ? 'open' : '' }}>
                                        <summary class="faq-questions-header pointer">
                                            <h3 class="faq-questions-title" itemprop="name">{!! $question !!}</h3>
                                            <span class="faq-chevron-container">
                                                <svg class="faq-chevron" viewBox="0 0 100 100">
                                                    <g class="faq-chevron-lines">
                                                        <path class="faq-chevron-line faq-chevron-line-left" d="M10 50h40"></path>
                                                        <path class="faq-chevron-line faq-chevron-line-right" d="M90 50H50"></path>
                                                    </g>
                                                </svg>
                                            </span>
                                        </summary>
                                        <div class="faq-questions-description" itemprop="acceptedAnswer" itemscope=""
                                             itemtype="https://schema.org/Answer">
                                            <div itemprop="text">{!! clean_html($faqAnswers[ $key ]) !!}</div>
                                        </div>
                                    </details>
                                </div>
                                @php(++$counter)
                            @endforeach

                        </div>
                    </div>
                </div>
            </section>
        @endif
    @endif

    @if( !empty( $relatedCategories ) || !empty( $relatedLocations ) || !empty( $relatedIndustries ) )
        <section class="related-services-wrapper {{ $relatedServiceClass }}">
            <div class="container">

                @if(!empty( $relatedCategories ))
                    <div class="related-services-list-container">
                        <h2>Find a Related Service Providers</h2>
                        <div class="related-services-list">
                            @foreach($relatedCategories as $relatedCategory)
                                <div class="related-service">
                                    <a href="{{ $relatedCategory['url'] }}">{{ $relatedCategory['heading_text'] }}</a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if(!empty( $relatedLocations ))
                    <div class="related-services-list-container">
                        <h2>Find a Related Service Providers in Popular Locations</h2>
                        <div class="related-services-list">
                            @foreach($relatedLocations as $relatedLocation)
                                <div class="related-service">
                                    <a href="{{ $relatedLocation['url'] }}">{{ $relatedLocation['heading_text'] }}</a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if(!empty( $relatedIndustries ))
                    <div class="related-services-list-container">
                        <h2>Specialized Service Providers</h2>
                        <div class="related-services-list">
                            @foreach($relatedIndustries as $relatedIndustry)
                                <div class="related-service">
                                    <a href="{{ $relatedIndustry['url'] }}">{{ $relatedIndustry['heading_text'] }}</a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </section>
    @endif

@endsection
