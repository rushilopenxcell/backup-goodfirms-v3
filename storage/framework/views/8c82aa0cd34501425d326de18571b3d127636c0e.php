<?php $__env->startSection('ebooks'); ?>
    <?php if( isset( $resources ) && !empty( $resources ) ): ?>
        <section id="ebooks" class="ebooks-wrapper">
            <div class="container">
                <h2>eBooks
                    <button type="button" class="collapse"></button>
                </h2>
                <div class="ebooks-list short">
                    <div class="ebooks-preview">
                        <div class="ebook-preview-image">
                            <img alt="The Internet of Things : Things Matter Now" src="">
                        </div>
                        <div class="ebooks-info-container">
                            <h3></h3>
                            <div class="ebooks-download"></div>
                            <div class="ebooks-description"></div>
                            <div class="ebooks-downloads-container">
                                <form action="" method="post">
                                    <div class="form-group">
                                        <input class="form-control" type="email" name="email" id="email" placeholder="Email Address" required>
                                    </div>
                                    <button type="submit" class="download-ebooks-button">Download</button>
                                </form>
                            </div>
                            <button type="button" class="closeEbooks"></button>
                        </div>
                    </div>
                    <div class="ebooks-cards-section">
                        <?php $__currentLoopData = $resources; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $resource): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="ebook-card">
                                <div class="ebook-image-wrapper">
                                    <img alt="<?= $resource['title'] ?>" src="<?= '//assets.goodfirms.co/software-resources/' . $resource['preview'] ?>"/>
                                    <div class="ebook-image-overlay">
                                        <span>View eBook</span>
                                    </div>
                                </div>
                                <input type="hidden" class="ebookTitle" value="<?= $resource['title'] ?>">
                                <input type="hidden" class="ebookTotalDownload" value="<?= $resource['total_downloads'] ?>">
                                <input type="hidden" class="ebookDescription" value="<?= $resource['short_description'] ?>">
                                <input type="hidden" class="ebookSlug" value="<?= $resource['slug'] ?>">
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <?php if( count($resources) > 11): ?>
                        <button type="button" class="show-all-ebooks">Show all eBooks</button>
                        <button type="button" class="show-less-ebooks">Show less eBooks</button>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/software/ebooks.blade.php ENDPATH**/ ?>