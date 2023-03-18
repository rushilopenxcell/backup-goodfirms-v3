<?php $__env->startSection('industryFilterInput'); ?>
    <div class="filter-input industries-filter" filter-param="service_industries">
        <?php
            $selectedIndustries = \App\Support\ServiceFilters::getOptimizeSelectedFilters('industry'); //( isset($companiesList['filter_inputs']['filterIndustryCondition']) && !empty( $companiesList['filter_inputs']['filterIndustryCondition'] ) ) ? $companiesList['filter_inputs']['filterIndustryCondition'] : [];
            $selectionLabel = '';

            if( sizeof( $selectedIndustries ) == 1 )
                $selectionLabel = array_values($selectedIndustries)[0];
            else if( sizeof( $selectedIndustries ) > 1 )
                $selectionLabel = sizeof( $selectedIndustries ) . ' Selections';
        ?>
        <button type="button" class="filter-selection <?php echo e(( !empty( $selectedIndustries ) ) ? 'selected' : ''); ?>">Industries
            <span class="filter-selected"><?php echo e($selectionLabel); ?></span>
            <svg width="10px" height="6px" viewBox="0 0 10 6" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                <path d="M1.073.25L-.018 1.341l4.586 4.586 4.586-4.586L8.063.25 4.568 3.745z" fill="#3a7af3"/>
            </svg>
        </button>
        <ul class="filter-input-ul">
            <li>
                <input type="text"
                       class="industry-filter"
                       placeholder="Search industry"
                       autocomplete="off"
                       value="asd"
                       spellcheck="false">
            </li>
            <?php
                $industriesList = \App\Support\ServiceFilters::getAllowedServiceFilters('industry');
                $counter = 0;

                foreach( $industriesList as $index => $industry ) {

                    $checked = ( in_array( $industry, $selectedIndustries ) ) ? 'checked' : '';
                    ?>
                        <li class="<?php echo e($checked); ?>">
                            <label class="<?php echo e($checked); ?>" data-label="industry-<?php echo e($counter); ?>">
                                <input lab-index="industry-<?php echo e($counter); ?>"
                                       name="industry[<?php echo e($counter); ?>]"
                                       <?php echo e($checked); ?>

                                       type="checkbox"
                                       data_name="<?php echo e($industry); ?>"
                                       value="<?php echo e(urlencode( $index )); ?>"><?php echo e($industry); ?>

                            </label>
                        </li>
                    <?php
                    $counter = $counter + 1;
                }
            ?>
        </ul>
    </div>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/service-listing/partials/filter_inputs/industry.blade.php ENDPATH**/ ?>