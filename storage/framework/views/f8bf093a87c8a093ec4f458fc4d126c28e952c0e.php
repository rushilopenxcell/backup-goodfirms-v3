<?php
    $pageno = ( !empty($companiesList) && isset($companiesList['current_page']) ) ? $companiesList['current_page'] : 0;
    $limitno = ( !empty($companiesList) && isset($companiesList['per_page']) ) ? $companiesList['per_page'] : 0;
    $counterno = ($pageno * $limitno) - $limitno + 1;
    $sponsoerEnd = 0;
?>

<?php echo $__env->make('service-listing.partials.list.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php $__env->startSection('serviceList'); ?>
    <section id="service-providers" class="firms-wrapper">
        <div class="container">
            <?php echo $__env->yieldContent('serviceListHeader'); ?>
            <div class="directory-list">
                <?php if(isset($companiesList) && (isset($companiesList['data']) && !empty($companiesList['data']))): ?>
                    <ul class="firm-directory-list">
                        <?php $__currentLoopData = $companiesList['data']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                            <?php echo $__env->make('service-listing.partials.list.firm-detail', ['company' => $company, 'counterno' => $counterno], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                            <?php if(!$loop->last && ($company['sponsor_type'] <= 0 && ( $pageno == 1 && $sponsoerEnd == 0 ) && request()->query('sort_by') != '1' )): ?>
                                <li class="call-to-action-banner">
                                    <div class="cta-wrapper firm-wrapper">
                                        <div class="cta-information">
                                            <h4>Need assistance in finding the best match for your requirements?</h4>
                                            <p>Let experts help you find the top industry players</p>
                                        </div>
                                        <a href="<?php echo e(route('companyRecommendation')); ?>" class="cta-link">Get a Personalized Shortlist</a>
                                    </div>
                                </li>
                                <?php ($sponsoerEnd++); ?>
                            <?php endif; ?>

                            <?php ($counterno++); ?>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>

                    <?php echo $__env->make('service-listing.partials.bottom-cta', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    <?php echo $__env->make('service-listing.partials.pagination', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                    <?php echo $__env->yieldContent('bottomCTA'); ?>
                    <?php echo $__env->yieldContent('serviceListingPagination'); ?>

                <?php else: ?>
                    <?php echo $__env->make('service-listing.partials.list.empty', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    <?php echo $__env->yieldContent('serviceEmptyList'); ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/service-listing/list.blade.php ENDPATH**/ ?>