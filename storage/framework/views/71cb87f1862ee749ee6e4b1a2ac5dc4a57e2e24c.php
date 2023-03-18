<?php if(isset($listingType) && $listingType == 'industryListing'): ?>
    <?php echo $__env->make('service-listing.partials.list.firm_box.header.industry-listing', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php else: ?>
    <?php echo $__env->make('service-listing.partials.list.firm_box.header.old-listing', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php endif; ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/service-listing/partials/list/firm_box/header.blade.php ENDPATH**/ ?>