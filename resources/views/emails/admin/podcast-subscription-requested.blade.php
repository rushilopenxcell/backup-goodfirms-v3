<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Inquiry</title>
</head>
<body style="background-color: #F1F4FA; font-family: sans-serif; font-size: 15px; line-height: 1.7; border-top: 1px solid #E4E8F2; border-bottom: 1px solid #E4E8F2;">
<table align="center" style="max-width:600px; background-color:#fff; padding:30px 50px; color:#171923; border-top: 3px solid #c5a063;">
    <tr>
        <td style="margin-bottom: 25px;">
            <a href="https://www.goodfirms.co" target="_blank"><img src="https://assets.goodfirms.co/static/img/logo.png" alt="logo" width="150px;"></a>
        </td>
    </tr>
    <tr>
        <td>
            <p style="font-size: 15px; margin-bottom:15px;">Hi Admin,</p>
            <h1 style="font-size: 20px; font-weight: 500; margin:0;">Help Center : New Podcast Episode Request</h1>
            <p style="margin-bottom: 25px;">Received a new podcast episode request form the help center. Details are as follows:</p>
        </td>
    </tr>
    <tr>
        <td>
            <table style="background: #ececec; padding: 30px; border:1px solid #E4E9EE; border-radius: 5px; min-width: 500px;">

                @if( isset($organizationName) && !empty($organizationSlug))
                    <tr>
                        <td style="min-width: 140px; color: #444b55; vertical-align: top; ">
                            <p style="margin-top: 0;">Organisation</p>
                        </td>
                        <td style="vertical-align: top;">
                            @if($podcastSubscription->organization == 'company')
                                <a href="{{ url('company/'.$organizationSlug) }}" style="text-decoration:none; color:#3A7AF3;">{{ $organizationName }}</a>
                            @elseif($podcastSubscription->organization == 'software')
                                <a href="{{ url('software/'.$organizationSlug) }}" style="text-decoration:none; color:#3A7AF3;">{{ $organizationName }}</a>
                            @endif
                        </td>
                    </tr>
                @endif

                @if( isset($podcastSubscription->fullName) && !empty($podcastSubscription->fullName))
                    <tr>
                        <td style="min-width: 140px; color: #444b55;vertical-align: top;">
                            <p style="margin-top: 0;">Full Name</p>
                        </td>
                        <td>
                            <p style="margin-top: 0;">{{ $podcastSubscription->fullName }}</p>
                        </td>
                    </tr>
                @endif

                @if( isset($podcastSubscription->email) && !empty($podcastSubscription->email))
                    <tr>
                        <td style="min-width: 140px; color: #444b55;vertical-align: top;">
                            <p style="margin-top: 0;">Email Address</p>
                        </td>
                        <td>
                            <p style="margin-top: 0; color: #00174A;">{{ $podcastSubscription->email }}</p>
                        </td>
                    </tr>
                @endif

                @if( isset($podcastSubscription->website) && !empty($podcastSubscription->website))
                    <tr>
                        <td style="min-width: 140px; color: #444b55;vertical-align: top;">
                            <p style="margin-top: 0;">Website</p>
                        </td>
                        <td style="vertical-align: top;">
                            <a href="<?=$podcastSubscription->website?>" style="text-decoration:none; color:#3A7AF3;">Visit Website</a>
                        </td>
                    </tr>
                @endif

                @if( isset($podcastSubscription->mail_message) && !empty($podcastSubscription->mail_message))
                    <tr>
                        <td style="min-width: 140px; color: #444b55;vertical-align: top;">
                            <p style="margin: 0;">Message</p>
                        </td>
                        <td>
                            <p style="margin: 0;"><?= $podcastSubscription->mail_message ?></p>
                        </td>
                    </tr>
                @endif
            </table>
        </td>
    </tr>
    <tr>
        <td>
            <p style="margin-top: 20px;">Kindly check the information above and do the needful </p>
            <p style="margin-bottom: 0;">Thanks,<br>Goodfirms Admin</p>
        </td>
    </tr>
</table>
</body>
</html>
