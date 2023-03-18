<?php if($paginator->hasPages()): ?>
    <div class="pagination-wrapper">
        <ul class="pagination">
            <?php if($paginator->currentPage() > 1): ?>
                <li class="first-page">
                    <a title="First Page" data-href="<?php echo e($paginator->url(1)); ?>" rel="first">
                        <svg width="11px" height="10px" viewBox="0 0 11 10" version="1.1"
                             xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                            <path
                                d="M9.5858,5.32907052e-15 L10.6767,1.091 L7.1818,4.586 L10.6767,8.081 L9.5858,9.172 L5,4.586 L9.5858,5.32907052e-15 Z M4.5858,5.32907052e-15 L5.6767,1.091 L2.1818,4.586 L5.6767,8.081 L4.5858,9.172 L2.66453526e-15,4.586 L4.5858,5.32907052e-15 Z"
                                fill="#00174A" fill-rule="nonzero"></path>
                        </svg>
                    </a>
                </li>
                <li class="previous-page">
                    <a title="Previous Page" data-href="<?php echo e($paginator->previousPageUrl()); ?>" rel="prev">
                        <svg width="6px" height="10px" viewBox="0 0 6 10" version="1.1"
                             xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                            <polygon fill="#00174A" fill-rule="nonzero"
                                     transform="translate(2.838350, 4.586000) scale(-1, 1) rotate(-90.000000) translate(-2.838350, -4.586000) "
                                     points="-0.65665 1.74765 -1.74765 2.83855 2.83835 7.42435 7.42435 2.83855 6.33335 1.74765 2.83835 5.24255"></polygon>
                        </svg>
                    </a>
                </li>
            <?php else: ?>
                <li class="first-page disable">
                    <svg width="11px" height="10px" viewBox="0 0 11 10" version="1.1" xmlns="http://www.w3.org/2000/svg"
                         xmlns:xlink="http://www.w3.org/1999/xlink">
                        <path
                            d="M9.5858,5.32907052e-15 L10.6767,1.091 L7.1818,4.586 L10.6767,8.081 L9.5858,9.172 L5,4.586 L9.5858,5.32907052e-15 Z M4.5858,5.32907052e-15 L5.6767,1.091 L2.1818,4.586 L5.6767,8.081 L4.5858,9.172 L2.66453526e-15,4.586 L4.5858,5.32907052e-15 Z"
                            fill="#00174A" fill-rule="nonzero"></path>
                    </svg>
                </li>
                <li class="previous-page disable">
                    <svg width="6px" height="10px" viewBox="0 0 6 10" version="1.1" xmlns="http://www.w3.org/2000/svg"
                         xmlns:xlink="http://www.w3.org/1999/xlink">
                        <polygon fill="#00174A" fill-rule="nonzero"
                                 transform="translate(2.838350, 4.586000) scale(-1, 1) rotate(-90.000000) translate(-2.838350, -4.586000) "
                                 points="-0.65665 1.74765 -1.74765 2.83855 2.83835 7.42435 7.42435 2.83855 6.33335 1.74765 2.83835 5.24255"></polygon>
                    </svg>
                </li>
            <?php endif; ?>

            <?php
                $interval = isset($onEachSide) ? abs(intval($onEachSide)) : 2 ;
                $from = $paginator->currentPage() - $interval;
                if($from < 1)
                    $from = 1;

                $to = $paginator->currentPage() + $interval;
                if($to > $paginator->lastPage())
                    $to = $paginator->lastPage();
            ?>

            <?php if($from > 1): ?>
                <li class="dots">...</li>
            <?php endif; ?>

            <?php for($i = $from; $i <= $to; $i++): ?>

                <?php if($paginator->currentPage() == $i): ?>
                    <li class="active">
                        <span><?php echo e($i); ?></span>
                    </li>
                <?php else: ?>
                    <li>
                        <a data-href="<?php echo e($paginator->url($i)); ?>"><?php echo e($i); ?></a>
                    </li>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if($to < $paginator->lastPage()): ?>
                <li class="dots">...</li>
            <?php endif; ?>

            <?php if($paginator->currentPage() < $paginator->lastPage()): ?>
                <li class="next-page">
                    <a title="Next Page" data-href="<?php echo e($paginator->nextPageUrl()); ?>" rel="next">
                        <svg width="6px" height="10px" viewBox="0 0 6 10" version="1.1"
                             xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                            <polygon fill="#00174A" fill-rule="nonzero"
                                     transform="translate(2.838350, 4.586000) rotate(-90.000000) translate(-2.838350, -4.586000) "
                                     points="-0.65665 1.74765 -1.74765 2.83855 2.83835 7.42435 7.42435 2.83855 6.33335 1.74765 2.83835 5.24255"/>
                        </svg>
                    </a>
                </li>
                <li class="last-page">
                    <a title="Last Page" data-href="<?php echo e($paginator->url($paginator->lastPage())); ?>" rel="last">
                        <svg width="11px" height="10px" viewBox="0 0 11 10" version="1.1"
                             xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                            <path
                                d="M9.5858,5.32907052e-15 L10.6767,1.091 L7.1818,4.586 L10.6767,8.081 L9.5858,9.172 L5,4.586 L9.5858,5.32907052e-15 Z M4.5858,5.32907052e-15 L5.6767,1.091 L2.1818,4.586 L5.6767,8.081 L4.5858,9.172 L2.66453526e-15,4.586 L4.5858,5.32907052e-15 Z"
                                fill="#00174A" fill-rule="nonzero"
                                transform="translate(5.338350, 4.586000) scale(-1, 1) translate(-5.338350, -4.586000) "/>
                        </svg>
                    </a>
                </li>
            <?php else: ?>
                <li class="next-page disable" aria-disabled="true">
                    <svg width="6px" height="10px" viewBox="0 0 6 10" version="1.1" xmlns="http://www.w3.org/2000/svg"
                         xmlns:xlink="http://www.w3.org/1999/xlink">
                        <polygon fill="#00174A" fill-rule="nonzero"
                                 transform="translate(2.838350, 4.586000) rotate(-90.000000) translate(-2.838350, -4.586000) "
                                 points="-0.65665 1.74765 -1.74765 2.83855 2.83835 7.42435 7.42435 2.83855 6.33335 1.74765 2.83835 5.24255"/>
                    </svg>
                </li>
                <li class="last-page disable">
                    <svg width="11px" height="10px" viewBox="0 0 11 10" version="1.1" xmlns="http://www.w3.org/2000/svg"
                         xmlns:xlink="http://www.w3.org/1999/xlink">
                        <path
                            d="M9.5858,5.32907052e-15 L10.6767,1.091 L7.1818,4.586 L10.6767,8.081 L9.5858,9.172 L5,4.586 L9.5858,5.32907052e-15 Z M4.5858,5.32907052e-15 L5.6767,1.091 L2.1818,4.586 L5.6767,8.081 L4.5858,9.172 L2.66453526e-15,4.586 L4.5858,5.32907052e-15 Z"
                            fill="#00174A" fill-rule="nonzero"
                            transform="translate(5.338350, 4.586000) scale(-1, 1) translate(-5.338350, -4.586000) "/>
                    </svg>
                </li>
            <?php endif; ?>
        </ul>
    </div>
<?php endif; ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/software/pagination.blade.php ENDPATH**/ ?>