<div class="firm-description">
    <p class="firm-short-description"><?php echo listing_company_description($directoryContent, $company); ?></p>
    <div class="firm-top-review">
        <?php
            if( (isset($companyReviews) && isset($companyReviews[$company['id']])) && !empty($companyReviews[$company['id']]) ) {
                $companyReview = $companyReviews[$company['id']];
                ?>
                    <div class="reviewer-image">
                        <img alt="<?php echo e($companyReview['client_name']); ?>" class="lazy" data-src="<?php echo e($companyReview['client_img']); ?>">
                    </div>
                    <div class="review-information">
                        <div class="review-conclusion">"<?= $companyReview['conclusion'] ?>"</div>
                        <?php
                            $reviewerInfo = $companyReview['client_name'];

                            if ($companyReview['position'])
                                $reviewerInfo .= ', ' . $companyReview['position'] . ' at ' . $companyReview['client_company_name'];
                        ?>
                        <div class="reviewer-info">
                            <div class="reviewer-about"><?php echo e($reviewerInfo); ?></div>
                            <span class="custom_tooltip" data-content="<i>Verified</i>"><i class="icon-verified"></i></span>
                        </div>
                    </div>
                <?php
            } else {
                ?><a href="" target="_blank">"Be the first one to review <?php echo e($company['company_name']); ?>"</a><?php
            }
        ?>
    </div>
</div>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/service-listing/partials/list/firm_box/description.blade.php ENDPATH**/ ?>