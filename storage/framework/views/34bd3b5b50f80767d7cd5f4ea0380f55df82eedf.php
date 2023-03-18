<?php echo $__env->make('service-review.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('service-review.defaultContent', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php $__env->startSection('content'); ?>
    <main class="review-wrapper">
        <?php echo $__env->yieldContent('defaultHeader'); ?>
        <?php echo $__env->yieldContent('defaultContent'); ?>
    </main>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>
    <link rel="stylesheet" href="<?php echo e(asset_url('static/css/review.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
    <script type="text/javascript" src="<?php echo e(asset_url('/static/js/review.js')); ?>"></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.review', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/service-review/index.blade.php ENDPATH**/ ?>