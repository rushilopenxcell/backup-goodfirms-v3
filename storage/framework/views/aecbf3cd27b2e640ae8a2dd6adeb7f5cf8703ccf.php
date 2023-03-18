<div class="firm-description">
    <p class="firm-short-description">
        <?php echo e((strlen(strip_tags($software->summary)) > 400) ? substr($software->summary, 0, 400) . "..." : $software->summary); ?><a target="_blank" class="profile-link" href="<?php echo e(route('software.profile', $software->slug)); ?>">read more about <?php echo e($software->name); ?></a>
    </p>
    <div class="firm-top-review">
        <?php if(isset($software->review) && !empty($software->review)): ?>
            <div class="reviewer-image">
                <img property="image" class="lazy" data-src="<?php echo e($software->review['client_img']); ?>" alt="<?php echo e($software->review['client_name']); ?>">
            </div>
            <div class="review-information">
                <q class="review-conclusion"><?php echo e($software->review['title']); ?></q>
                <div class="reviewer-info">
                    <div class="reviewer-about"><?php echo e($software->review['client_name']); ?> <?php echo e(!empty($software->position)? ', ' . $software->position . ' at ' . $software->client_company_name : ""); ?></div>
                    <span class="custom_tooltip" data-content="<i>Verified</i>" data-container="body">
                        <i class="icon-verified"></i>
                    </span>
                </div>
            </div>
        <?php else: ?>
            <a href="javascript:;" target="_blank">"Be the first one to review <?php echo e($software->name); ?>"</a>
        <?php endif; ?>
    </div>
</div>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/software-listing/partials/part/list/software_box/description.blade.php ENDPATH**/ ?>