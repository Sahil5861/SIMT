<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Application Received</title>
</head>

<body style="font-family: Arial, sans-serif; line-height:1.6; color:#333;">

    <p>Dear <strong>{{ $name }}</strong>,</p>

    <p>
        Greetings from SITASRM Institute of Management and Technology!
    </p>

    
    <p>
        Your registration has been completed successfully. Thank you for showing your interest in our academic programs.
    </p>

    <p>
        Your login details are mentioned below:
    </p>

    <p>
        Registered Email ID: {{ $email }}
        <br>
        Registered Phone Number: {{ $phone }}
    </p>

    <p>
        Application Login URL: https://www.simt.net.in/apply-now
    </p>

    <p>Please log in to your account and complete your application process by filling in the required details and uploading the necessary documents.</p>

    <p>
        For any assistance, feel free to contact our Admission Team.
    </p>
    <br>

    <p>
        Regards<br>
        <strong></strong><br>
        {{env('COLLEGE_NAME')}}<br>
        Contact Number: 9085-68-68-68 | 921-7676-022 | 921-7676-023<br>
        Email Address: admissions@simt.net.in<br>
        Website: www.simt.net.in
    </p>

</body>

</html>
