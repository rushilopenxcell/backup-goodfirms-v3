<?php $__env->startSection('devicesSupportedFilterInput'); ?>
    <div class="filter-input devices-supported">
        <?php
            $selectionLabel = '';
            $selectedDevices = \App\Support\SoftwareFilters::getOptimizeSelectedFilters('devices');

            if( sizeof( $selectedDevices ) == 1 )
                $selectionLabel = array_values($selectedDevices)[0];
            else if( sizeof( $selectedDevices ) > 1 )
                $selectionLabel = sizeof( $selectedDevices ) . ' Selections';
        ?>
        <button type="button" class="filter-selection <?php echo e(( !empty( $selectedDevices ) ) ? 'selected' : ''); ?>">Devices Supported
            <span class="filter-selected"><?php echo e($selectionLabel); ?></span>
            <svg width="10px" height="6px" viewBox="0 0 10 6" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                <path d="M1.073.25L-.018 1.341l4.586 4.586 4.586-4.586L8.063.25 4.568 3.745z" fill="#3a7af3"/>
            </svg>
        </button>
        <ul>
            <?php
                $devicesList = \App\Support\SoftwareFilters::getAllowedSoftwareFilters('devices');
                $counter = 0;

                foreach ($devicesList as $index => $device) {

                    $checked = ( in_array( $device, $selectedDevices ) ) ? 'checked' : '';
                    ?>
                        <li>
                            <label class="<?php echo e($checked); ?>" for="devices-<?php echo e($counter); ?>">
                                <input id="devices-<?php echo e($counter); ?>"
                                       name="devices[<?php echo e($counter); ?>]"
                                       <?php echo e($checked); ?>

                                       type="checkbox"
                                       data_name="<?php echo e($device); ?>"
                                       value="<?php echo e(urlencode( $device )); ?>"><?php echo e($device); ?>

                            </label>
                        </li>
                    <?php
                    $counter = $counter + 1;
                }
            ?>
        </ul>
    </div>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/software-listing/partials/part/filter_inputs/devices-supported.blade.php ENDPATH**/ ?>