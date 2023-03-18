<?php echo $__env->make('service-review.telephonic-review', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->startSection('projectForm'); ?>
    <section class="review-form-section">
        <div class="container">
            <div class="review-form-wrapper">
                <ul class="review-form-tab">
                    <li><label class="active">Project Details</label></li>
                    <li><label>Review & Rating</label></li>
                    <li><label>Reviewer Details</label></li>
                </ul>
                <div class="review-form-container">
                    <div class="firm-usage-wrapper">
                        <div class="firm-usage">
                            <?php
                                if(isset($isAddForm) && $isAddForm == true)
                                    $actionUrl = route('companyReviewForm', ['companyId' => $companyId, 'id' => $id]);
                                else
                                    $actionUrl = route('company.review.update', ['id' => $id]);
                            ?>
                            <form method="POST" action="<?php echo e($actionUrl); ?>"
                                  id="review-product" class="" name="company-review-product">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('POST'); ?>
                                <div class="review-heading-text">
                                    <h2>Project Details</h2>
                                    <p class="form-info">Basic information on the project to give buyers a sense of
                                        topic and scale.</p>
                                </div>
                                <div class="form-group">
                                    <label for="project_name" class="required">Project title</label>
                                    <div class="count-number-wrapper">
                                        <input type="text" class="form-control" autocomplete="off" autofocus
                                               id="project_name" maxlength="60" name="project_name"
                                               value="<?php echo e(old('project_name', $review->project_name ?? "")); ?>"
                                               onkeyup="countChar(this,'#project_name_count',60)"
                                               placeholder="Enter your project name"><span id="project_name_count"
                                                                                           class="count-number">0</span>
                                    </div>
                                    <?php $__errorArgs = ['project_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <label for="project_name" class="error"><?php echo e($message); ?></label>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                                <div class="form-group">
                                    <label for="cost" class="required">What was the cost of your project?</label>
                                    <select class="form-select" name="cost" id="cost"
                                            value="<?php echo e(old('cost', $review->cost ?? "")); ?>">
                                        <option
                                            value="$0 to $10000" <?php echo e(old('cost', $review->cost ?? "") == "$0 to $10000" ? 'selected' : ''); ?>>
                                            $0 to $10000
                                        </option>
                                        <option
                                            value="$10001 to $50000" <?php echo e(old('cost', $review->cost ?? "") == "$10001 to $50000" ? 'selected' : ''); ?>>
                                            $10001 to $50000
                                        </option>
                                        <option
                                            value="$50001 to $200000" <?php echo e(old('cost', $review->cost ?? "") == "$50001 to $200000" ? 'selected' : ''); ?>>
                                            $50001 to $200000
                                        </option>
                                        <option
                                            value="$200000+" <?php echo e(old('cost', $review->cost ?? "") == "$200000+" ? 'selected' : ''); ?>>
                                            $200000+
                                        </option>
                                    </select>
                                    <?php $__errorArgs = ['cost'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <label for="cost" class="error"><?php echo e($message); ?></label>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                                <div class="form-group">
                                    <label for="industry" class="required">Select Industry in which the project is
                                        completed</label>
                                    <select class="form-select" name="industry_id" id="industry">
                                        <option></option>
                                        <?php $__currentLoopData = $industries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ind_id => $industry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option
                                                value="<?php echo e($ind_id); ?>" <?php echo e(old('industry_id', $review->industry_id ?? "") == $ind_id ? 'selected' : ''); ?>><?php echo e($industry); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <?php $__errorArgs = ['industry'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <label for="industry" class="error"><?php echo e($message); ?></label>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                                <div class="form-group">
                                    <label for="project_status" class="required">Current project status</label>
                                    <select class="form-select" name="project_status" id="project_status">
                                        <option></option>
                                        <option
                                            value="0" <?php echo e(old('project_status', $review->project_status ?? "") == "0" ? 'selected' : ''); ?>>
                                            In Progress
                                        </option>
                                        <option
                                            value="1" <?php echo e(old('project_status', $review->project_status ?? "") == "1" ? 'selected' : ''); ?>>
                                            Completed
                                        </option>
                                    </select>
                                    <?php $__errorArgs = ['project_status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <label for="project_status" class="error"><?php echo e($message); ?></label>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <div class="form-group">
                                    <label for="project_summary">Please provide a brief description of project.</label>
                                    <div class="textarea-count-number-wrapper">
                                <textarea class="form-control" id="project_summary" maxlength="1000" rows="4"
                                          name="project_summary" onkeyup="countChar(this,'#project_summary_count',1000)"
                                          placeholder="Enter project description"><?php echo e(old('project_summary', $review->project_summary ?? "")); ?></textarea><span
                                            id="project_summary_count" class="count-number">0</span>
                                    </div>
                                    <?php $__errorArgs = ['project_summary'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <label for="project_summary" class="error"><?php echo e($message); ?></label>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                                <button type="submit" class="submit-button link-button">Next</button>
                            </form>
                        </div>
                        <?php echo $__env->yieldContent('telephonicReview'); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/service-review/company/project-form.blade.php ENDPATH**/ ?>