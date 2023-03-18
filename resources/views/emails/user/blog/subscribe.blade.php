<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Newsletter Subscription</title>
</head>
<body
    style="background-color: #F1F4FA; font-family: sans-serif; font-size: 15px; line-height: 1.7; border-top: 1px solid #E4E8F2; border-bottom: 1px solid #E4E8F2;">
<table align="center" cellspacing="0" border="0"
       style="max-width:500px; background-color:#fff; padding:30px 50px; color:#00174A; border-top: 3px solid #3A7AF3;">
    <tr>
        <td colspan="3">
            <a href="{{ route('home') }}" target="_blank">
                <img src="{{ asset_url('static/img/logo.png', true) }}"
                     alt="logo" width="150px;"
                     style="margin-bottom: 25px;">
            </a>
        </td>
    </tr>
    <tr>
        <td colspan="3">
            <img src="{{ asset_url('static/img/tick.png', true) }}">
            <h1 style="font-size: 20px; font-weight: 500; margin:0; margin-top: 10px;">Thank you for subscribing to our newsletter!</h1>
            <p style="margin-bottom: 25px;">We are thrilled to have you onboard! With our newsletter, you'll receive our
                best-performing, hand-crafted content delivered straight into your inbox.</p>
            <p style="margin-top: 25px;">In the meantime, feel free to read more from our blog or in-depth market insights.</p>
        </td>
    </tr>
    <tr>
        <td colspan="1" width="130px" style="padding: 10px 0;">
            <a href="{{ route('blog') }}" target="_blank" style="text-decoration: none; background-color: #3A7AF3; color: #fff; padding: 10px 20px; border-radius: 5px;">Read Blog</a>
        </td>
        <td colspan="1" align="left">
            <a href="{{ route('research') }}" target="_blank" style="text-decoration: none; background-color: #fff; border: 1px solid #3A7AF3; color: #3A7AF3; padding: 10px 20px; border-radius: 5px;">Explore Insights</a>
        </td>
    </tr>
    <tr>
        <td colspan="3">
            <p style="margin-bottom: 0;">Thanks,<br>Team GoodFirms</p>
        </td>
    </tr>
</table>
<table cellspacing="0" align="center" style="width:500px; background-color:#F8FAFF; padding: 30px 50px; color:#00174A;">
    <tr>
        <td colspan="3">
            <p style="color: #7F8BA5; font-size:14px; margin:0 0 20px 0 ;">205 E Harmon Ave, apt 904, Las Vegas, NV - 89169</p>
        </td>
    </tr>
    <tr>
        <td>
            <p style="color: #7F8BA5; font-size:14px; margin:0px;">© {{ date("Y") }} GoodFirms</p>
        </td>
        <td align="right">
            <a href="https://www.linkedin.com/company/goodfirms" target="_blank">
                <img style="vertical-align: middle;" src="{{ asset_url('static/img/linkedin.png', true) }}" alt="linkedin" width="20px">
            </a>
            <a href="https://www.facebook.com/goodfirms" target="_blank">
                <img style="vertical-align: middle; margin-left: 15px;" src="{{ asset_url('static/img/facebook.png', true) }}" alt="facebook" width="20px">
            </a>
            <a href="https://twitter.com/goodfirms" target="_blank">
                <img style="vertical-align: middle; margin-left: 15px;" src="{{ asset_url('static/img/twitter.png', true) }}" alt="twitter" width="20px">
            </a>
        </td>
    </tr>
</table>
</body>
</html>
