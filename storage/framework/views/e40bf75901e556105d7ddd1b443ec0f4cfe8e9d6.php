<?php $__env->startSection('researchHeader'); ?>
    <section id="article-list-header">
        <div class="container">
            <div class="breadcrumb">
                <ul itemscope itemtype="https://schema.org/BreadcrumbList">
                    <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                        <a href="<?php echo e(url('/')); ?>" itemprop="item">
                            <span itemprop="name">Home</span>
                        </a>
                        <meta itemprop="position" content="1" />
                    </li>
                    <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                        <?php if(!isset($category) || empty($category)): ?>
                            <meta itemprop="item" content="<?php echo e(url()->current()); ?>">
                            <meta itemprop="name" content="Insights">
                            <meta itemprop="position" content="2" />
                            <span>Insights</span>
                        <?php else: ?>
                            <a href="<?php echo e(route('research')); ?>" itemprop="item">
                                <span itemprop="name">Insights</span>
                            </a>
                            <meta itemprop="position" content="2" />
                        <?php endif; ?>
                    </li>
                    <?php if(isset($category) && !empty($category)): ?>
                        <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                            <meta itemprop="item" content="<?php echo e(url()->current()); ?>">
                            <meta itemprop="name" content="<?php echo e($category->name); ?>">
                            <meta itemprop="position" content="3" />
                            <span><?php echo e($category->name); ?></span>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="page-introduction">
                <h1 itemprop="name"><?php echo e((isset($category) && !empty($category)) ? $category->name : 'GoodFirms Insights'); ?></h1>
                <p>Get insights into our original in-depth research to make better business decisions and drive growth for your business.</p>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/researches/partials/header.blade.php ENDPATH**/ ?>