<!DOCTYPE html>
<html>
<head>
  <title>Receipt</title>
  <style>
    body {
      font-family: Arial, sans-serif;
    }
    
    .container {
      max-width: 500px;
      margin: 0 auto;
      padding: 20px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    
    h1 {
      text-align: center;
    }
    
    .info {
      margin-top: 20px;
    }
    
    .info p {
      margin: 5px 0;
    }
    
    .table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }
    
    .table th,
    .table td {
      padding: 8px;
      border-bottom: 1px solid #ccc;
    }
    
    .total {
      text-align: right;
      margin-top: 20px;
    }
    
    .total p {
      margin: 5px 0;
    } .download-btn {
      display: block;
      margin: 20px auto;
      padding: 10px 20px;
      background-color: #4CAF50;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      text-align: center;
    }
  </style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.3/html2pdf.bundle.min.js"></script>
  
  <script>
    function downloadReceipt() {
      const element = document.querySelector('.container');
      html2pdf()
        .from(element)
        .save('receipt.pdf');
    }
  </script>
</head>
<body>
  <button class="download-btn" onclick="downloadReceipt()">Download Receipt</button>
  
<div class="container">
    <h1>Receipt</h1>
    
    <div class="info">
        <p><strong>Name:</strong> {{$userName}}</p>
        <p><strong>Mobile:</strong>{{$userPhone}}</p>
        <p><strong>Date:</strong> {{$date}}</p>
        <p><strong>Customer:</strong>{{$name}}</p>
        <p><strong>Transaction ID:</strong> {{$txnid}}</p>
        <p><strong>Account Number:</strong> {{ $account }}</p>
        <p><strong>IFSC Code:</strong> {{ $ifsc }}</p>
        <!-- Correct Status Display -->
        <p><strong>Txn Status:</strong> {{ strtolower($status) === 'pending' ? 'success' : strtoupper($status) }}</p>
    </div>
    
    <table class="table">
      <thead>
        <tr>
          <th>Item</th>
          <th>Amount</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>{{$item1}}</td>
          <td>{{$amount1}}</td>
        </tr>
        <tr>
          <td>{{$item2}}</td>
          <td>{{$amount2}}</td>
        </tr>
        <tr>
          <td><strong>Total</strong></td>
          <td><strong>{{$total}}</strong></td>
        </tr>
      </tbody>
    </table>
    
    <div class="total">
        <p>Thank you for using our services!</p>
    </div>
</div>
</body>
</html>
