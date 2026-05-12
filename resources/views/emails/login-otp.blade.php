<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Admission OTP</title>
</head>

<body style="font-family:Arial;background:#f5f5f5;padding:40px">

    <div style="max-width:600px;background:white;padding:30px;border-radius:6px">

        <h2 style="color:#b11226">Login Verification</h2>

        <p>Hello {{ $name }},</p>

        <p>
            Your OTP for Login verification is:
        </p>

        <h1 style="letter-spacing:4px;color:#b11226">
            {{ $otp }}
        </h1>

        <p>
            This OTP will expire in 10 minutes.
        </p>

        <p>
            If you did not request this OTP, please ignore this email.
        </p>

        <br>

        <p>
            Regards<br>
            Admissions Team
        </p>

    </div>

</body>

</html>
