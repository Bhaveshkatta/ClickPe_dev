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
  <tr><th>Status</th><td>
     @php
    switch($txn->txn_status) {
        case 1: echo '<span style="font-size: 30px;">Success</span>'; break;
        case 2: case 3: echo '<span style="font-size: 30px;">Pending/In Process</span>'; break;
        case 4: echo '<span style="font-size: 30px;">HOLD</span>'; break;
        case 5: echo '<span style="font-size: 30px;">Failed</span>'; break;
        case 0: echo '<span style="font-size: 30px;">Refunded</span>'; break;
        default: echo '<span style="font-size: 30px;">Unknown</span>'; break;
    }
@endphp

  </td></tr>
  <tr><th>Ajent ID</th><td>{{ $txn->txn_merchant_code }}</td></tr>
  <tr><th>Remitter Name</th><td>{{ $txn->remitter_fname }} {{ $txn->remitter_lname }}</td></tr>
  <tr><th>Mobile</th><td>{{ $txn->txn_mobile }}</td></tr>
  <tr><th>Beneficiary Name</th><td>{{ $txn->bene_name }}</td></tr>
  <tr><th>Bank Name</th><td>{{ $txn->bene_bankname }}</td></tr>
  <tr><th>Account Number</th><td>{{ $txn->bene_accno }}</td></tr>
  <tr><th>IFSC</th><td>{{ $txn->txn_ifsccode }}</td></tr>
  <tr><th>Amount</th><td>{{ $txn->txn_amount }}</td></tr>
  <tr><th>Charges</th>
         <td>
        @php
            if ($txn->txn_amount) {
                if ($txn->txn_amount <= 2000) {
                    $charges = 20;
                } else {
                    $charges = $txn->txn_amount * 0.01;
                }
            } else {
                $charges = 0;
            }
    
            echo number_format($charges, 2);
        @endphp
    </td>

  </tr>
  <tr><th>UTR</th><td>{{ $txn->utr }}</td></tr>
<tr>
    <th>Date Time</th>
    <td>{{ \Carbon\Carbon::parse($txn->created_at)->format('Y-m-d h:i:s A') }}</td>
</tr>
</table>

<div class="alert alert-info mt-4">
    <strong>Note:</strong> For any queries, you may contact us at Alerts.neelpe@gmail.com. Please mention the transaction ID if you are contacting us regarding any issues related to this order. <br>
    Note: This is a computer-generated slip, hence no signature or verification is required.
</div>

    </div>
</body>
</html>
