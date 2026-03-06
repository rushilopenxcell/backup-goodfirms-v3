<html lang="en"><head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Incomplete Review</title>
</head>
<body style="background-color: #F1F4FA; font-family: sans-serif; font-size: 15px; line-height: 1.7; border-top: 1px solid #E4E8F2; border-bottom: 1px solid #E4E8F2;">
<table align="center" cellspacing="0" border="0" style="max-width:550px; background-color:#fff; padding:30px 50px; color:#171923; border-top: 3px solid #c5a063;">
    <tbody><tr>
        <td style="margin-bottom: 25px;">
            <a href="http://www.goodfirms.co" target="_blank"><img src="https://assets.goodfirms.co/static/img/logo.png" alt="logo" width="150px;"></a>
        </td>
    </tr>
    <tr>
        <td>
            <p style="font-size: 15px; font-weight: 500; margin-bottom:15px;">Hello, {{ $review->client_name }}</p>
            <h1 style="font-size: 24px; font-weight: 500; margin:0; font-weight: 600;">Your review for {{ $organization }} needs to be completed.</h1>
            <p style="margin-bottom: 10px;">We noticed you didn’t complete your review for {{ $organization }}. Leaving a review on Goodfirms takes less than five minutes and can help other service and software buyers like you make an informed decision.</p>
            <p style="margin-bottom: 25px;">Your details and previously submitted responses have already been saved, so you can continue with your review right where you left off.</p>
            <a href="{{ $url }}" target="_blank" style="text-decoration: none; background-color: #3A7AF3; color: #fff; padding: 10px 20px; border-radius: 5px;  ">Complete Your Review</a>
        </td>
    </tr>
    <tr>
        <td>
            <table width="100%">
                <tbody><tr>
                    <td style="display: inline-block; width: 100%; padding-top: 20px;">
                        <p style="border-top: 1px solid #E4E8F2; padding-top: 20px;">Alternatively, you can even submit your review over a quick phone call, and we’ll take care of writing it up for you.</p>
                    </td>
                </tr>
                <tr>
                    <td>
                        <a href="https://calendly.com/shirley-goodfirms" style=" padding: 10px 20px; border: 1px solid #3A7AF3; border-radius: 5px; text-decoration: none;color: #3A7AF3;width: 120px; text-align: center; ">Schedule a Call</a>
                    </td>
                </tr>
                </tbody></table>
        </td>
    </tr>
    <tr>
        <td>
            <p style="margin-bottom: 0;padding-top: 15px;">Thanks,<br>Team Goodfirms</p>
        </td>
    </tr>
    </tbody></table>
<table cellspacing="0" align="center" style="max-width:550px; width: 100%; background-color:#ececec; padding: 30px 50px; color:#171923;">
    <tbody><tr>
        <td colspan="2">
            <p style="color: #444b55; font-size:14px; margin:0 0 20px 0 ;">205 E Harmon Ave APT 904, Las Vegas, NV 89169, United States</p>
        </td>
    </tr>
    <tr>
        <td>
            <p style="color: #444b55; font-size:14px; margin:0px;">© 2023 Goodfirms</p>
        </td>
        <td align="right">
            <a href="https://www.linkedin.com/company/goodfirms" target="_blank"><img style="vertical-align: middle;" src="{{ asset_url('static/img/linkedin.png', true, true) }}" alt="linkedin" width="20px;"></a>
            <a href="https://www.facebook.com/goodfirms" target="_blank"><img style="vertical-align: middle; margin-left: 10px;" src="{{ asset_url('static/img/facebook.png', true, true) }}" alt="facebook" width="20px;"></a>
            <a href="https://twitter.com/goodfirms" target="_blank"><img style="vertical-align: middle; margin-left: 10px;" src="{{ asset_url('static/img/twitter.png', true, true) }}" alt="twitter" width="20px;"></a>
        </td>
    </tr>
    </tbody></table>


</body></html>
