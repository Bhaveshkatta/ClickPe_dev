@include('users.header')
<!-- Font Awesome -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
<link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.10.0/js/bootstrap-select.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.10.0/css/bootstrap-select.min.css" rel="stylesheet" />

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">

</head>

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
        
        
   .no-scrollbar::-webkit-scrollbar {
   display: none;
   }

    /* Spinner styles */
   
  div#paymmm {
    opacity: 1;
    background: #0000004a;
}
.modal-dialog.modal-dialog-centered.modal-dialog-scrollable {
    top: 22%;
}
    .fontt td, .fontt h6 {
        font-size: 14px !important;
        font-weight: bold !important;
    }

</style>
<div id="cover-spin"></div>

   <div class="card bg-light-info shadow-none position-relative overflow-hidden">
      <div class="card-body px-4 py-3">
         <div class="row align-items-center">
            <div class="col-6">
               <h4 class="fw-semibold mb-10">Kyc Wallet</h4>
               
            </div>
            <div class="col-3">
               <div class="text-center mb-n5">  
                  <img src="{{url('assets')}}/images/qtransferlogo.png" style="max-width:60%" class="img-fluid mb-n4">
               </div>
            </div>
         </div>
      </div>
   </div>
   <div class="row"  style="margin-left:10px;">
       <div class="col-lg-6" >
             <div class="row">
                <div class="card">
                  <div class="card-body">
                      <h4 class="card-title" id="card-title">Account Add Details </h4>
                      <form class="needs-validation" novalidate >
                        <div class="row">
                           <div class="col-lg-12">
                              <div class="mb-3 row">
                                 <label class="col-lg-4 col-form-label" for="validationCustom01">CUSTOMER MOB.
                                    <span class="text-danger">*</span>
                                 </label>
                                 <div class="col-lg-8">
                                     <input type="text" id="vrf" value="0" >
                                     <input type="text" class="form-control numeric-input" id="mobile" value="{{ $mobile_nno}}" readonly required maxlength="10">
                                    <div class="invalid-feedback">
                                       Mobile number
                                    </div>
                                 </div>
                              </div>
                             <div class="mb-3 row">
                                 <label class="col-lg-4 col-form-label" for="validationCustom02">BANK <span class="text-danger">*</span></label>
                                 <div class="col-lg-8 select-2-bank">
                                     <select class="form-control selectpicker" id="bankselect" data-live-search="true">
                                         <option value="">Select</option>
                                         @foreach($global as $bank)
                                             <option value="{{$bank->name}}" data-ifsc="{{$bank->ifscGlobal}}">{{$bank->name}} </option>
                                         @endforeach 
                                     </select>
                                 </div>
                             </div>
                             
                             <div class="mb-3 row">
                                 <label class="col-lg-4 col-form-label" for="validationCustom03">IFSC <span class="text-danger">*</span></label>
                                 <div class="col-lg-8">
                                     <input type="text" class="form-control" id="ifsc" placeholder="Enter IFSC code" required>
                                     <div class="invalid-feedback">
                                         Enter IFSC code
                                     </div>
                                 </div>
                             </div>
                              <div class="mb-3 row">
                                 <label class="col-lg-4 col-form-label" for="validationCustom03">ACCOUNT NO
                                    <span class="text-danger">*</span>
                                 </label>
                                 <div class="col-lg-8">
                                    <input type="text" class="form-control numeric-input account" id="account" placeholder="Enter account number" required>
                                    <div class="invalid-feedback">
                                       Enter account number
                                    </div>
                                 </div>
                              </div>
                              <div class="mb-3 row">
                                 <label class="col-lg-4 col-form-label" for="validationCustom03">A/C HOLDER NAME 
                                    <span class="text-danger">*</span>
                                 </label>
                                 <div class="col-lg-6">
                                    <input type="text" class="form-control acc_name" id="acc_name" placeholder="Enter account holder name " required>
                                    <div class="invalid-feedback">
                                       Enter account holder name
                                    </div>
                                 </div>
                                 <div class="col-lg-2">
                                    <!--<button type="button" class="btn btn-primary btn-sm verifyAcc">Verify</button>-->
                                    <button class="btn btn-primary btn-sm" type="button" id="verifyNameBtn">Verify</button>

                                    
                                 </div>
                              </div>
     
                              <div class="mb-3 row">
                                    <select class="form-control" id="actype">
                                       <option value="Savings">Savings</option>
                                    </select>
                              </div>
                              
                              <div class="mb-3 row">
                                 <div class="col-lg-8 offset-lg-4">
                                 </div>
                               </div>
                               
                               <div class="row">
                                     <div class="col-3">
                                        <button  type="button" class="btn btn-success accountADD"> Add Account </button>
                                     </div>
                             </div>
                        </div>
                 
                    </div>
                    </form>
                  </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4" style="margin-left:50px;">
            <div class="row">
                      <div class="card">
                  <div class="card-body">
                      <h4 class="card-title" id="card-title">Aadhaar Kyc Details  </h4>
                      <br>
                       <table class="table table-bordered ">
                        <tbody>
                            <tr>
                                <td>Limit </td>
                             <td><b style="color:red">{{ $limit ? ($limit->user_limit - ($uselimit ? $uselimit->total_txn_amount : 0)) : null }}</b></td>
                                <td>
                            </tr>
                            <tr>
                                <td>Full Name</td>
                                <td>{{$aadhaar->full_name ?? '' }} </td>
                                
                            </tr>
                            <tr>
                                <td>Aadhaar No</td>
                            <td>XXXX-XXXX-{{ isset($aadhaar) ? substr($aadhaar->aadhaar_number, 8) : 'N/A' ?? '' }} </td>
                            </tr>
                            <tr>
                                <td>KYC Status</td>
                                <td><i class="bi bi-check-circle" style="color: green; font-size: 24px;"></i></td>
                                
                            </tr>
                        </tbody>
                    </table>
                      
                  </div>
                </div>
            </div>
        </div>
    </div>
        
        <div class="col-lg-12">
             <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-body">
                      <h4 class="card-title" id="card-title">Account Add Details </h4>
                    <div class="table-responsive">
                      <table id="datatable-buttons" class="table table-bordered dt-responsive nowrap" style="border-spacing: 0; padding:5px; width: 100%;">
                            <thead>
                                <tr>
                                    <th>Sno</th>
                                    <th>A/c Number</th>
                                    <th>Bank Name</th>
                                    <th>A/c Holder Name</th>
                                    <th>Verify</th>
                                    <th>Mobile No</th>
                                    <th>Action</th>
                                    <th>Delete</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $k = 1;
                                @endphp
                                @if(!empty($spayaddaccount))
                                    @foreach($spayaddaccount as $transactions)
                                        <tr data-id="{{ $transactions->id }}" class="fontt">
                                            <td>{{ $k++ }}
                                                <input type="text" id="myidd" value="{{ $transactions->id }}" hidden>
                                               
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ms-3">
                                                        <span class="fw-normal">{{ $transactions->acc_no }} </span>
                                                    </div>
                                                </div>
                                            </td>
                                     
                                            <td>
                                                <h6 class="fw-semibold mb-0">{{ $transactions->bank_name }}</h6>
                                            </td>
                                            
                                            <td>
                                                <h6 class="fw-semibold mb-0">{{ $transactions->acc_name }}</h6>
                                            </td>
                                            <td>
                                                <h6 class="fw-semibold mb-0">
                                                    @if($transactions->fetch_acc==1)
                                                        <i class="bi bi-check-circle" style="color: green; font-size: 24px;"></i>
                                                    @else
                                                        <i class="bi bi-exclamation-circle" style="color: red; font-size: 24px;"></i>
                                                    @endif
                                                </h6>
                                            </td>
                                            <td>
                                                <h6 class="fw-semibold mb-0">{{ $transactions->mobile_no }}</h6>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-success imps-btn">Transfer</button>
                                            </td>
                                            
                                            <td>
                                                <input type="hidden" id="accId" value="{{$transactions->id}}">
                                                 <a href="#" class="btn btn-sm btn-danger deleteAcc"><i class="fa-solid fa-trash"></i></a>
                                            </td>
                                            
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
    
<!-- Modal -->
<div class="modal fade" id="paymmm" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Transfer Kyc Funds</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
       <!--<form id="kycTransferForm" method="post">-->
       <!--     @csrf-->
        <form method="post" action="#">
                    @csrf
            <div class="mb-3 row">
              <label class="col-lg-4 col-form-label">CUSTOMER MOB.<span class="text-danger">*</span></label>
              <div class="col-lg-8">
                <input type="text" class="form-control numeric-input" id="pmobile" required maxlength="10">
              </div>
            </div>
            <input type="hidden" id="pemail_id">
            <div class="mb-3 row">
              <label class="col-lg-4 col-form-label">BANK<span class="text-danger">*</span></label>
              <div class="col-lg-8">
                <input type="text" class="form-control" id="pbankselect" required>
              </div>
            </div>
            <div class="mb-3 row">
              <label class="col-lg-4 col-form-label">ACCOUNT NO<span class="text-danger">*</span></label>
              <div class="col-lg-8">
                <input type="text" class="form-control numeric-input" id="paccount" required>
              </div>
            </div>
            <div class="mb-3 row">
              <label class="col-lg-4 col-form-label">A/C HOLDER NAME<span class="text-danger">*</span></label>
              <div class="col-lg-8">
                <input type="text" class="form-control" id="pacc_name" required>
              </div>
            </div>
            <div class="mb-3 row">
              <label class="col-lg-4 col-form-label">IFSC<span class="text-danger">*</span></label>
              <div class="col-lg-8">
                <input type="text" class="form-control" id="pifsc" required>
              </div>
            </div>
            <input type="hidden" id="ppactype">
            <div class="mb-3 row">
              <label class="col-lg-4 col-form-label">Payment Mode<span class="text-danger">*</span></label>
              <div class="col-lg-8">
                <select class="form-control" id="ptxntype">
                  <option value="IMPS">IMPS</option>
                  <option value="NEFT">NEFT</option>
                </select>
              </div>
            </div>
            <div class="mb-3 row">
              <label class="col-lg-4 col-form-label">Transfer Amount<span class="text-danger">*</span></label>
              <div class="col-lg-8">
                <input type="text" class="form-control numeric-input" id="amount" maxlength="5" placeholder="Enter Transfer Amount" required>
              </div>
            </div>
          </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary txnamount">Transfer</button>
      </div>
    </div>
  </div>
</div>
<!-- Include SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $("#cover-spin").hide();

$(document).ready(function() {
    $(".txnamount").click(function(e) {
        e.preventDefault(); 
        $(this).prop("disabled", true);
        
        $("#cover-spin").show();
        $(".form-control").removeClass("is-invalid");

        let pmobile = $("#pmobile").val().trim();
        let beneficiaryName = $("#pacc_name").val().trim();
        let beneficiaryAccountNumber = $("#paccount").val().trim();
        let beneficiaryIfscCode = $("#pifsc").val().trim();
        let paymentMode = $("#ptxntype").val();
        let amount = $("#amount").val().trim();
        
        let isValid = true;

        if (pmobile === "" || isNaN(pmobile) || pmobile.length !== 10) {
            $("#pmobile").addClass("is-invalid");
            isValid = false;
        }
        if (beneficiaryName === "") {
            $("#pacc_name").addClass("is-invalid");
            isValid = false;
        }
        if (beneficiaryAccountNumber === "" || isNaN(beneficiaryAccountNumber)) {
            $("#paccount").addClass("is-invalid");
            isValid = false;
        }
        if (beneficiaryIfscCode === "" || !/^[A-Z]{4}0[A-Z0-9]{6}$/.test(beneficiaryIfscCode)) {
            $("#pifsc").addClass("is-invalid");
            isValid = false;
        }
        if (amount === "" || isNaN(amount) || amount <= 0) {
            $("#amount").addClass("is-invalid");
            isValid = false;
        }

        if (!isValid) {
            $("#cover-spin").hide();
            return false;
        }

        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
            }
        });

        let formData = {
            pmobile: pmobile,
            beneficiaryName: beneficiaryName,
            beneficiaryAccountNumber: beneficiaryAccountNumber,
            beneficiaryIfscCode: beneficiaryIfscCode,
            paymentMode: paymentMode,
            amount: amount
        };

        $.ajax({
            url: "/movetobankyc", 
            type: "POST",
            data: formData,
            success: function(response) {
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
            error: function(xhr, status, error) {
                $("#cover-spin").hide();
                alert("Error: " + xhr.responseText);
            }
        });
    });
});

</script>
<script>
$(document).ready(function() {
    // When IMPS button is clicked
    $('.imps-btn').on('click', function() {
        // Get the current row's ID
        var row = $(this).closest('tr'); 
        var accountId = row.data('id'); 
        $.ajax({
            url: "{{route('getaccount')}}",  
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}', 
                account_id: accountId,
            },
            success: function(response) {
                if (response.status === 'success') {
                    
                    var pdata = response.pdata; // Extract account data from 'pdata'
                    // Set form field values
                    $("#pmobile").val(pdata[0].mobile_no).prop('readonly', true);
                    $("#pemail_id").val(pdata[0].email_id).prop('readonly', true);
                    $("#pbankselect").val(pdata[0].bank_name).prop('readonly', true);
                    $("#paccount").val(pdata[0].acc_no).prop('readonly', true);
                    $("#pacc_name").val(pdata[0].acc_name).prop('readonly', true);
                    $("#pifsc").val(pdata[0].ifsc).prop('readonly', true);
                    $("#ppactype").val(pdata[0].acc_type).prop('readonly', true);

                  
                    $("#paymmm").modal("show");
                } else {
                    error(response.message);
                }
            },
            error: function(error) {
                // Handle error
                console.error(error);
                alert('An error occurred while processing the request.');
            }
        });
    });
});
</script>


<script>
    document.getElementById('bankselect').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const ifscCode = selectedOption.getAttribute('data-ifsc');
        document.getElementById('ifsc').value = ifscCode || ''; 
    });

   var numericInputs = document.getElementsByClassName('numeric-input');
   for (var i = 0; i < numericInputs.length; i++) {
       numericInputs[i].addEventListener('input', function(event) {
           this.value = this.value.replace(/[^0-9]/g, '');
       });
   }
  
$("#actype").hide();
$("#vrf").val("0");
$("#vrf").hide();
 $(".spinner-overlay").hide();
$("#verifyNameBtn").click(function() {
  var account = $("#account").val();
  var ifsc = $("#ifsc").val();

  if (account == "" || ifsc == "") {
      Swal.fire('Error', 'Please enter all required details.', 'error');
      return;  
  }
$("#cover-spin").show();

  $.ajax({
      url: "{{ route('kycaccountVerify') }}",  
      method: 'POST',
      data: {
          "account": account,
          "ifsc": ifsc,
          "_token": "{{ csrf_token() }}"  
      },
          
         success: function(data) {
             $("#cover-spin").hide();
              $("#cover-spin").hide();
          if (data.status == "SUCCESS") {
              Swal.fire({
                  title: 'Success!',
                  text: data.message, 
                  icon: 'success'
              });

              $("#acc_name").val(data.c_name);

              $("#customerName").text("Customer Name: " + data.c_name);
              $("#transactionRef").text("Transaction Reference: " + data.transaction_ref);
              $("#networkTxnRef").text("Network Transaction Reference: " + data.network_txn_ref);
              $("#responseCode").text("Response Code: " + data.response_code);

              $(".addaccount").prop('disabled', false);

          } else {
              $("#cover-spin").hide();
                Swal.fire({
                    title: 'Error!',
                    text: data.message, 
                    icon: 'error'
                });
          }
      },
      error: function(xhr, status, error) {
                        $("#cover-spin").hide();
          console.error(xhr.responseText);  
          Swal.fire({
              title: 'Error!',
              text: xhr.responseText || 'Something went wrong. Please try again.',
              icon: 'error'
          });
      }
  });
});   


$(document).ready(function() {
    // Add Account button click event
    $('.accountADD').on('click', function() {
        // Get form data
        var mobile = $('#mobile').val();
        var bank = $('#bankselect').val();
        var ifsc = $('#ifsc').val();
        var account = $('#account').val();
        var acc_name = $('#acc_name').val();
        var actype = $('#actype').val();
        var vryf = $("#vrf").val();

        // Basic validation
        if (mobile === "" || bank === "" || ifsc === "" || account === "" || acc_name === "") {
            Swal.fire({
                icon: 'warning',
                title: 'Missing Information',
                text: 'Please fill all the required fields.'
            });
            return;
        }

        $("#cover-spin").show(); // Show loader

        $.ajax({
            url: "{{ route('xaddAccount') }}", 
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}", 
                mobile: mobile,
                bank: bank,
                ifsc: ifsc,
                account: account,
                acc_name: acc_name,
                actype: actype,
                vryf: vryf
            },
            success: function(response) {
                $("#cover-spin").hide(); // Hide loader
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: response.message,
                    confirmButtonText: 'OK'
                }).then(() => {
                    $('form')[0].reset(); // Reset form
                    location.reload();    // Reload page
                });
            },
            error: function(xhr, status, error) {
                $("#cover-spin").hide(); // Hide loader
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Something went wrong. Please try again.'
                });
            }
        });
    });
});


   $(".deleteAcc").click(function() {
        var accId = $("#accId").val();
        var $button = $(this);
        var originalText = $button.text();
        $button.html("Waiting...");
        $button.prop("disabled", true);

        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Yes, delete it!",
            cancelButtonText: "Cancel",
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('spayDeleteAccount', ':account') }}".replace(':account', accId),
                    type: 'DELETE',
                    data : {
                        '_token' : '{{csrf_token()}}',
                    },
                    success: function(data) {
                        if (data.status === 'SUCCESS') {
                            Swal.fire('Deleted!', data.message, 'success');
                            location.reload();
                        } else {
                            Swal.fire('Error!', data.message, 'error');
                            location.reload();
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'There was a problem with the request.', 'error');
                    },
                    complete: function() {
                        $button.html(originalText);
                        $button.prop("disabled", false);
                    }
                });
            } else {
                $button.html(originalText);
                $button.prop("disabled", false);
            }
        });
    }); 
   
   
</script>





@include('users.footer')