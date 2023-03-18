<?php if( isset($review) && !empty($review)): ?>
        <div class="review-container">
            <div class="review-header">
                <div class="reviewer-image">
                    
                    <?php if($review->hidden_identity <= 2 && $review->client_img && $review->client_img !== 'default.jpg'): ?>
                        <img alt="<?php echo e($review->client_name ?? ""); ?>" src="<?php echo e(config('global.S3_ASSETS_BASE_URL') . 'software/reviews/' . rawurlencode( $review['client_img'] )); ?>">
                    <?php else: ?>
                        <svg width="40px" height="40px" viewBox="0 0 40 40" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                            <path d="M23.33375,20.15875 C22.26625,20.15875 21.7525,20.75375 20,20.75375 C18.2475,20.75375 17.7375,20.15875 16.66625,20.15875 C13.9048263,20.15875 11.66625,22.3973263 11.66625,25.15875 L11.66625,26.11125 C11.6669394,27.0974829 12.4662671,27.8968106 13.4525,27.8975 L26.5475,27.8975 C27.5337329,27.8968106 28.3330606,27.0974829 28.33375,26.11125 L28.33375,25.15875 C28.33375,22.3973263 26.0951737,20.15875 23.33375,20.15875 L23.33375,20.15875 Z M26.5475,26.11125 L13.4525,26.11125 L13.4525,25.15875 C13.4525,23.3875 14.89625,21.945 16.66625,21.945 C17.21,21.945 18.09125,22.54 20,22.54 C21.92375,22.54 22.78625,21.945 23.33375,21.945 C25.105,21.945 26.5475,23.38875 26.5475,25.15875 L26.5475,26.11125 Z M20,19.56375 C22.957723,19.5609935 25.3547435,17.163973 25.3575,14.20625 C25.3547435,11.248527 22.957723,8.8515065 20,8.84875 C17.042277,8.8515065 14.6452565,11.248527 14.6425,14.20625 C14.6452565,17.163973 17.042277,19.5609935 20,19.56375 Z M20,10.635 C21.9675,10.635 23.57125,12.23875 23.57125,14.20625 C23.57125,16.17375 21.9675,17.7775 20,17.7775 C18.0325,17.7775 16.42875,16.17375 16.42875,14.20625 C16.42875,12.23875 18.0325,10.635 20,10.635 Z" id="Shape" fill="#7F8BA5" fill-rule="nonzero" opacity="0.5"></path>
                        </svg>
                    <?php endif; ?>
                </div>
                <div class="reviewer-info">
                    <?php if($review['hidden_identity']): ?>
                        <?php switch($review->hidden_identity):
                            case (0): ?>
                            <?php case (1): ?>
                                <div class="reviewer-name"><?php echo e($review['client_name']); ?><?php echo e(!empty($review['position']) ? ', ' . $review['position'] : ''); ?><?php echo e(!empty($review['client_company_name']) ? ' at ' . $review['client_company_name'] : ''); ?></div>
                                <?php break; ?>
                            <?php case (2): ?>
                                <div class="reviewer-name"><?php echo e($review['client_name']); ?></div>
                                <?php break; ?>
                            <?php case (3): ?>
                                <div class="reviewer-name"><?php echo e(!empty($review['position']) ? $review['position'] : ''); ?><?php echo e(!empty($review['client_company_name']) ? ' at ' . $review['client_company_name'] : ''); ?></div>
                                <?php break; ?>
                            <?php case (4): ?>
                                <div class="reviewer-name">Anonymous</div>
                                <?php break; ?>
                            <?php default: ?>
                                <div class="reviewer-name">Anonymous</div>
                                <?php break; ?>
                        <?php endswitch; ?>
                    <?php else: ?>
                        <?php if($review['position'] && $review['client_company_name'] && $review['client_company_name'] != 'Anonymous' && $review['position'] != 'Anonymous'): ?>
                            <div class="reviewer-name"><?php echo e($review['client_name']); ?>, <?php echo e($review['position'] . " at " . $review['client_company_name']); ?></div>
                        <?php else: ?>
                            <div class="reviewer-name"><?php echo e($review['client_name']); ?></div>
                        <?php endif; ?>
                    <?php endif; ?>
                    <div class="review-date"><?php echo e(\Carbon\Carbon::parse($review['publish_date'])->diffInYears() < 1 ? 'Posted ' . \Carbon\Carbon::parse($review['publish_date'])->diffForHumans() : 'Posted on ' . \Carbon\Carbon::parse($review['publish_date'])->format('M d, Y')); ?></div>
                </div>
            </div>
            <h2><?= addslashes($review['title']); ?></h2>
            <div class="review-details short">
                <div class="review-project-rating">
                    <div class="rating-breakdown">
                        <h3>Rating Breakdown</h3>
                        <ul class="review-rating-breakdown-list">
                            <?php
                                if ( empty($review['ease_of_use']) && empty($review['features_functionality']) && empty($review['customer_support']) ){
                                    $easeOfUse              = ( (int) $review['overall'] * 100 ) / 5;
                                    $featuresFunctionality  = ( (int) $review['overall'] * 100 ) / 5;
                                    $customerSupport        = ( (int) $review['overall'] * 100 ) / 5;
                                    $overall                = ( (int) $review['overall'] * 100 ) / 5;
                                } else {
                                    $easeOfUse              = ( (int) $review['ease_of_use'] * 100 ) / 5;
                                    $featuresFunctionality  = ( (int) $review['features_functionality'] * 100 ) / 5;
                                    $customerSupport        = ( (int) $review['customer_support'] * 100 ) / 5;
                                    $overall                = ( (int) $review['overall'] * 100 ) / 5;
                                }
                            ?>
                            <li>
                                <span>Ease of Use</span>
                                <span class="star-container"><span class="rating-star"></span><span class="filled-star" style="width:<?= (isset($easeOfUse) ? $easeOfUse : 0)?>%"></span></span>
                            </li>
                            <li>
                                <span>Features</span>
                                <span class="star-container"><span class="rating-star"></span><span class="filled-star" style="width:<?= (isset($featuresFunctionality) ? $featuresFunctionality : 0)?>%"></span></span>
                            </li>
                            <li>
                                <span>Customer Support</span>
                                <span class="star-container"><span class="rating-star"></span><span class="filled-star" style="width:<?= (isset($customerSupport) ? $customerSupport : 0)?>%"></span></span>
                            </li>
                            <li>
                                <span>Overall Rating</span>
                                <span class="star-container"><span class="rating-star"></span><span class="filled-star" style="width:<?= (isset($overall) ? $overall : 0)?>%"></span></span>
                            </li>
                        </ul>
                    </div>
                    <?php if( (isset($review['integrate_software']) && !empty($review['integrate_software'])) || (isset($review['used_software']) && !empty($review['used_software']))): ?>
                        <div class="review-project-details">

                        <?php if( isset($review['integrate_software']) && !empty($review['integrate_software']) ): ?>
                            <h3>Integrations</h3>
                            <div class="integrated-box">
                            <?php $__currentLoopData = $review['integrate_software']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $int_soft_id): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if( empty($int_soft_id['future']) ): ?>
                                    <div class="integration-software custom_tooltip" data-content="<i><?php echo e($softwareLists[$int_soft_id]['name']); ?></i>" data-tooltip-position=".icon-wrapper">
                                        <a class="icon-wrapper" href="<?php echo e(url( 'software/' . $softwareLists[$int_soft_id]['slug'])); ?>"><img src="<?php echo e(config('global.S3_ASSETS_BASE_URL')); ?>software/general/<?php echo e($softwareLists[$int_soft_id]['logo']); ?>" alt="<?php echo e($softwareLists[$int_soft_id]['name']); ?>"></a>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <?php endif; ?>

                        <?php if( isset($review['used_software']) && !empty($review['used_software']) ): ?>
                            <h3>Switched from</h3>
                            <div class="integrated-box">
                                <?php $__currentLoopData = $review['used_software']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $int_soft_id): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if( empty($int_soft_id['future']) ): ?>
                                        <div class="integration-software custom_tooltip" data-content="<i><?php echo e($softwareLists[$int_soft_id]['name']); ?></i>" data-tooltip-position=".icon-wrapper">
                                            <a class="icon-wrapper" href="<?php echo e(url( 'software/' . $softwareLists[$int_soft_id]['slug'])); ?>"><img src="<?php echo e(config('global.S3_ASSETS_BASE_URL')); ?>software/general/<?php echo e($softwareLists[$int_soft_id]['logo']); ?>" alt="<?php echo e($softwareLists[$int_soft_id]['name']); ?>"></a>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php endif; ?>

                    </div>
                    <?php endif; ?>
                    <?php
                        $img = $review->client_img;
                        if( $review->reviewer_id > 0 ) {

                            $image = !empty( $img ) ? $img : 'default.jpg';
                            $src = config('global.S3_ASSETS_BASE_URL') . 'reviewers/' . rawurlencode( $image );
                        } else {

                            if( isset( $img ) && ( $img != 'default.jpg' ) )
                                $src = config('global.S3_ASSETS_BASE_URL') . 'software/reviews/' . rawurlencode( $img );
                            else
                                $src = config('global.S3_ASSETS_BASE_URL') . 'reviewers/' . rawurlencode( 'default.jpg' );
                        }

                        if( $review->summary )
                            $description = nl2br( $review->summary );
                        else
                            $description = '';

                        $description = preg_replace( '/\r\n|\r|\n/', '<br/>', $description );
                        $description = strip_tags( $description );

                        preg_match( '/(?:\w+(?:\W+|$)){0,40}/', $description, $matches );
                        $temp = $matches[0] . '...';
                    ?>

                    <div class="review-share">
                        <h3>Share it on</h3>
                        <div class="social-share-wrapper" data-title="<?php echo e(addslashes($review['title']) .  " - Reviewed by " . addslashes($review['client_name']) . " for " . $software['name']); ?>" data-url="<?php echo e('https://www.goodfirms.co/software/' . $software['slug']); ?>" data-img="<?php echo e($src); ?>" data-desc="<?php echo e($temp); ?>">
                            <button type="button" id="fbShareBtn" class="facebook-share-btn"></button>
                            <button type="button" id="lnShareBtn" class="linkedin-share-btn"></button>
                            <a rel="nofollow reference external" class="twitter-share-btn" href="https://twitter.com/intent/tweet?url=<?php echo e(route('software.profile', ['slug' => $software['slug']])); ?>&text=<?php echo e(urlencode( addslashes( $review['title'] ) )); ?> - Reviewed by <?php echo e($review['client_name']); ?>"></a>
                        </div>
                    </div>
                </div>
                <div class="review-info-wrapper">
                    <div class="review-summary">
                        <?php if( isset($review['youtube_video_id']) && !empty($review['youtube_video_id']) ): ?>
                            <div class="youtube-player" data-id="<?php echo e($review['youtube_video_id']); ?>"></div>
                        <?php elseif( isset($review['video'] ) && !empty($review['video']) ): ?>
                            <video class="video-player" src="<?php echo e(config('global.S3_REVIEW_VIDEO')); ?><?php echo e($review['video']); ?>" controls="true" playsinline="playsinline"></video>
                        <?php else: ?>
                            <h3>Review Summary</h3>
                            <div class="summary">
                                <?= $review['summary'] ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="project-all-information">

                        <?php if(isset($review['features']) && !empty($review['features'])): ?>
                            <div class="project-info">
                                <h3>Which features have you used in <?php echo e($software->name); ?>?</h3>
                                <?php
                                    $featuresUsed = '';
                                    $count = 0;
                                ?>
                                <?php $__currentLoopData = $review['features']['category']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if($count >= 1): ?>
                                        <?php
                                            $featuresUsed .= " , ";
                                        ?>
                                    <?php endif; ?>
                                    <?php
                                        $featuresUsed .= $softwareCategories[$category];
                                        $count++;
                                    ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <p><?php echo e($featuresUsed); ?></p>
                            </div>
                        <?php endif; ?>

                        <?php if( isset($review['use_in_time']) &&  !empty($review['use_in_time']) ): ?>
                            <?php $useTimeFormat = config('global.use_time_format') ?>
                            <div class="project-info">
                                <h3>How long have you used <?php echo e($software->name); ?>?</h3>
                                <p><?= $review['use_in_time']." ".$useTimeFormat[$review['use_time_format']]; ?></p>
                            </div>
                        <?php endif; ?>

                        <?php if( isset($review['frequent_use']) &&  !empty($review['frequent_use']) ): ?>
                            <?php $frequentUse = config('global.frequent_use') ?>
                            <div class="project-info">
                                <h3>How frequently you use <?php echo e($software->name); ?>?</h3>
                                <p><?= $frequentUse[$review['frequent_use']]; ?></p>
                            </div>
                        <?php endif; ?>

                        <?php if( isset($review['software_pricing']) &&  !empty($review['software_pricing']) ): ?>
                            <div class="project-info">
                                <h3>How do you find pricing of <?php echo e($software->name); ?>?</h3>
                                <p><?php echo e($review['software_pricing']); ?></p>
                            </div>
                        <?php endif; ?>

                        <?php if( isset($review['strength']) && !empty($review['strength']) ): ?>
                            <div class="project-info">
                                <h3>What do you like the most about <?php echo e($software->name); ?>?</h3>

                                <?php if(is_array($review['strength'])): ?>
                                            <?php $__currentLoopData = $review['strength']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $strength): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <p> <?php echo e($strength); ?> . </p>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php else: ?>
                                    <p><?php echo e($review['strength']); ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <?php if( isset($review['weakness']) && !empty($review['weakness']) ): ?>
                        <div class="project-info">
                            <h3>What do you like the least about <?php echo e($software->name); ?>?</h3>
                            <?php if(is_array($review['weakness'])): ?>
                                <?php $__currentLoopData = $review['weakness']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $weakness): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <p> <?php echo e($weakness); ?> . </p>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php else: ?>
                                <p><?php echo e($review['weakness']); ?></p>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <button type="button" class="show-full-review">Show full review</button>
                    <button type="button" class="hide-full-review">Hide full review</button>
                </div>
                <?php if(isset($review['response']) && !empty($review['response'])): ?>
                    <div class="review-response">
                    <div class="response-label">Software Response</div>
                    <div class="response-company-wrapper">
                        <div class="response-company-image">
                            <img src="<?php echo e(config('global.S3_ASSETS_BASE_URL')); ?>software/general/<?php echo e($software->logo); ?>"
                                 itemprop="image" alt="<?php echo e($software->name); ?>">
                        </div>
                        <div class="response-company-info-wrapper">
                            <div class="company-name"><?php echo e($software->name); ?></div>
                            <p class="company-response"><?= $review['response'] ?></p>
                        </div>
                    </div>
                    <div class="response-date">
                            <?php echo e(\Carbon\Carbon::parse($review['response_date'])->diffInYears() < 1 ? 'Posted ' . \Carbon\Carbon::parse($review['response_date'])->diffForHumans() : 'Posted on ' . \Carbon\Carbon::parse($review['response_date'])->format('M d, Y')); ?>

                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
<?php endif; ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/software/review.blade.php ENDPATH**/ ?>