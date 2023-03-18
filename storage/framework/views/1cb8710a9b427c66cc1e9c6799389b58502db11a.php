<?php $__env->startSection('latestResearch'); ?>
    <?php if(isset($researches) && !$researches->isEmpty()): ?>
        <section id="latest-articles-wrapper"
                 class="<?php echo e(( isset($featuredResearches) && !$featuredResearches->isEmpty()) ? '' : 'inner-list-page'); ?>">
            <div class="container">
                <?php if( isset($featuredResearches) && !$featuredResearches->isEmpty()): ?>
                    <h2>Latest Research</h2>
                <?php endif; ?>
                <div class="latest-articles-list">
                    <?php $__currentLoopData = $researches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $research): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php echo $__env->make('researches.partials.single-research', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <?php echo e($researches->withQueryString()->links('pagination', ['onEachSide' => 2])); ?>

            </div>
        </section>
    <?php endif; ?>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/researches/partials/latest-research.blade.php ENDPATH**/ ?>