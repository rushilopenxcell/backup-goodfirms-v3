<?php $__env->startSection('rateFilterInput'); ?>
    <div class="filter-input rate-filter" filter-param="service_rates">
        <?php
            $selectionLabel = '';
            $counter = 0;
            $selectedRates = \App\Support\ServiceFilters::getOptimizeSelectedFilters('rate');
            $rateList = \App\Support\ServiceFilters::getAllowedServiceFilters('rate');

            if( sizeof( $selectedRates ) == 1 )
                $selectionLabel = array_values($selectedRates)[0];
            else if( sizeof( $selectedRates ) > 1 )
                $selectionLabel = sizeof( $selectedRates ) . ' Selections';
        ?>
        <button type="button" class="filter-selection <?php echo e(( !empty( $selectedRates ) ) ? 'selected' : ''); ?>">Hourly Rate
            <span class="filter-selected"><?php echo e($selectionLabel); ?></span>
            <svg width="10px" height="6px" viewBox="0 0 10 6" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                <path d="M1.073.25L-.018 1.341l4.586 4.586 4.586-4.586L8.063.25 4.568 3.745z" fill="#3a7af3"/>
            </svg>
        </button>
        <ul>
            <?php $__currentLoopData = $rateList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $rate): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                <?php ($checked = ( in_array( $rate, $selectedRates ) ) ? 'checked' : ''); ?>
                    <li>
                        <label class="<?php echo e($checked); ?>" data-label="HourlyRate-<?php echo e($counter); ?>">
                            <input lab-index="HourlyRate-<?php echo e($counter); ?>"
                                   name="rate[<?php echo e($counter); ?>]"
                                   <?php echo e($checked); ?>

                                   type="checkbox"
                                   data_name="<?php echo e($rate); ?>"
                                   value="<?php echo e(urlencode( $rate )); ?>"><?php echo e($rate); ?>

                        </label>
                    </li>
                <?php ($counter = $counter + 1); ?>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/service-listing/partials/filter_inputs/rate.blade.php ENDPATH**/ ?>