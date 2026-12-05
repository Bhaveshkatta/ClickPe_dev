@include('users.header')
<head>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
<!-- Bootstrap CSS -->
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

<!-- Bootstrap Select CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/css/bootstrap-select.min.css">

<!-- jQuery (Bootstrap Select ke liye zaroori hai) -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

<!-- Bootstrap Select JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>

<meta name="csrf-token" content="{{ csrf_token() }}">

</head>
<style>
    .no-scrollbar::-webkit-scrollbar {
    display: none;
    
  }


    .scrollable-table {
        max-height: 500px; /* You can adjust this as needed */
        overflow-y: auto;
    }

.lbl-green {
    background-color: green !important; /* Green background */
    color: white !important; /* Text white */
    padding: 10px 15px; /* Spacing */
    border-radius: 5px; /* Rounded corners */
    cursor: pointer; /* Pointer cursor for click effect */
    display: inline-block; /* Behaves like a button */
}
.col-lg-6.butt {
    padding-left: 229px;
    text-align: center;
}
</style>
<style>

#cover-spin {
    position: fixed;
    width: 100%;
    left: 0;
    right: 0;
    top: 0;
    bottom: 0;
    background-color: rgba(255, 255, 255, 0.7);
    z-index: 9999;
    display: none;
    justify-content: center;
    align-items: center;
    display: flex; /* Added to center the spinner */
}

@keyframes spin {
    from {
        transform: rotate(0deg);
    }
    to {
        transform: rotate(360deg);
    }
}

#cover-spin::after {
    content: '';
    box-sizing: border-box;
    position: absolute;
    width: 48px;
    height: 48px;
    border-radius: 50%;
    border-left: 4px solid #FF3D00;
    border-bottom: 4px solid transparent;
    animation: rotation 0.5s linear infinite reverse;
}

@keyframes rotation {
    0% {
        transform: rotate(0deg);
    }
    100% {
        transform: rotate(360deg);
    }
}


        /* Styling the table and the card */
        .table {
            width: 100%;
            border-collapse: collapse;
           background-color: #fafafb; /* Light background for the card effect */

            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Adding card-like shadow */
            overflow: hidden;
            margin: 20px auto;
            padding: 20px;
        }

        /* Styling the table header */
        .table thead {
            color: fff;
            font-size: 18px;
            font-weight: bold;
        }

        .table th, .table td {
            padding: 12px 20px;
            text-align: left;
        }

        /* Styling each row (tr) */
        .table tbody tr {
            font-size: 15px; /* Set font size for rows */
            font-weight: bold; /* Bold text */
            background-color: #ffffff; /* White background for rows */
        }

        /* Hover effect for rows */
        .table tbody tr:hover {
            background-color: #f1f1f1; /* Slightly gray background on hover */
        }

        /* Optional: Add borders to table cells */
        .table th, .table td {
            border: 1px solid #ddd; /* Light border for the cells */
        }

</style>
<div id="cover-spin"></div>

<div class="container-fluid">
          <div class="card bg-light-info shadow-none position-relative overflow-hidden">
            <div class="card-body px-4 py-3">
              <div class="row align-items-center">
                <div class="col-9">
                  <h4 class="fw-semibold mb-8">Move To Bank</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a class="text-muted" href="/">Dashboard</a></li>
                      <li class="breadcrumb-item" aria-current="page">Move To Bank</li>
                    </ol>
                  </nav>
                </div>
                <div class="col-3">
                  <div class="text-center mb-n5">  
                    <img src="{{url('assets')}}/images/payoutlogo.png" alt="" class="img-fluid mb-n4">
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-12">
              <div class="card">
                  <div class="card-header col-lg-12" style="display: flex; align-items: center; justify-content: space-between;">
    <h4 class="card-title col-lg-3">Charges List</h4>
</div>

    <table class="table">
        <thead>
            <tr>
                <th>From</th>
                <th>To</th>
                <th>Charges</th>
            </tr>
        </thead>
        <tbody>
            @foreach($mtbCharge as $charge)
                <tr>
                    <td>
                        {{ $charge->range_start }}
                    </td>
                    <td>
                        {{ $charge->range_end }}
                    </td>
                    <td>{{ $charge->mtb_charges }} {{ $charge->mtb_charges_type }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
                <div class="row">
                    <div class="card-header col-lg-12" style="display: flex; align-items: center; justify-content: space-between;">
                        <h4 class="card-title col-lg-3">Move To Bank</h4>
                
                        <div class="col-lg-3 butt">
                            @if($currentCount < $payoutLimit)
                                <button class="btn btn-blue text-white w-100" data-bs-toggle="modal" data-bs-target="#login-modal">Add Account</button>
                            @endif
                        </div>
                
                        <div class="col-lg-6 butt">
                            <label class="lbl-green text-white w-100" data-bs-target="#login-modal">
                                PGWallet Balance {{$pgWallet->pgWallet ?? '' }}
                            </label>
                        </div>
                    </div>
                  </div>  


               <!-- transfer Modal  -->
                        <div class="modal fade" id="transferModal" tabindex="-1" aria-labelledby="transferModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="transferModalLabel">Transfer Funds</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <!-- Form Goes Here -->
                                        <div class="form-validation">
                                            <form class="needs-validation" novalidate>
                                                @csrf
                                                <div class="row">
                                                    <div class="col-xl-12">
                                                        <div class="mb-3 row">
                                                            <label class="col-lg-4 col-form-label" for="beneficiaryName">Beneficiary Name
                                                                <span class="text-danger">*</span>
                                                            </label>
                                                            <div class="col-lg-8">
                                                           <input type="text" class="form-control" id="beneficiaryName" placeholder="Enter Beneficiary Name" required disabled>
                                                                <div class="invalid-feedback">
                                                                    Please enter the beneficiary name.
                                                                </div>
                                                            </div>
                                                        </div>
                        
                                                        <div class="mb-3 row">
                                                            <label class="col-lg-4 col-form-label" for="beneficiaryAccountNumber">Beneficiary Account Number
                                                                <span class="text-danger">*</span>
                                                            </label>
                                                            <div class="col-lg-8">
                                                                <input type="text" class="form-control numeric-input" id="beneficiaryAccountNumber" placeholder="Enter Account Number" required disabled>

                                                                <div class="invalid-feedback">
                                                                    Please enter the beneficiary account number.
                                                                </div>
                                                            </div>
                        
                                                        <div class="mb-3 row">
                                                            <label class="col-lg-4 col-form-label" for="beneficiaryIfscCode">Beneficiary IFSC Code
                                                                <span class="text-danger">*</span>
                                                            </label>
                                                            <div class="col-lg-8">
                                                                <input type="text" class="form-control" id="beneficiaryIfscCode" placeholder="Enter IFSC Code" required disabled>

                                                                <div class="invalid-feedback">
                                                                    Please enter the IFSC Code.
                                                                </div>
                                                            </div>
                                                        </div>
                        
                                                        <div class="mb-3 row">
                                                            <label class="col-lg-4 col-form-label" for="paymentMode">Payment Mode
                                                                <span class="text-danger">*</span>
                                                            </label>
                                                            <div class="col-lg-8">
                                                                <select class="form-control" id="paymentMode">
                                                                    <option value="IMPS">IMPS</option>
                                                                    <option value="NEFT">NEFT</option>
                                                                </select>
                                                            </div>
                                                        </div>
                        
                                                    <div class="mb-3 row">
                                                        <label class="col-lg-4 col-form-label" for="amount">Amount
                                                            <span class="text-danger">*</span>
                                                        </label>
                                                        <div class="col-lg-8">
                                                            <input type="text" class="form-control numeric-input" id="amount" placeholder="Enter Amount" required
                                                                pattern="^\d{1,6}$" maxlength="6" oninput="validateAmount()">
                                                            <div class="invalid-feedback">
                                                                Please enter the amount between 1 and 1,999,999.
                                                            </div>
                                                        </div>
                                                    </div>

                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <div class="col-lg-4"></div>
                                                    <div class="col-lg-4">
                                                        <button class="btn btn-outline-primary w-100" id="mtbtransfer">Transfer</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                  <div class="mb-3 row">
                </div>
                </div>
              </div> 
            </div>

<div class="col-lg-12">
    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center">
    <h4 class="card-title mb-0" id="card-title">Bank Details</h4>
    <input type="text" id="searchInput" class="form-control w-50" placeholder="Search by Account Number or Name...">
</div>

        <div class="card-body p-4" id="txndata">
            <div class="table-responsive rounded-2 mb-4 overflow-scroll no-scrollbar scrollable-table">
                <table class="table border text-nowrap customize-table mb-0 align-middle">
                    <thead class="text-dark fs-4">
                        <tr>
                             <th><h6 class="fs-4 fw-semibold mb-0">sn</h6></th>
                            <th><h6 class="fs-4 fw-semibold mb-0">Details</h6></th>
                            <th><h6 class="fs-4 fw-semibold mb-0">Customer</h6></th>
                            <th><h6 class="fs-4 fw-semibold mb-0">Status</h6></th>
                            <th><h6 class="fs-4 fw-semibold mb-0">Transfer</h6></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="accountsTable">
                            @foreach($accounts as $key => $account)
                            <tr>
                        <td>{{ $key + 1 }}</td> 
                                  <td>
                                <div class="d-flex align-items-center">
                                    <div class="ms-3">
                                        <h6 class="fs-4 fw-semibold mb-0 account-number">{{$account->account}}</h6>
                                        <span class="fw-normal">{{$account->ifsc}}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <h6 class="fw-semibold mb-0 account-name">{{$account->name}}</h6>
                            </td>
                            <td>
                                @if($account->status == 'PENDING')
                                    <span class="badge bg-light-warning rounded-3 py-2 text-primary fw-semibold fs-2 d-inline-flex align-items-center gap-1">
                                        <i class="ti ti-alert-triangle fs-4"></i>{{$account->status}}
                                    </span>
                                @else
                                    <span class="badge bg-light-success rounded-3 py-2 text-primary fw-semibold fs-2 d-inline-flex align-items-center gap-1">
                                        <i class="ti ti-check fs-4"></i>{{$account->status}}
                                    </span>
                                @endif
                            </td>
                            <td>
                                <button class="btn btn-rounded btn-success open-modal" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#transferModal"
                                    data-id="{{ $account->id }}" 
                                    data-name="{{ $account->name }}"
                                    data-account="{{ $account->account }}"
                                    data-ifsc="{{ $account->ifsc }}">
                                    Transfer
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div> 
</div>    </div>
</div>
                      <!-- Add Account Modal --> 
<div id="login-modal" class="modal fade" tabindex="-1" aria-hidden="true" >
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
                <div class="text-center mt-2 mb-4">
                    <a href="{{route('payoutIndex')}}" class="text-success">
                        <span>
                            <img src="{{$logo}}" class="me-3" width="80" alt="" />
                        </span>
                    </a>
                </div>
                <form id="addaccount" class="ps-3 pr-3">

                  <div class="mb-3">
                            <label for="emailaddress1">Customer Name</label>
                            <div class="input-group">
                              <input class="form-control" type="text" id="add-name" name="name" placeholder="Customer name"/>
                                <button class="btn btn-outline-primary" type="button" id="verifyNameBtn">Verify Name</button>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="emailaddress1"> Account Holder Mobile Number</label>
                            <div class="input-group">
                              <input class="form-control" type="number" id="m-number" name="monumber"/>
                            </div>
                        </div>


                    <div class="mb-3">
                        <label for="password1">Account Number</label>
                        <input class="form-control numeric-input" id="a-account" type="text" required="" name="account" placeholder="Enter Account Number"/>
                    </div>
                 
                    
               <div class="mb-3">
                        <label for="a-bank">Select Bank </label>
                        <div class="col-lg-12 select-2-bank">
                            <select class="form-control selectpicker" name="bankname" id="a-bank" data-live-search="true" title="Select a Bank">
                                <option value="">Select</option>
                                @foreach($banklist as $bank)
                                    <option value="{{$bank->name}}" data-ifsc="{{$bank->ifscGlobal}}">{{$bank->name}}</option>
                                @endforeach 
                            </select>
                        </div>
                    </div>

                    
                    <div class="mb-3">
                        <label for="a-ifsc">IFSC Code</label>
                        <input class="form-control" type="text" id="a-ifsc" name="ifsc" required="" placeholder="IFSC code"/>
                    </div>
                    <!--<div class="mb-3">-->
                    <!--    <label for="password1">Passbook Picture</label>-->
                    <!--    <input class="form-control" type="file" required="" name="passbook" placeholder="Enter your password"/>-->
                    <!--</div>-->
                    <div class="mb-3 text-center">
                    <div class="col-lg-6">
                        <button class="btn btn-outline-success w-100 addaccount">Add Account</button>
                    </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- After Payment receipt Modal -->
<div class="modal fade" id="pop-tool-modal" tabindex="-1" aria-labelledby="vertical-center-modal" aria-hidden="true" data-bs-backdrop="static"  data-bs-keyboard="false" >
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header d-flex align-items-center">
                <h4 class="modal-title" id="myLargeModalLabel">
                    Receipt
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="receipt-data">

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-danger text-danger font-medium waves-effect text-start" data-bs-dismiss="modal" > Close </button>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    
     function validateAmount() {
        var amountInput = document.getElementById('amount');
        var value = amountInput.value;
        
        if (!/^\d{1,6}$/.test(value)) {
            amountInput.setCustomValidity('Please enter a valid number with up to 6 digits.');
        } else {
            var numValue = parseInt(value);
            if (numValue > 1999999 || numValue < 1) {
                amountInput.setCustomValidity('Amount must be between 1 and 1,999,999.');
            } else {
                amountInput.setCustomValidity('');
            }
        }
    }
    
    
    
    $(document).ready(function() {
        // Initialize Select2
        setTimeout(function() {
            $('#a-bank').select2();
        }, 100);

        // On Bank Selection, Fill IFSC Code
        $('#a-bank').on('change', function() {
            var selectedOption = $(this).find(':selected');
            var ifscCode = selectedOption.attr('data-ifsc'); 

            console.log("Selected IFSC:", ifscCode); 

            if (ifscCode) {
                $('#a-ifsc').val(ifscCode); 
            } else {
                $('#a-ifsc').val(''); 
            }
        });
    });
</script>

<script>
    document.getElementById("searchInput").addEventListener("keyup", function() {
        var searchText = this.value.toLowerCase();
        var rows = document.querySelectorAll("#accountsTable tr");

        rows.forEach(function(row) {
            var accountNumber = row.querySelector(".account-number").textContent.toLowerCase();
            var accountName = row.querySelector(".account-name").textContent.toLowerCase();

            if (accountNumber.includes(searchText) || accountName.includes(searchText)) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        });
    });
</script>
<script>
    $("#cover-spin").hide();

  document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".open-modal").forEach(button => {
        button.addEventListener("click", function () {
            let name = this.getAttribute("data-name");
            let account = this.getAttribute("data-account");
            let ifsc = this.getAttribute("data-ifsc");

            document.getElementById("beneficiaryName").value = name;
            document.getElementById("beneficiaryAccountNumber").value = account;
            document.getElementById("beneficiaryIfscCode").value = ifsc;

            $("#cover-spin").show();

            this.disabled = true;

            setTimeout(() => {
                $("#cover-spin").hide();
                this.disabled = false; 
            }, 200);
        });
    });
});

$(document).ready(function () {
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
        }
    });

$("#verifyNameBtn").click(function () {
    var account = $("#a-account").val();
    var ifsc = $("#a-ifsc").val();

    if (account === "" || ifsc === "") {
        Swal.fire('Error', 'Please enter all required details.', 'error');
        return;
    }

    // Show loader
    $("#cover-spin").show();

    $.ajax({
        url: "{{ route('MtbaccountVerify') }}",
        method: 'POST',
        data: {
            account: account,
            ifsc: ifsc,
            _token: "{{ csrf_token() }}"
        },
        success: function (data) {
            // Hide loader
            $("#cover-spin").hide();

            let message = data?.message || 'No message received';

            Swal.fire({
                title: (data.status === "SUCCESS" || data.status === true) ? 'Success!' : 'Error!',
                text: message,
                icon: (data.status === "SUCCESS" || data.status === true) ? 'success' : 'error'
            });

            if (data.status === "SUCCESS" && data.c_name) {
                $("#add-name").val(data.c_name);
                $("#customerName").text("Customer Name: " + data.c_name);
                $(".addaccount").prop('disabled', false);
            }
        },
        error: function (xhr, status, error) {
            // Hide loader
            $("#cover-spin").hide();

            let errMessage = 'Something went wrong. Please try again.';
            try {
                let response = JSON.parse(xhr.responseText);
                if (response.message) {
                    errMessage = response.message;
                }
            } catch (e) {}

            Swal.fire({
                title: 'Error!',
                text: errMessage,
                icon: 'error'
            });
        }
    });
});
});

document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".open-modal").forEach(button => {
        button.addEventListener("click", function () {
            let accountId = this.getAttribute("data-id");
            document.getElementById("bid").value = accountId;
        });
    });
});


</script>
<script>
    var previousView = "";
    $(".transfer").click(function()
    {
        var mobile = $("#mobile").val();
        var bid = $("#bid").val();
        var amount = $("#amount").val();
        if(mobile == "" || mobile.length != 10 || bid == "0" || amount == "" || amount == 0)
        {
            error('Please check and send proper data');
            return;
        }
        $("#staticBackdrop").modal("show");
        $.ajax({
            url : '/initiate-payout',
            method : 'post',
            data : {
                "mobile" : mobile,
                "bid" : bid,
                "amount" : amount,
                "mode" : $("#mode").val(),
                "_token" : "{{ csrf_token()}}"
            },
            success:function(data)
            {
                $("#staticBackdrop").modal("hide");
                if(data.status == 'SUCCESS')
                {
                    previousView = data.view;
                    txnsuccessNew(data.message,data.view);
                }
                else if(data.status == 'INFO')
                {
                    info(data.message);
                }
                else
                {
                     var errors="";
        	        $.each(data.data, function(key, value) {
        	            errors = errors+"\n"+value[0];
                    });
                    error(errors);
                }
            }
        })
    })
    
     function transactions(otp)
    {
        $(".modal").modal("hide");
        $("#staticBackdrop").modal("show");
        $.ajax({
            url : '/payout-transaction',
            method : 'post',
            data :{
                "otp" : otp,
                "_token" : "{{csrf_token()}}"
            },
            success:function(data)
            {
                if(data.status == 'SUCCESS')
                {
                    $(".modal").modal("hide");
                    $("#pop-tool-modal").modal("show");
                    $("#receipt-data").html(data.view);
                }
                else if(data.status == 'INFO')
                {
                    $(".modal").modal("hide");
                    $("#otp-pin-modal").modal("show");
                    $(".pin-modal-title").html('Please enter 6-digit OTP');
                    $(".pin-otp-modal-body").html(previousView);
                }
                else
                {
                    $(".modal").modal("hide");
                    error(data.message);
                }
            }
        })
    }
    
$("#MtbaccountVerify").click(function() {
    var account = $("#a-account").val();
    var ifsc = $("#a-ifsc").val();

    if (account == "" || ifsc == "") {
        Swal.fire('Error', 'Please enter all required details.', 'error');
        return;  
    }

    $.ajax({
        url: "{{ route('MtbaccountVerify') }}",  
        method: 'POST',
        data: {
            "account": account,
            "ifsc": ifsc,
            "_token": "{{ csrf_token() }}"  
        },
        success: function(data) {
            if (data.status == "SUCCESS") {
                Swal.fire({
                    title: 'Success!',
                    text: data.message, 
                     text: data.c_name, 
                    icon: 'success'
                });

                $("#customerName").text("Customer Name: " + data.c_name);
                $("#transactionRef").text("Transaction Reference: " + data.transaction_ref);
                $("#networkTxnRef").text("Network Transaction Reference: " + data.network_txn_ref);
                $("#responseCode").text("Response Code: " + data.response_code);

            } else {
                Swal.fire({
                    title: 'Error!',
                    text: data.message, 
                    icon: 'error'
                });
            }
        },
        error: function(xhr, status, error) {
            console.error(xhr.responseText);  
            Swal.fire({
                title: 'Error!',
                text: xhr.responseText || 'Something went wrong. Please try again.',
                icon: 'error'
            });
        }
    });
});







    
    
$(function () {
    $('#addaccount').on('submit', function (e) {
        e.preventDefault();
        $("#staticBackdrop").modal("show");
        $("#login-modal").modal('hide');
        var formData = new FormData(this);
        formData.append('_token', '{{ csrf_token() }}');

        $.ajax({
            type: 'post',
            url: '/payout-add-account',
            data: formData,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                $("#staticBackdrop").modal("hide");
                if (data.status == 'SUCCESS') {
                    $("#refresh-account").html(data.view);
                    success(data.message);
                    

                } else {
                    var errors = "";
                    $.each(data.data, function (key, value) {
                        errors = errors + "\n" + value[0];
                    });
                    error(errors);
                }
            }
        });
    });
});


var numericInputs = document.getElementsByClassName('numeric-input');
    for (var i = 0; i < numericInputs.length; i++) {
        numericInputs[i].addEventListener('input', function(event) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    }
    
    const inputField = document.getElementById('add-name');
inputField.addEventListener('input', function() {
  let inputValue = inputField.value;
  let filteredValue = inputValue.replace(/[^A-Za-z\s]/g, '');

  if (filteredValue !== inputValue) {
    inputField.value = filteredValue;
  }
});




</script>
<script>
  
    $("#mtbtransfer").click(function (e) {
        e.preventDefault(); 
        $(this).prop("disabled", true);
        
        $("#cover-spin").show();
        $(".form-control").removeClass("is-invalid");

        let beneficiaryName = $("#beneficiaryName").val().trim();
        let beneficiaryAccountNumber = $("#beneficiaryAccountNumber").val().trim();
        let beneficiaryIfscCode = $("#beneficiaryIfscCode").val().trim();
        let paymentMode = $("#paymentMode").val();
        let amount = $("#amount").val().trim();

        let isValid = true;

        // Form Validation
        if (beneficiaryName === "") {
            $("#beneficiaryName").addClass("is-invalid");
            isValid = false;
            $("#cover-spin").hide();
        }
        if (beneficiaryAccountNumber === "" || isNaN(beneficiaryAccountNumber)) {
            $("#beneficiaryAccountNumber").addClass("is-invalid");
            isValid = false;
            $("#cover-spin").hide();
        }
        if (beneficiaryIfscCode === "" || !/^[A-Z]{4}0[A-Z0-9]{6}$/.test(beneficiaryIfscCode)) {
            $("#beneficiaryIfscCode").addClass("is-invalid");
            isValid = false;
            $("#cover-spin").hide();
        }
        if (amount === "" || isNaN(amount) || amount <= 0) {
            $("#amount").addClass("is-invalid");
            isValid = false;
            $("#cover-spin").hide();
        }

        if (!isValid) {
            return false; 
        }

        let formData = {
            beneficiaryName: beneficiaryName,
            beneficiaryAccountNumber: beneficiaryAccountNumber,
            beneficiaryIfscCode: beneficiaryIfscCode,
            paymentMode: paymentMode,
            amount: amount
        };

        $.ajax({
            url: "/moveinitiate-payout", 
            type: "POST",
            data: formData,
            success: function (response) {
                $("#cover-spin").hide();
                if (response.status === "SUCCESS") {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message,
                        confirmButtonText: 'Close'
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        html: response.message,
                        confirmButtonText: 'Close'
                    }).then(() => {
                        location.reload(); 
                    });
                }

            },
            error: function (xhr, status, error) {
                $("#cover-spin").hide();
                alert("Error: " + xhr.responseText);
            }
        });

    });
</script>

@include('users.footer')