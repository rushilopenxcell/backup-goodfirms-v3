<?php echo $__env->make('layouts.partials.service-menu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('layouts.partials.software-menu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->startSection('menu'); ?>
    <div class="menu-insights-wrapper">
        <div class="container">
            <div class="flex space-between menu-container align-center">
                <nav class="menu-wrapper">
                    <ul class="navbar-nav flex space-between align-center">
                        <li class="navbar-nav-li">
                            <button type="button" class="navbar-nav-button">Find Services
                                <svg width="10px" height="6px" viewBox="0 0 10 6" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                    <path d="M1.073.25L-.018 1.341l4.586 4.586 4.586-4.586L8.063.25 4.568 3.745z" fill="#3a7af3"/>
                                </svg>
                            </button>
                            <?php echo $__env->yieldContent('service-menu'); ?>
                        </li>
                        <li class="navbar-nav-li">
                            <button type="button" class="navbar-nav-button">Find Software
                                <svg width="10px" height="6px" viewBox="0 0 10 6" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                    <path d="M1.073.25L-.018 1.341l4.586 4.586 4.586-4.586L8.063.25 4.568 3.745z" fill="#3a7af3"/>
                                </svg>
                            </button>
                            <?php echo $__env->yieldContent('software-menu'); ?>
                        </li>
                    </ul>
                </nav>
                <div class="insights-blog-wrapper flex space-between align-center">
                    <a class="write-review-link hyperlink" href="<?php echo e(route('writeReview')); ?>">Write a Review</a>
                    <a class="insights-link" href="<?php echo e(route('research')); ?>">Insights</a>
                    <a class="blogs-link" href="<?php echo e(route('blog')); ?>">Blogs</a>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/layouts/partials/menu.blade.php ENDPATH**/ ?>