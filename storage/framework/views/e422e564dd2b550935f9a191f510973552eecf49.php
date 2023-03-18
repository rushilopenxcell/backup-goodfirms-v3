<?php $__env->startSection('portfolios'); ?>
    <section id="portfolio" class="portfolio-wrapper">
        <div class="container">
            <h2>Clients & Portfolios<button type="button" class="collapse"></button></h2>
            <?php if(isset($keyClients) && !empty($keyClients)): ?>
            <div class="key-client-list-section">
                <h4>Key Clients</h4>
                <ul>
                    <?php $__currentLoopData = $keyClients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $keyClient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li>
                        <?php echo e($keyClient); ?>

                    </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
            <?php endif; ?>
            <?php if( isset( $companyPortfolios ) && !empty( $companyPortfolios ) ): ?>
            <div class="portfolio-list short">
                <div class="portfolio-preview">
                    <h3></h3>
                    <button type="button" class="closePortfolio"></button>
                    <div class="portfolio-images-container"></div>
                    <div class="portfolio-meta-container"></div>
                </div>
                <div class="portfolio-cards-section">
                    <?php $__currentLoopData = $companyPortfolios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $portfolio): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="portfolio-card">
                            <div class="portfolio-image-wrapper">
                                <img alt="<?php echo e($portfolio['title']); ?>" data-src="<?php echo e(asset_url($portfolio['company_profile_id'] . '/thumb/' . $portfolio['thumbnail'], true)); ?>" class="lazy"/>
                                <div class="portfolio-image-overlay">
                                    <span>View Portfolio</span>
                                </div>
                            </div>
                            <div class="portfolio-meta-title"><?= $portfolio['title'] ?></div>
                            <?php if(isset($portfolio['portfolio_images']) && !is_null($portfolio['portfolio_images'])): ?>
                                <div class="portfolio-images-card">
                                    <ul>
                                        <?php $__currentLoopData = $portfolio['portfolio_images']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li>
                                                <img alt="<?php echo e($key+1); ?>"
                                                     imgSrc="<?php echo e(asset_url($portfolio['company_profile_id'] . '/img/' . $portfolio['id'] . '/' . $image['image'], true)); ?>">
                                            </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ul>
                                </div>
                            <?php endif; ?>
                            <div class="portfolio-meta-card">
                                <div class="portfolio-meta">
                                    <div class="portfolio-amount custom_tooltip" data-content="<i>Amount</i>" data-tooltip-position=".icon-wrapper">
                                        <span class="icon-wrapper"></span>
                                        <div class="meta-text"><?= $portfolio['cost'] ?></div>
                                    </div>
                                    <div class="portfolio-timeline custom_tooltip" data-content="<i>Timeline</i>" data-tooltip-position=".icon-wrapper">
                                        <span class="icon-wrapper"></span>
                                        <div class="meta-text"><?= $portfolio['time_line'] ?> weeks</div>
                                    </div>
                                    <div class="portfolio-industry custom_tooltip" data-content="<i>Industry</i>" data-tooltip-position=".icon-wrapper">
                                        <span class="icon-wrapper"></span>
                                        <div class="meta-text"><?= $industries[ $portfolio['industry'] ] ?></div>
                                    </div>
                                </div>
                                <div class="portfolio-summary">
                                    <?= $portfolio['description'] ?>
                                </div>
                                <div class="portfolio-project-link">
                                    <?php
                                        $portfolioActionLinks = array_reverse( (array) json_decode( $portfolio['link'] ) );
                                        foreach( $portfolioActionLinks as $index => $actionLink ) {

                                            $linkClass = ( $index == 'Website' ) ? 'web-app-btn' : ( ( $index == 'Android' ) ? 'play-store-btn' : ( ( $index == 'iPhone' ) ? 'app-store-btn' : '' ) );
                                            $linkLabel = ( $index == 'Website' ) ? 'Web App' : ( ( $index == 'Android' ) ? 'Play Store' : ( ( $index == 'iPhone' ) ? 'App Store' : '' ) );

                                            if( !empty( $linkLabel ) ) {
                                                ?><a href="<?= $actionLink ?>" target="_blank" rel="nofollow" class="<?= $linkClass ?>"><?= $linkLabel ?></a><?php
                                            }
                                        }
                                    ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <?php if(count($companyPortfolios) > 8): ?>
                <button type="button" class="show-all-portfolios">Show all portfolios</button>
                <button type="button" class="show-less-portfolios">Show less portfolios</button>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/company/portfolios.blade.php ENDPATH**/ ?>