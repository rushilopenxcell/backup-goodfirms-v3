<?php

use Carbon\Carbon;

?>
<?php $__env->startSection('softwareBreadcrumb'); ?>
    <div class="breadcrumb">
        <ul>
            <li><a href="<?php echo e(url('/')); ?>">Home</a></li>
            <li><?php echo e($softwareCategory->h1); ?></li>
            <li class="last_update">
                <?php echo trans_choice('listing.total_software', $softwares->total(), ['total' => $softwares->total()]); ?>

                &nbsp;&nbsp;|&nbsp;&nbsp;<?php echo __('listing.last_updated', ['date' => Carbon::now()->format('M j, Y')]); ?>

            </li>
        </ul>
    </div>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/software-listing/partials/part/breadcrumb.blade.php ENDPATH**/ ?>