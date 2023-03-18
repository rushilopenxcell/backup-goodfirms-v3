<li class="firm-wrapper" entity-name="<?php echo e($company['company_name']); ?>" entity-id="<?php echo e($company['id']); ?>">
    <?php echo $__env->make('service-listing.partials.list.firm_box.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <div class="firm-container">
        <?php echo $__env->make('service-listing.partials.list.firm_box.description', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('service-listing.partials.list.firm_box.services', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
</li>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/service-listing/partials/list/firm-detail.blade.php ENDPATH**/ ?>