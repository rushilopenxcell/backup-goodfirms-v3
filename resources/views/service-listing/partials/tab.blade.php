@section('serviceTab')
    <section id="listTab">
        @php
            $isBuyersGuide = $isFaqs =  false;
            if((!empty($menu['question'])) && (!empty($menu['answer']))){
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
        <div class="container">
            <ul class="nav nav-tabs">
                <li class="firms-tab active">
                    <a href="#firms">All Companies</a>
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
            @if(!empty($menu->tab_url))
                <div class="listing-tabs">
                    <a href="{{ url($menu->tab_url) }}">Leaders Matrix</a>
                </div>
            @else
                @if(isset($listingType) && $listingType === 'oldListing')
                    @include('service-listing.partials.tab.old-tab')
                    @yield('tab')
                @elseif(isset($listingType) && $listingType === 'seoListing')
                    @include('service-listing.partials.tab.seo-tab')
                    @yield('tab')
                @elseif(isset($listingType) && $listingType === 'industryListing')
                @else
                    @include('service-listing.partials.tab.old-tab')
                    @yield('tab')
                @endif
            @endif
        </div>
    </section>
@endsection
