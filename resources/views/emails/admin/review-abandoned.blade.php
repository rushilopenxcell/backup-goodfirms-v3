<html lang="en"><head></head><body style="background-color: #F1F4FA; font-family: sans-serif; font-size: 15px; line-height: 1.7; border-top: 1px solid #E4E8F2; border-bottom: 1px solid #E4E8F2;">
<table align="center" cellspacing="0" border="0" style="max-width:500px; width:100%; background-color:#fff; padding:30px 50px; color:#171923; border-top: 3px solid #c5a063;">
    <tbody><tr>
        <td style="margin-bottom: 25px;">
            <a href="http://www.goodfirms.co" target="_blank"><img src="https://assets.goodfirms.co/static/img/logo.png" alt="logo" width="150px;"></a>
        </td>
    </tr>
    <tr>
        <td>
            <p style="font-size: 15px; font-weight: 500; margin-bottom:15px;">Hi Admin,</p>
            <p style="margin-bottom: 25px;">An incomplete review has been abandoned on Goodfirms<br>by<strong> {{ $review->client_name }} </strong>for <a href="{{ $review instanceof \App\Models\Review? route('company.profile', ['slug' => $review->company ? $review->company->slug : '']) : route('software.profile', ['slug' => $review->software_slug]) }}" style="color:#3A7AF3; text-decoration: none;">{{ $organization }}</a>.</p>
            <p style="margin-bottom: 25px;">Please have a look into this and do the needful.</p>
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
            <p style="color: #444b55; font-size:14px; margin:0px;">© 2025 Goodfirms</p>
        </td>
        <td align="right">
            <a href="https://www.linkedin.com/company/goodfirms" target="_blank"><img style="vertical-align: middle;" src="{{ asset_url('static/img/linkedin.png', true, true) }}" alt="linkedin" width="20px;"></a>
            <a href="https://www.facebook.com/goodfirms" target="_blank"><img style="vertical-align: middle; margin-left: 10px;" src="{{ asset_url('static/img/facebook.png', true, true) }}" alt="facebook" width="20px;"></a>
            <a href="https://twitter.com/goodfirms" target="_blank"><img style="vertical-align: middle; margin-left: 10px;" src="{{ asset_url('static/img/twitter.png', true, true) }}" alt="twitter" width="20px;"></a>
        </td>
    </tr>
    </tbody></table>


</body></html>
