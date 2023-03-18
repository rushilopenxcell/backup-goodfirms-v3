<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<meta http-equiv="X-UA-Compatible" content="IE=edge"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<meta http-equiv="x-dns-prefetch-control" content="on"/>
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>"/>
<meta name="google-site-verification" content="JgcnRyITkSpI2nybSFAS9fsfuXKjPRgV3OwH3bOc8Lc"/>
<meta name="google-site-verification" content="aui_FkeHhAVB0KLeztk5m8PrItoysFkbueKS-EfPpeM"/>
<meta name="theme-color" content="#4385f4"/>
<meta name="referrer" content="always"/>

<?php if( isset($metaTitle) && !empty( $metaTitle ) ): ?>
    <title><?php echo e($metaTitle); ?></title>
    <meta property="og:title" content="<?php echo e($metaTitle); ?>"/>
<?php else: ?>
    <title><?php echo e(config('app.name', 'GoodFirms')); ?></title>
    <meta property="og:title" content="<?php echo e(config('app.name', 'GoodFirms')); ?>"/>
<?php endif; ?>

<?php if( isset($metaDescription) && !empty( $metaDescription ) ): ?>
    <meta name="description" content="<?php echo $metaDescription; ?>"/>
    <meta name="og:description" content="<?php echo $metaDescription; ?>"/>
<?php endif; ?>

<?php if( isset($metaKeywords) && !empty( $metaKeywords ) ): ?>
    <meta name="keywords" content="<?php echo e($metaKeywords); ?>"/>
<?php endif; ?>

<meta property="og:url" content="<?php echo e(url()->current()); ?>"/>
<meta property="og:locale" content="en_US"/>
<meta property="og:type" content="website"/>

<?php if( isset($ogImage) && !empty( $ogImage ) ): ?>
    <meta property="og:image" content="<?php echo e($ogImage); ?>"/>
<?php endif; ?>

<?php if( isset($ogImageWidth) && !empty( $ogImageWidth ) ): ?>
    <meta property="og:image:width" content="<?php echo e($ogImageWidth); ?>"/>
<?php endif; ?>

<?php if( isset($ogImageHeight) && !empty( $ogImageHeight ) ): ?>
    <meta property="og:image:height" content="<?php echo e($ogImageHeight); ?>"/>
<?php endif; ?>

<meta property="fb:app_id" content="208589359595574"/>

<link rel="shortcut icon" href="<?php echo e(asset_url('static/img/favicon.ico')); ?>">
<link rel='shortlink' href='https://www.goodfirms.co/'/>
<link rel="preconnect" href="https://assets.goodfirms.co"/>
<link rel="preconnect" href="https://www.googletagmanager.com"/>
<link rel="preconnect" href="https://www.google-analytics.com"/>
<link rel="preconnect" href="https://cdnjs.cloudflare.com"/>
<link rel="preconnect" href="https://static.cloudflareinsights.com"/>
<link rel="canonical" href="<?php echo e(trim( url()->current(), '/' ) . '/'); ?>"/>

<link rel="stylesheet" href="<?php echo e(asset_url('static/css/common.css')); ?>"/>

<?php echo $__env->yieldContent('head_css'); ?>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/layouts/partials/head.blade.php ENDPATH**/ ?>