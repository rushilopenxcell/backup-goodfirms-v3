<?php $__env->startSection('introduction'); ?>
    <div class="page-introduction">
        <div class="page-intro-text">

            <?php if( !empty( trim( $menu['heading_text'] ) )): ?>
                <h1 itemprop="name"><?php echo e(trim( $menu['heading_text'] )); ?></h1>
            <?php endif; ?>

            <?php if($menu['heading_description']): ?>

                <?php
                    $description = strip_tags($menu['heading_description']);
                    $description = nl2br($description);
                ?>

                <div itemprop="description" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['introduction-text', 'mini-content' => (strlen($description) > 865)]) ?>"><?php echo $menu['heading_description']; ?></div>
                <?php if(strlen($description) > 865): ?>
                    <button type="button" class="read-more-intro">Read more
                        <svg width="10px" height="6px" viewBox="0 0 10 6" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                            <path stroke="#3a7af3" stroke-width="2" d="M9 1L5 5 1 1" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                <?php endif; ?>
            <?php endif; ?>
        </div>
        <?php if(isset($menu['directory_img']) && !empty($menu['directory_img'])): ?>
            <div class="page-intro-image">
                <img alt="<?php echo e(trim($menu["directory_img_slug"])); ?>" height="146" width="183"
                     src="<?php echo e(asset_url('img/goodfirms-loader-logo.svg', true)); ?>"
                     data-src="<?php echo e(asset_url( 'directory/' . rawurlencode($menu['directory_img']), true )); ?>"
                     loading="lazy"
                     class="lazy"
                     itemprop="image"/>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/service-listing/partials/intro/old-listing.blade.php ENDPATH**/ ?>