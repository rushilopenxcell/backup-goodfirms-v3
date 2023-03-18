<?php $__env->startSection('serviceIntroduction'); ?>
    <?php if(isset($listingType) && $listingType == 'seoListing'): ?>
        <?php echo $__env->make('service-listing.partials.intro.seo-listing', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->yieldContent('introduction'); ?>
    <?php elseif(isset($listingType) && $listingType == 'industryListing'): ?>
        <?php echo $__env->make('service-listing.partials.intro.industry-listing', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->yieldContent('introduction'); ?>
    <?php else: ?>
        <?php echo $__env->make('service-listing.partials.intro.old-listing', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->yieldContent('introduction'); ?>
    <?php endif; ?>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/service-listing/partials/intro.blade.php ENDPATH**/ ?>