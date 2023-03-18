<?php $__env->startSection('reviewFilterInput'); ?>
    <div class="filter-input review-filter" filter-param="service_reviews">
        <?php
            $counter = 0;
            $selectedReview = \App\Support\ServiceFilters::getOptimizeSelectedFilters('reviews');
            $selectedReview = (!empty($selectedReview)) ? $selectedReview : 'all';
            $reviewList = \App\Support\ServiceFilters::getAllowedServiceFilters('reviews');
            $selectionLabel = $reviewList[$selectedReview];
        ?>
        <button type="button" class="filter-selection <?php echo e(($selectedReview != 'all') ? 'selected' : ''); ?>">Reviews
            <span class="filter-selected"><?php echo e($selectionLabel); ?></span>
            <svg width="10px" height="6px" viewBox="0 0 10 6" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                <path d="M1.073.25L-.018 1.341l4.586 4.586 4.586-4.586L8.063.25 4.568 3.745z" fill="#3a7af3"/>
            </svg>
        </button>
        <ul>
            <?php
                foreach( $reviewList as $index => $review ) {

                    $checked = ( $index == $selectedReview ) ? 'checked' : '';
                    ?>
                        <li class="radio-group <?php echo e($checked); ?>">
                            <label class="<?php echo e($checked); ?>" data-label="reviews-<?php echo e($counter); ?>">
                                <input lab-index="reviews-<?php echo e($counter); ?>"
                                       name="reviews"
                                       <?php echo e($checked); ?>

                                       type="radio"
                                       data_name="<?php echo e($review); ?>"
                                       value="<?php echo e(urlencode( $index )); ?>"><?php echo e($review); ?>

                            </label>
                        </li>
                    <?php
                    $counter = $counter + 1;
                }
            ?>
        </ul>
    </div>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/service-listing/partials/filter_inputs/review.blade.php ENDPATH**/ ?>