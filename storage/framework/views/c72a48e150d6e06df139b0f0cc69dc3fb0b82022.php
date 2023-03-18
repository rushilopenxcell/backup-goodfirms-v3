<div class="firm-header">
        <?php
            if ($company['sponsor_type'] > 0)
                $companyWebsite = sponsor_company_url($company['id'], $focus_id, $parent_focus_id, $sponsorCompanyUrls, $company['website']);
            else
                $companyWebsite = route('company.profile', ['slug' => $company['slug']]);
        ?>
        <a class="firm-logo" href="<?php echo e($companyWebsite); ?>" target="_blank" <?php echo ($company['sponsor_type'] > 0) ? 'rel="nofollow"' : ''; ?>>
            <img alt="<?php echo e($company['company_name']); ?>" class="lazy" data-src="<?php echo e($company['company_pic']); ?>"/>
        </a>
        <h3>
            <span class="position"><?php echo e($counterno); ?>. </span>
            <?php if($company['sponsor_type'] > 0): ?>
                <a class="visit-website list-service-website-visit" href="<?php echo e($companyWebsite); ?>" target="_blank" rel="nofollow"><?php echo e($company['company_name']); ?></a>
            <?php else: ?>
                <a class="detail_page list-service-profile-visit" href="<?php echo e($companyWebsite); ?>" target="_blank"><?php echo e($company['company_name']); ?></a>
            <?php endif; ?>
        </h3>
        <div class="tagline"><?php echo e($company['tagline']); ?></div>
        <div class="review-link-wrapper">
            <?php
                $review_counter = (isset($company['total_reviews']) && !empty($company['total_reviews'])) ? $company['total_reviews'] : 0;
                $average_rating = number_format($company['final_average_rating'], 1, '.', '');
                $fraction = ($average_rating * 100) / 5;
            ?>
            <a href="<?php echo e(route('company.profile', ['slug' => $company['slug']])); ?>#reviews" target="_blank" title="Review count of <?php echo e($company['company_name']); ?>" class="visit-profile">
            <span class="star-container">
                <span class="profile-star"></span>
                <span class="fstar" style="width: <?php echo e($fraction); ?>%"></span>
            </span>
                <span class="review-rating"><?php echo e($average_rating); ?><span class="review-count"><?php echo e($review_counter); ?> <?php echo e(\Illuminate\Support\Str::plural('Review', $review_counter)); ?></span></span>
            </a>
        </div>
        <a class="visit-website list-service-website-visit list-blue-link" href="<?php echo e(($company['sponsor_type'] > 0) ? $companyWebsite : $company['website']); ?>" target="_blank" rel="nofollow">Visit website</a>
    </div>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/service-listing/partials/list/firm_box/header/old-listing.blade.php ENDPATH**/ ?>