<?php $__env->startSection('search'); ?>
    <form class="website-search-form" action="<?php echo e(route('search')); ?>" method="GET">
        <input type="search" autocomplete="off" placeholder="What are you looking for?" name="query" value="" class="live-search-input">
        <button type="button" class="searching-action-button"></button>
        <div class="live-search-result hide">
            <div class="menu-result-section">
                <div class="search-result-label"></div>
                <div class="result-container"></div>
            </div>
            <div class="company-result-section">
                <div class="search-result-label"></div>
                <div class="result-container"></div>
            </div>
            <div class="software-result-section">
                <div class="search-result-label"></div>
                <div class="result-container"></div>
            </div>
            <div class="blog-result-section">
                <div class="search-result-label"></div>
                <div class="result-container"></div>
            </div>
            <div class="research-result-section">
                <div class="search-result-label"></div>
                <div class="result-container"></div>
            </div>
            <div class="empty-search-result">
                <svg width="80px" height="82px" viewBox="0 0 80 82" fill-rule="evenodd" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                    <circle fill="#eef5fc" cx="44.5" cy="35.5" r="35.5"/>
                    <path d="M44.388 7c15.565 0 28.184 12.618 28.184 28.184S59.954 63.367 44.388 63.367c-6.791 0-13.02-2.403-17.886-6.403h0l-2.212 2.477 3.497 3.497-17.259 17.259C9.326 81.399 7.747 82 6.167 82s-3.158-.601-4.36-1.803C.642 79.032 0 77.483 0 75.836s.642-3.196 1.807-4.361h0l17.258-17.258 3.433 3.433 2.126-2.379c-5.195-5.113-8.42-12.222-8.42-20.087C16.205 19.618 28.823 7 44.388 7zM19.065 57.794l-15.47 15.47c-.687.687-1.066 1.601-1.066 2.572s.379 1.885 1.066 2.573 1.601 1.065 2.571 1.065 1.885-.378 2.573-1.065h0L24.21 62.938l-5.145-5.144zM44.388 9.358a25.83 25.83 0 0 0-25.825 25.825 25.83 25.83 0 0 0 25.825 25.825 25.83 25.83 0 0 0 25.825-25.825A25.83 25.83 0 0 0 44.388 9.358zM23.252 41.348a.93.93 0 0 1 1.297.505c1.596 4.448 4.739 8.193 8.81 10.63a.93.93 0 0 1 .274 1.329c-.278.397-.818.526-1.235.278-4.452-2.651-7.898-6.731-9.651-11.582-.158-.439.047-.928.463-1.139h0l.042-.021zm21.493-5.246c2.775 0 5.886 1.703 5.886 5.411a.95.95 0 0 1-.949.949.95.95 0 0 1-.949-.949c0-2.543-2.356-3.514-3.989-3.514-1.591 0-3.988.971-3.988 3.514a.95.95 0 0 1-.949.949.95.95 0 0 1-.949-.949c0-3.709 3.029-5.411 5.885-5.411zm-7.263-6.274a2.94 2.94 0 0 1 2.938 2.938 2.94 2.94 0 0 1-2.938 2.938 2.94 2.94 0 0 1-2.938-2.938 2.94 2.94 0 0 1 2.938-2.938zm14.158 0a2.94 2.94 0 0 1 2.938 2.938 2.94 2.94 0 0 1-2.938 2.938 2.94 2.94 0 0 1-2.938-2.938 2.94 2.94 0 0 1 2.938-2.938z" fill="#7f8ba5" fill-rule="nonzero"/>
                </svg>
                <div class="no-search-result-text"></div>
            </div>
            <div class="view-all-search-result-section"></div>
        </div>
    </form>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/layouts/partials/search.blade.php ENDPATH**/ ?>