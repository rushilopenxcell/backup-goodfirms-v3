<?php
use App\Support\SoftwareFilters;
/**
 * @var SoftwareCategory $softwareCategory
 */
?>
<?php $__env->startSection('selectedFilters'); ?>

    <?php
        $selectedFilters = SoftwareFilters::getSelectedFilters(null, $softwareCategory->slug);
        $totalSelectedFilters = SoftwareFilters::getTotalSelectedFilters($selectedFilters);
        $counter = 0;
    ?>
    <div class="filter-selection-results-clear <?php echo e(($totalSelectedFilters <= 0) ? 'hide' : ''); ?>">
        <div class="filter-selection-results">
            <?php $__currentLoopData = $selectedFilters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $filters): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                <?php if(is_array($filters)): ?>

                    <?php $__currentLoopData = $filters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $filter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                        <?php $__currentLoopData = $filter; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $filterValue): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                            <div class="selected-input <?php echo e(($counter >= 4) ? 'hide' : ''); ?>" data-url="<?php echo e(SoftwareFilters::generateFilterUrl($index, $key)); ?>">
                                <lable><?php echo config('global.allowed_software_filters_labels.' . $index, ''); ?></lable>
                                <span><?php echo $filterValue; ?></span>
                                <button type="button" class="remove-input"></button>
                            </div>

                            <?php ($counter = $counter + 1); ?>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <?php endif; ?>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php if($totalSelectedFilters > 4): ?>
                <div class="more-inputs show-less"><span>+<?php echo e($totalSelectedFilters - 4); ?></span> more</div>
            <?php endif; ?>
        </div>
        <a class="web-reset-filter" href="<?php echo e(url()->current()); ?>">Clear filter</a>
    </div>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/software-listing/partials/part/filter_inputs/filter-selection.blade.php ENDPATH**/ ?>