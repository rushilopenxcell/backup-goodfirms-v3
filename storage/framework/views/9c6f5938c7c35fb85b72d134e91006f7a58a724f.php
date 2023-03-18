<?php echo $__env->make('flash-message', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('layouts.partials.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('layouts.partials.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php $__env->startSection('head_css'); ?>
    <?php echo $__env->yieldContent('css'); ?>
<?php $__env->stopSection(); ?>

<?php if(auth()->guard()->guest()): ?>
    <?php $__env->startSection('body_class', ''); ?>
<?php else: ?>
    <?php $__env->startSection('body_class', 'logged-in'); ?>
<?php endif; ?>

<?php $__env->startSection('body'); ?>
    <?php echo $__env->yieldContent('header'); ?>
    <?php echo $__env->yieldContent('content'); ?>
    <?php echo $__env->yieldContent('footer'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('footer_js'); ?>
    <script type="text/javascript">
        const STATIC_ASSET_URL = '<?php echo e(env('STATIC_ASSET_URL', 'https://assets.goodfirms.co')); ?>',
            DEFAULT_SEARCH_ACTION = '<?php echo e(route('search')); ?>',
            DEFAULT_SEARCH_ALGOLIA_ACTION = '<?php echo e(route('search.algolia')); ?>',
            DEFAULT_SEARCH_CATEGORY_ACTION = '<?php echo e(route('search.category')); ?>',
            DEFAULT_SEARCH_LOCATION_ACTION = '<?php echo e(route('search.location')); ?>';
    </script>
    <script type="text/javascript" src="<?php echo e(asset_url('static/js/common.js')); ?>"></script>
    <?php echo $__env->yieldContent('js'); ?>

    <?php if(trim($__env->yieldPushContent('inline_js'))): ?>
        <script type="text/javascript">
            window.onload = function () {
                <?php echo $__env->yieldPushContent('inline_js'); ?>
            }
        </script>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/layouts/default.blade.php ENDPATH**/ ?>