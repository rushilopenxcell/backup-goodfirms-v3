<?php if(isset($review)): ?>
    <div class="review-container">
        <div class="review-header">
            <div class="reviewer-image">
                <?php if( $review->hidden_identity <= 2 && $review->client_img && $review->client_img !== 'default.jpg' ): ?>
                    <img alt="<?php echo e($review->client_name ?? ""); ?>" data-src="<?php echo e($review->client_img); ?>" class="lazy">
                <?php else: ?>
                    <svg width="40px" height="40px" viewBox="0 0 40 40" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                        <path d="M23.33375,20.15875 C22.26625,20.15875 21.7525,20.75375 20,20.75375 C18.2475,20.75375 17.7375,20.15875 16.66625,20.15875 C13.9048263,20.15875 11.66625,22.3973263 11.66625,25.15875 L11.66625,26.11125 C11.6669394,27.0974829 12.4662671,27.8968106 13.4525,27.8975 L26.5475,27.8975 C27.5337329,27.8968106 28.3330606,27.0974829 28.33375,26.11125 L28.33375,25.15875 C28.33375,22.3973263 26.0951737,20.15875 23.33375,20.15875 L23.33375,20.15875 Z M26.5475,26.11125 L13.4525,26.11125 L13.4525,25.15875 C13.4525,23.3875 14.89625,21.945 16.66625,21.945 C17.21,21.945 18.09125,22.54 20,22.54 C21.92375,22.54 22.78625,21.945 23.33375,21.945 C25.105,21.945 26.5475,23.38875 26.5475,25.15875 L26.5475,26.11125 Z M20,19.56375 C22.957723,19.5609935 25.3547435,17.163973 25.3575,14.20625 C25.3547435,11.248527 22.957723,8.8515065 20,8.84875 C17.042277,8.8515065 14.6452565,11.248527 14.6425,14.20625 C14.6452565,17.163973 17.042277,19.5609935 20,19.56375 Z M20,10.635 C21.9675,10.635 23.57125,12.23875 23.57125,14.20625 C23.57125,16.17375 21.9675,17.7775 20,17.7775 C18.0325,17.7775 16.42875,16.17375 16.42875,14.20625 C16.42875,12.23875 18.0325,10.635 20,10.635 Z" id="Shape" fill="#7F8BA5" fill-rule="nonzero" opacity="0.5"></path>
                    </svg>
                <?php endif; ?>
            </div>
            <div class="reviewer-info">
                
                <?php switch($review->hidden_identity):
                    case (0): ?>
                    <?php case (1): ?>
                        <div class="reviewer-name"><?php echo e($review->client_name); ?><?php echo e(!empty($review->position) ? ', ' . $review->position : ''); ?><?php echo e(!empty($review->client_company_name) ? ' at ' . $review->client_company_name : ''); ?></div>
                        <?php break; ?>
                    <?php case (2): ?>
                        <div class="reviewer-name"><?php echo e($review->client_name); ?></div>
                        <?php break; ?>
                    <?php case (3): ?>
                        <div class="reviewer-name"><?php echo e(!empty($review->position) ? $review->position : ''); ?><?php echo e(!empty($review->client_company_name) ? ' at ' . $review->client_company_name : ''); ?></div>
                        <?php break; ?>
                    <?php case (4): ?>
                        <div class="reviewer-name">Anonymous</div>
                        <?php break; ?>
                    <?php default: ?>
                        <div class="reviewer-name">Anonymous</div>
                        <?php break; ?>
                <?php endswitch; ?>

                <div class="review-date"><?php echo e(\Carbon\Carbon::parse($review->publish_date)->diffInYears() < 1 ? 'Posted ' . \Carbon\Carbon::parse($review->publish_date)->diffForHumans() : 'Posted on ' . \Carbon\Carbon::parse($review->publish_date)->format('M d, Y')); ?></div>
            </div>
        </div>
        <h2><?php echo $review->conclusion; ?></h2>
        <div class="review-details short">
            <div class="review-project-rating">
                <div class="rating-breakdown">
                    <h3>Rating Breakdown</h3>
                    <ul class="review-rating-breakdown-list">
                        <li>
                            <span>Quality</span>
                            <span class="star-container"><span class="rating-star"></span><span class="filled-star"
                                                                                                style="width:<?php echo e((100*$review->quality)/5); ?>%"></span></span>
                        </li>
                        <li>
                            <span>Schedule & Timing</span>
                            <span class="star-container"><span class="rating-star"></span><span class="filled-star"
                                                                                                style="width:<?php echo e((100*($review->ability))/5); ?>%"></span></span>
                        </li>
                        <li>
                            <span>Communication</span>
                            <span class="star-container"><span class="rating-star"></span><span class="filled-star"
                                                                                                style="width:<?php echo e((100*($review->reliability))/5); ?>%"></span></span>
                        </li>
                        <li>
                            <span>Overall Rating</span>
                            <span class="star-container"><span class="rating-star"></span><span class="filled-star"
                                                                                                style="width:<?php echo e((100*$review->overall)/5); ?>%"></span></span>
                        </li>
                    </ul>
                </div>
                <?php if(( $review->cost && $review->cost != '-1' ) || isset($review->project_status) && $review->project_name != '' && ( $review->project_name != $review->conclusion) || $review->industry_id): ?>
                    <div class="review-project-details">
                        <h3>Project Detail</h3>
                        <div class="project-services">
                            <?php if($review->cost && $review->cost != '-1' ): ?>
                                <div class="project-pricing custom_tooltip" data-content="<i>Project cost</i>"
                                     data-tooltip-position=".icon-wrapper">
                                    <div class="icon-wrapper"><i class="cost-icon"></i></div>
                                    <span><?php echo e($review->cost); ?></span>
                                </div>
                            <?php endif; ?>

                            <?php if(isset($review->project_status) && $review->project_name != '' && ( $review->project_name != $review->conclusion)): ?>
                                <div class="project-status custom_tooltip"
                                     data-content="<i>Project status</i>"
                                     data-tooltip-position=".icon-wrapper">
                                    <div class="icon-wrapper">
                                        <i class="status-icon"></i>
                                    </div>
                                    <span><?php echo e($review->project_status == 0 ? "In Progress" : "Completed"); ?></span>
                                </div>
                            <?php endif; ?>

                            <?php if($review->industry_id > 0): ?>
                                <div class="project-industry custom_tooltip" data-content="<i>Project Industry</i>"
                                     data-tooltip-position=".icon-wrapper">
                                    <div class="icon-wrapper">
                                        <i class="industry-icon"></i>
                                    </div>
                                    <span><?php echo e($review->industry->name); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php
                    if( $review->project_summary )
                        $description = nl2br( $review->project_summary );
                    else
                        $description = nl2br( $review->feedback_summary );

                    $description = preg_replace( '/\r\n|\r|\n/', '<br/>', $description );
                    $description = strip_tags( $description );

                    preg_match( '/(?:\w+(?:\W+|$)){0,40}/', $description, $matches );
                    $temp = $matches[0] . '...';
                ?>
                <div class="review-share">
                    <h3>Share it on</h3>
                    <div class="social-share-wrapper"
                         data-title="<?php echo e(addslashes($review->conclusion) .  " - Reviewed by " . addslashes($review->client_name) . " for " . $company->company_name); ?>"
                         data-url="<?php echo e('https://www.goodfirms.co/company/' . $company->slug); ?>"
                         data-img="<?php echo e($review->client_img); ?>"
                         data-desc="<?php echo e($temp); ?>">
                        <button type="button" id="fbShareBtn" class="facebook-share-btn"></button>
                        <button type="button" id="lnShareBtn" class="linkedin-share-btn"></button>
                        <a rel="nofollow reference external" class="twitter-share-btn"
                           href="https://twitter.com/intent/tweet?url=<?php echo e(route('company.profile', ['slug' => $company->slug])); ?>&text=<?php echo e(urlencode( addslashes( $review->conclusion ) )); ?> - Reviewed by <?php echo e($review->client_name); ?>"></a>
                    </div>
                </div>
            </div>
            <div class="review-info-wrapper">
                <div class="review-summary">
                    <h3>Review Summary</h3>
                    <div class="summary">
                        <?php if($review->youtube_video_id): ?>
                            <div class="youtube-player" data-id="<?php echo e($review->youtube_video_id); ?>"></div>
                        <?php elseif($review->video): ?>
                            <video class="video-player" src="<?php echo e(asset('/videos/' . $review->video)); ?>" controls="true"
                                   playsinline="playsinline"></video>
                        <?php endif; ?>
                        <?php echo $review->new == 0? nl2br($review->project_summary) : nl2br($review->feedback_summary); ?>

                    </div>
                </div>
                <div class="project-all-information">
                    <?php if($review->project_name && $review->project_name != $review->conclusion): ?>
                        <div class="project-info">
                            <h3>What was the project name that you have worked with <?php echo e($company->company_name); ?>?</h3>
                            <p><?php echo e($review->project_name); ?></p>
                        </div>
                    <?php endif; ?>
                    <?php if($review->category): ?>
                        <div class="project-info">
                            <h3>What service was provided as part of the project?</h3>
                            <p><?php echo e($review->category->name); ?></p>
                        </div>
                    <?php endif; ?>
                    <?php if($review->project_summary): ?>
                        <div class="project-info">
                            <h3>Describe your project in brief</h3>
                            <p><?php echo e($review->project_summary); ?></p>
                        </div>
                    <?php endif; ?>
                    <?php if($review->strength): ?>
                        <div class="project-info">
                            <h3>What is it about the company that you appreciate the most?</h3>
                            <?php if(json_decode($review->strength)): ?>
                                <?php $__currentLoopData = json_decode($review->strength); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $strength): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <p><?php echo e($strength); ?></p>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php else: ?>
                                <p><?php echo e($review->strength); ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    <?php if($review->weakness): ?>
                        <div class="project-info">
                            <h3>What was it about the company that you didn't like which they should do better?</h3>
                            <?php if(json_decode($review->weakness)): ?>
                                <?php $__currentLoopData = json_decode($review->weakness); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $weakness): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <p><?php echo e($weakness); ?></p>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php else: ?>
                                <p><?php echo e($review->weakness); ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <button type="button" class="show-full-review">Show full review</button>
                <button type="button" class="hide-full-review">Hide full review</button>
            </div>
            <?php if($review->response): ?>
                <div class="review-response">
                    <div class="response-label">Company Response</div>
                    <div class="response-company-wrapper">
                        <div class="response-company-image">
                            <img data-src="<?php echo e($company->company_pic); ?>" class="lazy" itemprop="image"
                                 alt="<?php echo e($company->company_name); ?>">
                        </div>
                        <div class="response-company-info-wrapper">
                            <div class="company-name"><?php echo e($company->company_name); ?></div>
                            <p class="company-response"><?php echo e($review->response); ?></p>
                        </div>
                    </div>
                    <div
                        class="response-date"><?php echo e(\Carbon\Carbon::parse($review->publish_date)->diffInYears() < 1 ? 'Posted ' . \Carbon\Carbon::parse($review->publish_date)->diffForHumans() : 'Posted on ' . \Carbon\Carbon::parse($review->publish_date)->format('M d, Y')); ?></div>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/company/review.blade.php ENDPATH**/ ?>