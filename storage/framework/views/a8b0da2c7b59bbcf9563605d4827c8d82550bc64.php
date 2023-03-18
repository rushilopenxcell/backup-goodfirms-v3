<?php $__env->startSection('overview'); ?>
    <div id="overview" class="profile-overview-section mini-content">
        <?php if(!empty( $keyClients )): ?>
            <div class="profile-summary" itemprop="description"><?php echo $company->company_summary; ?></div>
        <?php else: ?>
            <div class="profile-summary" itemprop="description"><?php echo $company->company_summary; ?></div>
            <?php if( isset( $company->key_clients ) && !empty( $company->key_clients ) ): ?>
                <div class="profile-key-client-wrapper hide">
                    <h4 class="sub-option-title">Key Clients</h4>
                    <div class="profile-key-client"><?php echo e($company->key_clients); ?></div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
        <div class="certifications-wrapper hide">
            <h4 class="sub-option-title">Certifications</h4>
            <div class="certifications-section">
                <?php $__currentLoopData = $certificates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $certificate): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="entity-certificate">
                    <img class="entity-certificate-img" src="<?php echo e(asset_url('certificates/' . $certificate, true)); ?>">
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
    <button type="button" class="read-more-summary">Read more</button>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/company/overview.blade.php ENDPATH**/ ?>