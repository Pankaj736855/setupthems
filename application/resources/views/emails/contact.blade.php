<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Contact Enquiry</title>
</head>
<body style="font-family:Arial,Helvetica,sans-serif;background:#f5f5f5;padding:20px;">

<table width="600" cellpadding="10" cellspacing="0" style="background:#ffffff;border:1px solid #ddd;">
    <tr>
        <td colspan="2" style="background:#f2f2f2;color:#000;">
            <h2>New Contact Enquiry</h2>
        </td>
    </tr>

    <tr>
        <td width="150"><strong>Name</strong></td>
        <td>{{ $mailData['name'] }}</td>
    </tr>

    <tr>
        <td><strong>Email</strong></td>
        <td>{{ $mailData['email'] }}</td>
    </tr>

    <tr>
        <td><strong>Phone</strong></td>
        <td>{{ $mailData['phone'] }}</td>
    </tr>

    <tr>
        <td valign="top"><strong>Message</strong></td>
        <td>{!! nl2br(e($mailData['message'])) !!}</td>
    </tr>

    <tr>
        <td><strong>Date</strong></td>
        <td>{{ now()->format('d M Y h:i A') }}</td>
    </tr>

</table>

</body>
</html>