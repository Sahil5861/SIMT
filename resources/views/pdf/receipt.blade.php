<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        .outer {
            border: 2px solid #000;
            padding: 8px;
        }

        .inner {
            border: 2px solid #2d1c66;
            padding: 15px;
        }

        .center {
            text-align: center;
        }

        .title {
            font-size: 32px;
            font-weight: bold;
            color: #2d1c66;
            line-height: 1.1;
        }

        .subtitle {
            font-size: 16px;
            font-weight: bold;
            color: #2d1c66;
        }

        .small {
            font-size: 12px;
            color: #2d1c66;
        }

        .address-line {
            font-weight: bold;
            text-align: center;
            font-size: 12px;
            margin-top: 4px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 4px;
        }

        .no-border td {
            border: none;
        }

        .fee-table th,
        .fee-table td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
        }

        .section {
            text-align: center;
            font-weight: bold;
            text-decoration: underline;
            margin: 8px 0;
        }

        .note {
            font-size: 10px;
            margin-top: 10px;
        }

        .logo {
            width: 75px;
            height: auto;
        }

        /* Header: logo + text centered as a block, text left-aligned inside */
        .header-wrap {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: nowrap;
            gap: 14px;
        }
        .header-wrap img{
            max-width: 100px;
        }

        .header-text {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            text-align: left;
        }
    </style>
</head>

<body>

    <div class="outer">
        <div class="inner">
            <!-- HEADER -->
            <!-- OUTER FULL WIDTH TABLE -->
            <table width="100%">
                <tr>
                    <td align="center">

                        <!-- INNER CONTENT TABLE (fixed width for perfect center) -->
                        <table width="450">
                            <tr>
                                
                                <!-- LOGO -->
                                <td width="130" style="vertical-align: middle; text-align:right;">
                                    <img src="{{ public_path('images/simt_logo.svg') }}" style="max-width:70px;">
                                </td>

                                <!-- TEXT -->
                                <td style="vertical-align: middle; text-align:left; padding-left:10px;">
                                    <div class="title">SITASRM</div>
                                    <div class="subtitle">Institute of Management And Technology</div>
                                    <div class="small">(A Premier Management Institute in Delhi NCR for PGDM)</div>
                                </td>

                            </tr>
                        </table>

                    </td>
                </tr>
            </table>

            <div class="address-line">
                Address: Plot No. 25/1, Knowledge Park III, Greater Noida, Uttar Pradesh - 201310
            </div>

            <!-- TITLE -->
            <div class="section">Registration Fee Receipt</div>

            <!-- INFO -->
            <table class="no-border">
                <tr>
                    <td width="50%">
                        <table class="no-border">
                            <tr>
                                <td>Application ID</td>
                                <td>: {{ $data->application_id }}</td>
                            </tr>
                            <tr>
                                <td>Programme</td>
                                <td>: {{ $data->course }}</td>
                            </tr>
                            <tr>
                                <td>Name</td>
                                <td>: {{ $data->name }}</td>
                            </tr>
                        </table>
                    </td>

                    <td width="50%">
                        <table class="no-border">
                            <tr>
                                <td>Receipt No</td>
                                <td>: {{ $data->receipt_no }}</td>
                            </tr>
                            <tr>
                                <td>Receipt Date</td>
                                <td>: {{ $data->receipt_date ?? '' }}</td>
                            </tr>
                            <tr>
                                <td>Semester</td>
                                <td>: {{ $data->session }}</td>
                            </tr>
                            {{-- <tr><td>Academic Session</td><td>: {{ date('Y') }}-{{ date('Y')+1 }}</td></tr> --}}
                        </table>
                    </td>
                </tr>
            </table>

            <!-- FEE -->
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
                    <td>&#8377; {{ $data->amount }}</td>
                </tr>
            </table>

            <!-- AMOUNT -->
            <table class="no-border" style="margin-top:6px;">
                <tr>
                    <td><b>Amount (in words):</b> {{ $data->amount_words ?? 'Rupees Only' }}</td>
                </tr>
            </table>

            <!-- TRANSACTION -->
            <div style="font-weight:bold; text-decoration:underline; margin: 8px 0 4px 0; font-size:12px;">Transaction
                Details</div>
            <table class="no-border">
                <tr>
                    <td width="50%">Transaction ID: {{ $data->transaction_id ?? '' }}</td>
                    <td width="50%">Transaction Status: {{ $data->tx_status ?? 'Payment Successful' }}</td>
                </tr>
                <tr>
                    <td>Transaction Date &amp; Time: {{ $data->transaction_date ?? '' }}</td>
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

</body>

</html>
