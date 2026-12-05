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
    <img src="{{ $logo }}" style="width: 100px; height: auto;" alt="Logo" />
</td>
            </tr>
            <tr>
                <td>Mobile Number:</td>
                <td>{{ $mobile }}</td>
            </tr>
            <tr>
                <td>Bene Name:</td>
                <td>{{ $accName }}</td>
            </tr>
            <tr>
                <td>A/c Number:</td>
                <td>{{ $account }}</td>
            </tr>
            <tr>
                <td>Bank Name:</td>
                <td>{{ $bankname }}</td>
            </tr>
            <tr>
                <td>Bank Ref. No:</td>
                <td>{{ $bank }}</td>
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
                <td>Status:</td>
                <td>{{ $status }}</td>
            </tr>
            <tr>
                <td>Txn Date:</td>
                <td>{{ \Carbon\Carbon::parse($txndate)->format('Y-m-d H:i:s') }}</td>
            </tr>
            <tr>
                <td>Order Ref Id:</td>
                <td>{{ $orderid }}</td>
            </tr>
            <tr>
                <td>Agent Id:</td>
                <td>{{ $user }}</td>
            </tr>
            
        </table>
    </div>
</body>
</html>
