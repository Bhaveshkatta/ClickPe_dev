<!DOCTYPE html>
<html>
<head>
    <title>Transaction Print</title>
    <style>
      .alert.alert-info.mt-4{
            padding-top: 30px;
        }
        
        h2 {
            text-align: center;
            margin-top: 0;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }

        .logo {
            text-align: center;
        }

        .logo img {
            max-width: 100px;
            margin-bottom: 10px;
        }

        @media print {
            body {
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
</head>

<body onload="window.print()">
    <div class="container">
        <div class="logo">
            <img src="https://dhanshreepay.in/public/app/public/images/676e4a2c197191735281196.png" alt="Logo">
        </div>
        <h2>Transaction Details</h2>
        <table>
  <tr><th>Status</th><td>{{ $txn->txnStatus }}</td></tr>
  <tr><th>Ajent ID</th><td>{{ $txn->user_id }}</td></tr>
  <tr><th>Remitter Name</th><td>{{ $txn->user_id }}  </td></tr>
  <tr><th>Mobile</th><td>{{ $txn->mobileNo }}</td></tr>
  <tr><th>Beneficiary Name</th><td>{{ $txn->accountHolderName }}</td></tr>
  <tr><th>Bank Name</th><td>{{ $txn->bankname }}</td></tr>
  <tr><th>Account Number</th><td>{{ $txn->accountNo }}</td></tr>
  <tr><th>IFSC</th><td>{{ $txn->ifscCode }}</td></tr>
  <tr><th>Amount</th><td>{{ $txn->txnAmount }}</td></tr>
  <tr><th>Charges</th>
         <td>
        {{ $txn->txncharge }}
    </td>

  </tr>
  <tr><th>UTR</th><td>{{ $txn->bankRefNo }}</td></tr>
<tr>
    <th>Date Time</th>
    <td>{{ \Carbon\Carbon::parse($txn->txn_date)->format('Y-m-d h:i:s A') }}</td>
</tr>
</table>

<div class="alert alert-info mt-4">
    <strong>Note:</strong> For any queries, you may contact us at Alerts.neelpe@gmail.com. Please mention the transaction ID if you are contacting us regarding any issues related to this order. <br>
    Note: This is a computer-generated slip, hence no signature or verification is required.
</div>

    </div>
</body>
</html>
