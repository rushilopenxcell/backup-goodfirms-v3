<html lang="en"><head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Inquiry</title>
</head>
<body style="background-color: #F1F4FA; font-family: sans-serif; font-size: 15px; line-height: 1.7; border-top: 1px solid #E4E8F2; border-bottom: 1px solid #E4E8F2;">
<table align="center" style="max-width:600px; background-color:#fff; padding:30px 50px; color:#00174A; border-top: 3px solid #3A7AF3;">
    <tbody><tr>
        <td style="margin-bottom: 25px;">
            <a href="http://www.goodfirms.co" target="_blank"><img src="https://assets.goodfirms.co/static/img/logo.png" alt="logo" width="150px;"></a>
        </td>
    </tr>
    <tr>
        <td>
            <p style="font-size: 15px; margin-bottom:15px;">Hi ,</p>
            <h1 style="font-size: 20px; font-weight: 500; margin:0;">Personalised Shortlist Requested!</h1>
            <p style="margin-bottom: 20px;">Received a new request for GoodFirms Personalised Shortlist. <br>The details are as follows:</p>
        </td>
    </tr>
    <tr>
        <td>
            <table style="background: #F8FAFF; padding: 30px; border:1px solid #E4E9EE; border-radius: 5px; min-width: 500px;">
                <tbody><tr>
                    <td style="min-width: 140px; color: #7F8BA5; vertical-align: top; ">
                        <p style="margin-top: 0;">First Name</p>
                    </td>
                    <td style="vertical-align: top;">
                        <p href="#" style="margin-top: 0;">{{ $enquiry->first_name }}</p>
                    </td>
                </tr>
                <tr>
                    <td style="min-width: 140px; color: #7F8BA5;vertical-align: top;">
                        <p style="margin-top: 0;">Last Name</p>
                    </td>
                    <td>
                        <p style="margin-top: 0;">{{ $enquiry->last_name }}</p>
                    </td>
                </tr>
                <tr>
                    <td style="min-width: 140px; color: #7F8BA5;vertical-align: top;">
                        <p style="margin-top: 0;">Company Name</p>
                    </td>
                    <td>
                        <p style="margin-top: 0; color: #00174A;">{{ $enquiry->company_name }}</p>
                    </td>
                </tr>
                <tr>
                    <td style="min-width: 140px; color: #7F8BA5;vertical-align: top;">
                        <p style="margin-top: 0;">Position</p>
                    </td>
                    <td style="vertical-align: top;">
                        <p href="#" style="margin-top: 0;">{{ $enquiry->job_title }}</p>
                    </td>
                </tr>
                <tr>
                    <td style="min-width: 140px; color: #7F8BA5;vertical-align: top;">
                        <p style="margin-top: 0;">Email Address</p>
                    </td>
                    <td>
                        <p style="margin-top: 0;">{{ $enquiry->email }}</p>
                    </td>
                </tr>
                <tr>
                    <td style="min-width: 140px; color: #7F8BA5;vertical-align: top;">
                        <p style="margin-top: 0;">Phone No.</p>
                    </td>
                    <td style="vertical-align: top;">
                        <p href="#" style="margin-top: 0;">{{ $enquiry->phone_number }}</p>
                    </td>
                </tr>
                <tr>
                    <td style="min-width: 140px; color: #7F8BA5;vertical-align: top;">
                        <p style="margin-top: 0;">Service</p>
                    </td>
                    <td style="vertical-align: top;">
                        <p href="#" style="margin-top: 0;" >{{ $enquiry->category->name }}</p>
                    </td>
                </tr>
                <tr>
                    <td style="min-width: 140px; color: #7F8BA5;vertical-align: top;">
                        <p style="margin-top: 0;">Budget</p>
                    </td>
                    <td style="vertical-align: top;">
                        <p href="#" style="margin-top: 0;">{{ $enquiry->budget }}</p>
                    </td>
                </tr>
                <tr>
                    <td style="min-width: 140px; color: #7F8BA5;vertical-align: top;">
                        <p style="margin: 0;">Project Details</p>
                    </td>
                    <td>
                        <p style="margin: 0;">{{ $enquiry->project_description }}</p>
                    </td>
                </tr>
                </tbody></table>
        </td>
    </tr>
    <tr>
        <td>
            <p style="margin-top: 20px;">Kindly check the information above and do the needful </p>
            <p style="margin-bottom: 0;">Thanks,<br>GoodFirms Admin</p>
        </td>
    </tr>
    </tbody></table>


</body></html>
