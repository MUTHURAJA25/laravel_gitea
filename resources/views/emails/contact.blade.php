<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
</head>

<body style="margin: 0; padding: 0; background-color: #f4f4f4; font-family: Arial, sans-serif;">
<!-- Email Template Start -->
<div style="background: rgb(248, 248, 248);">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" background="#f4f4f4">
        <tbody>
        <tr>
            <td style="text-align:center">
                <table role="presentation" width="600px" cellspacing="0" cellpadding="0" background="#ffffff"
                       style="margin:20px auto;border-radius:8px;background: #fff;">
                    <tbody>
                    <tr>
                        <td style="text-align:center;padding-top:30px;padding-bottom:30px;border-bottom:4px solid #af41c3;background:#222">
                            <a href="https://payvance.co.in//" target="_blank"
                               data-saferedirecturl="https://payvance.co.in"><img
                                        src="https://payvance.co.in/assets/img/logo.png" alt="PayVance"
                                        style="width:156px;height:48px"></a>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:40px;font-size:32px;font-weight:bold;color:#000;text-align:center;font-family:Georgia,'Times New Roman',Times,serif">
                            Contact Us
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: center;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="10" border="0"
                                   style="padding: 40px; text-align: center;padding-left: 120px;">

                                <tbody style="font-size: 16px; color: #333;width: 70%;">
                                <tr>
                                    <th style="vertical-align: top;text-align: left;width: 40%;">FullName</th>
                                    <td style="text-align: left;">{{$contactusData['fullname']}}</td>
                                </tr>
                                <tr>
                                    <th style="vertical-align: top;text-align: left;width: 40%">Email Address</th>
                                    <td style="text-align: left;">{{$contactusData['email']}}</td>
                                </tr>
                                <tr>
                                    <th style="vertical-align: top;text-align: left;width: 40%"> Contact Number</th>
                                    <td style="text-align: left;">{{$contactusData['phone']}}</td>
                                </tr>
                                <tr>
                                    <th style="vertical-align: top;text-align: left;width: 40%"> Purpose</th>
                                    <td style="text-align: left;">{{$contactusData['purpose']}}</td>
                                </tr>
                                <tr>
                                    <th style="vertical-align: top;text-align: left;width: 40%"> Message</th>
                                    <td style="text-align: left;">{{$contactusData['message']}}</td>
                                </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                    @include('emails.partials.footer')
                    </tbody>
                </table>
            </td>
        </tr>
        </tbody>
    </table>
</div>
<!-- Email Temaplate End -->
</body>
</html>