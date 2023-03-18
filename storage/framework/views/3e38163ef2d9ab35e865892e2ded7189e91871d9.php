<?php echo $__env->make('software-review.partials.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('software-review.partials.usage-form', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php $__env->startSection('content'); ?>
    <main class="review-wrapper">
        <?php echo $__env->yieldContent('defaultHeader'); ?>
        <?php echo $__env->yieldContent('usageForm'); ?>
    </main>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>
    <link rel="stylesheet" href="<?php echo e(asset_url('/static/css/select2.min.css', true)); ?>">
    <link rel="stylesheet" href="<?php echo e(asset_url('/static/css/review.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
    <script type="text/javascript" src="<?php echo e(asset_url('static/js/select2.min.js', true)); ?>"></script>
    <script type="text/javascript" src="<?php echo e(asset_url('static/js/customSelectionAdapter.min.js', true)); ?>"></script>
    <script type="text/javascript" src="<?php echo e(asset_url('static/js/jquery.validate.min.js', true)); ?>"></script>
    <script type="text/javascript" src="<?php echo e(asset_url('static/js/usageReview.js')); ?>"></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.review', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/software-review/usage.blade.php ENDPATH**/ ?>