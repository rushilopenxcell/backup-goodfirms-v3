<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Claim Request</title>
</head>
<body style="background-color: #F1F4FA; font-family: sans-serif; font-size: 15px; line-height: 1.7; border-top: 1px solid #E4E8F2; border-bottom: 1px solid #E4E8F2;">
<table align="center" cellspacing="0" border="0" style="max-width:500px; background-color:#fff; padding:30px 50px; color:#171923; border-top: 3px solid #c5a063;">
    <tr>
        <td>
            <a href="{{ route('home') }}" target="_blank"><img src="{{ asset_url('static/img/logo.png', true) }}" alt="logo" width="150px;" style="margin-bottom: 25px;"></a>
        </td>
    </tr>
    <tr>
        <td>
            <p style="font-size: 15px; font-weight: 500; margin-bottom:30px; margin-top: 0;">Hi {{ $firstName }},</p>
            <img src="{{ asset_url('static/img/tick.png', true) }}">
            <h1 style="font-size: 20px; font-weight: 600; margin:0; margin-top: 10px;">Profile Claim Request Received!</h1>
            <p style="margin-bottom: 15px;">Thank you for submitting your company/software profile claim request for:</p>
        </td>
    </tr>
    <tr>
        @if($type == 'service')
        <td>
            <img src="{{ $companyLogo }}" width="36px" style="border:1px solid #E4E8F2; border-radius: 5px;vertical-align: middle;">
            <a href="{{ url('company/' . $slug) }}" target="_blank" style="vertical-align: middle; text-decoration: none; color: #3A7AF3; margin-left: 10px; font-weight: 600;"> {{ $companyName }}</a>
        </td>
        @elseif($type == 'software')
            <td>
                <img src="{{ $companyLogo }}" width="36px" style="border:1px solid #E4E8F2; border-radius: 5px;vertical-align: middle;">
                <a href="{{ url('software/' . $slug) }}" target="_blank" style="vertical-align: middle; text-decoration: none; color: #3A7AF3; margin-left: 10px; font-weight: 600;"> {{ $companyName }}</a>
            </td>
        @endif
    </tr>
    <tr>
        <td>
            <p style="margin-top: 15px;">Our concerned team will review the same and get back to you soon.</p>
            <p style="margin-top: 15px;">If you have any queries meanwhile, please feel free to reach out to us at <a href="mailto:listing@goodfirms.com" style="color:#3A7AF3; text-decoration: none
					;">listing@goodfirms.com</a></p>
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
