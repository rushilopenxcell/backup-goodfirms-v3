
<?php echo $__env->make('directory.serviceHeader', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('directory.serviceList', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->startSection('content'); ?>
    <main class="directories" id="service-directories">
        <?php echo $__env->yieldContent('directoryHeader'); ?>
        <?php echo $__env->yieldContent('serviceList'); ?>
    </main>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('css'); ?>
    <?php if(config('app.debug')): ?>
        <link rel="stylesheet" href="<?php echo e(url('/static/css/directory.css')); ?>">
    <?php else: ?>
        <link rel="stylesheet" href="<?php echo e(asset('static/css/directory.css')); ?>">
    <?php endif; ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('js'); ?>
    <script type="text/javascript">
        $(document).ready(function() {
            $(document).on("click", ".result-section .collapse", function (k) {
                k.preventDefault();
                if($(this).parents(".result-section").hasClass('open'))
                {
                    $('.result-section').removeClass('open');
                }
                else
                {
                    $('.result-section').removeClass('open');
                    $(this).parents(".result-section").addClass('open');
                }
                $('html, body').animate({
                    scrollTop: $(this).parents('.result-section').offset().top-100
                },250);
                return false
            });

            $(document).on("click", ".level-3-menu .sub-menu-tab", function (k) {
                k.preventDefault();
                if($(this).parents(".level-3-menu").hasClass('open'))
                {
                    $('.level-3-menu').removeClass('open');
                }
                else
                {
                    $('.level-3-menu').removeClass('open');
                    $(this).parents(".level-3-menu").addClass('open');
                }
                $('html, body').animate({
                    scrollTop: $(this).parents('.level-3-menu').offset().top-100
                },250);
                return false
            });

            $(document).on("click", ".view-all-menu-list", function (k) {
                k.preventDefault();
                $(this).parents('.lev_3_output').find('li').removeClass('hide');
                $(this).remove();
            });


            $(document).on("click", ".explore-title", function (k) {
                let targetDiv = $(this).attr('data-id');
                $('.explore-page-container ').addClass('hide');
                $('.explore-page-container .hunt').val('');
                $('.explore-page-container .result-not-found').removeClass("show").addClass("hide");
                $('#'+targetDiv).removeClass('hide');
                $('#'+targetDiv).find(".result-section:first").addClass('open');
                $('.explore-menus li').removeClass('active');
                $(this).parents('li').addClass('active');
                if ($(window).width() <= 1024) {
                    $('.explore-menu-wrapper,.explore-overlay').hide();
                }
            });

            $(document).on("click", ".tablet-explore-menu", function (k) {
                k.preventDefault();
                if ($(window).width() <= 1024) {
                    $('.explore-menu-wrapper,.explore-overlay').show();
                    $(".explore-menus").height($(window).height());
                }
            });

            $(document).mouseup(function(e)
            {
                if ($(window).width() <= 1024) {
                    let container = $(".explore-menu-wrapper");
                    // if the target of the click isn't the container nor a descendant of the container
                    if (!container.is(e.target) && container.has(e.target).length === 0)
                        $('.explore-menu-wrapper,.explore-overlay').hide();
                }
            });

            $(window).resize(function () {
                if ($(window).width() > 1024)
                {
                    $('.explore-overlay').hide();
                    $('.explore-menu-wrapper').removeAttr("style");
                    $(".explore-menus").removeAttr("style");
                }
            });


            $(document).on("keyup",'.hunt',function(){
                var val = $(this).val().toLowerCase();
                var find_from = $(this).parents('.explore-page-container').attr('id');
                console.log(find_from);
                $("#"+find_from+" .result-section").each(function(r, ele) {
                    return $(ele).find("li").each(function(r, ele) {
                        $(ele).text().search(new RegExp(val, "i")) < 0 ? ($(ele).addClass("hide"), $(ele).removeClass("show")) : ($(ele).addClass("show"), $(ele).removeClass("hide"))
                    }),
                        $(ele).find("li.show").length > 0 ? ($(ele).addClass("show"), $(ele).removeClass("hide")) : ($(ele).addClass("hide"), $(ele).removeClass("show"));
                });

                $("#"+find_from+" .result-section .lev_3_area").each(function(r, ele) {
                    return $(ele).find("li").each(function(r, ele) {
                        $(ele).text().search(new RegExp(val, "i")) < 0 ? ($(ele).addClass("hide"), $(ele).removeClass("show")) : ($(ele).addClass("show"), $(ele).removeClass("hide"))
                    }),
                        $(ele).find("li.show").length > 0 ?($(ele).addClass("show"),$(ele).removeClass("hide")):($(ele).addClass("hide"),$(ele).removeClass("show"));
                    //if($(ele).find('.lev_3_title .caret').hasClass('opcatet'))
                });

                $("#"+find_from+" .result-section").hasClass("show") ? ($("#"+find_from+" .result-not-found").removeClass("show"), $("#"+find_from+" .result-not-found").addClass("hide"),$("#"+find_from).removeClass("no-border")):($("#"+find_from+" .result-not-found").removeClass("hide"), $("#"+find_from+" .result-not-found").addClass("show"),$("#"+find_from).addClass("no-border"))

                if(val == '')
                {
                    $('.lev_3_area li').addClass("hide");
                    $('.lev_3_output').hide();
                    $('.lev_3_title .caret').removeClass('opcatet');
                    //$('.result-not-found').removeClass('hide');
                }
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.default', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/directory/service.blade.php ENDPATH**/ ?>