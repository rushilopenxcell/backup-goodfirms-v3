<?php

    use App\Support\SoftwareFilters;
    /**
    * @var SoftwareCategory $softwareCategory
    */
?>

<?php $__env->startSection('featureFilterInput'); ?>
    <div class="filter-input popular-features">
        <?php
            $selectionLabel = '';
            $selectedFeatures = SoftwareFilters::getOptimizeSelectedFilters('features', $softwareCategory->slug);
            //dd($selectedFeatures);

            if( sizeof( $selectedFeatures ) == 1 )
                $selectionLabel = array_values($selectedFeatures)[0];
            else if( sizeof( $selectedFeatures ) > 1 )
                $selectionLabel = sizeof( $selectedFeatures ) . ' Selections';
        ?>
        <button type="button" class="filter-selection <?php echo e(( !empty( $selectedFeatures ) ) ? 'selected' : ''); ?>">Popular Features
            <span class="filter-selected"><?php echo e($selectionLabel); ?></span>
            <svg width="10px" height="6px" viewBox="0 0 10 6" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                <path d="M1.073.25L-.018 1.341l4.586 4.586 4.586-4.586L8.063.25 4.568 3.745z" fill="#3a7af3"/>
            </svg>
        </button>
        <ul>
            <?php
                $featuresList = \App\Support\SoftwareFilters::getAllowedSoftwareFilters('features', $softwareCategory->slug);
                $counter = 0;

                foreach( $featuresList as $index => $feature ) {

                    $checked = ( in_array( $feature, $selectedFeatures ) ) ? 'checked' : '';
                    ?>
                        <li>
                            <label class="<?php echo e($checked); ?>" for="features-<?php echo e($counter); ?>">
                                <input id="features-<?php echo e($counter); ?>"
                                       name="features[<?php echo e($counter); ?>]"
                                       <?php echo e($checked); ?>

                                       type="checkbox"
                                       data_name="<?php echo e($feature); ?>"
                                       value="<?php echo e(urlencode( $index )); ?>"><?php echo e($feature); ?>

                            </label>
                        </li>
                    <?php
                    $counter = $counter + 1;
                }
            ?>
        </ul>
    </div>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/software-listing/partials/part/filter_inputs/feature.blade.php ENDPATH**/ ?>