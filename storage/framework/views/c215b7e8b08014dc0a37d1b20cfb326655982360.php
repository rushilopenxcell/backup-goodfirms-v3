<?php $__env->startSection('deploymentFilterInput'); ?>
    <div class="filter-input filter-deployment">
        <?php
            $selectionLabel = '';
            $selectedDeployments = \App\Support\SoftwareFilters::getOptimizeSelectedFilters('deployments');

            if( sizeof( $selectedDeployments ) == 1 )
                $selectionLabel = array_values($selectedDeployments)[0];
            else if( sizeof( $selectedDeployments ) > 1 )
                $selectionLabel = sizeof( $selectedDeployments ) . ' Selections';
        ?>
        <button type="button" class="filter-selection <?php echo e(( !empty( $selectedDeployments ) ) ? 'selected' : ''); ?>">Deployment
            <span class="filter-selected"><?php echo e($selectionLabel); ?></span>
            <svg width="10px" height="6px" viewBox="0 0 10 6" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                <path d="M1.073.25L-.018 1.341l4.586 4.586 4.586-4.586L8.063.25 4.568 3.745z" fill="#3a7af3"/>
            </svg>
        </button>
        <ul>
            <?php
                $deploymentsList = \App\Support\SoftwareFilters::getAllowedSoftwareFilters('deployments');
                $counter = 0;

                foreach ($deploymentsList as $index => $deployment) {

                    $checked = ( in_array( $deployment, $selectedDeployments ) ) ? 'checked' : '';
                    ?>
                        <li>
                            <label class="<?php echo e($checked); ?>" for="deployments-<?php echo e($counter); ?>">
                                <input id="deployments-<?php echo e($counter); ?>"
                                       name="deployments[<?php echo e($counter); ?>]"
                                       <?php echo e($checked); ?>

                                       type="checkbox"
                                       data_name="<?php echo e($deployment); ?>"
                                       value="<?php echo e(urlencode( $index )); ?>"><?php echo e($deployment); ?>

                            </label>
                        </li>
                    <?php
                    $counter = $counter + 1;
                }
            ?>
        </ul>
    </div>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/software-listing/partials/part/filter_inputs/deployment.blade.php ENDPATH**/ ?>