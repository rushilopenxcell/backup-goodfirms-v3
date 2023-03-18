<div class="latest-article-wrapper">
    <a class="article-banner" href="<?php echo e(route('research.view', ['slug' => $research->slug])); ?>">
        <img alt="<?php echo e($research->title); ?>"
             data-src="<?php echo e(asset_url('blog/' . $research->banner, true)); ?>"
             class="lazy"
             width="100%" height="100%">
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
        <div class="article-short-description">
            <p>
                <?php echo $research->listing_description; ?> ... <a href="<?php echo e(route('research.view', ['slug' => $research->slug])); ?>">Read more</a>
            </p>
        </div>
    </div>
</div>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/researches/partials/single-research.blade.php ENDPATH**/ ?>