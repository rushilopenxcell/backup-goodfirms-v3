<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Review Submitted</title>
</head>
<body style="background-color: #F1F4FA; font-family: sans-serif; font-size: 15px; line-height: 1.7; border-top: 1px solid #E4E8F2; border-bottom: 1px solid #E4E8F2;">
<table align="center" cellspacing="0" border="0" style="max-width:500px; background-color:#fff; padding:30px 50px; color:#00174A; border-top: 3px solid #3A7AF3;">
    <tr>
        <td>
            <a href="{{ route('home') }}" target="_blank">
                <img src="{{ asset_url('static/img/logo.png', true) }}"
                     alt="logo" width="150px;"
                     style="margin-bottom: 25px;">
            </a>
        </td>
    </tr>
    <tr>
        <td>
            <img src="https://assets.goodfirms.co/static/img/tick.png">
            <h1 style="font-size: 20px; font-weight: 600; margin:0; margin-top: 10px;">Review Submitted!</h1>
            <p style="margin-bottom: 25px;">Thank you for submitting your review for <a href="{{$slug}}" target="_blank" style="text-decoration: none; color: #3A7AF3;"><strong>{{ $organization }}</strong></a>. Our team will publish your review soon once it is verified. </p>
            <p style="margin-top: 25px;">If you wish to make any changes, you can edit your reviews by <a href="{{ config('ACCOUNT_DOMAIN_URL', 'http://account.goodfirms.local/') }}reviewers/myreviews" target="_blank" style="text-decoration: none; color: #3A7AF3;">signing in to your GoodFirms account</a> under the My Reviews tab.</strong></a></p>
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
            <p style="color: #7F8BA5; font-size:14px; margin:0px;">© {{ date("Y") }} GoodFirms</p>
        </td>
        <td align="right" >
            <a href="https://www.linkedin.com/company/goodfirms" target="_blank">
                <img style="vertical-align: middle;" src="{{ asset_url('static/img/mail-linkedin.png', true) }}" alt="linkedin" width="20px">
            </a>
            <a href="https://www.facebook.com/goodfirms" target="_blank">
                <img style="vertical-align: middle; margin-left: 10px;" src="{{ asset_url('static/img/mail-facebook.png', true) }}" alt="facebook" width="20px;" style="margin-left: 15px;">
            </a>
            <a href="https://twitter.com/goodfirms" target="_blank">
                <img style="vertical-align: middle; margin-left: 10px;" src="{{ asset_url('static/img/mail-twitter.png', true) }}" alt="twitter" width="20px;" style="margin-left: 15px;">
            </a>
        </td>
    </tr>
</table>
</body>
</html>
