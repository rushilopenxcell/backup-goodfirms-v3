<li class="software-firm firm-wrapper" id="<?php echo e($software->slug); ?>" entity-name="<?php echo e($software->name); ?>" entity-slug="<?php echo e($software->slug); ?>" entity-id="<?php echo e($software->_id); ?>">
    <?php echo $__env->make('software-listing.partials.part.list.software_box.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <div class="firm-container">
        <?php echo $__env->make('software-listing.partials.part.list.software_box.description', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('software-listing.partials.part.list.software_box.services', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
</li>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/software-listing/partials/part/list/software-detail.blade.php ENDPATH**/ ?>