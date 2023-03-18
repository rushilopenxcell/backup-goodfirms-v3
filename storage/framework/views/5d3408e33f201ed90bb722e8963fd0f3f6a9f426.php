<?php $__env->startSection('headerTab'); ?>
    <section class="profileHeader">
        <div class="container">
            <div class="profile-header-wrapper">
                <div class="profile-header-info">
                    <div class="profile-logo">
                        <img data-src="<?php echo e($company->company_pic); ?>"
                             itemprop="image"
                             class="lazy"
                             alt="<?php echo e($company->company_name); ?>">
                    </div>
                    <div class="profile-name-tagline">
                        <h1 itemprop="name"><?php echo e($company->company_name); ?></h1>
                        <p class="profile-tagline"><?php echo e($company->tagline); ?></p>
                    </div>
                    <?php
                        $final_average_rating = !is_null($company->average_review) ? $company->final_average_rating : 0;
                        $companyAverage = number_format($final_average_rating, 1, '.', '');
                    ?>
                    <div class="entity-review-wrapper" itemprop="AggregateRating" itemscope="" itemtype="https://schema.org/AggregateRating">
                        <span class="star-container">
                            <span class="profile-star"></span>
                            <span class="fstar" style="width:<?php echo e(($companyAverage*100)/5); ?>%"></span>
                        </span>
                        <span class="review-rating" itemprop="ratingValue"><?php echo e($companyAverage); ?></span>
                        <span class="review-count">
                            <span itemprop="reviewCount"><?php echo e($company->total_reviews); ?></span> Reviews
                        </span>
                    </div>
                    <a href="<?php echo e($company->website); ?>"
                       class="visit-website blue-link"
                       target="_blank"
                       rel="nofollow">Visit website
                    </a>
                </div>
                <div class="profile-review-and-verified">
                    <?php if(isGuestOrReviewerLoggedIn()): ?>
                        <a href="<?php echo e(route('company.review.add', ['companyId' => $company->id])); ?>"
                           class="review-link">Write a Review</a>
                    <?php endif; ?>

                    <div class="profile-verification">
                        <?php if($company->is_claimed): ?>
                            <span class="verified-profile">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="16">
                                    <path
                                        d="M6.675 0c.07-.003.141.018.217.073l.044.031 1.797 1.098.349.18c.599.286 1.224.528 1.882.718L9.619 3.424l-1.183-.499a13.11 13.11 0 0 1-1.387-.757l-.157-.096A.48.48 0 0 0 6.721 2l-.047-.004c-.012 0-.024.001-.037.003-.063.01-.117.034-.18.073l-.157.096a13.13 13.13 0 0 1-1.388.757c-.973.466-1.992.818-3.073 1.018-.067.012-.166.121-.166.184v3.505a2.85 2.85 0 0 1 .009.431l.02.631c.01.243.045.475.101.697.169.599.486 1.149.908 1.656a7.54 7.54 0 0 0 .615.655l.175.159.093.081.084.071.132.109.028.022.249.192.136.1.047.033c.701.494 1.47.892 2.271 1.242.043.018.089.028.133.029s.09-.01.126-.026c.808-.353 1.576-.751 2.278-1.245l.047-.033.136-.1.249-.192.028-.022.174-.145.042-.036.093-.081.171-.156c.219-.207.424-.424.619-.658.421-.506.739-1.057.908-1.656.056-.222.092-.454.101-.697l.02-.631a2.85 2.85 0 0 1 .009-.431l.003-.206 1.67-2.045.001 2.89v.034c-.006 1.823-.802 3.278-2.081 4.506l-.12.111-.046.043-.09.083c-.63.571-1.319 1.051-2.054 1.463l-.051.029-.16.087a15.76 15.76 0 0 1-1.863.85c-.038.015-.081.025-.125.031l-.036.004-.025.002h-.025-.012-.012l-.025-.002-.029-.003c-.051-.007-.094-.017-.132-.032a15.77 15.77 0 0 1-1.864-.851l-.159-.087-.051-.029c-.734-.412-1.424-.892-2.054-1.463l-.09-.083-.046-.043-.12-.111C.802 11.584.006 10.128 0 8.313v-.041l.001-2.938c0-.049.004-.098.01-.164L.006 2.885c0-.364.067-.427.438-.449a9.36 9.36 0 0 0 1.798-.289c.709-.2 1.382-.458 2.026-.766l.349-.18C5.234.87 5.82.478 6.414.104l.044-.031c.076-.055.147-.076.217-.073zm7.799.806l.299.267c.28.263.3.495.064.789l-2.317 2.87-2.203 2.728-.322.398-2.821 3.491c-.328.399-.717.388-1.003-.05L4.174 8.2 2.938 6.251c-.216-.342-.17-.571.156-.816l.321-.241c.363-.273.564-.256.862.075l2.216 2.463.187.196 3.523-3.624L13.58.832c.342-.35.529-.352.894-.026z"
                                        fill="#3ebe69"/>
                                </svg>Verified Profile
                            </span>
                        <?php else: ?>
                            <span class="unverified-profile">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16">
                                    <path
                                        d="M8 0a8 8 0 1 1 0 16A8 8 0 1 1 8 0zm.047 11.018c-.147 0-.279.023-.397.069s-.218.109-.301.191a.85.85 0 0 0-.194.289.95.95 0 0 0-.069.364c0 .131.023.252.069.361a.86.86 0 0 0 .194.286c.084.082.184.145.301.191s.25.069.397.069a1.11 1.11 0 0 0 .4-.069.88.88 0 0 0 .304-.191.86.86 0 0 0 .194-.286c.046-.109.069-.23.069-.361a.95.95 0 0 0-.069-.364.85.85 0 0 0-.194-.289.88.88 0 0 0-.304-.191 1.11 1.11 0 0 0-.4-.069zm.919-6.962H7.128l.203 6.019h1.432l.203-6.019z"
                                        fill="#7f8ba5" fill-rule="evenodd"/>
                                </svg>Unclaimed Profile
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="profile-tab-wrapper" id="profile-tab-wrapper">
        <div class="container">
            <div class="profile-tab-container">
                <div class="profile-logo">
                    <img data-src="<?php echo e($company->company_pic); ?>" itemprop="image"
                         class="lazy"
                         alt="<?php echo e($company->company_name); ?>">
                </div>
                <ul class="nav nav-tabs">
                    <li class="overview-tab active">
                        <a href="#overview">Overview</a>
                    </li>

                    <li class="focus-tab">
                        <a href="#focus">Focus</a>
                    </li>

                    <?php if($interview): ?>
                        <li class="interview-tab">
                            <a href="#interview">Interview</a>
                        </li>
                    <?php endif; ?>

                    <?php if($companyPortfolios): ?>
                        <li class="portfolio-tab">
                            <a href="#portfolio">Portfolio</a>
                        </li>
                    <?php endif; ?>

                    <li class="reviews-tab">
                        <a href="#reviews">Reviews</a>
                    </li>
                </ul>
                <a href="<?php echo e($company->website); ?>" class="visit-website blue-link" target="_blank" rel="nofollow">Visit website</a>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/company/headerTab.blade.php ENDPATH**/ ?>