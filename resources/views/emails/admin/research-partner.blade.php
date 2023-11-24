<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Verify blog subscriber email</title>
</head>
<body style="background-color: #F1F4FA; font-family: sans-serif; font-size: 15px; line-height: 1.7; border-top: 1px solid #E4E8F2; border-bottom: 1px solid #E4E8F2;">
<table align="center" cellspacing="0" border="0" style="max-width:500px; background-color:#fff; padding:30px 50px; color:#00174A; border-top: 3px solid #3A7AF3;">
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
            <h1 style="font-size: 20px; font-weight: 500; margin:0;">New Research Partner Sign-up</h1>
            <p style="margin-bottom: 10px;">A new participant has signed up to become a Research Partner! The details are as follows:</p>
        </td>
    </tr>
    <tr>
        <td>
            <table style="background: #F8FAFF; padding: 30px; border:1px solid #E4E9EE; border-radius: 5px; min-width: 500px;">
                <tbody>
                <tr>
                    <td style="min-width: 140px; color: #7F8BA5; vertical-align: top; ">
                        <p style="margin-top: 0;">Name</p>
                    </td>
                    <td style="vertical-align: top;">
                        <p href="#" style="margin-top: 0;">{{ $researchPartner->name }}</p>
                    </td>
                </tr>
                <tr>
                    <td style="min-width: 140px; color: #7F8BA5; vertical-align: top; ">
                        <p style="margin-top: 0;">Designation</p>
                    </td>
                    <td style="vertical-align: top;">
                        <p href="#" style="margin-top: 0;">{{ $researchPartner->designation }}</p>
                    </td>
                </tr>
                @if($researchPartner->is_registered)
                    @if($researchPartner->organization_type === 'company')
                        <tr>
                            <td style="min-width: 140px; color: #7F8BA5;vertical-align: top;">
                                <p style="margin-top: 0;">Organization</p>
                            </td>
                            <td>
                                <p style="margin-top: 0;"><a href="{{ route('company.profile', ['slug' => $researchPartner->getCompany()->slug]) }}" style="text-decoration:none; color:#3A7AF3;">{{ $researchPartner->getCompany()->company_name }}</a></p>
                            </td>
                        </tr>
                    @elseif($researchPartner->organization_type === 'software')
                        <tr>
                            <td style="min-width: 140px; color: #7F8BA5;vertical-align: top;">
                                <p style="margin-top: 0;">Organization</p>
                            </td>
                            <td>
                                <p style="margin-top: 0;"><a href="{{ route('software.profile', ['slug' => $researchPartner->getSoftware()->slug  ]) }}" style="text-decoration:none; color:#3A7AF3;">{{ $researchPartner->getSoftware()->name }}</a></p>
                            </td>
                        </tr>
                    @endif
                @endif
                <tr>
                    <td style="min-width: 140px; color: #7F8BA5;vertical-align: top;">
                        <p style="margin-top: 0;">Email</p>
                    </td>
                    <td>
                        <p style="margin-top: 0; "><a href="mailto:{{ $researchPartner->email }}" style="text-decoration:none; color:#3A7AF3;">{{ $researchPartner->email }}</a></p>
                    </td>
                </tr>
                <tr>
                    <td style="min-width: 140px; color: #7F8BA5;vertical-align: top;">
                        <p style="margin-top: 0;">Website</p>
                    </td>
                    <td style="vertical-align: top;">
                        <a href="{{ $researchPartner->website }}" style="margin-top: 0; text-decoration:none; color:#3A7AF3;">{{ $researchPartner->website }}</a>
                    </td>
                </tr>
                @if(!empty($researchPartner->alternate_email))
                <tr>
                    <td style="min-width: 140px; color: #7F8BA5;vertical-align: top;">
                        <p style="margin-top: 0;">Alternate Email Address</p>
                    </td>
                    <td>
                        <a href="mailto:{{ $researchPartner->alternate_email }}" style="margin-top: 0; text-decoration:none; color:#3A7AF3;">{{ $researchPartner->alternate_email }}</a>
                    </td>
                </tr>
                @endif
                </tbody></table>
        </td>
    </tr>
    <tr>
        <td>
            <p style="margin-top: 20px;">Kindly check the information above and do the needful</p>
            <p style="margin-bottom: 0;">Thanks,<br>GoodFirms Admin</p>
        </td>
    </tr>
</table>
</body>
</html>
