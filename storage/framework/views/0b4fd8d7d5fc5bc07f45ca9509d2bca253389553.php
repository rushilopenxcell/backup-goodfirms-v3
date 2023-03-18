<?php
    /**
    * @var \App\Models\SoftwareCategory $softwareCategory
    * @var \App\Models\Software[] $softwares
    */

    $sortBy = array('relevance' => 'Sponsored', 'reviews' => 'Most Reviews', 'rate' => 'Highest Rated');
    $indexNo = ($softwares->currentPage() * $softwares->perPage()) - $softwares->perPage() + 1;
?>

<?php echo $__env->make('software-listing.partials.part.list.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php $__env->startSection('softwareList'); ?>
    <section id="software-providers" class="firms-wrapper">
        <div class="container">
            <?php echo $__env->yieldContent('softwareListHeader'); ?>
            <div class="directory-list">
                <?php if(isset($softwares) && !$softwares->isEmpty()): ?>
                    <ul class="firm-directory-list">
                        <?php $__currentLoopData = $softwares; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $software): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo $__env->make('software-listing.partials.part.list.software-detail', ['software' => $software, 'index' => $indexNo], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                            <?php ($indexNo++); ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                    <?php echo e($softwares->withQueryString()->links('software-listing.partials.pagination', ['onEachSide' => 2])); ?>

                <?php else: ?>
                    <?php echo $__env->make('software-listing.partials.part.list.empty', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    <?php echo $__env->yieldContent('softwareEmptyList'); ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/software-listing/partials/list.blade.php ENDPATH**/ ?>