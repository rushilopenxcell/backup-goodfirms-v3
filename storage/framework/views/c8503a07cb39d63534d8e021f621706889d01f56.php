<?php $__env->startSection('focus'); ?>
    <section id="focus" class="focus-wrapper">
        <div class="container">
            <h2>Focus Areas<button type="button" class="collapse"></button></h2>
            <?php if($serviceFoci): ?>
            <div class="focus-container service-focus-container">
                <h3>Service Focus</h3>
                <ul class="focus-area-legend">
                    <?php $__currentLoopData = $serviceFoci->slice(0, 5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $serviceFocus): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($serviceFocus->category->name); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
                <div class="entity-chart-container entity-focus-area-section-chart">
                    <?php $otherServiceFocus = 0 ?>
                    <?php $__currentLoopData = $serviceFoci; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $serviceFocus): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($serviceFocus->percentage > 6): ?>
                            <div class="entity-chart-bar custom_tooltip" data-content="<i><?php echo e($serviceFocus->category->name); ?></i>" style="width: <?php echo e($serviceFocus->percentage); ?>%"><?php echo e($serviceFocus->percentage); ?>%</div>
                        <?php else: ?>
                            <?php $otherServiceFocus += $serviceFocus->percentage; ?>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <?php if($otherServiceFocus): ?>
                    <div class="entity-chart-bar custom_tooltip" data-content="<i>Other<i>" style="width: <?php echo e($otherServiceFocus); ?>%"><?php echo e($otherServiceFocus); ?>%</div>
                    <?php endif; ?>
                </div>
                <div class="entity-slider-legend-container">
                    <div id="carouselServiceFocus<?php echo e($company->id); ?>" class="carousel slide entity-service-focus-slider" data-ride="carousel" data-interval="false">
                        <div class="carousel-inner" role="listbox">

                            <?php $otherServiceFocus = 0 ?>
                            <?php $__currentLoopData = $serviceFoci; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $serviceFocus): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if($serviceFocus->percentage > 6): ?>
                                    <div class="item carousel-item <?php echo e($key == 0 ? "active" : ""); ?>">
                                        <div class="entity-focus-slider-legend"><?php echo e($serviceFocus->category->name); ?></div>
                                        <div class="entity-focus-slider-percentage"><?php echo e($serviceFocus->percentage); ?>%</div>
                                    </div>
                                <?php else: ?>
                                    <?php $otherServiceFocus += $serviceFocus->percentage; ?>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            <?php if($otherServiceFocus): ?>
                                <div class="item carousel-item">
                                    <div class="entity-focus-slider-legend">Other</div>
                                    <div class="entity-focus-slider-percentage"><?php echo e($otherServiceFocus); ?>%</div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <a class="carousel-control-prev left carousel-control" href="#carouselServiceFocus<?php echo e($company->id); ?>" role="button" data-slide="prev"></a>
                        <a class="carousel-control-next right carousel-control" href="#carouselServiceFocus<?php echo e($company->id); ?>" role="button" data-slide="next"></a>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            <?php if($clientFocus && $industryFoci): ?>
            <div class="client-industry-focus-container">
                <?php if($clientFocus): ?>
                <div class="client-focus-container">
                    <h3>Client Focus</h3>
                    <ul class="focus-area-legend"><li>Large Business(&gt; $1B)</li><li>Medium Business($10M - $1B)</li><li>Small Business(&lt; $10M)</li></ul>
                    <div class="entity-chart-container entity-focus-area-section-chart">
                        <?php if($clientFocus->enterprise > 0): ?>
                        <div class="entity-chart-bar custom_tooltip" data-content="<i>Large Business(> $1B)</i>" style="width: <?php echo e($clientFocus->enterprise); ?>%"><?php echo e($clientFocus->enterprise); ?>%</div>
                        <?php endif; ?>
                        <?php if($clientFocus->midmarket > 0): ?>
                        <div class="entity-chart-bar custom_tooltip" data-content="<i>Medium Business($10M - $1B)</i>" style="width: <?php echo e($clientFocus->midmarket); ?>%"><?php echo e($clientFocus->midmarket); ?>%</div>
                        <?php endif; ?>
                        <?php if($clientFocus->small > 0): ?>
                        <div class="entity-chart-bar custom_tooltip" data-content="<i>Small Business(< $10M)</i>" style="width: <?php echo e($clientFocus->small); ?>%"><?php echo e($clientFocus->small); ?>%</div>
                        <?php endif; ?>
                    </div>
                    <div class="entity-slider-legend-container">
                        <div id="carouselClientFocus<?php echo e($company->id); ?>" class="carousel slide entity-client-focus-slider" data-ride="carousel" data-interval="false">
                            <div class="carousel-inner" role="listbox">
                                <?php if($clientFocus->enterprise > 0): ?>
                                <div class="item carousel-item active">
                                    <div class="entity-focus-slider-legend">Large Business(&gt; $1B)</div>
                                    <div class="entity-focus-slider-percentage"><?php echo e($clientFocus->enterprise); ?>%</div>
                                </div>
                                <?php endif; ?>
                                <?php if($clientFocus->midmarket > 0): ?>
                                <div class="item carousel-item ">
                                    <div class="entity-focus-slider-legend">Medium Business($10M - $1B)</div>
                                    <div class="entity-focus-slider-percentage"><?php echo e($clientFocus->midmarket); ?>%</div>
                                </div>
                                <?php endif; ?>
                                <?php if($clientFocus->small > 0): ?>
                                <div class="item carousel-item ">
                                    <div class="entity-focus-slider-legend">Small Business(&lt; $10M)</div>
                                    <div class="entity-focus-slider-percentage"><?php echo e($clientFocus->small); ?>%</div>
                                </div>
                                <?php endif; ?>
                            </div>
                            <a class="carousel-control-prev left carousel-control" href="#carouselClientFocus<?php echo e($company->id); ?>" role="button" data-slide="prev"></a>
                            <a class="carousel-control-next right carousel-control" href="#carouselClientFocus<?php echo e($company->id); ?>" role="button" data-slide="next"></a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                <?php if($industryFoci): ?>
                <div class="industry-focus-container">
                    <h3>Industry Focus</h3>
                    <ul class="focus-area-legend">
                        <?php $__currentLoopData = $industryFoci->slice(0, 5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $industryFocus): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($industryFocus->industry->name); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                    <div class="entity-chart-container entity-focus-area-section-chart">
                        <?php $otherIndustryFocus = 0; ?>

                        <?php $__currentLoopData = $industryFoci; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $industryFocus): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($industryFocus->percentage > 6): ?>
                                <div class="entity-chart-bar custom_tooltip" data-content="<i><?php echo e($industryFocus->industry->name); ?></i>" style="width: <?php echo e($industryFocus->percentage); ?>%">
                                    <?php echo e($industryFocus->percentage); ?>%</div>
                            <?php else: ?>
                                <?php $otherIndustryFocus += $industryFocus->percentage; ?>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        <?php if($otherIndustryFocus): ?>
                            <div class="entity-chart-bar custom_tooltip" data-content="<i>Other<i>" style="width: <?php echo e($otherIndustryFocus); ?>%"><?php echo e($otherIndustryFocus); ?>%</div>
                        <?php endif; ?>

                    </div>
                    <div class="entity-slider-legend-container">
                        <div id="carouselIndustriesFocus<?php echo e($company->id); ?>" class="carousel slide entity-industries-focus-slider" data-ride="carousel" data-interval="false">
                            <div class="carousel-inner" role="listbox">
                                <?php $otherIndustryFocus = 0; ?>
                                <?php $__currentLoopData = $industryFoci; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $industryFocus): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if($industryFocus->percentage > 6): ?>
                                        <div class="item carousel-item active">
                                            <div class="entity-focus-slider-legend"><?php echo e($industryFocus->industry->name); ?></div>
                                            <div class="entity-focus-slider-percentage"><?php echo e($industryFocus->percentage); ?>%</div>
                                        </div>
                                    <?php else: ?>
                                        <?php $otherIndustryFocus += $industryFocus->percentage; ?>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                <?php if($otherIndustryFocus): ?>
                                    <div class="item carousel-item">
                                        <div class="entity-focus-slider-legend">Other</div>
                                        <div class="entity-focus-slider-percentage"><?php echo e($otherIndustryFocus); ?>%</div>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <a class="carousel-control-prev left carousel-control" href="#carouselIndustriesFocus<?php echo e($company->id); ?>" role="button" data-slide="prev"></a>
                            <a class="carousel-control-next right carousel-control" href="#carouselIndustriesFocus<?php echo e($company->id); ?>" role="button" data-slide="next"></a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/company/focus.blade.php ENDPATH**/ ?>