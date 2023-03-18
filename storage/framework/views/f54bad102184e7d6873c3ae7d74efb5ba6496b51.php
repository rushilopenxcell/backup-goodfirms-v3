<?php $__env->startSection('serviceFilterInput'); ?>
    <div class="filter-input categories-filter" filter-param="service_categories">
        <?php
            $selectedServices = \App\Support\ServiceFilters::getOptimizeSelectedFilters('services');
            $selectionLabel = '';

            if( sizeof( $selectedServices ) == 1 )
                $selectionLabel = array_values($selectedServices)[0];
            else if( sizeof( $selectedServices ) > 1 )
                $selectionLabel = sizeof( $selectedServices ) . ' Selections';
        ?>
        <button type="button" class="filter-selection <?php echo e(( !empty( $selectedServices ) ) ? 'selected' : ''); ?>">Services
            <span class="filter-selected"><?php echo e($selectionLabel); ?></span>
            <svg width="10px" height="6px" viewBox="0 0 10 6" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                <path d="M1.073.25L-.018 1.341l4.586 4.586 4.586-4.586L8.063.25 4.568 3.745z" fill="#3a7af3"/>
            </svg>
        </button>
        <ul class="filter-input-ul">
            <li>
                <input type="text"
                       class="cate-filter"
                       placeholder="Search"
                       autocomplete="off"
                       value="rrr"
                       spellcheck="false">
            </li>
            <?php
                $services = \App\Support\ServiceFilters::getAllowedServiceFilters('services');
                $counter = 0;

                if(isset($category_id))
                    unset($services[$category_id]);

                foreach( $services as $index => $service ) {

                    $checked = ( in_array( $service, $selectedServices ) ) ? 'checked' : '';
                    ?>
                        <li class="<?php echo e($checked); ?>">
                            <label class="<?php echo e($checked); ?>" data-label="services-<?php echo e($counter); ?>">
                                <input lab-index="services-<?php echo e($counter); ?>"
                                       name="services[<?php echo e($counter); ?>]"
                                       <?php echo e($checked); ?>

                                       type="checkbox"
                                       data_name="<?php echo e($service); ?>"
                                       value="<?php echo e(urlencode( $index )); ?>"><?php echo e($service); ?>

                            </label>
                        </li>
                    <?php
                    $counter = $counter + 1;
                }
            ?>
        </ul>
    </div>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/service-listing/partials/filter_inputs/service.blade.php ENDPATH**/ ?>