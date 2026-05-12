<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admission Successful</title>
</head>
<body style="margin:0; padding:0; background:#f4f6f9; font-family:Arial, sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f6f9; padding:30px 0;">
        <tr>
            <td align="center">

                <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:10px; overflow:hidden;">

                    <!-- Header -->
                    <tr>
                        <td style="background:#0d6efd; padding:20px; text-align:center; color:#fff;">
                            <h2 style="margin:0;">🎉 Payment Successful</h2>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:30px; color:#333;">

                            <p style="font-size:16px;">Dear <strong>{{ $name }}</strong>,</p>

                            <p style="font-size:15px; line-height:1.6;">
                                Your payment has been successfully completed.
                            </p>

                            <!-- Info Box -->
                            <table width="100%" cellpadding="10" cellspacing="0" style="margin:20px 0; border:1px solid #eee; border-radius:8px;">
                                <tr style="background:#f8f9fa;">
                                    <td><strong>Application ID</strong></td>
                                    <td>{{ $app_id }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Course</strong></td>
                                    <td>{{ $course }}</td>
                                </tr>
                                <tr style="background:#f8f9fa;">
                                    <td><strong>Amount Paid</strong></td>
                                    <td>₹ {{ $amount }}</td>
                                </tr>
                            </table>

                            <p style="font-size:14px;">
                                Please find your receipt attached for your reference.
                            </p>

                            <p style="margin-top:30px;">
                                Thank you,<br>
                                <strong>Team SITASRM</strong>
                            </p>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background:#f1f1f1; padding:15px; text-align:center; font-size:12px; color:#777;">
                            © {{ date('Y') }} SITASRM Institute. All rights reserved.
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>