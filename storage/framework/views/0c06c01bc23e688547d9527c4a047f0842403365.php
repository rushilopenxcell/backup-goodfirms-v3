<?php $__env->startSection('pricingFilterInput'); ?>
    <div class="filter-input pricing-model">
        <?php
            $selectionLabel = '';
            $selectedPricing = \App\Support\SoftwareFilters::getOptimizeSelectedFilters('pricing');

            if( sizeof( $selectedPricing ) == 1 )
                $selectionLabel = array_values($selectedPricing)[0];
            else if( sizeof( $selectedPricing ) > 1 )
                $selectionLabel = sizeof( $selectedPricing ) . ' Selections';
        ?>
        <button type="button" class="filter-selection <?php echo e(( !empty( $selectedPricing ) ) ? 'selected' : ''); ?>">Pricing Model
            <span class="filter-selected"><?php echo e($selectionLabel); ?></span>
            <svg width="10px" height="6px" viewBox="0 0 10 6" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                <path d="M1.073.25L-.018 1.341l4.586 4.586 4.586-4.586L8.063.25 4.568 3.745z" fill="#3a7af3"/>
            </svg>
        </button>
        <ul>
            <?php
                $pricingList = \App\Support\SoftwareFilters::getAllowedSoftwareFilters('pricing');
                $counter = 0;

                foreach ($pricingList as $index => $price) {

                    $checked = ( in_array( $price, $selectedPricing ) ) ? 'checked' : '';
                    ?>
                        <li>
                            <label class="<?php echo e($checked); ?>" for="pricing-<?php echo e($counter); ?>">
                                <input id="pricing-<?php echo e($counter); ?>"
                                       name="pricing[<?php echo e($counter); ?>]"
                                       <?php echo e($checked); ?>

                                       type="checkbox"
                                       data_name="<?php echo e($price); ?>"
                                       value="<?php echo e(urlencode( $price )); ?>"><?php echo e($price); ?>

                            </label>
                        </li>
                    <?php
                    $counter = $counter + 1;
                }
            ?>
        </ul>
    </div>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/software-listing/partials/part/filter_inputs/pricing.blade.php ENDPATH**/ ?>