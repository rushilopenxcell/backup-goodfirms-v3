<?php $__env->startSection('softwareIntroduction'); ?>
    <div class="page-introduction">
        <div class="page-intro-text">
            <h1><?php echo e(trim( $softwareCategory->h1 )); ?></h1>
            <?php
                $description = strip_tags( $softwareCategory->description );
                $description = nl2br($description);
            ?>

            <?php if($softwareCategory->description): ?>
                <div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['introduction-text', 'mini-content' => (strlen($description) > 865)]) ?>"><?php echo $softwareCategory->description; ?></div>
                <?php if(strlen($description) > 865): ?>
                    <button type="button" class="read-more-intro">Read more
                        <svg width="10px" height="6px" viewBox="0 0 10 6" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                            <path stroke="#3a7af3" stroke-width="2" d="M9 1L5 5 1 1" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/software-listing/partials/part/intro.blade.php ENDPATH**/ ?>