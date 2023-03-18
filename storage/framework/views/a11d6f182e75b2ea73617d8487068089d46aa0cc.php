<?php echo $__env->make('service-listing.partials.breadcrumb', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('service-listing.partials.intro', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('service-listing.partials.tab', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php $__env->startSection('serviceHeader'); ?>
    <section id="header">
        <div class="container">
            <?php echo $__env->yieldContent('serviceBreadcrumb'); ?>
            <?php echo $__env->yieldContent('serviceIntroduction'); ?>
            <?php echo $__env->yieldContent('serviceTab'); ?>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/service-listing/header.blade.php ENDPATH**/ ?>