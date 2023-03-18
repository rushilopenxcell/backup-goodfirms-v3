<div class="firm-services ">
    <div class="firm-pricing custom_tooltip" data-content="<i>Hourly Rate</i>" data-tooltip-position=".icon-wrapper">
        <div class="icon-wrapper"><i class="price-icon"></i></div>
        <?php if($software->pricing_plan == "free"): ?>
            <?php echo e("Free version"); ?>

        <?php else: ?>
            <?php if(isset($software->package['1']['price'])): ?>
                <?php echo e("$" . $software->package['1']['price'] . " " . \Illuminate\Support\Facades\Lang::get( 'listing.software_pricing.' . $software->package['1']['units'])); ?>

            <?php else: ?>
                <?php echo e("Contact vendor"); ?>

            <?php endif; ?>
        <?php endif; ?>
    </div>
    <div class="firm-founded custom_tooltip" data-content="<i>Free Trial</i>" data-tooltip-position=".icon-wrapper">
        <div class="icon-wrapper"><i class="founded-icon"></i></div>
        <?php if(isset($software->trial_period)): ?>
            <?php echo e(($software->trial_period == 0) ? 'Available' : $software['trial_period'] . ' Days'); ?>

        <?php else: ?>
            <?php echo e('N/A'); ?>

        <?php endif; ?>
    </div>
    <div class="firm-focus custom_tooltip" data-content="<i>Category Focus</i>" data-tooltip-position=".icon-wrapper">
        <div class="icon-wrapper"><i class="focus-icon"></i></div>
        <div class="focus-percentage-wrapper">
            <div class="focus-percentage">
                <?php if(isset($software->category_focus)): ?>
                    <span><?php echo e((int)$software->category_focus); ?>%</span>Focus
                <?php else: ?>
                    <?php if( !empty( $software->categories ) ): ?>
                        <span><?php echo e((int) ( 100 / count($software->categories))); ?>%</span>Focus
                    <?php else: ?>
                        <span><?php echo e(100); ?>%</span>Focus
                    <?php endif; ?>
                <?php endif; ?>
            </div>
            <div class="category-focus">
                <?php echo e($softwareCategory->name); ?>

            </div>
        </div>
    </div>
    <div class="addToCompareContainer">
        <label><input name="addToCompare[<?php echo e($software->_id); ?>]" type="checkbox" value="true">Add to Compare</label>
    </div>
</div>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/software-listing/partials/part/list/software_box/services.blade.php ENDPATH**/ ?>