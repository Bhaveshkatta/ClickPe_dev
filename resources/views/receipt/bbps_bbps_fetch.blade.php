<!DOCTYPE html>
<html>

<head>
  <title>Fetch Bill</title>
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
  <div class="container">
    <h4>Fetch Bill Details</h4>

    <div class="info">
      <p><strong>Customer:</strong> {{$name}}</p>
      <p><strong>Reference Id:</strong> {{$reference}}</p>
      @php
        $i = 1;
      @endphp
      @foreach($paramdetails as $param)
        <p><strong>{{$param['name']}}:</strong> {{$param['value']}}</p>
        <input type="hidden" value="{{$param['value']}}" id="param{{$i++}}">
      @endforeach
    </div>

    <table class="table">
      <tbody>
        @if(isset($item1value))
          <tr>
            <td>{{$item1}}</td>
            <td>{{$item1value}}</td>
          </tr>
        @endif


        @if(isset($item2value))
          <tr>
            <td>{{$item2}}</td>
            <td>{{$item2value}}</td>
          </tr>
        @endif


        <tr>
          <td><strong>{{$item3}}</strong></td>
          <!-- <td><strong>{{$item3value}}</strong></td>
          <input type="hidden" class="amount" value="{{$item3value}}" id="amount"> -->
          <td>

            <strong class="fs-5">
              ₹ {{ $item3value }}
            </strong>

            <input type="hidden" class="amount" id="amount" value="{{ $item3value }}">

            @if(isset($isFastag) && $isFastag)

              <div class="mt-3">
                <label class="form-label fw-bold">
                  Recharge Amount
                </label>

                <div class="input-group">
                  <span class="input-group-text">₹</span>

                  <input type="number" class="form-control" id="recharge_amount" min="10"
                    placeholder="Enter Recharge Amount">
                </div>

                <small class="text-muted">
                  Enter the amount you want to add to your FASTag wallet.
                </small>
              </div>

            @endif

          </td>
          <input type="hidden" class="skey" value="{{$skey}}" id="skey">
        </tr>
      </tbody>
    </table>

    <div class="total">
      <p>Thank you for using our services!</p>
      <p>Please contact us at {{$support}} for any inquiries.</p>
    </div>
  </div>
</body>

</html>