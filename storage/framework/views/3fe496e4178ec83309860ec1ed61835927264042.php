<?php echo $__env->make('software-listing.partials.part.breadcrumb', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('software-listing.partials.part.intro', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->startSection('softwareHeader'); ?>
    <section id="software-list-header">
        <div class="container">
            <?php echo $__env->yieldContent('softwareBreadcrumb'); ?>
            <?php echo $__env->yieldContent('softwareIntroduction'); ?>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/software-listing/partials/header.blade.php ENDPATH**/ ?>