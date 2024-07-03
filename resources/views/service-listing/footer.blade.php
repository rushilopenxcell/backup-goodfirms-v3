@section('serviceFooter')

    <?php
        $isRelatedService = ( isset( $relatedCategories ) && !empty( $relatedCategories ) );
        $isBuyersGuide = $isFaqs = false;

        if(isset($menu['description']) && !empty( $menu['description'] ))
            $isBuyersGuide = true;
        elseif((isset($menu['question']) && isset($menu['answer'])) && (!empty($menu['question']) && !empty($menu['answer']))) {

            $questions = json_decode($menu['question']);
            $answers = json_decode($menu['answer']);
            $isBuyersGuide = (!empty($questions) && !empty($answers));
        }

        if((isset($menu['faq_question']) && !empty($menu['faq_question']))  && (isset($menu['faq_answer']) && !empty($menu['faq_answer']))) {

            $faqQuestions = json_decode($menu['faq_question']);
            $faqAnswers = json_decode($menu['faq_answer']);
            $isFaqs = (!empty( $faqQuestions ) && !empty( $faqAnswers ) );
        }

        if($isRelatedService && $isBuyersGuide && $isFaqs) {

            $buyersGuideClass = $relatedServiceClass = 'system-bg';
            $faqClass = 'system-white-bg';

        } else if($isBuyersGuide && ( $isRelatedService || $isFaqs)) {

            $buyersGuideClass = 'system-bg';
            $relatedServiceClass = $faqClass = 'system-white-bg';

        } else if($isRelatedService && $isFaqs) {

            $faqClass = 'system-bg';
            $relatedServiceClass = 'system-white-bg';

        } else if($isRelatedService || $isBuyersGuide || $isFaqs)
            $relatedServiceClass = $buyersGuideClass = $faqClass = 'system-bg';
    ?>



    @if(isset($menu['description']) && !empty( $menu['description'] ))
        <section class="buyers-guide-wrapper {{ $buyersGuideClass }}">
            <div class="container">
                <div class="nofollow buyers-guide-container">
                    <div class="buyers-guide-scope no-border">
                        <div class="buyers-guide-answer">{!! $menu['description'] !!}</div>
                    </div>
                </div>
            </div>
        </section>
    @elseif((isset($menu['question']) && isset($menu['answer'])) && (!empty($menu['question']) && !empty($menu['answer'])))

        @if(!empty($questions) && !empty($answers))
            <section class="buyers-guide-wrapper {{ $buyersGuideClass }}">
                <div class="container">
                    <div class="buyers-guide-container">
                        <div class="nofollow buyers-guide">
                            @foreach($answers as $key => $answer)
                                <div class="buyers-guide-scope" itemscope itemtype="https://schema.org/Question">
                                    <h3 class="buyers-guide-question" itemprop="name">{!! $questions[$key] !!}</h3>
                                    <div class="buyers-guide-answer" itemprop="acceptedAnswer" itemscope itemtype="https://schema.org/Answer">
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

    @if((isset($menu['faq_question']) && !empty($menu['faq_question']))  && (isset($menu['faq_answer']) && !empty($menu['faq_answer'])))

        @if(!empty( $faqQuestions ) && !empty( $faqAnswers ) )
            <section class="faqs-wrapper {{ $faqClass }}">
                <div class="container">
                    <div class="faqs-container">
                        <h2>Frequently Asked Questions</h2>
                        <div class="nofollow faq-questions-group" itemscope="" itemtype="http://schema.org/FAQPage">

                            @php($counter = 0)

                            @foreach( $faqQuestions as $key => $question )
                                <div class="faq-question" itemprop="mainEntity" itemscope="" itemtype="http://schema.org/Question">
                                    <details class="faq-expandable-details" {{ ( $counter == 0 ) ? 'open' : '' }}>
                                        <summary class="pointer">
                                            <div class="faq-questions-header">
                                                <h3 class="faq-questions-title" itemprop="name">{!! $question !!}</h3>
                                                <div class="faq-chevron-container">
                                                    <svg class="faq-chevron" viewBox="0 0 100 100">
                                                        <g class="faq-chevron-lines">
                                                            <path class="faq-chevron-line faq-chevron-line-left" d="M10 50h40"></path>
                                                            <path class="faq-chevron-line faq-chevron-line-right" d="M90 50H50"></path>
                                                        </g>
                                                    </svg>
                                                </div>
                                            </div>
                                        </summary>
                                        <div class="faq-questions-description" itemprop="acceptedAnswer" itemscope="" itemtype="http://schema.org/Answer">
                                            <div itemprop="text">{!! clean_html($faqAnswers[ $key ]) !!}</div>
                                        </div>
                                    </details>
                                </div>
                                @php($counter = $counter + 1)
                            @endforeach

                        </div>
                    </div>
                </div>
            </section>
        @endif
    @endif

    @if( isset( $relatedCategories ) && !empty( $relatedCategories ) )
        <section class="related-services-wrapper {{ $relatedServiceClass }}">
            <div class="container">
                <div class="related-services-list-container">
                    <h2>Related Services</h2>
                    <div class="related-services-list">
                        @foreach($relatedCategories as $relatedCategory)
                            <div class="related-service">
                                <a href="{{ $relatedCategory['url'] }}">{{ $relatedCategory['heading_text'] }}</a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

@endsection
