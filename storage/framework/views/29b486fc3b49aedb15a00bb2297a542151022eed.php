<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Claim Request</title>
</head>
<body style="background-color: #F1F4FA; font-family: sans-serif; font-size: 15px; line-height: 1.7; border-top: 1px solid #E4E8F2; border-bottom: 1px solid #E4E8F2;">
<table align="center" cellspacing="0" border="0" style="max-width:500px; background-color:#fff; padding:30px 50px; color:#00174A; border-top: 3px solid #3A7AF3;">
    <tr>
        <td>
            <a href="<?php echo e(route('home')); ?>" target="_blank"><img src="<?php echo e(asset_url('static/img/goodfirm_logo.png', true)); ?>" alt="logo" width="150px;" style="margin-bottom: 25px;"></a>
        </td>
    </tr>
    <tr>
        <td>
            <p style="font-size: 15px; font-weight: 500; margin-bottom:30px; margin-top: 0;">Hi <?php echo e($firstName); ?>,</p>
            <img src="<?php echo e(asset_url('static/img/tick.png', true)); ?>">
            <h1 style="font-size: 20px; font-weight: 500; margin:0; margin-top: 10px;">Profile Claim Request Received!</h1>
            <p style="margin-bottom: 15px;">Thank you for submitting your company/software profile claim request for:</p>
        </td>
    </tr>
    <tr>
        <?php if($type == 'service'): ?>
        <td>
            <img src="<?php echo e($companyLogo); ?>" width="36px" style="border:1px solid #E4E8F2; border-radius: 5px;vertical-align: middle;">
            <a href="<?php echo e(url('company/' . $slug)); ?>" target="_blank" style="vertical-align: middle; text-decoration: none; color: #3A7AF3; margin-left: 10px; font-weight: 600;"> <?php echo e($companyName); ?></a>
        </td>
        <?php elseif($type == 'software'): ?>
            <td>
                <img src="<?php echo e($companyLogo); ?>" width="36px" style="border:1px solid #E4E8F2; border-radius: 5px;vertical-align: middle;">
                <a href="<?php echo e(url('software/' . $slug)); ?>" target="_blank" style="vertical-align: middle; text-decoration: none; color: #3A7AF3; margin-left: 10px; font-weight: 600;"> <?php echo e($companyName); ?></a>
            </td>
        <?php endif; ?>
    </tr>
    <tr>
        <td>
            <p style="margin-top: 15px;">Our concerned team will review the same and get back to you soon.</p>
            <p style="margin-top: 15px;">If you have any queries meanwhile, please feel free to reach out to us at <a href="mailto:info@goodfirms.co" style="color:#3A7AF3; text-decoration: none
					;">info@goodfirms.co</a></p>
            <p style="margin-bottom: 0;">Thanks,<br>Team GoodFirms</p>
        </td>
    </tr>
</table>
<table cellspacing="0" align="center" style="width:500px; background-color:#F8FAFF; padding: 30px 50px; color:#00174A;">
    <tr>
        <td colspan="2">
            <p style="color: #7F8BA5; font-size:14px; margin:0 0 20px 0 ;">205 E Harmon Ave, apt 904, Las Vegas, NV - 89169</p>
        </td>
    </tr>
    <tr>
        <td>
            <p style="color: #7F8BA5; font-size:14px; margin:0px;">© <?php echo e(date("Y")); ?> GoodFirms</p>
        </td>
        <td align="right">
            <a href="https://www.linkedin.com/company/goodfirms" target="_blank">
                <img style="vertical-align: middle;" src="<?php echo e(asset_url('static/img/mail-linkedin.png', true)); ?>" alt="linkedin" width="20px">
            </a>
            <a href="https://www.facebook.com/goodfirms" target="_blank">
                <img style="vertical-align: middle; margin-left: 10px;" src="<?php echo e(asset_url('static/img/mail-facebook.png', true)); ?>" alt="facebook" width="20px;" style="margin-left: 15px;">
            </a>
            <a href="https://twitter.com/goodfirms" target="_blank">
                <img style="vertical-align: middle; margin-left: 10px;" src="<?php echo e(asset_url('static/img/mail-twitter.png', true)); ?>" alt="twitter" width="20px;" style="margin-left: 15px;">
            </a>
        </td>
    </tr>
</table>
</body>
</html>
<?php /**PATH D:\xampp\htdocs\goodfirms-v3\resources\views/emails/user/claim-request-submitted.blade.php ENDPATH**/ ?>