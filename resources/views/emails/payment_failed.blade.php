<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Payment Failed</title>
</head>

<body style="margin:0; padding:0; background:#f5f5f5; font-family:Arial, sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0" style="padding:20px;">
        <tr>
            <td align="center">

                <table width="500" cellpadding="0" cellspacing="0"
                    style="background:#ffffff; border-radius:8px; overflow:hidden;">

                    <!-- Header -->
                    <tr>
                        <td
                            style="background:#b11226; color:#fff; padding:15px; text-align:center; font-size:18px; font-weight:bold;">
                            {{ env('COLLEGE_NAME') }} Admission
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:25px; color:#333; font-size:14px;">

                            <h3 style="color:crimson; margin-top:0;">Payment Failed ❌</h3>

                            <p>Dear <strong>{{ $name }}</strong>,</p>

                            <p>
                                Unfortunately, your payment for the admission process was not successful.
                            </p>

                            <p>
                                As a result, your application has <strong>not been completed</strong>.
                            </p>

                            <p>
                                Please try again to complete your admission process.
                            </p>

                            <!-- CTA Button -->
                            <div style="text-align:center; margin:25px 0;">
                                <a href="{{ route('apply_now') }}"
                                    style="background:#b11226; color:#fff; padding:10px 20px; text-decoration:none; border-radius:4px; font-weight:bold;">
                                    Retry Application
                                </a>
                            </div>

                            <p style="font-size:13px; color:#777;">
                                If the amount was deducted from your account, it will be refunded automatically within
                                5-7 working days.
                            </p>

                            <p>
                                Regards,<br>
                                <strong>{{ env('COLLEGE_NAME') }} Admission Team</strong>
                            </p>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background:#f0f0f0; padding:10px; text-align:center; font-size:12px; color:#777;">
                            © {{ date('Y') }} {{ env('COLLEGE_NAME') }}. All rights reserved.
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>

</html>
