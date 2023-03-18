<?php $__env->startSection('companySizeFilterInput'); ?>
    <div class="filter-input target-company-size">
        <?php
            $selectionLabel = '';
            $selectedUsers = \App\Support\SoftwareFilters::getOptimizeSelectedFilters('users');

            if( sizeof( $selectedUsers ) == 1 )
                $selectionLabel = array_values($selectedUsers)[0];
            else if( sizeof( $selectedUsers ) > 1 )
                $selectionLabel = sizeof( $selectedUsers ) . ' Selections';
        ?>
        <button type="button" class="filter-selection <?php echo e(( !empty( $selectedUsers ) ) ? 'selected' : ''); ?>">Target Company Size
            <span class="filter-selected"><?php echo e($selectionLabel); ?></span>
            <svg width="10px" height="6px" viewBox="0 0 10 6" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                <path d="M1.073.25L-.018 1.341l4.586 4.586 4.586-4.586L8.063.25 4.568 3.745z" fill="#3a7af3"/>
            </svg>
        </button>
        <ul>
            <?php
                $usersList = \App\Support\SoftwareFilters::getAllowedSoftwareFilters('users');
                $counter = 0;

                foreach ($usersList as $index => $user) {

                    $checked = ( in_array( $user, $selectedUsers ) ) ? 'checked' : '';
                    ?>
                        <li>
                            <label class="<?php echo e($checked); ?>" for="users-<?php echo e($counter); ?>">
                                <input id="users-<?php echo e($counter); ?>"
                                       name="users[<?php echo e($counter); ?>]"
                                       <?php echo e($checked); ?>

                                       type="checkbox"
                                       data_name="<?php echo e($user); ?>"
                                       value="<?php echo e(urlencode( $index )); ?>"><?php echo e($user); ?>

                            </label>
                        </li>
                    <?php
                    $counter = $counter + 1;
                }
            ?>
        </ul>
    </div>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/software-listing/partials/part/filter_inputs/company-size.blade.php ENDPATH**/ ?>