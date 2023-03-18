<?php $__env->startSection('serviceListHeader'); ?>
    <div class="list-header">
        <?php if( isset( $menu['subtitle_text'] ) ): ?>
            <h2><?php echo e($menu['subtitle_text']); ?></h2>
        <?php elseif( isset( $menu['h2'] ) ): ?>
            <h2><?php echo e($menu['h2']); ?></h2>
        <?php endif; ?>
        <div class="sort-by-filter">
            <div class="sort-by">
                <div class="sort-by-title">Sort By:</div>
                <div class="filter-input">
                    <div class="filter-selection">
                        <span class="sort-by-label"><?php echo e((request()->query('sort_by') == '1') ? 'Most Reviews' : 'Sponsored'); ?></span>
                        <svg width="10px" height="6px" viewBox="0 0 10 6" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                            <path d="M1.073.25L-.018 1.341l4.586 4.586 4.586-4.586L8.063.25 4.568 3.745z" fill="#3a7af3"/>
                        </svg>
                    </div>
                    <ul>
                        <li><a data-sort="any" href="javascript:;" class="<?php echo e((request()->query('sort_by') != '1') ? 'active' : ''); ?> mob_sort"><span>Sponsored</span></a></li>
                        <li><a data-sort="1" href="javascript:;" class="<?php echo e((request()->query('sort_by') == '1') ? 'active' : ''); ?> mob_sort"><span>Most Reviews</span></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/service-listing/partials/list/header.blade.php ENDPATH**/ ?>