<?php $__env->startSection('compareTray'); ?>
    <div class="compare-bottom-tray" data-slug="<?php echo e($softwareCategory->slug); ?>">
        <div class="compare-drawer hide-compare-drawer">
            <div class="container">
                <div class="compare-drawer-container">
                    <div class="compare-drawer-row">
                        <div class="compare-bottom-tray-container">
                            <div class="compare-drawer-thumbnail-row">
                                <div class="compare-drawer-thumbnail-column">
                                    <button class="compare-drawer-thumbnail-remove-button">
                                        <i class="thumbnail-remove-icon"></i>
                                    </button>
                                    <div class="compare-drawer-logo-wrapper">
                                        <img class="compare-drawer-logo-image" style="height:auto;width:inherit"
                                             alt="compare software image" height="62" width="62"
                                             src="<?php echo e(asset_url('assets/img/goodfirms-loader-logo.svg', true)); ?>">
                                    </div>
                                </div>
                                <div class="compare-drawer-thumbnail-column"></div>
                                <div class="compare-drawer-thumbnail-column"></div>
                            </div>
                            <div class="compare-drawer-action-row">
                                <div class="remove-all-wrapper">
                                    <button class="compare-drawer-remove-button">Clear All</button>
                                </div>
                                <div class="compare-button-wrapper">
                                    <a class="compare-drawer-compare-button hide" href="" target="_self">
                                        <div class="compare-button-text">Compare</div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/software-listing/partials/compare-tray.blade.php ENDPATH**/ ?>