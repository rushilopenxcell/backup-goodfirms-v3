<?php if(!empty($company)): ?>
    <?php echo $__env->make('service-review.company.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php
        $action = route('review.submit', $id);
        $backUrl = route('companyRatingForm', ['id' => $id]);
    ?>
<?php elseif(!empty($software)): ?>
    <?php echo $__env->make('software-review.partials.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php
        $action = route('review.submit', $id);
        $backUrl = route('software.review.ratingForm', ['id' => $id]);
    ?>
<?php endif; ?>

<?php echo $__env->make('service-review.telephonic-review', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->startSection('content'); ?>
    <main class="review-wrapper">
        <?php echo $__env->yieldContent('defaultHeader'); ?>
        <section class="review-form-section">
            <div class="container">
                <div class="review-form-wrapper">
                    <ul class="review-form-tab">
                        <?php if(!empty($company)): ?>
                            <li><label>Project Details</label></li>
                        <?php elseif(!empty($software)): ?>
                            <li><label>Software Usage</label></li>
                        <?php endif; ?>
                        <li><label>Review & Rating</label></li>
                        <li><label class="active">Reviewer Details</label></li>
                    </ul>
                    <div class="review-form-container">
                        <div class="firm-usage-wrapper">
                            <div class="firm-usage">
                                <form method="POST" action="<?php echo e($action); ?>" id="review-product" class="" name="company-review-product">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('POST'); ?>
                                    <div class="review-heading-text">
                                        <h2>Reviewer Details</h2>
                                        <p class="form-info">Verify and submit your details</p>
                                    </div>
                                    <div class="form-group">
                                        <label for="client_name" class="required">Your full name</label>
                                        <input type="text" class="form-control" autofocus id="client_name" maxlength="50" name="client_name" value="<?php echo e(($review->client_name ?? $reviewer->client_name) ?? ""); ?>" placeholder="Enter your full name">
                                        <?php $__errorArgs = ['client_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <label for="client_name" class="error"><?php echo e($message); ?></label>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                    <div class="form-group">
                                        <label for="hidden_identity">How do you like this review to be posted?</label>
                                        <select class="form-select" name="hidden_identity" id="hidden_identity">
                                            <?php $__currentLoopData = config('global.hidden_identity'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type_id => $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($type_id); ?>" <?php echo e($type_id == $review->hidden_identity? "selected" : ""); ?>><?php echo e($type); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                        <?php $__errorArgs = ['hidden_identity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <label for="hidden_identity" class="error"><?php echo e($message); ?></label>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                    <div class="form-group">
                                        <label for="client_company_name" class="required">Company name</label>
                                        <input type="text" class="form-control" id="client_company_name" maxlength="150" name="client_company_name" value="<?php echo e(($review->client_company_name ?? $reviewer->company_name) ?? ""); ?>" placeholder="Enter your company name">
                                        <?php $__errorArgs = ['client_company_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <label for="client_company_name" class="error"><?php echo e($message); ?></label>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                    <div class="form-group">
                                        <label for="position">What is your position in your company?</label>
                                        <input type="text" class="form-control" id="position" maxlength="100" name="position" value="<?php echo e(($review->position ?? $reviewer->position) ?? ""); ?>" placeholder="Enter your job position">
                                        <?php $__errorArgs = ['position'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <label for="position" class="error"><?php echo e($message); ?></label>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                    <div class="form-group">
                                        <label for="posted_type" class="required">Your location</label>
                                        <select class="form-select" name="location" id="location">
                                            <option></option>
                                            <?php
                                                if(isset($review->position) && !empty($review->position))
                                                    $iso2Code = strtolower($review->location);
                                                else
                                                    $iso2Code = strtolower($reviewer->country);
                                            ?>
                                            <?php $__currentLoopData = $country_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $iso2 => $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($iso2); ?>" <?php echo e($iso2 == $iso2Code? "selected" : ""); ?>><?php echo e($country); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                        <?php $__errorArgs = ['location'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <label for="location" class="error"><?php echo e($message); ?></label>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                    <div class="form-group">
                                        <label for="client_company_website" class="required">Company website</label>
                                        <input type="text" class="form-control" id="client_company_website" maxlength="150" value="<?php echo e($review->client_company_website ?? ""); ?>" name="client_company_website" placeholder="Enter url of your company website">
                                        <?php $__errorArgs = ['client_company_website'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <label for="client_company_website" class="error"><?php echo e($message); ?></label>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                    <div class="form-group">
                                          <label for="client_email" class="required">Company email address</label>
                                        <input type="text" class="form-control" id="client_email" maxlength="150" name="client_email" value="<?php echo e(($review->client_email ?? $reviewer->email) ?? ""); ?>" placeholder="Enter url of your company email address">
                                        <?php $__errorArgs = ['client_email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <label for="client_email" class="error"><?php echo e($message); ?></label>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                    <div class="form-group">
                                        <label for="client_profile_link">Linkedin Profile</label>
                                        <input type="text" class="form-control" autofocus id="client_profile_link" name="client_profile_link" value="<?php echo e(($review->client_profile_link ?? (str_contains($reviewer->public_url, 'linkedin')? $reviewer->public_url : "")) ?? ""); ?>" placeholder="Enter your linkedin profile url">
                                        <?php $__errorArgs = ['client_profile_link'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <label for="client_profile_link" class="error"><?php echo e($message); ?></label>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>

                                    <div class="rating-button-area">
                                        <a href="<?php echo e($backUrl); ?>" class="back-link">Back</a>
                                        <button type="submit" class="submit-button link-button">Verify & Submit</button>
                                    </div>
                                </form>
                            </div>
                            <?php echo $__env->yieldContent('telephonicReview'); ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>
    <link rel="stylesheet" href="<?php echo e(asset_url('/static/css/select2.min.css', true)); ?>">
    <link rel="stylesheet" href="<?php echo e(asset_url('/static/css/review.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
    <script type="text/javascript" src="<?php echo e(asset_url('static/js/select2.min.js', true)); ?>"></script>
    <script type="text/javascript" src="<?php echo e(asset_url('static/js/jquery.validate.min.js', true)); ?>"></script>
    <script type="text/javascript" src="<?php echo e(asset_url('/static/js/reviewer.js')); ?>"></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.review', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/service-review/reviewer.blade.php ENDPATH**/ ?>