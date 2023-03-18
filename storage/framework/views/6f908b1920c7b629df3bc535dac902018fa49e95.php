<?php echo $__env->make('software-review.partials.telephonic-review', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->startSection('ratingForm'); ?>
    <section class="review-form-section">
        <div class="container">
            <div class="review-form-wrapper">
                <ul class="review-form-tab">
                    <li><label>Software Usage</label></li>
                    <li><label class="active" >Review & Rating</label></li>
                    <li><label>Reviewer Details</label></li>
                </ul>
                <div class="review-form-container">
                    <div class="firm-usage-wrapper">
                        <div class="firm-usage">
                            <form method="POST" action="<?php echo e(route('software.review.rating', $id)); ?>" id="review-product" class="" name="company-review-product">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('POST'); ?>
                                <div class="review-heading-text">
                                    <h2>Review</h2>
                                    <p class="form-info">Give us an insight about your overall review</p>
                                </div>

                                <div class="form-group">
                                    <label for="title" class="required">Review title</label>
                                    <div class="count-number-wrapper">
                                        <input type="text" autocomplete="off" maxlength="100" class="form-control"  id="title" name="title" onkeyup="countChar(this,'#title_count',100)" placeholder="Describe your experience in one sentence" value="<?php echo e(old('title', $review->title ?? "")); ?>"><span id="title_count" class="count-number">0</span>
                                    </div>
                                    <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <label for="title" class="error"><?php echo e($message); ?></label>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <div class="form-group">
                                    <label for="summary" class="required">Describe your overall experience in details.</label>
                                    <div class="textarea-count-number-wrapper">
                                        <textarea class="form-control" maxlength="1000" id="summary" rows="4" name="summary" onkeyup="countChar(this,'#summary_count',1000)" placeholder="Write your detailed review"><?php echo e(old('summary', $review->summary ?? "")); ?></textarea><span id="summary_count" class="count-number">0</span>
                                    </div>
                                    <?php $__errorArgs = ['summary'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <label for="summary" class="error"><?php echo e($message); ?></label>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <div class="form-group">
                                    <label for="strength" class="required">What did you like the most about <?php echo e($software->name); ?>?</label>
                                    <div class="textarea-count-number-wrapper">
                                        <textarea class="form-control" maxlength="500" id="strength" rows="4" name="strength" onkeyup="countChar(this,'#strength_count',500)" placeholder="Enter pros about this company"><?php echo e($review? (is_array($review->strength)? implode(". ", $review->strength) : $review->strength) : ""); ?></textarea><span id="strength_count" class="count-number">0</span>
                                    </div>
                                    <?php $__errorArgs = ['strength'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <label for="strength" class="error"><?php echo e($message); ?></label>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <div class="form-group">
                                    <label for="weakness" class="required">What did you like the least about <?php echo e($software->name); ?>?</label>
                                    <div class="textarea-count-number-wrapper">
                                        <textarea class="form-control" maxlength="500" id="weakness" rows="4" name="weakness" onkeyup="countChar(this,'#weakness_count',500)" placeholder="Enter cons about this company"><?php echo e($review? (is_array($review->strength)? implode(". ", $review->strength) : $review->strength) : ""); ?></textarea><span id="weakness_count" class="count-number">0</span>
                                    </div>
                                    <?php $__errorArgs = ['weakness'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <label for="weakness" class="error"><?php echo e($message); ?></label>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <h2>Ratings</h2>
                                <div class="rating-layout">
                                    <div class="rating-quality rating-wrapper">
                                        <label class="required">Is <?php echo e($software->name); ?> easy to use?</label>
                                        <div class="rate-zero rating-star-wrapper">
                                            <button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button>
                                        </div>
                                        <input type="hidden" name="ease_of_use" id="ease_of_use" class="rating-input" value="<?php echo e(old('ease_of_use', $review->ease_of_use ?? "0")); ?>">
                                    </div>
                                    <div class="rating-scheduling rating-wrapper">
                                        <label class="required">How was the features and functionality of <?php echo e($software->name); ?>?</label>
                                        <div class="rate-zero rating-star-wrapper">
                                            <button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button>
                                        </div>
                                        <input type="hidden" name="features_functionality" id="features_functionality" class="rating-input" value="<?php echo e(old('features_functionality', $review->features_functionality ?? "0")); ?>">
                                    </div>
                                    <div class="rating-communication rating-wrapper">
                                        <label class="required">How was the customer support from <?php echo e($software->name); ?>?</label>
                                        <div class="rate-zero rating-star-wrapper">
                                            <button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button>
                                        </div>
                                        <input type="hidden" name="customer_support" id="customer_support" class="rating-input" value="<?php echo e(old('customer_support', $review->customer_support ?? "0")); ?>">
                                    </div>
                                    <div class="rating-overall rating-wrapper">
                                        <label class="required">How was your overall experience using <?php echo e($software->name); ?>?</label>
                                        <div class="rate-zero rating-star-wrapper">
                                            <button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button><button type="button" class="ratingStar"></button>
                                        </div>
                                        <input type="hidden" name="overall" id="overall" class="rating-input" value="<?php echo e(old('overall', $review->overall ?? "0")); ?>">
                                    </div>
                                    <label class="error rating-error"></label>
                                </div>

                                <div class="rating-button-area">
                                    <a href="<?php echo e(route('software.reviewForm', ['softwareId' => $software->id, 'id' => $id])); ?>" class="back-link">Back</a>
                                    <button type="submit" class="submit-button link-button">Next</button>
                                </div>
                            </form>
                        </div>
                        <?php echo $__env->yieldContent('telephonicReview'); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/software-review/partials/rating-form.blade.php ENDPATH**/ ?>