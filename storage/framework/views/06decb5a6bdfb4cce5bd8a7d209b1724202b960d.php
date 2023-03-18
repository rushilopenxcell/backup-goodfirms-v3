<?php

use Carbon\Carbon;

    $total_firms = (isset($companiesList) && isset($companiesList['total'])) ? $companiesList['total'] : 0;
    $total_firms = $total_firms ? '<strong>' . $total_firms . '</strong> Companies' : "No company available";
?>
<?php $__env->startSection('breadcrumb'); ?>
    <div class="breadcrumb">
        <ul itemscope itemtype="https://schema.org/BreadcrumbList">
            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                <a href="<?php echo e(url('/')); ?>"><span>Home</span></a>
                <meta itemprop="item" content="<?php echo e(url('/')); ?>" />
                <meta itemprop="name" content="Home" />
                <meta itemprop="position" content="1" />
            </li>
            <?php
                $ptype = !empty($ptype) ? $ptype : '';
                $slug = !empty($slug) ? $slug : '';
                $child_slug = !empty($child_slug) ? $child_slug : '';
                $position = 3;
            ?>
            <?php if( !empty($slug) ): ?>
                <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                    <a href="<?php echo e(url('directory/' . $parent_type . '/' . $ptype)); ?>">
                        <span><?php echo e(ucwords(str_replace('-', ' ', $ptype))); ?></span>
                    </a>
                    <meta itemprop="item" content="<?php echo e(url('directory/' . $parent_type . '/' . $ptype)); ?>" />
                    <meta itemprop="name" content="<?php echo e(ucwords(str_replace('-', ' ', $ptype))); ?>" />
                    <meta itemprop="position" content="2" />
                </li>

                <?php if( !empty($child_slug) ): ?>
                    <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                        <a href="<?php echo e(url('directory/' . $secondlevel_parent_section . '/' . $ptype . '/' . $slug)); ?>">
                            <span><?php echo e(str_replace('-', ' ', $slug)); ?></span>
                        </a>
                        <meta itemprop="item" content="<?php echo e(url('directory/' . $secondlevel_parent_section . '/' . $ptype . '/' . $slug)); ?>" />
                        <meta itemprop="name" content="<?php echo e(str_replace('-', ' ', $slug)); ?>" />
                        <meta itemprop="position" content="3" />
                    </li>
                    <?php
                        $position = 4;
                    ?>
                <?php endif; ?>

                <?php if(!empty($child_slug)): ?>

                    <?php
                        $ftitle = str_replace('-', ' ', $child_slug);
                    ?>

                    <?php if($ftitle == 'kiev'): ?>
                        <?php
                            $ftitle = 'kyiv';
                        ?>
                    <?php endif; ?>
                    <?php
                        $lastTitle = $ftitle;
                    ?>

                <?php elseif($type == 'country'): ?>
                    <?php
                        $lastTitle = country_code_to_country($country_slug);
                    ?>
                <?php else: ?>
                    <?php if($slug == 'kiev'): ?>
                        <?php
                            $slug = 'kyiv';
                        ?>
                    <?php endif; ?>
                    <?php
                        $lastTitle = ucwords(str_replace('-', ' ', $slug));
                    ?>
                <?php endif; ?>

                <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                    <span><?php echo e($lastTitle); ?></span>
                    <meta itemprop="item" content="<?php echo e(url()->current()); ?>" />
                    <meta itemprop="name" content="<?php echo e($lastTitle); ?>" />
                    <meta itemprop="position" content="<?php echo e($position); ?>" />
                </li>
            <?php else: ?>
                <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                    <span itemprop="name">
                        <?php
                            $lasttitle = str_replace('-', ' ', $ptype)
                        ?>
                        <?php echo e(!empty($slug) ? " > " . country_code_to_country($slug) : ''); ?>

                        <?php
                            $lasttitle = ucwords($lasttitle);
                        ?>
                        <?php echo e($lasttitle); ?>

                    </span>
                    <meta itemprop="item" content="<?php echo e(url()->current()); ?>" />
                    <meta itemprop="position" content="2" />
                </li>
            <?php endif; ?>

            <?php if( $last_update ): ?>
                <li class="last_update">
                    <div><?php echo $total_firms; ?>&nbsp;&nbsp;|&nbsp;&nbsp;Last updated: <?php echo e(Carbon::now()->format('M j, Y')); ?></div>
                </li>
            <?php endif; ?>
        </ul>
    </div>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/service-listing/partials/breadcrumb/old-listing.blade.php ENDPATH**/ ?>