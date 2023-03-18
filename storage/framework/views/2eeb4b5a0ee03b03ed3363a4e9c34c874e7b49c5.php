<?php $__env->startSection('serviceFooter'); ?>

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

            $relatedServiceClass = $faqClass = 'system-bg';
            $buyersGuideClass = 'system-white-bg';

        } else if($isRelatedService && ($isBuyersGuide || $isFaqs)) {

            $relatedServiceClass = 'system-bg';
            $buyersGuideClass = $faqClass = 'system-white-bg';

        } else if($isBuyersGuide && $isFaqs) {

            $buyersGuideClass = 'system-bg';
            $faqClass = 'system-white-bg';

        } else if($isRelatedService || $isBuyersGuide || $isFaqs)
            $relatedServiceClass = $buyersGuideClass = $faqClass = 'system-bg';
    ?>

    <?php if( isset( $relatedCategories ) && !empty( $relatedCategories ) ): ?>
        <section class="related-services-wrapper <?php echo e($relatedServiceClass); ?>">
            <div class="container">
                <div class="related-services-list-container">
                    <h2>Related Services</h2>
                    <div class="related-services-list">
                        <?php $__currentLoopData = $relatedCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $relatedCategory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="related-service">
                                <a href="<?php echo e($relatedCategory['url']); ?>" class=""><?php echo e($relatedCategory['heading_text']); ?></a>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php if(isset($menu['description']) && !empty( $menu['description'] )): ?>
        <section class="buyers-guide-wrapper <?php echo e($buyersGuideClass); ?>">
            <div class="container">
                <div class="buyers-guide-container">
                    <div class="buyers-guide-scope">
                        <div class="buyers-guide-answer"><?php echo $menu['description']; ?></div>
                    </div>
                </div>
            </div>
        </section>
    <?php elseif((isset($menu['question']) && isset($menu['answer'])) && (!empty($menu['question']) && !empty($menu['answer']))): ?>

        <?php if(!empty($questions) && !empty($answers)): ?>
            <section class="buyers-guide-wrapper <?php echo e($buyersGuideClass); ?>">
                <div class="container">
                    <div class="buyers-guide-container">
                        <div class="buyers-guide">
                            <?php $__currentLoopData = $answers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $answer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="buyers-guide-scope">
                                    <h3 class="buyers-guide-question"><?php echo $questions[$key]; ?></h3>
                                    <div class="buyers-guide-answer"><?php echo $answer; ?></div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
            </section>
        <?php endif; ?>
    <?php endif; ?>

    <?php if((isset($menu['faq_question']) && !empty($menu['faq_question']))  && (isset($menu['faq_answer']) && !empty($menu['faq_answer']))): ?>

        <?php if(!empty( $faqQuestions ) && !empty( $faqAnswers ) ): ?>
            <section class="faqs-wrapper <?php echo e($faqClass); ?>">
                <div class="container">
                    <div class="faqs-container">
                        <h2>Frequently Asked Questions</h2>
                        <div class="faq-questions-group" itemscope="" itemtype="http://schema.org/FAQPage">

                            <?php ($counter = 0); ?>

                            <?php $__currentLoopData = $faqQuestions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $question): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="faq-question" itemprop="mainEntity" itemscope="" itemtype="http://schema.org/Question">
                                    <details class="faq-expandable-details" <?php echo e(( $counter == 0 ) ? 'open' : ''); ?>>
                                        <summary class="pointer">
                                            <div class="faq-questions-header">
                                                <span class="faq-questions-title" itemprop="name"><?php echo $question; ?></span>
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
                                            <div itemprop="text"><?php echo $faqAnswers[ $key ]; ?></div>
                                        </div>
                                    </details>
                                </div>
                                <?php ($counter = $counter + 1); ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </div>
                    </div>
                </div>
            </section>
        <?php endif; ?>
    <?php endif; ?>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/service-listing/footer.blade.php ENDPATH**/ ?>