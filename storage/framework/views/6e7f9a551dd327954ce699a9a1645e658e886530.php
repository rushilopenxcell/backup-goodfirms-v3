<?php $__env->startSection('defaultHeader'); ?>
    <section id="header">
        <div class="container">
            <?php if(\App\Http\Middleware\CheckSSO::activeGuard() == null): ?>
                <div class="leave-review-heading">
                    <h2>Leave your review on GoodFirms</h2>
                    <p>Leave your feedback for the company or product on GoodFirms.</p>
                </div>
            <?php else: ?>
                <?php if(!empty($software) || !empty($company)): ?>
                    <?php if(!empty($software)): ?>
                        <div class="review-firm-wrapper">
                            <div class="firm-logo">
                                <img data-src="<?php echo e($software->logo); ?>" class="lazy" alt="<?php echo e($software->name); ?>">
                            </div>
                            <div class="firm-information">
                                <h3><?php echo e($software->name); ?></h3>
                                <div class="tagline"><?php echo e($software->tagline); ?></div>
                                <div class="review-link-wrapper">
                                    <span class="star-container">
                                        <span class="profile-star"></span>
                                        <span class="fstar" style="width:<?php echo e(($software->average*100)/5); ?>%"></span>
                                    </span>
                                    <span class="review-rating"><?php echo e(number_format($software->average, 1, '.', '')); ?></span>
                                </div>
                            </div>
                            <div class="firm-change">
                                <input type="hidden" id="firm-review-link" value="<?php echo e(route('software.reviewForm', ['softwareId' => $software->id])); ?>"/>
                                <button type="button" onclick="copy();" class="copyReviewURL">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19">
                                        <path d="M4.632 8.274a1 1 0 0 1 .071 1.329l-2.12 2.12a2 2 0 0 0 0 2.83l1.42 1.42a2.06 2.06 0 0 0 2.83 0l2.12-2.12a1 1 0 0 1 1.76.394 1 1 0 0 1-.35 1.006l-2.12 2.12a4 4 0 0 1-5.66.01l-1.41-1.41a4 4 0 0 1 0-5.66l2.13-2.12a1 1 0 0 1 1.329.081zm8.561-2.911a1 1 0 0 1 0 1.42l-6.37 6.36a1 1 0 0 1-1.41 0 1 1 0 0 1 0-1.42l6.37-6.36a1 1 0 0 1 1.41 0zm2.83-4.23l1.41 1.41a4 4 0 0 1 0 5.66l-2.13 2.11a1 1 0 0 1-.7.29 1 1 0 0 1-.7-1.7l2.12-2.12a2 2 0 0 0 0-2.83l-1.42-1.42a2.06 2.06 0 0 0-2.83 0l-2.12 2.12a1 1 0 0 1-1.41-1.4l2.12-2.12a4.1 4.1 0 0 1 5.66 0z" fill="#3a7af3"/>
                                    </svg>Copy Link
                                    <span id="copy-custom-tooltip">copied!</span>
                                </button>
                                <a class="changeReviewURL" href="<?php echo e(route('writeReview')); ?>">Change</a>
                            </div>
                        </div>
                    <?php elseif(!empty($company)): ?>
                        <div class="review-firm-wrapper">
                            <div class="firm-logo">
                                <img data-src="<?php echo e($company->company_pic); ?>"
                                     class="lazy"
                                     alt="<?php echo e($company->company_name); ?>"/>
                            </div>
                            <div class="firm-information">
                                <h3><?php echo e($company->company_name); ?></h3>
                                <div class="tagline"><?php echo e($company->tagline); ?></div>
                                <div class="review-link-wrapper">
                                    <span class="star-container"><span class="profile-star"></span><span class="fstar" style="width:<?php echo e(($company->final_average_rating*100)/5); ?>%"></span></span><span class="review-rating"><?php echo e(number_format($company->final_average_rating, 1, '.', '')); ?></span>
                                </div>
                            </div>
                            <div class="firm-change">
                                <input type="hidden" id="firm-review-link" value="<?php echo e(url('/review/company/add')); ?>/<?php echo e($company->id); ?>"/>
                                <button type="button" onclick="copy();" class="copyReviewURL">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19">
                                        <path d="M4.632 8.274a1 1 0 0 1 .071 1.329l-2.12 2.12a2 2 0 0 0 0 2.83l1.42 1.42a2.06 2.06 0 0 0 2.83 0l2.12-2.12a1 1 0 0 1 1.76.394 1 1 0 0 1-.35 1.006l-2.12 2.12a4 4 0 0 1-5.66.01l-1.41-1.41a4 4 0 0 1 0-5.66l2.13-2.12a1 1 0 0 1 1.329.081zm8.561-2.911a1 1 0 0 1 0 1.42l-6.37 6.36a1 1 0 0 1-1.41 0 1 1 0 0 1 0-1.42l6.37-6.36a1 1 0 0 1 1.41 0zm2.83-4.23l1.41 1.41a4 4 0 0 1 0 5.66l-2.13 2.11a1 1 0 0 1-.7.29 1 1 0 0 1-.7-1.7l2.12-2.12a2 2 0 0 0 0-2.83l-1.42-1.42a2.06 2.06 0 0 0-2.83 0l-2.12 2.12a1 1 0 0 1-1.41-1.4l2.12-2.12a4.1 4.1 0 0 1 5.66 0z" fill="#3a7af3"/>
                                    </svg>Copy Link
                                    <span id="copy-custom-tooltip">copied!</span>
                                </button>
                                <a class="changeReviewURL" href="<?php echo e(route('writeReview')); ?>">Change</a>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <h2>Which company/software are you reviewing?</h2>
                    <div class="review-form">
                        <input type="search" autocomplete="off" placeholder="Search for the Company / Software" name="query" value="" maxlength="50" class="live-firm-input">
                        <button type="button" class="searching-action-button"></button>
                        <label class="error firm-error hide">Please select company/software for review</label>
                        <div class="live-firm-result hide">
                            <div class="company-firm-result"></div>
                            <div class="software-firm-result"></div>
                            <div class="empty-search-result hide">
                                <svg xmlns="http://www.w3.org/2000/svg" width="80" height="82" fill-rule="evenodd"><circle fill="#eef5fc" cx="44.5" cy="35.5" r="35.5"/><path d="M44.388 7c15.565 0 28.184 12.618 28.184 28.184S59.954 63.367 44.388 63.367c-6.791 0-13.02-2.403-17.886-6.403h0l-2.212 2.477 3.497 3.497-17.259 17.259C9.326 81.399 7.747 82 6.167 82s-3.158-.601-4.36-1.803C.642 79.032 0 77.483 0 75.836s.642-3.196 1.807-4.361h0l17.258-17.258 3.433 3.433 2.126-2.379c-5.195-5.113-8.42-12.222-8.42-20.087C16.205 19.618 28.823 7 44.388 7zM19.065 57.794l-15.47 15.47c-.687.687-1.066 1.601-1.066 2.572s.379 1.885 1.066 2.573 1.601 1.065 2.571 1.065 1.885-.378 2.573-1.065h0L24.21 62.938l-5.145-5.144zM44.388 9.358a25.83 25.83 0 0 0-25.825 25.825 25.83 25.83 0 0 0 25.825 25.825 25.83 25.83 0 0 0 25.825-25.825A25.83 25.83 0 0 0 44.388 9.358zM23.252 41.348a.93.93 0 0 1 1.297.505c1.596 4.448 4.739 8.193 8.81 10.63a.93.93 0 0 1 .274 1.329c-.278.397-.818.526-1.235.278-4.452-2.651-7.898-6.731-9.651-11.582-.158-.439.047-.928.463-1.139h0l.042-.021zm21.493-5.246c2.775 0 5.886 1.703 5.886 5.411a.95.95 0 0 1-.949.949.95.95 0 0 1-.949-.949c0-2.543-2.356-3.514-3.989-3.514-1.591 0-3.988.971-3.988 3.514a.95.95 0 0 1-.949.949.95.95 0 0 1-.949-.949c0-3.709 3.029-5.411 5.885-5.411zm-7.263-6.274a2.94 2.94 0 0 1 2.938 2.938 2.94 2.94 0 0 1-2.938 2.938 2.94 2.94 0 0 1-2.938-2.938 2.94 2.94 0 0 1 2.938-2.938zm14.158 0a2.94 2.94 0 0 1 2.938 2.938 2.94 2.94 0 0 1-2.938 2.938 2.94 2.94 0 0 1-2.938-2.938 2.94 2.94 0 0 1 2.938-2.938z" fill="#7f8ba5" fill-rule="nonzero"/></svg>
                                <div class="no-search-result-text">No result found</div>
                                <div>Please try with different keywords</div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </section>
<?php $__env->stopSection(); ?>


<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/service-review/header.blade.php ENDPATH**/ ?>