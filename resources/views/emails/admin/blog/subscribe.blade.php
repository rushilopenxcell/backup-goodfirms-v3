<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Verify blog subscriber email</title>
</head>
<body style="background-color: #F1F4FA; font-family: sans-serif; font-size: 15px; line-height: 1.7; border-top: 1px solid #E4E8F2; border-bottom: 1px solid #E4E8F2;">
    <table align="center" cellspacing="0" border="0" style="max-width:500px; background-color:#fff; padding:30px 50px; color:#171923; border-top: 3px solid #c5a063;">
        <tr>
            <td style="margin-bottom: 25px;">
                <a href="{{ route('home') }}" target="_blank">
                    <img src="{{ asset_url('static/img/logo.png', true) }}" alt="logo" width="150px;">
                </a>
            </td>
        </tr>
        <tr>
            <td>
                <p style="font-size: 15px; font-weight: 500; margin-bottom:15px;">Hi Admin,</p>
                <p style="margin-bottom: 25px;">There is new entry in Goodfirms newsletter subscription list from <a href="mailto:{{ $blogSubscription->email }}" style="color:#3A7AF3; text-decoration: none;">{{ $blogSubscription->email }}</a></p>
                <p style="margin-bottom: 0;">Thanks,</br>Team Goodfirms</p>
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
                <a href="https://www.linkedin.com/company/goodfirms" target="_blank"><img style="vertical-align: middle;" src="https://assets.goodfirms.co/static/img/linkedin.png" alt="linkedin" width="20px;"></a>
                <a href="https://www.facebook.com/goodfirms" target="_blank"><img style="vertical-align: middle; margin-left: 10px;" src="https://assets.goodfirms.co/static/img/facebook.png" alt="facebook" width="20px;"></a>
                <a href="https://twitter.com/goodfirms" target="_blank"><img style="vertical-align: middle; margin-left: 10px;" src="https://assets.goodfirms.co/static/img/twitter.png" alt="twitter" width="20px;"></a>
            </td>
        </tr>
    </table>
</body>
</html>
