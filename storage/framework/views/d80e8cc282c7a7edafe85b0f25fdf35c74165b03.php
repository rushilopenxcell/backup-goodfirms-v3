<?php echo $__env->make('software-review.partials.telephonic-review', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->startSection('usageForm'); ?>
    <section class="review-form-section software-review-form">
        <div class="container">
            <div class="review-form-wrapper">
                <ul class="review-form-tab">
                    <li><label class="active">Software Usage</label></li>
                    <li><label>Review & Rating</label></li>
                    <li><label>Reviewer Details</label></li>
                </ul>
                <div class="review-form-container">
                    <div class="firm-usage-wrapper">
                        <div class="firm-usage">
                            <?php
                                if(isset($isAddForm) && $isAddForm == true)
                                    $actionUrl = route('software.review.add', ['softwareId' => $softwareId, 'id' => $id]);
                                else
                                    $actionUrl = route('software.review.update', ['id' => $id]);
                            ?>
                            <form method="POST" action="<?php echo e($actionUrl); ?>" id="review-product" class="" name="software-review-product">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('POST'); ?>
                                <div class="review-heading-text">
                                    <h2>Software Usage</h2>
                                    <p class="form-info">Please provide a few more details to give context to your review.</p>
                                </div>
                                <div class="form-group category_id_block">
                                    <label for="category_id" class="required relative">Which features have you used in <?php echo e($software->name); ?>?</label>
                                    <select class="form-select" name="category_id[]" multiple="multiple" id="category_id">
                                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat_id => $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($cat_id); ?>" <?php echo e(in_array($cat_id, old('category_id', $review->features['category'] ?? []))? 'selected' : ''); ?>><?php echo e($category); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <?php $__errorArgs = ['category_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <label for="category_id" class="error"><?php echo e($message); ?></label>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <div class="form-group-2-parent">
                                    <label class="required">How long have you used this software?</label>
                                    <div class="form-group-2 use_time_format_block">
                                        <div class="form-group">
                                            <input type="text" class="form-control" id="use_in_time" name="use_in_time" maxlength="3" placeholder="Enter duration" value="<?php echo e(old('use_in_time', $review->use_in_time ?? "")); ?>">
                                            <?php $__errorArgs = ['use_in_time'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <label for="use_in_time" class="error"><?php echo e($message); ?></label>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                        <div class="form-group">
                                            <select class="form-select" name="use_time_format"  id="use_time_format">
                                                <option></option>
                                                <?php $__currentLoopData = config('global.use_time_format', []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $formatKey => $formatValue): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($formatKey); ?>" <?php echo e(old('use_time_format', $review->use_time_format ?? "") == $formatKey ? 'selected' : ''); ?>><?php echo e($formatValue); ?></option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                            <?php $__errorArgs = ['use_time_format'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <label for="use_time_format" class="error"><?php echo e($message); ?></label>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group frequent_use_block">
                                    <label for="frequent_use" class="required">How frequently do you use <?php echo e($software->name); ?>?</label>
                                    <select class="form-select" name="frequent_use" id="frequent_use">
                                        <option></option>
                                        <?php $__currentLoopData = config('global.frequent_use', []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $frequentKey => $frequent_use): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($frequentKey); ?>" <?php echo e(old('frequent_use', $review->frequent_use ?? "") == $frequentKey ? 'selected' : ''); ?> ><?php echo e($frequent_use); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <?php $__errorArgs = ['frequent_use'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <label for="frequent_use" class="error"><?php echo e($message); ?></label>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <div class="form-group review-pricing">
                                    <label for="software_pricing" class="required">How do you find pricing for <?php echo e($software->name); ?>?</label>
                                    <div class="radioBox">
                                        <ul>
                                            <li class="radio-group <?php echo e(old('software_pricing', $review->software_pricing ?? "") == "inexpensive" ? 'checked' : ''); ?>"><label for="inexpensive"><input id="inexpensive" name="software_pricing"  type="radio" value="inexpensive" <?php echo e(old('software_pricing', $review->software_pricing ?? "") == "inexpensive" ? 'checked' : ''); ?>/>Inexpensive</label></li>
                                            <li class="radio-group <?php echo e(old('software_pricing', $review->software_pricing ?? "") == "mid-tier" ? 'checked' : ''); ?>" ><label for="mid-tier"><input id="mid-tier" name="software_pricing"  type="radio"  value="mid-tier" <?php echo e(old('software_pricing', $review->software_pricing ?? "") == "mid-tier" ? 'checked' : ''); ?>/>Mid Tier</label></li>
                                            <li class="radio-group <?php echo e(old('software_pricing', $review->software_pricing ?? "") == "expensive" ? 'checked' : ''); ?>"><label for="expensive"><input id="expensive" name="software_pricing"  type="radio"  value="expensive" <?php echo e(old('software_pricing', $review->software_pricing ?? "") == "expensive" ? 'checked' : ''); ?> />Expensive</label></li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="form-group is_integrated_block">
                                    <label for="is_integrated" class="required">Did you integrate any other software with <?php echo e($software->name); ?>?</label>
                                    <div class="radioBox">
                                        <ul>
                                            <li class="radio-group <?php echo e(old('is_integrated', $review->is_integrated ?? "") == "yes" ? 'checked' : ''); ?>"><label for="yes"><input id="yes" name="is_integrated" type="radio" value="yes" <?php echo e(old('is_integrated', $review->is_integrated ?? "") == "yes" ? 'checked' : ''); ?>/>Yes</label></li>
                                            <li class="radio-group <?php echo e(old('is_integrated', $review->is_integrated ?? "") == "no" ? 'checked' : ''); ?>"><label for="no"><input id="no" name="is_integrated" type="radio" value="no" <?php echo e(old('is_integrated', $review->is_integrated ?? "") == "no" ? 'checked' : ''); ?>/>No</label></li>
                                            <li class="radio-group <?php echo e(old('is_integrated', $review->is_integrated ?? "") == "other" ? 'checked' : ''); ?>"><label for="other"><input id="other" name="is_integrated" type="radio" value="other" <?php echo e(old('is_integrated', $review->is_integrated ?? "") == "other" ? 'checked' : ''); ?> />I don’t know</label></li>
                                        </ul>
                                    </div>
                                </div>
                                <?php
                                    $integratedSection = 'hide';
                                    if(!empty($integrate_software_lists) && isset($review->integrate_software) && !empty($review->integrate_software))
                                        $integratedSection = '';
                                ?>

                                <div class="dynamic-software-section integrated-section <?php echo e($integratedSection); ?>">
                                    <div class="form-group">
                                        <label for="integrate_software" class="required relative">Which software have you integrated with <?php echo e($software->name); ?>?<span class="category-limit">Upto 10 software</span></label>
                                        <div class="find-software-block"> 
                                            <?php if(!empty($integrate_software_lists) && isset($review->integrate_software) && !empty($review->integrate_software)): ?>
                                            <select class="form-select" name="integrate_software[]" multiple  id="integrate_software">
                                                <?php $__currentLoopData = $integrate_software_lists; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $integrate_software): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($integrate_software->_id); ?>" selected data-image="<?php echo e($integrate_software->logo); ?>" data-name="<?php echo e($integrate_software->name); ?>"  ><?php echo e($integrate_software->name); ?></option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group switched_from_block">
                                    <label for="switched_from" class="required">Did you switched from any other software?</label>
                                    <div class="radioBox">
                                        <ul>
                                            <li class="radio-group <?php echo e(old('switched_from', $review->switched_from ?? "") == "yes" ? 'checked' : ''); ?>"><label for="switched_yes"><input id="switched_yes" name="switched_from" type="radio" value="yes" <?php echo e(old('switched_from', $review->switched_from ?? "") == "yes" ? 'checked' : ''); ?>/>Yes</label></li>
                                            <li class="radio-group <?php echo e(old('switched_from', $review->switched_from ?? "") == "no" ? 'checked' : ''); ?>"><label for="switched_no"><input id="switched_no" name="switched_from" type="radio" value="no" <?php echo e(old('switched_from', $review->switched_from ?? "") == "no" ? 'checked' : ''); ?> />No</label></li>
                                            <li class="radio-group <?php echo e(old('switched_from', $review->switched_from ?? "") == "other" ? 'checked' : ''); ?>"><label for="switched_other"><input id="switched_other" name="switched_from" type="radio" value="other" <?php echo e(old('switched_from', $review->switched_from ?? "") == "other" ? 'checked' : ''); ?> />I don’t know</label></li>
                                        </ul>
                                    </div>
                                </div>
                                <?php
                                    $switcheddSection = 'hide';
                                    if(!empty($used_software_lists) && isset($review->used_software) && !empty($review->used_software))
                                        $switcheddSection = '';
                                ?>
                                <div class="dynamic-software-section switched-section <?php echo e($switcheddSection); ?>">
                                    <div class="form-group">
                                        <label for="used_software" class="required relative">Which software did you switched from?<span class="category-limit">Upto 5 software</span></label>
                                        <div class="find-software-block">
                                            <?php if(!empty($used_software_lists) && isset($review->used_software) && !empty($review->used_software)): ?>
                                                <select class="form-select" name="used_software[]" multiple  id="used_software">
                                                    <?php $__currentLoopData = $used_software_lists; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $used_software): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <option value="<?php echo e($used_software->_id); ?>" selected data-image="<?php echo e($used_software->logo); ?>" data-name="<?php echo e($used_software->name); ?>"  ><?php echo e($used_software->name); ?></option>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </select>
                                            <?php endif; ?>
                                        </div>
                                    </div>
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
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/software-review/partials/usage-form.blade.php ENDPATH**/ ?>