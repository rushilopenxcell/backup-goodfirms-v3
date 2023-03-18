<?php
    /**
    * @var \App\Models\SoftwareCategory $softwareCategory
    * @var \App\Models\Software[] $softwares
    * @var \App\Models\SoftwareCategory[] $relatedCategories
    */
?>
<?php $__env->startSection('softwareFooter'); ?>

    <?php
        $buyersQuestions = $buyersAnswers = $faqQuestions = $faqAnswers = [];
        $isBuyresGuide = $isFaqs = $isRelatedCategories = false;
        $buyersBG = $faqsBG = $relatedBG = 'system-bg';
        if(!in_array($softwareCategory->slug, array('accounting-software', 'order-management-software', 'school-management-software', 'shipping-software', 'learning-management-system-software', 'construction-management-software', 'payroll-software', 'project-management-software', 'email-marketing-software', 'help-desk-software', 'document-management-software', 'live-chat-software', 'ecommerce-software', 'video-making-software', 'video-conferencing-software', 'rental-software', 'call-tracking-software', 'mind-mapping-software', 'reservation-software', 'training-software', 'appointment-scheduling-software', 'scheduling-software', 'collaboration-software', 'applicant-tracking-software', 'warehouse-management-software')))
        {
            if((isset($softwareCategory->question) && !empty($softwareCategory->question)) && (isset($softwareCategory->answer) && !empty($softwareCategory->answer)))
            {
                $buyersQuestions = json_decode($softwareCategory->question);
                $buyersAnswers = json_decode($softwareCategory->answer);
                 if(!empty($buyersQuestions) && !empty($buyersAnswers))
                     $isBuyresGuide = true;
            }
        }
        if(!in_array($softwareCategory->slug, array('shipping-software', 'learning-management-system-software', 'construction-management-software', 'payroll-software', 'project-management-software', 'email-marketing-software', 'help-desk-software', 'document-management-software', 'live-chat-software', 'ecommerce-software')))
        {
            if(isset($softwareCategory->faq_question) && !empty($softwareCategory->faq_question) && isset($softwareCategory->faq_answer) && !empty($softwareCategory->faq_answer))
            {
                $faqQuestions = json_decode($softwareCategory->faq_question);
                $faqAnswers = json_decode($softwareCategory->faq_answer);
                if(!empty($faqQuestions) && !empty($faqAnswers))
                    $isFaqs = true;
            }
        }

        if(isset($relatedCategories) && !empty($relatedCategories))
              $isRelatedCategories = true;

        if($isRelatedCategories && $isBuyresGuide && $isFaqs)
        {
            $buyersBG = 'system-bg';
            $faqsBG = 'system-white-bg';
            $relatedBG = 'system-bg';
        }
        else if($isBuyresGuide && ($isRelatedCategories || $isFaqs))
        {
            $buyersBG = 'system-bg';
            $faqsBG = $relatedBG = 'system-white-bg';
        }
        else if($isRelatedCategories && $isFaqs)
        {
            $faqsBG = 'system-bg';
            $relatedBG = 'system-white-bg';
        }
    ?>

    <?php if($isBuyresGuide == true): ?>
        <section class="buyers-guide-wrapper <?php echo e($buyersBG); ?>">
            <div class="container">
                <div class="buyers-guide-container">
                    <h2>Buyer’s Guide</h2>
                    <div class="buyers-guide">
                        <?php
                            $questions = json_decode($softwareCategory->question);
                            $answers = json_decode($softwareCategory->answer);
                        ?>
                        <?php if(!empty($questions) && !empty($answers)): ?>
                            <?php $__currentLoopData = $questions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $question): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="buyers-guide-scope">
                                    <h3 class="buyers-guide-question"><?php echo e($question); ?></h3>
                                    <div class="buyers-guide-answer nofollow"><?php echo $answers[$key]; ?></div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php if($isFaqs == true): ?>
        <section class="faqs-wrapper <?php echo e($faqsBG); ?>">
            <div class="container">
                <div class="faqs-container">
                    <h2>Frequently Asked Questions</h2>
                    <div class="faq-questions-group" itemscope="" itemtype="http://schema.org/FAQPage">
                        <?php
                            $questions = json_decode($softwareCategory->faq_question);
                            $answers = json_decode($softwareCategory->faq_answer);
                        ?>

                        <?php if(!empty($questions) && !empty($answers)): ?>
                            <?php $__currentLoopData = $questions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $question): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="faq-question" itemprop="mainEntity" itemscope="" itemtype="http://schema.org/Question">
                                    <details class="faq-expandable-details" <?php echo e(($loop->first) ? 'open' : ''); ?>>
                                        <summary class="pointer">
                                            <div class="faq-questions-header">
                                                <span class="faq-questions-title" itemprop="name"><?php echo e($question); ?></span>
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
                                        <div class="faq-questions-description nofollow" itemprop="acceptedAnswer" itemscope="" itemtype="http://schema.org/Answer">
                                            <div itemprop="text"><?php echo $answers[$key]; ?></div>
                                        </div>
                                    </details>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php if(isset($relatedCategories)): ?>
        <section class="related-services-wrapper <?php echo e($relatedBG); ?>">
            <div class="container">
                <div class="related-services-list-container">
                    <h2>Related Services</h2>
                    <div class="related-services-list">
                        <?php $collectionPages=array() ?>
                        <?php $__currentLoopData = $relatedCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $relatedCategory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $collectionPages[] =  url($relatedCategory->slug) ?>
                            <div class="related-service"><a href="<?php echo e(url($relatedCategory->slug)); ?>" ><?php echo e($relatedCategory->name); ?></a></div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <?php $jsonld = json_encode(array("@context"=>"https://schema.org","@type"=>"CollectionPage","url"=>url(),"name"=>$softwareCategory->h1,"description"=>strip_tags($softwareCategory->description),"relatedLink"=>$collectionPages)) ?>
                </div>
                <script type="application/ld+json"><?php echo e(json_encode($jsonld)); ?></script>
            </div>
        </section>
    <?php endif; ?>

<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/software-listing/partials/footer.blade.php ENDPATH**/ ?>