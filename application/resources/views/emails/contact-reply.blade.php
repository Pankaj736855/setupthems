<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Thank You</title>
</head>
<body style="font-family:Arial;background:#f5f5f5;padding:20px;">

<table width="600" cellpadding="15" cellspacing="0" style="background:#fff;border:1px solid #ddd;">

<tr>
    <td style="background:#f2f2f2;color:#000;">
        <h2>Thank You!</h2>
    </td>
</tr>

<tr>
    <td>

        <p>Dear <strong>{{ $mailData['name'] }}</strong>,</p>

        <p>
            Thank you for contacting
            <strong>{{ $company->company_name ?? config('app.name') }}</strong>.
        </p>

        <p>
            We have received your enquiry and our team will review it shortly.
        </p>

        <p>
            One of our representatives will get back to you as soon as possible.
        </p>

        <br>

        <strong>Your Submitted Details:</strong>

        <table width="100%" cellpadding="8" cellspacing="0" border="1">
            <tr>
                <td><b>Name</b></td>
                <td>{{ $mailData['name'] }}</td>
            </tr>
            <tr>
                <td><b>Email</b></td>
                <td>{{ $mailData['email'] }}</td>
            </tr>
            <tr>
                <td><b>Phone</b></td>
                <td>{{ $mailData['phone'] }}</td>
            </tr>
            <tr>
                <td><b>Message</b></td>
                <td>{{ $mailData['message'] }}</td>
            </tr>
        </table>

        <br>

        <p>
            Regards,<br>
            <strong>{{ $company->company_name ?? config('app.name') }}</strong>
        </p>

    </td>
</tr>

</table>

</body>
</html>