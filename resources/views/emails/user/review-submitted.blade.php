<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Review Submitted</title>
</head>
<body style="background-color: #F1F4FA; font-family: sans-serif; font-size: 15px; line-height: 1.7; border-top: 1px solid #E4E8F2; border-bottom: 1px solid #E4E8F2;">
<table align="center" cellspacing="0" border="0" style="max-width:500px; background-color:#fff; padding:30px 50px; color:#171923; border-top: 3px solid #c5a063;">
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
            <p style="margin-top: 25px;">If you wish to make any changes, you can edit your reviews by <a href="{{ env('ACCOUNT_DOMAIN_URL', 'http://account.goodfirms.local/') }}reviewers/myreviews" target="_blank" style="text-decoration: none; color: #3A7AF3;">signing in to your Goodfirms account</a> under the My Reviews tab.</strong></a></p>
            <p style="margin-bottom: 0;">Thanks,<br>Team Goodfirms</p>
        </td>
    </tr>
</table>
<table cellspacing="0" align="center" style="width:500px; background-color:#ececec; padding: 30px 50px; color:#171923;">
    <tr>
        <td colspan="2">
            <p style="color: #444b55; font-size:14px; margin:0 0 20px 0 ;">205 E Harmon Ave APT 904, Las Vegas, NV 89169, United States</p>
        </td>
    </tr>
    <tr>
        <td>
            <p style="color: #444b55; font-size:14px; margin:0px;">© {{ date("Y") }} Goodfirms</p>
        </td>
        <td align="right">
            <a href="https://www.linkedin.com/company/goodfirms" target="_blank"><img style="vertical-align: middle;" src="{{ asset_url('static/img/linkedin.png', true, true) }}" alt="linkedin" width="20px;"></a>
            <a href="https://www.facebook.com/goodfirms" target="_blank"><img style="vertical-align: middle; margin-left: 10px;" src="{{ asset_url('static/img/facebook.png', true, true) }}" alt="facebook" width="20px;"></a>
            <a href="https://twitter.com/goodfirms" target="_blank"><img style="vertical-align: middle; margin-left: 10px;" src="{{ asset_url('static/img/twitter.png', true, true) }}" alt="twitter" width="20px;"></a>
        </td>
    </tr>
</table>
</body>
</html>
