<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Profile Claim</title>
</head>
<body style="background-color: #F1F4FA; font-family: sans-serif; font-size: 15px; line-height: 1.7; border-top: 1px solid #E4E8F2; border-bottom: 1px solid #E4E8F2;">
<table align="center" style="max-width:600px; background-color:#fff; padding:30px 50px; color:#00174A; border-top: 3px solid #3A7AF3;">
    <tr>
        <td style="margin-bottom: 25px;">
            <a href="{{ route('home') }}" target="_blank"><img src="{{ asset_url('static/img/goodfirm_logo.png', true) }}" alt="logo" width="150px;"></a>
        </td>
    </tr>
    <tr>
        <td>
            <p style="font-size: 15px; margin-bottom:15px;">Hi Admin,</p>
            <h1 style="font-size: 20px; font-weight: 500; margin:0;">Profile Claim</h1>
            <p style="margin-bottom: 25px;">Received a new request for profile claim. The details are as follows:</p>
        </td>
    </tr>
    <tr>
        <td>
            <table style="background: #F8FAFF; padding: 30px; border:1px solid #E4E9EE; border-radius: 5px; min-width: 500px;">
                <tr>
                    <td style="min-width: 140px; color: #7F8BA5; vertical-align: top; ">
                        <p style="margin-top: 0;">Organisation</p>
                    </td>
                    <td style="vertical-align: top;">
                        @if($type == 'service')
                            <a href="{{ url('company/'.$slug) }}" style="text-decoration:none; color:#3A7AF3;">{{ $companyName }}</a>
                        @elseif($type == 'software')
                            <a href="{{ url('software/'.$slug) }}" style="text-decoration:none; color:#3A7AF3;">{{ $companyName }}</a>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="min-width: 140px; color: #7F8BA5;vertical-align: top;">
                        <p style="margin-top: 0;">First Name</p>
                    </td>
                    <td>
                        <p style="margin-top: 0;">{{ $firstName }}</p>
                    </td>
                </tr>
                <tr>
                    <td style="min-width: 140px; color: #7F8BA5;vertical-align: top;">
                        <p style="margin-top: 0;">Last Name</p>
                    </td>
                    <td>
                        <p style="margin-top: 0; color: #00174A;">{{ $lastname }}</p>
                    </td>
                </tr>
                <tr>
                    <td style="min-width: 140px; color: #7F8BA5;vertical-align: top;">
                        <p style="margin-top: 0; margin-bottom: 0;">Business Email</p>
                    </td>
                    <td style="vertical-align: top;">
                        <a href="mailto:{{ $email }}" style="text-decoration:none; color:#3A7AF3;">{{ $email }}</a>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td>
            <p style="margin-top: 20px;">Kindly check the information above and do the needful </p>
            <p style="margin-bottom: 0;">Thanks,<br>GoodFirms Admin</p>
        </td>
    </tr>
</table>
</body>
</html>
