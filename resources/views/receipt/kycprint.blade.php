<!DOCTYPE html>
<html>
<head>
    <title>Receipt - {{$txn->txnid}}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .receipt {
            border: 1px solid #000;
            padding: 20px;
            max-width: 600px;
            margin: auto;
        }
        .receipt h1 {
            text-align: center;
        }
        .receipt .details {
            margin-top: 20px;
        }
        .receipt .details p {
            margin: 5px 0;
        }
        .receipt .details p strong {
            width: 200px;
            display: inline-block;
        }
    </style>
</head>

<body>
    <div class="receipt">
        <div style="text-align: center;">
            <img src="{{ $logo }}" alt="Company Logo" style="max-width: 150px; margin-bottom: 10px;">
        </div>
        <h1>Receipt</h1>
        <div class="details">
            <p><strong>ACCOUNT:</strong> {{$txn->account}}</p>
            <p><strong>TXN ID:</strong> {{$txn->txnid}}</p>
            <p><strong>RRN:</strong> {{$txn->rrn}}</p>
            <p><strong>Account Holder:</strong> {{$txn->bname}}</p>
            <p><strong>Amount:</strong> {{$txn->amount}}</p>
             <p><strong>Mobile:</strong> {{$txn->mobile}}</p>
            <p><strong>Transaction Date:</strong> {{$txn->date}}</p>
            <p><strong>Status:</strong> {{$txn->status}}</p>
        </div>
        <h6 class="text-center">Thank you for your transaction!</h6>
        <h6 class="text-center">Visit us again!</h6>
    </div>
</body>

</html>
