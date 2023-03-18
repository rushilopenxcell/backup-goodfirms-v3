<?php $__env->startSection('defaultHeader'); ?>
    <section id="header">
        <div class="container">
            <div class="review-firm-wrapper">
                <div class="firm-logo">
                    <img data-src="<?php echo e($company->company_pic); ?>" class="lazy" alt="<?php echo e($company->company_name); ?>">
                </div>
                <div class="firm-information">
                    <h3><?php echo e($company->company_name); ?></h3>
                    <div class="tagline"><?php echo e($company->tagline); ?></div>
                    <div class="review-link-wrapper">
                        <span class="star-container">
                            <span class="profile-star"></span>
                            <span class="fstar" style="width:<?php echo e(($company->final_average_rating*100)/5); ?>%"></span>
                        </span>
                        <span class="review-rating"><?php echo e(number_format($company->final_average_rating, 1, '.', '')); ?></span>
                    </div>
                </div>
                <div class="firm-change">
                    <input type="hidden" id="firm-review-link" value="<?php echo e(route('company.review.add', ['companyId' => $company->id])); ?>"/>
                    <button type="button" onclick="copy();" class="copyReviewURL">
                        <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19">
                            <path d="M4.632 8.274a1 1 0 0 1 .071 1.329l-2.12 2.12a2 2 0 0 0 0 2.83l1.42 1.42a2.06 2.06 0 0 0 2.83 0l2.12-2.12a1 1 0 0 1 1.76.394 1 1 0 0 1-.35 1.006l-2.12 2.12a4 4 0 0 1-5.66.01l-1.41-1.41a4 4 0 0 1 0-5.66l2.13-2.12a1 1 0 0 1 1.329.081zm8.561-2.911a1 1 0 0 1 0 1.42l-6.37 6.36a1 1 0 0 1-1.41 0 1 1 0 0 1 0-1.42l6.37-6.36a1 1 0 0 1 1.41 0zm2.83-4.23l1.41 1.41a4 4 0 0 1 0 5.66l-2.13 2.11a1 1 0 0 1-.7.29 1 1 0 0 1-.7-1.7l2.12-2.12a2 2 0 0 0 0-2.83l-1.42-1.42a2.06 2.06 0 0 0-2.83 0l-2.12 2.12a1 1 0 0 1-1.41-1.4l2.12-2.12a4.1 4.1 0 0 1 5.66 0z" fill="#3a7af3"/>
                        </svg>Copy Link
                        <span id="copy-custom-tooltip">copied!</span>
                    </button>
                    <?php if(isset($changeUrl) && $changeUrl == true): ?>
                        <a class="changeReviewURL" href="<?php echo e(route('writeReview')); ?>">Change</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>


<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/service-review/company/header.blade.php ENDPATH**/ ?>