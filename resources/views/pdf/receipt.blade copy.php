<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            background: #555;
            margin: 0;
            padding: 20px;
        }

        .page-wrapper {
            background: #fff;
            max-width: 680px;
            margin: 0 auto;
            padding: 18px;
        }

        .outer {
            border: 2px solid #000;
            padding: 8px;
        }

        .inner {
            border: 2px solid #3f51b5;
            padding: 15px;
        }

        .center { text-align: center; }

        .title {
            font-size: 42px;
            font-weight: bold;
            color: #3f51b5;
        }

        .subtitle {
            font-size: 18px;
            font-weight: bold;
            color: #3f51b5;
        }

        .small {
            font-size: 14px;
            color: #3f51b5
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 3px 4px;
            vertical-align: top;
        }

        .no-border td {
            border: none;
        }

        .fee-table th, .fee-table td {
            border: 1px solid #000;
            padding: 6px 8px;
            text-align: center;
        }

        .section {
            text-align: center;
            font-weight: bold;
            text-decoration: underline;
            margin: 10px 0 6px 0;
            font-size: 13px;
        }

        .note {
            font-size: 10px;
            margin-top: 12px;
        }

        .note ol {
            margin: 4px 0 0 0;
            padding-left: 18px;
        }

        .note li {
            margin-bottom: 2px;
        }

        .logo {
            width: 70px;
        }

        .info-label {
            width: 120px;
            white-space: nowrap;
        }

        .info-sep {
            width: 10px;
        }

        .tx-row td {
            padding: 2px 4px;
            border: none;
        }

        .tx-section {
            font-weight: bold;
            text-decoration: underline;
            margin: 8px 0 4px 0;
            font-size: 12px;
        }

        .address-line {
            font-size: 11px;
            margin-top: 2px;
        }
    </style>
</head>

<body>
<div class="page-wrapper">
<div class="outer">
<div class="inner">

    <!-- HEADER -->
    <table class="no-border">
        <tr>
            <td width="15%" style="vertical-align:middle;">
                <img src="{{ public_path('images/simt_logo_2.png') }}" class="logo">
            </td>

            <td width="85%" class="center" style="vertical-align:middle; display:flex; flex-direction:column; align-items:flex-start;">
                <div class="title">SITASRM</div>
                <div class="subtitle">Institute of Management And Technology</div>
                <div class="small">(A Premier Management Institute in Delhi NCR for PGDM)</div>                
            </td>            
        </tr>        
    </table>

    <table>
        <tr>
            <td width="100%">
                <div class="address-line">
                    Address: Plot No. 25/1, Knowledge Park III, Greater Noida, Uttar Pradesh - 201310
                </div>
            </td>
        </tr>
    </table>

    <!-- TITLE -->
    <div class="section">Registration Fee Receipt</div>

    <!-- INFO ROW -->
    <table class="no-border" style="margin-bottom:6px;">
        <tr>
            <td width="50%">
                <table class="no-border">
                    <tr>
                        <td class="info-label">Application ID</td>
                        <td class="info-sep">:</td>
                        <td>{{ $data->application_id }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Programme</td>
                        <td class="info-sep">:</td>
                        <td>{{ $data->course }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Name</td>
                        <td class="info-sep">:</td>
                        <td>{{ $data->name }}</td>
                    </tr>
                </table>
            </td>

            <td width="50%">
                <table class="no-border">
                    <tr>
                        <td class="info-label">Receipt No</td>
                        <td class="info-sep">:</td>
                        <td>{{ $data->receipt_no }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Receipt Date</td>
                        <td class="info-sep">:</td>
                        <td>{{ $data->date }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Semester</td>
                        <td class="info-sep">:</td>
                        <td>{{ $data->session }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Academic Sessions</td>
                        <td class="info-sep">:</td>
                        <td>{{ date('Y') }}-{{ date('Y')+1 }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- FEE SECTION -->
    <div class="section">Fee Details</div>

    <table class="fee-table">
        <tr>
            <th width="15%">Sr. No.</th>
            <th width="55%">Fee Description</th>
            <th width="30%">Amount Paid</th>
        </tr>
        <tr>
            <td>1</td>
            <td>Admission Fee Payment</td>
            <td>&#8377; {{ number_format($data->amount, 2) }}</td>
        </tr>
    </table>

    <!-- AMOUNT IN WORDS -->
    <table class="no-border" style="margin-top:6px;">
        <tr>
            <td><b>Amount (in words):</b> {{ $data->amount_words ?? 'Rupees Only' }}</td>
        </tr>
    </table>

    <!-- TRANSACTION DETAILS -->
    <div class="tx-section">Transaction Details</div>
    <table class="no-border tx-row">
        <tr>
            <td width="50%">Transaction ID: {{ $data->transaction_id ?? '' }}</td>
            <td width="50%">Transaction Status: {{ $data->tx_status ?? 'Payment Successful' }}</td>
        </tr>
        <tr>
            <td>Transaction Date &amp; Time: {{ $data->date }}</td>
            <td>Transaction Mode: {{ $data->tx_mode ?? '' }}</td>
        </tr>
    </table>

</div>
</div>

<!-- NOTE -->
<div class="note">
    <b>Note :</b>
    <ol>
        <li>This is computer generated fee receipt, does not need any seal &amp; signature.</li>
        <li>This can be used for income tax exemption purposes for tuition fee paid.</li>
        <li>It is to be shown at the time of allotment of hostel room.</li>
        <li>This receipt is subject to realization of payment.</li>
    </ol>
</div>

</div>
</body>
</html>