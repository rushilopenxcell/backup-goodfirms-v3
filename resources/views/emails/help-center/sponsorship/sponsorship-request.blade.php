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
            <p style="font-size: 15px; margin-bottom:15px;">Hi Sweta,</p>
            <h1 style="font-size: 20px; font-weight: 500; margin:0;">Help Center : Sponsorship Request</h1>
            <p style="margin-bottom: 25px;">Received a new request from help center. The details are as follows:</p>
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
                            @if($helpCenterFormData->organization == 'company')
                                <a href="{{ url('company/'.$organizationSlug) }}" style="text-decoration:none; color:#3A7AF3;">{{ $organizationName }}</a>
                            @elseif($helpCenterFormData->organization == 'software')
                                <a href="{{ url('software/'.$organizationSlug) }}" style="text-decoration:none; color:#3A7AF3;">{{ $organizationName }}</a>
                            @endif
                        </td>
                    </tr>
                @endif

                @if( isset($helpCenterFormData->fullName) && !empty($helpCenterFormData->fullName))
                    <tr>
                        <td style="min-width: 140px; color: #444b55;vertical-align: top;">
                            <p style="margin-top: 0;">Full Name</p>
                        </td>
                        <td>
                            <p style="margin-top: 0;">{{ $helpCenterFormData->fullName }}</p>
                        </td>
                    </tr>
                @endif

                @if( isset($helpCenterFormData->email) && !empty($helpCenterFormData->email))
                    <tr>
                        <td style="min-width: 140px; color: #444b55;vertical-align: top;">
                            <p style="margin-top: 0;">Email Address</p>
                        </td>
                        <td>
                            <p style="margin-top: 0; color: #171923;">{{ $helpCenterFormData->email }}</p>
                        </td>
                    </tr>
                @endif

                @if( isset($helpCenterFormData->phone) && !empty($helpCenterFormData->phone))
                    <tr>
                        <td style="min-width: 140px; color: #444b55;vertical-align: top;">
                            <p style="margin-top: 0;">Phone No.</p>
                        </td>
                        <td>
                            <p style="margin-top: 0;">{{ $helpCenterFormData->phone }}</p>
                        </td>
                    </tr>
                @endif

                @if( isset($sponsorshipCategory) && !empty($sponsorshipCategory))
                   <?php $count = 1 ?>
                    @foreach($sponsorshipCategory as $key => $category)
                    <tr>
                        <td style="min-width: 140px; color: #444b55;vertical-align: top;">
                            @if($count == 1)
                                <p style="margin-top: 0;margin-bottom: 0;">Category</p>
                            @endif
                        </td>
                        <td>
                            <p style="margin-top: 0;{{ ($key === array_key_last($sponsorshipCategory)) ? '' : 'margin-bottom: 0;' }}">{{ $category }}</p>
                        </td>
                    </tr>
                    <?php $count++ ?>
                    @endforeach
                @endif

                @if( isset($helpCenterFormData->plan) && !empty($helpCenterFormData->plan))
                    <tr>
                        <td style="min-width: 140px; color: #444b55;vertical-align: top;">
                            <p style="margin-top: 0;">Budget</p>
                        </td>
                        <td>
                            <p style="margin-top: 0;">{{ $helpCenterFormData->plan }}</p>
                        </td>
                    </tr>
                @endif

                @if( isset($helpCenterFormData->website) && !empty($helpCenterFormData->website))
                    <tr>
                        <td style="min-width: 140px; color: #444b55;vertical-align: top;">
                            <p style="margin-top: 0;">Website</p>
                        </td>
                        <td style="vertical-align: top;">
                            <a href="<?=$helpCenterFormData->website?>" style="text-decoration:none; color:#3A7AF3;">Visit Website</a>
                        </td>
                    </tr>
                @endif

                @if( isset($helpCenterFormData->linkedin) && !empty($helpCenterFormData->linkedin))
                    <tr>
                        <td style="min-width: 140px; color: #444b55;vertical-align: top;">
                            <p style="margin-top: 0;">Linkedin Profile</p>
                        </td>
                        <td style="vertical-align: top;">
                            <a href="<?=$helpCenterFormData->linkedin?>" style="text-decoration:none; color:#3A7AF3;">Visit Profile</a>
                        </td>
                    </tr>
                @endif

                @if( isset($helpCenterFormData->mail_message) && !empty($helpCenterFormData->mail_message))
                    <tr>
                        <td style="min-width: 140px; color: #444b55;vertical-align: top;">
                            <p style="margin: 0;">Message</p>
                        </td>
                        <td>
                            <p style="margin: 0;"><?=$helpCenterFormData->mail_message?></p>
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
