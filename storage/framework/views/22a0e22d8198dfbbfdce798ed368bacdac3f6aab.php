<?php $__env->startSection('serviceTab'); ?>
    <?php if(isset($listingType) && $listingType == 'oldListing'): ?>
        <?php echo $__env->make('service-listing.partials.tab.old-tab', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->yieldContent('tab'); ?>
    <?php elseif(isset($listingType) && $listingType == 'seoListing'): ?>
        <?php echo $__env->make('service-listing.partials.tab.seo-tab', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->yieldContent('tab'); ?>
    <?php elseif(isset($listingType) && $listingType == 'industryListing'): ?>
    <?php else: ?>
        <?php echo $__env->make('service-listing.partials.tab.old-tab', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->yieldContent('tab'); ?>
    <?php endif; ?>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/service-listing/partials/tab.blade.php ENDPATH**/ ?>