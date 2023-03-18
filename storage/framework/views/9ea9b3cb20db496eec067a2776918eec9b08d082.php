<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" dir="ltr">
<head>
    <?php echo $__env->make('layouts.partials.head', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>
<body class="<?php echo $__env->yieldContent('body_class'); ?>">

<?php echo $__env->yieldContent('body'); ?>

<script type="text/javascript" src="<?php echo e(asset_url('static/js/jquery.min.js')); ?>"></script>
<?php echo $__env->yieldContent('footer_js'); ?>

</body>
</html>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/layouts/master.blade.php ENDPATH**/ ?>