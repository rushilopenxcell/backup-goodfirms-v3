

<?php $__env->startSection('reviews'); ?>
    <section id="reviews" class="all-reviews-wrapper">
        <div class="container">

            <h2>Reviews
                <button type="button" class="collapse"></button>
            </h2>
            <div class="reviews-filter-section">
                <?php
                    $final_average_rating = !is_null($company->average_review) ? $company->final_average_rating : 0;
                    $companyAverage = number_format($final_average_rating, 1, '.', '');
                ?>
                <div class="reviews-star-wrapper">
                    <span class="star-container"><span class="rating-star"></span><span class="filled-star" style="width:<?php echo e(($companyAverage*100)/5); ?>%"></span></span>
                    <span class="review-rating"><?php echo e($companyAverage); ?></span>
                    <span class="review-count"><?php echo e($company->total_reviews); ?> Reviews</span>
                </div>
                <div class="reviews-filter-input review_filter">
                    <label class="reviews-filter-input-label">Services:</label>
                    <div class="reviews-filter-select" id="servicesSelectBox"
                         data-query="<?php echo e(json_encode(request()->query->all())); ?>">
                        <button type="button" class="filter-selection "><span class="filter-selected"></span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="6">
                                <path fill="#3A7AF3" fill-rule="nonzero"
                                      d="M1.073.25-.018 1.341l4.586 4.586 4.586-4.586L8.063.25 4.568 3.745z"/>
                            </svg>
                        </button>
                        <ul>
                            <li class="<?php echo e(request()->query->has('filter_by_service') ? "" : "checked"); ?>" disabled>All
                                Services
                            </li>
                            <?php $__currentLoopData = $userFoci; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $userFocus): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if($userFocus->category->reviews()->where('publish_status', 1)->where('company_profile_id', $company->id)->exists()): ?>
                                    <li data-filter="<?php echo e($userFocus->category->id); ?>"
                                        class="<?php echo e(request()->query->has('filter_by_service') && request()->query('filter_by_service') == $userFocus->category->id ? "checked" : ""); ?>"><?php echo e($userFocus->category->name); ?></li>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                </div>
                <div class="reviews-filter-input review_sort_by">
                    <label class="reviews-filter-input-label">Sort By:</label>
                    <div class="reviews-filter-select" id="sortSelectBox"
                         data-query="<?php echo e(json_encode(request()->query->all())); ?>">
                        <button type="button" class="filter-selection "><span class="filter-selected"></span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="6">
                                <path fill="#3A7AF3" fill-rule="nonzero"
                                      d="M1.073.25-.018 1.341l4.586 4.586 4.586-4.586L8.063.25 4.568 3.745z"/>
                            </svg>
                        </button>
                        <ul>
                            <li data-sort="relevance" id="sortByRelevance"
                                class="<?php echo e(request()->query->has('sort_by') ? "" : "checked"); ?> <?php echo e(request()->query('sort_by') == "relevance" ? "checked" : ""); ?>">
                                Relevance
                            </li>
                            <li data-sort="most_recent" id="sortByMostRecent"
                                class="<?php echo e(request()->query->has('sort_by') && request()->query('sort_by') == "most_recent" ? "checked" : ""); ?>">
                                Most Recent
                            </li>
                            <li data-sort="rating_desc" id="sortByRatingDesc"
                                class="<?php echo e(request()->query->has('sort_by') && request()->query('sort_by') == "rating_desc" ? "checked" : ""); ?>">
                                Rating: high to low
                            </li>
                            <li data-sort="rating_asc" id="sortByRatingAsc"
                                class="<?php echo e(request()->query->has('sort_by') && request()->query('sort_by') == "rating_asc" ? "checked" : ""); ?>">
                                Rating: low to high
                            </li>
                        </ul>
                    </div>
                </div>

                <?php if(isGuestOrReviewerLoggedIn()): ?>
                    <a href="<?php echo e(route('company.review.add', ['companyId' => $company->id])); ?>"
                       class="write-review blue-link">Write a Review</a>
                <?php endif; ?>
            </div>
            <div class="all-reviews-container">
                <?php $__currentLoopData = $nonFeaturedReviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php echo $__env->make('company.review', ['review' => $review], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php echo e($nonFeaturedReviews->withQueryString()->links('company.pagination', ['onEachSide' => 2])); ?>

            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php if(request()->ajax()): ?>
    <?php echo $__env->yieldContent('reviews'); ?>
<?php endif; ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/company/reviews.blade.php ENDPATH**/ ?>