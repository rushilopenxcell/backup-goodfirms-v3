<?php $__env->startSection('featuredResearch'); ?>
    <section id="featured-article-wrapper">
        <div class="container">
            <h2>Explore Featured Research</h2>
            <div class="featured-list-of-article">
                <?php $__currentLoopData = $featuredResearches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $research): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($loop->first): ?>
                        <div class="top-featured-article">
                            <a class="article-banner"
                               href="<?php echo e(route('research.view', ['slug' => $research->slug])); ?>">
                                <img
                                    data-src="<?php echo e(asset_url('blog/' . $research->banner, true)); ?>"
                                    alt="<?php echo e($research->title); ?>"
                                    class="lazy"
                                    width="100%"
                                    height="100%">
                            </a>
                            <div class="article-information">
                                <div class="article-tags">
                                    <?php if(isset($research->softwareCategory) && !empty($research->softwareCategory)): ?>
                                        <a href="<?php echo e(route('research.software.category', ['categorySlug' => $research->softwareCategory->slug])); ?>">
                                            <?php echo e($research->softwareCategory->name); ?>

                                        </a>
                                    <?php endif; ?>

                                    <?php if(isset($research->category) && !empty($research->category)): ?>
                                        <a href="<?php echo e(route('research.service.category', ['categorySlug' => $research->category->slug4])); ?>">
                                            <?php echo e($research->category->name); ?>

                                        </a>
                                    <?php endif; ?>

                                    <?php if(!empty($research->type)): ?>
                                        <a href="<?php echo e(url('/research?type=' . $research->type->slug)); ?>"><?php echo e($research->type->name); ?></a>
                                    <?php endif; ?>
                                </div>
                                <h3 class="article-title">
                                    <a href="<?php echo e(route('research.view', ['slug' => $research->slug])); ?>"><?php echo e($research->title); ?></a>
                                </h3>
                                <div class="resource-short-description">
                                    <p>
                                        <?php echo $research->listing_description; ?> ... <a href="<?php echo e(route('research.view', ['slug' => $research->slug])); ?>">Read more</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php if($loop->index == 1): ?>
                            <div class="other-featured-article">
                        <?php endif; ?>
                                <div class="featured-article">
                                    <a class="article-banner" href="<?php echo e(route('research.view', ['slug' => $research->slug])); ?>">
                                        <img
                                            data-src="<?php echo e(asset_url('blog/' . $research->banner, true)); ?>"
                                            alt="<?php echo e($research->title); ?>"
                                            class="lazy"
                                            width="100%"
                                            height="100%">
                                    </a>
                                    <div class="article-information">
                                        <div class="article-tags">
                                            <?php if(isset($research->softwareCategory) && !empty($research->softwareCategory)): ?>
                                                <a href="<?php echo e(route('research.software.category', ['categorySlug' => $research->softwareCategory->slug])); ?>">
                                                    <?php echo e($research->softwareCategory->name); ?>

                                                </a>
                                            <?php endif; ?>

                                            <?php if(isset($research->category) && !empty($research->category)): ?>
                                                <a href="<?php echo e(route('research.service.category', ['categorySlug' => $research->category->slug4])); ?>">
                                                    <?php echo e($research->category->name); ?>

                                                </a>
                                            <?php endif; ?>

                                            <?php if(!empty($research->type)): ?>
                                                <a href="<?php echo e(url('/research?type=' . $research->type->slug)); ?>"><?php echo e($research->type->name); ?></a>
                                            <?php endif; ?>
                                        </div>
                                        <h3 class="article-title">
                                            <a href="<?php echo e(route('research.view', ['slug' => $research->slug])); ?>"><?php echo e($research->title); ?></a>
                                        </h3>
                                    </div>
                                </div>
                        <?php if($loop->last): ?>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/researches/partials/featured-research.blade.php ENDPATH**/ ?>