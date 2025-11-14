<?php
/**
 * @var \App\Models\SoftwareCategory $softwareCategory
 * @var \App\Models\Software[] $softwares
 * @var \App\Models\SoftwareCategory[] $relatedCategories
 */
?>
@section('softwareFooter')

    @php
        $buyersQuestions = $buyersAnswers = $faqQuestions = $faqAnswers = [];
        $isBuyersGuide = $isFaqs = false;
        $footerBG = 1;
        $faqCol1 = $faqCol2 = 0;

        if((!empty($softwareCategory->question)) && (!empty($softwareCategory->answer)))
        {
            $buyersQuestions = json_decode($softwareCategory->question, false, 512, JSON_THROW_ON_ERROR);
            $buyersAnswers = json_decode($softwareCategory->answer, false, 512, JSON_THROW_ON_ERROR);
             if(!empty($buyersQuestions) && !empty($buyersAnswers))
                 $isBuyersGuide = true;
        }

        if(!empty($softwareCategory->faq_question) && !empty($softwareCategory->faq_answer))
        {
            $faqQuestions = json_decode($softwareCategory->faq_question, false, 512, JSON_THROW_ON_ERROR);
            $faqAnswers = json_decode($softwareCategory->faq_answer, false, 512, JSON_THROW_ON_ERROR);
            if(!empty($faqQuestions) && !empty($faqAnswers))
                $isFaqs = true;
        }
    @endphp

    @if($isBuyersGuide === true)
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
                                    <div id="bgtopic{{$key}}" class="buyers-guide-scope" itemscope itemtype="https://schema.org/Question">
                                        <h3 class="buyers-guide-question" itemprop="name">{{ $question }}</h3>
                                        <div class="buyers-guide-answer nofollow" itemprop="acceptedAnswer" itemscope
                                             itemtype="https://schema.org/Answer">
                                            <div itemprop="text">{!! clean_html($buyersAnswers[$key],false) !!}</div>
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
                            <div class="faq-questions-group" itemscope="" itemtype="https://schema.org/FAQPage">
                                @foreach($faqQuestions as $key => $question)
                                    <div class="faq-question" itemprop="mainEntity" itemscope=""
                                         itemtype="https://schema.org/Question">
                                        <details class="faq-expandable-details" {{ ($loop->first) ? 'open' : '' }}>
                                            <summary class="pointer faq-questions-header">
                                                <div class="faq-questions-header">
                                                    <h3 class="faq-questions-title" itemprop="name">{{ $question }}</h3>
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
                                            <div class="faq-questions-description" itemprop="acceptedAnswer" itemscope=""
                                                 itemtype="https://schema.org/Answer">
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
            @php
                $footerBG++;
            @endphp
        @endif

    @if(isset($relatedCategories))
        <section class="related-services-wrapper fbg{{$footerBG}}">
            <div class="container">
                <div class="footer-frame">
                    <h2>Related Categories</h2>
                    <div class="related-services-list-container">
                        <div class="related-services-list">
                            @php $collectionPages=array() @endphp
                            @foreach($relatedCategories as $relatedCategory )
                                @php $collectionPages[] =  url($relatedCategory->slug) @endphp
                                <div class="related-service"><a href="{{ url($relatedCategory->slug) }}/">{{ $relatedCategory->name }}</a></div>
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
                                        @if(!empty($blog->softwareCategory))
                                            <span class="tag">{{ $blog->softwareCategory->name }}</span>
                                        @endif
                                    </div>
                                    <h3 class="article-title">
                                        <a href="{{ (!empty($blog->softwareCategory)) ? route('blog.view.software', ['categorySlug' => $blog->softwareCategory->slug, 'slug' => $blog->slug]) :  route('blog.view', ['slug' => $blog->slug]) }}">{{ $blog->title }}</a>
                                    </h3>
                                    <div class="article-short-description">
                                        <p>
                                            {!! !empty($blog->listing_short_description)?$blog->listing_short_description:$blog->listing_description !!} ... <a href="{{ (!empty($blog->softwareCategory)) ? route('blog.view.software', ['categorySlug' => $blog->softwareCategory->slug, 'slug' => $blog->slug]) :  route('blog.view', ['slug' => $blog->slug]) }}">Read research article</a>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <a href="{{ route('blog') }}" class="view-all-services link-button">Read all research articles</a>
                </section>
            </div>
        </section>
    @endif

@endsection
