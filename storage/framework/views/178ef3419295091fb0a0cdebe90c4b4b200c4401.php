    <?php if($message = Session::get('success')): ?>
        <?php $__env->startPush('inline_js'); ?>
            notificationMessage("<?php echo e($message); ?>", 'alert-success');
        <?php $__env->stopPush(); ?>
    <?php endif; ?>


    <?php if($message = Session::get('error')): ?>
        <?php $__env->startPush('inline_js'); ?>
            notificationMessage("<?php echo e($message); ?>", 'alert-danger');
        <?php $__env->stopPush(); ?>
    <?php endif; ?>

<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/flash-message.blade.php ENDPATH**/ ?>