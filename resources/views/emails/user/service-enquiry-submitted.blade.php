<html lang="en"><head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Request Submitted</title>
</head>
<body style="background-color: #F1F4FA; font-family: sans-serif; font-size: 15px; line-height: 1.7; border-top: 1px solid #E4E8F2; border-bottom: 1px solid #E4E8F2;">
<table align="center" cellspacing="0" border="0" style="max-width:500px; background-color:#fff; padding:30px 50px; color:#171923; border-top: 3px solid #c5a063;">
    <tbody><tr>
        <td>
            <a href="{{ route('home') }}" target="_blank"><img src="{{ asset_url('static/img/logo.png', true) }}" alt="logo" width="150px;" style="margin-bottom: 25px;"></a>
        </td>
    </tr>
    <tr>
        <td>
            <p style="font-size: 15px; font-weight: 500; margin-bottom:10px; margin-top: 0;">Hi {{ $name }},</p>
            <p style="margin: 0;">We’ve received your request for a personalized company shortlist.</p>
            <p style="margin: 10px 0 0; padding-bottom:20px; border-bottom: 1px solid #E4E8F2;">Your project details, as provided by you, are mentioned below.</p>
        </td>
    </tr>
    <tr>
        <td>
            <p style="font-size: 13px; color:#444b55;margin: 0; padding-top: 15px;">Person Details</p>
            <p style="margin: 0;font-size: 13px;">{{ $name }}</p>
            <p style="margin: 0;font-size: 13px;">{{ $position }}</p>

            <p style="font-size: 13px; color:#444b55;margin: 0; padding-top: 10px;">Email Address</p>
            <p style="margin: 0;font-size: 13px;">{{ $email }}</p>

            <p style="font-size: 13px; color:#444b55;margin: 0; padding-top: 10px;">Phone No.</p>
            <p style="margin: 0; font-size: 13px;">{{ $phone }}</p>

            <p style="font-size: 13px; color:#444b55;margin: 0; padding-top: 10px;">Service you require</p>
            <p style="margin: 0; font-size: 13px;">{{ $category }}</p>

            <p style="font-size: 13px; color:#444b55;margin: 0; padding-top: 10px;">Your estimated budget</p>
            <p style="margin: 0; font-size: 13px;">{{ $budget }}</p>

            <p style="font-size: 13px; color:#444b55;margin: 0; padding-top: 15px;">Project Details</p>
            <p style="margin: 0; padding-bottom: 20px; font-size: 13px;">{{ $projectDescription }}</p>

        </td>
    </tr>
    <tr>
        <td>
            <p style="margin: 0; padding-top:20px; border-top: 1px solid #E4E8F2;">Our experts will review your requirements and get back to you with a tailored list of companies that fit your needs best. </p>
            <p style="margin: 0; padding-top:20px;">If you have any further questions, feel free to contact us at <a href="mailto:info@goodfirms.co" style="text-decoration: none; color: #3A7AF3;">info@goodfirms.co</a></p>

            <p style="margin-bottom: 0;">Thanks,<br>Team Goodfirms</p>
        </td>
    </tr>
    </tbody></table>
<table cellspacing="0" align="center" style="width:500px; background-color:#ececec; padding: 30px 50px; color:#171923;">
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
