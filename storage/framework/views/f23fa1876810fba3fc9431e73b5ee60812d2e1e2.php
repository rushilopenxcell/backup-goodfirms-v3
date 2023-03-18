<?php $__env->startSection('employeeFilterInput'); ?>
    <div class="filter-input employee-filter" filter-param="service_employees">
        <?php
        $selectedEmployees = \App\Support\ServiceFilters::getOptimizeSelectedFilters('employees');
        $selectionLabel = '';

        if( sizeof( $selectedEmployees ) == 1 )
            $selectionLabel = array_values($selectedEmployees)[0];
        else if( sizeof( $selectedEmployees ) > 1 )
            $selectionLabel = sizeof( $selectedEmployees ) . ' Selections';
        ?>
        <button type="button" class="filter-selection <?php echo e(( !empty( $selectedEmployees ) ) ? 'selected' : ''); ?>">Employees
            <span class="filter-selected"><?php echo e($selectionLabel); ?></span>
            <svg width="10px" height="6px" viewBox="0 0 10 6" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                <path d="M1.073.25L-.018 1.341l4.586 4.586 4.586-4.586L8.063.25 4.568 3.745z" fill="#3a7af3"/>
            </svg>
        </button>
        <ul>
            <?php
                $employeeList = \App\Support\ServiceFilters::getAllowedServiceFilters('employees');
                $counter = 0;

                foreach( $employeeList as $index => $employee ) {

                    $checked = ( in_array( $employee, $selectedEmployees ) ) ? 'checked' : '';
                    ?>
                        <li>
                            <label class="<?php echo e($checked); ?>" data-label="employees-<?php echo e($counter); ?>">
                                <input lab-index="employees-<?php echo e($counter); ?>"
                                       name="employees[<?php echo e($counter); ?>]"
                                       <?php echo e($checked); ?>

                                       type="checkbox"
                                       data_name="<?php echo e($employee); ?>"
                                       value="<?php echo e(urlencode( $employee )); ?>"><?php echo e($employee); ?>

                            </label>
                        </li>
                    <?php
                    $counter = $counter + 1;
                }
            ?>
        </ul>
    </div>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/service-listing/partials/filter_inputs/employee.blade.php ENDPATH**/ ?>