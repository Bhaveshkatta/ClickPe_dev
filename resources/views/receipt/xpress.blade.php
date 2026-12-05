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
    }
    
    .download-btn {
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
  
  <!-- Include html2pdf library -->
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
 
          <div class="container mt-5">
                    <div class="container mt-5">
                    <div class="border p-2">
                        
                        <h2 class="text-center">Transaction Receipt</h2>
                        <p class="text-center">Agent Id: NEEL190453</p>
                        <hr>
                        <p>Date: <strong>2024-10-16</strong></p>
                        <p>Transaction ID: <strong>24101612251634</strong></p>
                        <hr>
                        <table class="table" style="padding: 10px 10px;">
                            <tbody>
                                <tr>
                                    <td>Mobile Number:</td>
                                    <td>9929499996</td>
                                </tr>
                                <tr>
                                    <td>Bene Name:</td>
                                    <td>{{$fnlres['payOutBean']['accountHolderName']}}</td>
                                </tr>
                                <tr>
                                    <td>A/c Number:</td>
                                    <td>{{$fnlres['payOutBean']['accountNo']}}</td>
                                </tr>
                                <tr>
                                    <td>Bank Name:</td>
                                    <td>ICICI Bank</td>
                                </tr>
                                <tr>
                                    <td>RRN No:</td>
                                    <td>{{$fnlres['payOutBean']['bankRefNo']}}</td>
                                </tr>
                                <tr>
                                    <td>Payment Mode:</td>
                                    <td>IMPS</td>
                                </tr>
                                <tr>
                                    <td>Txn Amount:</td>
                                    <td>Rs.{{$fnlres['payOutBean']['txnAmount']}}</td>
                                </tr>
                                <tr>
                                    <td>Status:</td>
                                    <td>{{$fnlres['payOutBean']['bankStatus']}}</td>
                                </tr>
                                <tr>
                                    <td>Txn Date:</td>
                                    <td>{{$fnlres['payOutBean']['bankStatus']}}</td>
                                </tr>
                                
                            </tbody>
                        </table>
                        <hr>
                        <h6 class="text-center">Thank you for your transaction!</h6>
                        <h6 class="text-center">Visit us again!</h6>
                    </div>
                </div>
                        
                        
        </div>
      


</body>
</html>
