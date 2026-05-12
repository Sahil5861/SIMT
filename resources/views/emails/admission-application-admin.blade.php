<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>New Admission Enquiry</title>
</head>

<body style="font-family: Arial, sans-serif; line-height:1.6; color:#333; background:#f7f7f7; padding:20px;">

    <table width="100%" cellpadding="0" cellspacing="0"
        style="max-width:600px; margin:auto; background:#ffffff; border-radius:6px; padding:25px; border:1px solid #e6e6e6;">

        <tr>
            <td>

                <h2 style="margin-top:0; color:#b11226;">
                    New PGDM Admission Enquiry Received
                </h2>

                <p>
                    Dear <strong>Admissions Team</strong>,
                </p>

                <p>
                    This is to inform you that a <strong>new admission enquiry</strong> for the
                    <strong>PGDM programme</strong> has been received through the official website of
                    <strong>SITASRM Institute of Management and Technology</strong>.
                </p>

                <p>The candidate details submitted through the enquiry form are as follows:</p>

                <br>

                <table width="100%" cellpadding="8" cellspacing="0" style="border-collapse:collapse;">

                    <tr style="background:#f5f5f5;">
                        <td style="border:1px solid #e6e6e6;"><strong>Name</strong></td>
                        <td style="border:1px solid #e6e6e6;">{{ $name }}</td>
                    </tr>

                    <tr>
                        <td style="border:1px solid #e6e6e6;"><strong>Email Address</strong></td>
                        <td style="border:1px solid #e6e6e6;">{{ $email }}</td>
                    </tr>

                    <tr style="background:#f5f5f5;">
                        <td style="border:1px solid #e6e6e6;"><strong>Contact Number</strong></td>
                        <td style="border:1px solid #e6e6e6;">{{ $phone }}</td>
                    </tr>

                    <tr>
                        <td style="border:1px solid #e6e6e6;"><strong>City / Location</strong></td>
                        <td style="border:1px solid #e6e6e6;">{{ $city }}</td>
                    </tr>

                    <tr style="background:#f5f5f5;">
                        <td style="border:1px solid #e6e6e6;"><strong>Course Interested In</strong></td>
                        <td style="border:1px solid #e6e6e6;">PGDM</td>
                    </tr>

                    <tr>
                        <td style="border:1px solid #e6e6e6;"><strong>Date of Enquiry</strong></td>
                        <td style="border:1px solid #e6e6e6;">{{ now()->format('d M Y, h:i A') }}</td>
                    </tr>

                </table>

                <br>

                <p>
                    Kindly review the enquiry and arrange for an
                    <strong>Admissions Executive to connect with the candidate at the earliest</strong>
                    to provide further guidance regarding the PGDM programme and admission process.
                </p>

                <br>

                <p>
                    Best regards,<br>
                    <strong>Website Enquiry System</strong><br>
                    {{env('COLLEGE_NAME')}}
                </p>

            </td>
        </tr>

    </table>

</body>

</html>
