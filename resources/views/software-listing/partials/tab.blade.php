@section('softwareTab')
    <section id="listTab">
        @php
            $isBuyersGuide = $isFaqs =  false;
            if((!empty($softwareCategory->question)) && (!empty($softwareCategory->answer))){
                $buyersQuestions = json_decode($softwareCategory->question, false, 512, JSON_THROW_ON_ERROR);
                $buyersAnswers = json_decode($softwareCategory->answer, false, 512, JSON_THROW_ON_ERROR);
                if(!empty($buyersQuestions) && !empty($buyersAnswers))
                    $isBuyersGuide = true;
            }
            if(!empty($softwareCategory->faq_question) && !empty($softwareCategory->faq_answer)){
                $faqQuestions = json_decode($softwareCategory->faq_question, false, 512, JSON_THROW_ON_ERROR);
                $faqAnswers = json_decode($softwareCategory->faq_answer, false, 512, JSON_THROW_ON_ERROR);
                if(!empty($faqQuestions) && !empty($faqAnswers))
                    $isFaqs = true;
            }
        @endphp
        <div class="container">
            <ul class="nav nav-tabs">
                <li class="firms-tab active">
                    <a href="#firms">All Software</a>
                </li>
                @if($isBuyersGuide === true)
                <li class="buyers-guide-tab">
                    <a href="#buyers-guide">Buyers Guide</a>
                </li>
                @endif
                @if($isFaqs === true)
                <li class="faqs-tab">
                    <a href="#faqs">FAQs</a>
                </li>
                @endif
                <li class="insights-tab">
                    <a href="#insights">Insights</a>
                </li>
            </ul>
        </div>
    </section>
@endsection
