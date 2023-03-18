<div class="firm-header">
    <div class="firm-logo">
        <img data-src="<?php echo e($software->logo); ?>" class="lazy" alt="<?php echo e($software->name); ?>">
    </div>
    <h3>
        <span class="position"><?php echo e($indexNo); ?>.</span>
        <?php if($software->is_featured == 2 || $software->is_sponsored == true): ?>
            <a class="title-visit-website" rel="nofollow" href="<?php echo e((isset($software->softwareUrl)) ? $software->softwareUrl->getUrlForCategory($softwareCategory->slug) : $software->website); ?>" target="_blank"><?php echo e($software->name); ?></a>
        <?php else: ?>
            <a class="title-visit-profile" href="<?php echo e(route('software.profile', $software->slug)); ?>" target="_blank"><?php echo e($software->name); ?></a>
        <?php endif; ?>
    </h3>
    <div class="tagline"><?php echo e($software->tagline); ?></div>
    <div class="review-link-wrapper">
        <a target="_blank" href="<?php echo e(route('software.profile', $software->slug)); ?>#reviews" title="Review count of <?php echo e($software->name); ?>" class="review-visit-profile">
            <?php
                $review_counter = (isset($software->total_reviews) && !empty($software->total_reviews)) ? $software->total_reviews : 0;
                $average_rating = number_format($software->average, 1, '.', '');
                $fraction = ($average_rating * 100) / 5;
            ?>
            <span class="star-container">
                <span class="profile-star"></span>
                <span class="fstar" style="width:<?php echo e($fraction); ?>%"></span>
            </span>
            <span class="review-rating"><?php echo e($average_rating); ?><span class="review-count"><?php echo e($review_counter); ?> <?php echo e(\Illuminate\Support\Str::plural('Review', $review_counter)); ?></span></span>
        </a>
    </div>
    <a target="_blank" class="visit-website list-blue-link" rel="nofollow" href="<?php echo e($software->website); ?>">Visit website</a>
</div>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/software-listing/partials/part/list/software_box/header.blade.php ENDPATH**/ ?>