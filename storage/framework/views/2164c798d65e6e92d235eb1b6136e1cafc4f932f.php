<?php
    $totalCount = (!empty($companiesList) && isset($companiesList['total'])) ? $companiesList['total'] : 0;
    $limit = (isset($limitno) && $limitno != 0) ? $limitno : 1;
    $totalPages = ceil($totalCount / $limit);
    $targetPage = '';
    $currentUrl = url()->current();
    $fullUrl = url()->full();
    $queryString = request()->query();

    if (!empty($queryString) && sizeof($queryString) > 0) {

        if (strpos($fullUrl, 'page=') !== false && sizeof($queryString) == 1) {

            $site = preg_replace('{/$}', '', $currentUrl);
            $targetPage = $site . "?";
        } else {

            $link = preg_replace('~&page=[^&]*~', '$1', $fullUrl);
            $currentUrl = $link;
            $targetPage = $link . "&";
        }
    } else {

        $site = preg_replace('{/$}', '', $currentUrl);
        $targetPage = $site . "?";
    }
?>

<?php $__env->startSection('serviceListingPagination'); ?>
    <?php if($totalPages > 1): ?>
        <div class="pagination-wrapper">
            <ul class="pagination">
                <?php if($pageno > 1): ?>
                    <li class="first-page">
                        <a title="First Page" href="<?php echo e($currentUrl); ?>" rel="first">
                            <svg width="11px" height="10px" viewBox="0 0 11 10" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                <path d="M9.5858,5.32907052e-15 L10.6767,1.091 L7.1818,4.586 L10.6767,8.081 L9.5858,9.172 L5,4.586 L9.5858,5.32907052e-15 Z M4.5858,5.32907052e-15 L5.6767,1.091 L2.1818,4.586 L5.6767,8.081 L4.5858,9.172 L2.66453526e-15,4.586 L4.5858,5.32907052e-15 Z" fill="#00174A" fill-rule="nonzero"></path>
                            </svg>
                        </a>
                    </li>
                    <li class="previous-page">
                        <a title="Previous Page"
                           href="<?php echo e(( ( $pageno - 1 ) == 0 || ( $pageno - 1 ) == 1 ) ? $currentUrl : $targetPage . 'page=' . $pageno - 1); ?>" rel="prev">
                            <svg width="6px" height="10px" viewBox="0 0 6 10" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                <polygon fill="#00174A" fill-rule="nonzero" transform="translate(2.838350, 4.586000) scale(-1, 1) rotate(-90.000000) translate(-2.838350, -4.586000) " points="-0.65665 1.74765 -1.74765 2.83855 2.83835 7.42435 7.42435 2.83855 6.33335 1.74765 2.83835 5.24255"></polygon>
                            </svg>
                        </a>
                    </li>
                <?php else: ?>
                    <li class="first-page disable">
                        <svg width="11px" height="10px" viewBox="0 0 11 10" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                            <path d="M9.5858,5.32907052e-15 L10.6767,1.091 L7.1818,4.586 L10.6767,8.081 L9.5858,9.172 L5,4.586 L9.5858,5.32907052e-15 Z M4.5858,5.32907052e-15 L5.6767,1.091 L2.1818,4.586 L5.6767,8.081 L4.5858,9.172 L2.66453526e-15,4.586 L4.5858,5.32907052e-15 Z" fill="#00174A" fill-rule="nonzero"></path>
                        </svg>
                    </li>
                    <li class="previous-page disable">
                        <svg width="6px" height="10px" viewBox="0 0 6 10" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                            <polygon fill="#00174A" fill-rule="nonzero" transform="translate(2.838350, 4.586000) scale(-1, 1) rotate(-90.000000) translate(-2.838350, -4.586000) " points="-0.65665 1.74765 -1.74765 2.83855 2.83835 7.42435 7.42435 2.83855 6.33335 1.74765 2.83835 5.24255"></polygon>
                        </svg>
                    </li>
                <?php endif; ?>

                <?php if($pageno > 3): ?>
                    <li class="dots">...</li>
                <?php endif; ?>

                <?php if( $pageno - 2 > 0): ?>
                    <li>
                        <a href="<?php echo e(( ( $pageno - 2 ) == 0 || ( $pageno - 2 ) == 1 ) ? $currentUrl : $targetPage . 'page=' . $pageno - 2); ?>"><?php echo e($pageno - 2); ?></a>
                    </li>
                <?php endif; ?>

                <?php if( $pageno - 1 > 0): ?>
                    <li>
                        <a href="<?php echo e(( ( $pageno - 1 ) == 0 || ( $pageno - 1 ) == 1 ) ? $currentUrl : $targetPage . 'page=' . $pageno - 1); ?>"><?php echo e($pageno - 1); ?></a>
                    </li>
                <?php endif; ?>

                <li class="active"><span><?php echo e($pageno); ?></span></li>

                <?php if($pageno + 1 < $totalPages + 1): ?>
                    <li>
                        <a href="<?php echo e($targetPage . 'page=' . $pageno + 1); ?>"><?php echo e($pageno + 1); ?></a>
                    </li>
                <?php endif; ?>

                <?php if($pageno + 2 < $totalPages + 1): ?>
                    <li>
                        <a href="<?php echo e($targetPage . 'page=' . $pageno + 2); ?>"><?php echo e($pageno + 2); ?></a>
                    </li>
                <?php endif; ?>

                <?php if($pageno < $totalPages - 2): ?>
                    <li>...</li>
                <?php endif; ?>

                <?php if($pageno < $totalPages): ?>
                    <li class="next-page">
                        <a title="Next Page" href="<?php echo e($targetPage . 'page=' . $pageno + 1); ?>" rel="next">
                            <svg width="6px" height="10px" viewBox="0 0 6 10" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                <polygon fill="#00174A" fill-rule="nonzero" transform="translate(2.838350, 4.586000) rotate(-90.000000) translate(-2.838350, -4.586000) " points="-0.65665 1.74765 -1.74765 2.83855 2.83835 7.42435 7.42435 2.83855 6.33335 1.74765 2.83835 5.24255"/>
                            </svg>
                        </a>
                    </li>
                    <li class="last-page">
                        <a title="Last Page" href="<?php echo e($targetPage . 'page=' . $totalPages); ?>" rel="last">
                            <svg width="11px" height="10px" viewBox="0 0 11 10" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                <path d="M9.5858,5.32907052e-15 L10.6767,1.091 L7.1818,4.586 L10.6767,8.081 L9.5858,9.172 L5,4.586 L9.5858,5.32907052e-15 Z M4.5858,5.32907052e-15 L5.6767,1.091 L2.1818,4.586 L5.6767,8.081 L4.5858,9.172 L2.66453526e-15,4.586 L4.5858,5.32907052e-15 Z" fill="#00174A" fill-rule="nonzero" transform="translate(5.338350, 4.586000) scale(-1, 1) translate(-5.338350, -4.586000) "/>
                            </svg>
                        </a>
                    </li>
                <?php else: ?>
                    <li class="next-page disable">
                        <svg width="6px" height="10px" viewBox="0 0 6 10" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                            <polygon fill="#00174A" fill-rule="nonzero" transform="translate(2.838350, 4.586000) rotate(-90.000000) translate(-2.838350, -4.586000) " points="-0.65665 1.74765 -1.74765 2.83855 2.83835 7.42435 7.42435 2.83855 6.33335 1.74765 2.83835 5.24255"/>
                        </svg>
                    </li>
                    <li class="last-page disable">
                        <svg width="11px" height="10px" viewBox="0 0 11 10" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                            <path d="M9.5858,5.32907052e-15 L10.6767,1.091 L7.1818,4.586 L10.6767,8.081 L9.5858,9.172 L5,4.586 L9.5858,5.32907052e-15 Z M4.5858,5.32907052e-15 L5.6767,1.091 L2.1818,4.586 L5.6767,8.081 L4.5858,9.172 L2.66453526e-15,4.586 L4.5858,5.32907052e-15 Z" fill="#00174A" fill-rule="nonzero" transform="translate(5.338350, 4.586000) scale(-1, 1) translate(-5.338350, -4.586000) "/>
                        </svg>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/service-listing/partials/pagination.blade.php ENDPATH**/ ?>