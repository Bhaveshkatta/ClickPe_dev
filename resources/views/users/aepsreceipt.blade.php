<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8"/>
    <title>Transaction Receipt</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td {
            padding: 8px;
            border: 1px solid #ddd;
        }
        th {
            background-color: #f2f2f2;
        }
        img {
            width: 50px;
        }
    </style>
</head>
<body>
    <div style="margin: 0 auto; display: block; width: 500px;">
        <table>
            <tr>
                <td colspan="2" style="text-align: center; font-weight: bold;">Transaction Receipt</td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center;">
                    <img src="https://dhanshreepay.in/webassets/images/logo.png" alt="Sample Image" />
                </td>
            </tr>
            <tr>
                <td>A/c Name:</td>
                <td>{{ $accName }}</td>
            </tr>
            <tr>
                <td>A/c Number:</td>
                <td>{{ $account }}</td>
            </tr>
            <tr>
                <td>Temp Id:</td>
                <td>{{ $tempid }}</td>
            </tr>
            <tr>
                <td>Bank Ref. No:</td>
                <td>{{ $utr }}</td>
            </tr>
            <tr>
                <td>Payment Mode:</td>
                <td>{{ $type }}</td>
            </tr>
            <tr>
                <td>Txn Amount:</td>
                <td>Rs.{{ $amount }}</td>
            </tr>
            <tr>
                <td>Txn Date:</td>
                <td>{{ \Carbon\Carbon::parse($txndate)->format('Y-m-d H:i:s') }}</td>
            </tr>
            <tr>
                <td>Status:</td>
                <td>{{ $status }}</td>
            </tr>
        </table>
    </div>
</body>
</html>
