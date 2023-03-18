<?php echo $__env->make('software.overview', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->startSection('details'); ?>
    <section class="profile-overview-wrapper">
        <div class="container">
              <div class="profile-overview-container">
                  <div class="software-overview">
                      <?php echo $__env->yieldContent('overview'); ?>
                  </div>
                  <div class="software-media-wrapper ">
                      <h3>Screenshot & Video</h3>
                      <div class="media-control-button">
                          <a class="carousel-control-prev prev carousel-control disabled" href="#mediaCarousel" role="button" data-slide="prev"></a>
                          <?php
                          $count = 0;
                          if (isset($softwareVideo) && !empty($softwareVideo)){
                              $count = 1;
                          }
                          if ( isset($softwareScreenshots) && !empty($softwareScreenshots) ){
                              $count += count($softwareScreenshots);
                          }
                          ?>
                          <sapn class="current-media-wrapper"><span class="current-media">1</span><span class="total-media">/<?=$count?></span></sapn>
                          <a class="carousel-control-next next carousel-control" href="#mediaCarousel" role="button" data-slide="next"></a>
                      </div>
                      <div id="mediaCarousel" class="carousel slide" data-ride="carousel" data-interval="false">
                          <div class="carousel-inner" role="listbox">

                              <?php if( isset($softwareVideo) && !empty($softwareVideo) ): ?>
                                  <div class="item carousel-item active">
                                      <div class="entity-media">
                                          
                                          <?php $url = ReturnSoftwareImgVideoUrl($softwareVideo, $software['_id'],$software['name']);?>
                                          <?= $url; ?>
                                      </div>
                                  </div>
                              <?php endif; ?>
                              <?php
                                  $screenshotCount = 1; $active = empty($softwareVideo) ? 'active' : '';
                              ?>
                              <?php if(isset($softwareScreenshots) && !empty($softwareScreenshots)): ?>
                                  <?php $__currentLoopData = $softwareScreenshots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $softwareScreenshot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                      <div class="item carousel-item <?php echo e(($screenshotCount == 1) ? $active : ''); ?>">
                                          <div class="entity-media">
                                              <img alt="<?php echo e($software['name']); ?>" data-src="<?php echo e(asset_url('sw_screenshots/' . $softwareScreenshot['software_id'] . '/' . $softwareScreenshot['image'])); ?>" class="lazy"/>
                                          </div>
                                      </div>
                                          <?php $screenshotCount++ ?>
                                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                              <?php endif; ?>
                          </div>
                         </div>
                      </div>
                  </div>
            </div>
        </section>
    <?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/software/details.blade.php ENDPATH**/ ?>