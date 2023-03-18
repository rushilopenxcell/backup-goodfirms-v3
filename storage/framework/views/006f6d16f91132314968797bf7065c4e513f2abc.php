<?php echo $__env->make('researches.partials.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('researches.partials.scroll-cta', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php $__env->startSection('content'); ?>
    <main class="insights">
        <?php echo $__env->yieldContent('researchHeader'); ?>

        <?php if($researches->currentPage() == 1 && Route::currentRouteName() !== 'research.software.category' && Route::currentRouteName() !== 'research.service.category' && empty($type)): ?>

            <?php if( isset($featuredResearches) && !$featuredResearches->isEmpty()): ?>
                <?php echo $__env->make('researches.partials.featured-research', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php echo $__env->make('researches.partials.newsletter', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php echo $__env->yieldContent('featuredResearch'); ?>
                <?php echo $__env->yieldContent('newsletter'); ?>
            <?php endif; ?>

            <?php echo $__env->make('researches.partials.latest-research', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php echo $__env->yieldContent('latestResearch'); ?>
        <?php endif; ?>

        <?php if($researches->currentPage() > 1 || Route::currentRouteName() == 'research.software.category' || Route::currentRouteName() == 'research.service.category' || isset($type)): ?>

            <?php echo $__env->make('researches.partials.list', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php echo $__env->yieldContent('researchList'); ?>
        <?php endif; ?>

        <?php echo $__env->yieldContent('scrollCTA'); ?>
    </main>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>
    <link rel="stylesheet" href="<?php echo e(asset_url('static/css/blog.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>

    <script type="text/javascript">

        <?php if($researches->currentPage() == 1 && Route::currentRouteName() !== 'research.software.category' && Route::currentRouteName() !== 'research.service.category' && empty($type)): ?>
            <?php if( isset($featuredResearches) && !$featuredResearches->isEmpty()): ?>
                $.when(
                    $.getScript( "<?php echo e(asset_url('static/js/jsvalidation/jsvalidation.min.js', true)); ?>" ),
                    $.Deferred(function( deferred ){
                        $( deferred.resolve );
                    })
                ).done(function() {
                    <?php echo JsValidator::formRequest('App\Http\Requests\ResearchSubscription', 'form#subscribe-form')->view('vendor.jsvalidation.research-subscription'); ?>

                });
            <?php endif; ?>
        <?php endif; ?>

        $(document).ready(function () {

            $(window).on("scroll.detectScrollToRequiredPosition", (t = .25 * $(document).height(),
                    function () {
                        $(this).scrollTop() >= t && (function () {
                            let t = "slideInResearchCtaSeen";
                            if (!sessionStorage.getItem(t)) {
                                let i = $("#researchCta");
                                i.addClass("show"),
                                    sessionStorage.setItem(t, "true");
                                i.on("click", ".close-slide", (function () {
                                        i.addClass("out"),
                                            setTimeout((function () {
                                                    i.hide()
                                                }
                                            ), 2000)
                                    }
                                ))
                            }
                        }(),
                            $(window).off("scroll.detectScrollToRequiredPosition"))
                    }
            ));
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.default', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/researches/index.blade.php ENDPATH**/ ?>